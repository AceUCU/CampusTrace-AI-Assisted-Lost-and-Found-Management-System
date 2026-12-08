<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Edit Account | CampusTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen">

<div class="max-w-3xl mx-auto px-4 py-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900">
                Edit Account
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Update this account's information.
            </p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-100">
            ← Back to User Management
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-xl">
            <p class="font-bold text-sm mb-2">Please check the following:</p>
            <ul class="list-disc pl-5 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 md:p-8">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-900">
                    Account Information
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Edit the selected account's personal information.
                </p>
            </div>

            <div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-100">
                <p class="text-xs text-blue-600 font-semibold mb-1">
                    ACCOUNT TYPE
                </p>
                <p class="text-sm font-bold text-blue-900">
                    {{ $user->role === 'admin' ? 'Administrator' : 'Student / Campus User' }}
                </p>
                <p class="text-xs text-blue-700 mt-1">
                    Account roles cannot be changed here.
                </p>
            </div>

            <div class="space-y-5">

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        First Name
                    </label>
                    <input type="text"
                           name="first_name"
                           value="{{ old('first_name', $user->first_name) }}"
                           required
                           maxlength="100"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('first_name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Middle Initial
                    </label>
                    <input type="text"
                           name="middle_initial"
                           value="{{ old('middle_initial', $user->middle_initial) }}"
                           maxlength="10"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('middle_initial')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Last Name
                    </label>
                    <input type="text"
                           name="last_name"
                           value="{{ old('last_name', $user->last_name) }}"
                           required
                           maxlength="100"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('last_name')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                @if($user->role === 'campus_user')
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Student ID
                        </label>
                        <input type="text"
                               name="student_id"
                               value="{{ old('student_id', $user->student_id) }}"
                               maxlength="50"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('student_id')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Email Address
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           maxlength="255"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Contact Number
                    </label>
                    <input type="tel"
                           name="contact_number"
                           value="{{ old('contact_number', $user->contact_number) }}"
                           maxlength="30"
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('contact_number')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-slate-100">

                <a href="{{ route('admin.users.index') }}"
                   class="px-6 py-3 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold text-center hover:bg-slate-100">
                    Cancel
                </a>

                <button type="submit"
                        class="px-7 py-3 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700">
                    Save Changes
                </button>

            </div>

        </div>

    </form>

</div>

</body>
</html>
