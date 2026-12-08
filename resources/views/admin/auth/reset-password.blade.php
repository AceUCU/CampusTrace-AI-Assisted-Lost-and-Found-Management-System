<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | CampusTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            cursor: pointer;
            background: transparent;
            border: none;
        }

        .password-toggle:hover {
            color: #0f172a;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<main class="min-h-screen flex flex-col md:flex-row">

    <!-- LEFT SIDE: BRANDING -->
    <section class="bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 text-white w-full md:w-1/2 flex flex-col justify-between p-8 md:p-16 border-r border-slate-800">

        <div>

            <!-- CampusTrace Logo -->
            <div class="w-16 h-16 rounded-2xl bg-white flex items-center justify-center shadow-lg shadow-blue-500/20 mb-10 p-2">
                <img
                    src="{{ asset('images/campustrace-logo.png') }}"
                    alt="CampusTrace Logo"
                    class="w-full h-full object-contain"
                >
            </div>

            <p class="text-xs uppercase font-bold tracking-[3px] text-blue-400">
                Account Security
            </p>

            <h1 class="text-3xl md:text-5xl font-bold leading-tight tracking-tight mt-4">
                Secure your
                <br>
                CampusTrace account
            </h1>

            <p class="text-slate-300 mt-6 text-sm md:text-base leading-relaxed max-w-md">
                Create a new secure password for your account. Make sure it is robust and easy for you to remember.
            </p>

        </div>

        <footer class="text-xs uppercase font-semibold tracking-wider text-slate-400 mt-16 pt-6 border-t border-slate-800/80">
            CampusTrace &copy; {{ date('Y') }} — Secure Account Recovery
        </footer>

    </section>


    <!-- RIGHT SIDE: RESET FORM -->
    <section class="bg-white w-full md:w-1/2 flex items-center justify-center px-6 py-12 md:px-16 overflow-y-auto">

        <div class="w-full max-w-md">

            <div class="mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">
                    Reset Password
                </h2>

                <p class="text-sm text-slate-500 mt-1.5">
                    Enter your email and set your new account password below.
                </p>
            </div>


            <!-- ERROR MESSAGE -->
            @if ($errors->any())
                <div class="bg-rose-50 text-rose-800 border border-rose-200/80 rounded-xl p-4 mb-6 shadow-sm text-xs font-semibold" role="alert">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- RESET PASSWORD FORM -->
            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <!-- EMAIL -->
                <div class="mb-5">
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        placeholder="Enter your registered email"
                        autocomplete="email"
                        required
                        class="w-full bg-slate-50/75 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                    >
                </div>


                <!-- NEW PASSWORD -->
                <div class="mb-5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                        New Password
                    </label>

                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your new password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                            class="w-full bg-slate-50/75 border border-slate-200 rounded-xl px-4 py-3 pr-12 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >

                        <button
                            type="button"
                            class="password-toggle text-sm font-medium"
                            onclick="togglePassword('password', this)"
                            aria-label="Show password"
                            aria-pressed="false"
                            title="Show password"
                        >
                            👁️
                        </button>
                    </div>

                    <p class="text-[11px] text-slate-400 mt-1.5 font-medium">
                        Use at least 8 characters for your password.
                    </p>
                </div>


                <!-- CONFIRM NEW PASSWORD -->
                <div class="mb-7">
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                        Confirm New Password
                    </label>

                    <div class="relative">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Re-enter your new password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                            class="w-full bg-slate-50/75 border border-slate-200 rounded-xl px-4 py-3 pr-12 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        >

                        <button
                            type="button"
                            class="password-toggle text-sm font-medium"
                            onclick="togglePassword('password_confirmation', this)"
                            aria-label="Show password"
                            aria-pressed="false"
                            title="Show password"
                        >
                            👁️
                        </button>
                    </div>
                </div>


                <!-- SUBMIT BUTTON -->
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl text-sm shadow-sm transition duration-200"
                >
                    Reset Password
                </button>

            </form>


            <div class="text-center text-[11px] text-slate-400 mt-10">
                CampusTrace: AI-Assisted Lost-and-Found Management System
            </div>

        </div>

    </section>

</main>


<!-- SHOW / HIDE PASSWORD SCRIPT -->
<script>
    function togglePassword(inputId, button) {
        const passwordInput = document.getElementById(inputId);
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        button.setAttribute(
            'aria-label',
            isPassword ? 'Hide password' : 'Show password'
        );

        button.setAttribute(
            'aria-pressed',
            isPassword ? 'true' : 'false'
        );

        button.setAttribute(
            'title',
            isPassword ? 'Hide password' : 'Show password'
        );

        button.textContent = isPassword ? '🔒' : '👁️';
    }
</script>

</body>
</html>