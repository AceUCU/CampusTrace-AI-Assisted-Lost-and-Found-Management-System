<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Display accounts based on the current administrator's role.
     */
    public function index()
    {
        $currentAdmin = auth()->user();
        $isSuperAdmin = $currentAdmin->role === 'super_admin';

        // Super Admin sees regular Admins and Students.
        // Regular Admin sees Students only.
        $allowedRoles = $isSuperAdmin
            ? ['admin', 'campus_user']
            : ['campus_user'];

        $accounts = User::whereIn('role', $allowedRoles)
            ->where('id', '!=', $currentAdmin->id);

        $totalUsers = (clone $accounts)->count();

        $enabledUsers = (clone $accounts)
            ->where('is_active', true)
            ->count();

        $disabledUsers = (clone $accounts)
            ->where('is_active', false)
            ->count();

        $onlineUsers = (clone $accounts)
            ->where('is_active', true)
            ->where('last_seen_at', '>=', now()->subMinutes(2))
            ->count();

        $users = (clone $accounts)
            ->with('disablingAdmin')
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15);

        // Approved verification requests that do not yet have a claim.
        $waiting = Verification::where('status', 'approved')
            ->whereDoesntHave('claim')
            ->get();

        return view('admin.users', compact(
            'users',
            'totalUsers',
            'enabledUsers',
            'disabledUsers',
            'onlineUsers',
            'isSuperAdmin',
            'waiting'
        ));
    }

    /**
     * Enable or disable an account.
     *
     * Super Admin:
     * - Can enable/disable regular Admin accounts.
     * - Can enable/disable Student accounts.
     * - Cannot manage Super Admin accounts.
     * - Can disable the last enabled regular Admin.
     *
     * Regular Admin:
     * - Can enable/disable Student accounts only.
     */
    public function toggleStatus(User $user)
    {
        $currentAdmin = auth()->user();
        $isSuperAdmin = $currentAdmin->role === 'super_admin';

        // Check account permissions.
        if ($isSuperAdmin) {
            if ($user->role === 'super_admin') {
                return back()->with(
                    'error',
                    'Super Admin accounts cannot be enabled or disabled here.'
                );
            }

            if (!in_array($user->role, ['admin', 'campus_user'], true)) {
                return back()->with('error', 'Invalid account type.');
            }
        } else {
            if ($user->role !== 'campus_user') {
                abort(
                    403,
                    'Regular Admins can only manage Student accounts.'
                );
            }
        }

        // Prevent changing your own account status.
        if ($user->id === $currentAdmin->id) {
            return back()->with(
                'error',
                'You cannot change the status of your own account.'
            );
        }

        // Perform the status change inside a transaction.
        $result = DB::transaction(function () use (
            $user,
            $currentAdmin,
            $isSuperAdmin
        ) {
            $disablingAdmin = User::whereKey($currentAdmin->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Recheck permissions inside the transaction.
            if ($isSuperAdmin) {
                if (
                    $lockedUser->role === 'super_admin' ||
                    !in_array(
                        $lockedUser->role,
                        ['admin', 'campus_user'],
                        true
                    )
                ) {
                    return [
                        'success' => false,
                        'message' => 'You are not authorized to manage this account.'
                    ];
                }
            } else {
                if ($lockedUser->role !== 'campus_user') {
                    return [
                        'success' => false,
                        'message' => 'Regular Admins can only manage Student accounts.'
                    ];
                }
            }

            // Prevent changing your own account status.
            if ($lockedUser->id === $disablingAdmin->id) {
                return [
                    'success' => false,
                    'message' => 'You cannot change the status of your own account.'
                ];
            }

            /*
             * LAST ENABLED REGULAR ADMIN RESTRICTION REMOVED.
             *
             * Super Admin can now disable the last enabled regular Admin.
             */

            // Toggle account status.
            $lockedUser->is_active = !$lockedUser->is_active;

            if (!$lockedUser->is_active) {
                // Build the administrator's full name.
                $adminName = trim($disablingAdmin->name ?? '');

                if ($adminName === '') {
                    $adminName = trim(
                        ($disablingAdmin->first_name ?? '') . ' ' .
                        (
                            !empty($disablingAdmin->middle_initial)
                                ? $disablingAdmin->middle_initial . ' '
                                : ''
                        ) .
                        ($disablingAdmin->last_name ?? '')
                    );
                }

                // Save who disabled the account.
                $lockedUser->disabled_by_name = $adminName ?: null;
                $lockedUser->disabled_by_email = $disablingAdmin->email;
                $lockedUser->disabled_by_contact_number =
                    $disablingAdmin->contact_number;
            } else {
                // Clear disabling administrator information when re-enabled.
                $lockedUser->disabled_by_name = null;
                $lockedUser->disabled_by_email = null;
                $lockedUser->disabled_by_contact_number = null;
            }

            $lockedUser->save();

            return [
                'success' => true,
                'name' => $lockedUser->name,
                'status' => $lockedUser->is_active ? 'enabled' : 'disabled'
            ];
        });

        // Handle unsuccessful status changes.
        if (!$result['success']) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', $result['message']);
        }

        // Display success message.
        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                $result['name'] . "'s account has been " .
                $result['status'] . ' successfully.'
            );
    }

    /**
     * Change the role of a Student or Regular Admin account.
     * Super Admin only.
     *
     * Student:
     * - Student
     * - Admin
     * - Super Admin
     *
     * Regular Admin:
     * - Admin
     * - Super Admin
     *
     * Super Admin accounts cannot be modified here.
     */
    public function updateRole(Request $request, User $user)
    {
        $this->authorizeSuperAdmin();

        // Prevent changing your own role.
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with(
                    'error',
                    'You cannot change your own account role.'
                );
        }

        // Only Student and Regular Admin accounts can be changed.
        if (!in_array($user->role, ['campus_user', 'admin'], true)) {
            abort(
                403,
                'Super Admin accounts cannot have their roles changed.'
            );
        }

        // Determine allowed roles based on the current account role.
        $allowedRoles = $user->role === 'campus_user'
            ? ['campus_user', 'admin', 'super_admin']
            : ['admin', 'super_admin'];

        $validated = $request->validate([
            'role' => [
                'required',
                'string',
                Rule::in($allowedRoles),
            ],
        ]);

        $result = DB::transaction(function () use ($user, $validated) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Protect Super Admin accounts.
            if (!in_array($lockedUser->role, ['campus_user', 'admin'], true)) {
                return [
                    'success' => false,
                    'message' => 'Super Admin accounts cannot have their roles changed.'
                ];
            }

            // Recheck allowed roles using the account's current role.
            $allowedRoles = $lockedUser->role === 'campus_user'
                ? ['campus_user', 'admin', 'super_admin']
                : ['admin', 'super_admin'];

            if (!in_array($validated['role'], $allowedRoles, true)) {
                return [
                    'success' => false,
                    'message' => 'The selected role is not allowed for this account.'
                ];
            }

            $oldRole = $lockedUser->role;

            $lockedUser->role = $validated['role'];
            $lockedUser->save();

            return [
                'success' => true,
                'name' => $lockedUser->name,
                'old_role' => $oldRole,
                'new_role' => $lockedUser->role,
            ];
        });

        if (!$result['success']) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', $result['message']);
        }

        $roleNames = [
            'campus_user' => 'Student',
            'admin' => 'Admin',
            'super_admin' => 'Super Admin',
        ];

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                $result['name'] . "'s role has been changed from " .
                $roleNames[$result['old_role']] . ' to ' .
                $roleNames[$result['new_role']] . ' successfully.'
            );
    }

    /**
     * Display the edit account page.
     * Super Admin only.
     */
    public function edit(User $user)
    {
        $this->authorizeSuperAdmin();

        if (!in_array($user->role, ['admin', 'campus_user'], true)) {
            abort(403, 'This account cannot be edited.');
        }

        return view('admin.users-edit', compact('user'));
    }

    /**
     * Update a regular Admin or Student account.
     * Super Admin only.
     */
    public function update(Request $request, User $user)
    {
        $this->authorizeSuperAdmin();

        if (!in_array($user->role, ['admin', 'campus_user'], true)) {
            abort(403, 'This account cannot be edited.');
        }

        $validated = $request->validate([
            'first_name' => [
                'required',
                'string',
                'max:100',
            ],

            'middle_initial' => [
                'nullable',
                'string',
                'max:10',
            ],

            'last_name' => [
                'required',
                'string',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'contact_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'student_id' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'student_id')->ignore($user->id),
            ],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedUser->role, ['admin', 'campus_user'], true)) {
                abort(403, 'This account cannot be edited.');
            }

            $firstName = trim($validated['first_name']);
            $middleInitial = trim($validated['middle_initial'] ?? '');
            $lastName = trim($validated['last_name']);

            $fullName = trim(
                $firstName . ' ' .
                ($middleInitial !== '' ? $middleInitial . ' ' : '') .
                $lastName
            );

            $lockedUser->first_name = $firstName;

            $lockedUser->middle_initial = $middleInitial !== ''
                ? $middleInitial
                : null;

            $lockedUser->last_name = $lastName;
            $lockedUser->name = $fullName;
            $lockedUser->email = $validated['email'];

            $lockedUser->contact_number =
                $validated['contact_number'] ?? null;

            // Only Student accounts can have their Student ID edited here.
            if ($lockedUser->role === 'campus_user') {
                $lockedUser->student_id = $validated['student_id'] ?? null;
            }

            // Role, password, and account status are not changed here.
            $lockedUser->save();
        });

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                $user->name . "'s account has been updated successfully."
            );
    }

    /**
     * Permanently delete a disabled Student account.
     * Super Admin only.
     *
     * Does not force-delete records that have related historical data.
     */
    public function destroy(User $user)
    {
        $this->authorizeSuperAdmin();

        if ($user->role !== 'campus_user') {
            abort(403, 'Only Student accounts can be deleted.');
        }

        if ($user->is_active) {
            return redirect()
                ->route('admin.users.index')
                ->with(
                    'error',
                    'Only disabled Student accounts can be deleted.'
                );
        }

        if ($user->id === auth()->id()) {
            abort(403, 'You cannot delete your own account.');
        }

        $userName = $user->name;

        try {
            $user->delete();
        } catch (QueryException $exception) {
            report($exception);

            return redirect()
                ->route('admin.users.index')
                ->with(
                    'error',
                    'This account cannot be deleted because it is still connected to existing CampusTrace records. Keep the account disabled to preserve its history.'
                );
        }

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                $userName . "'s account has been permanently deleted."
            );
    }

    /**
     * Check whether the current user is a Super Admin.
     */
    private function authorizeSuperAdmin(): void
    {
        if (auth()->user()?->role !== 'super_admin') {
            abort(403, 'Only the Super Admin can perform this action.');
        }
    }
}
