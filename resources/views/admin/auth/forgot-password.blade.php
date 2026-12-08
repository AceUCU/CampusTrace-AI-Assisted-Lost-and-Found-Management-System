
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FindIT | Admin Forgot Password</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        html {
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            background: #f8fafc;
            overflow-x: hidden;
        }

        /* ==========================================
           BRANDING PANEL
        =========================================== */

        .brand-panel {
            background:
                radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.16), transparent 35%),
                radial-gradient(circle at 90% 85%, rgba(37, 99, 235, 0.13), transparent 35%),
                linear-gradient(135deg, #0f172a 0%, #172554 55%, #0f172a 100%);
        }

        .brand-logo {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
        }

        /* ==========================================
           FORM INPUT
        =========================================== */

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .form-input {
            width: 100%;
            min-height: 50px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px 14px 45px;
            font-size: 13px;
            color: #1e293b;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .form-input:hover {
            border-color: #cbd5e1;
        }

        .form-input:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.10);
        }

        .input-wrapper:focus-within .input-icon {
            color: #2563eb;
        }

        /* ==========================================
           BUTTON
        =========================================== */

        .submit-button {
            min-height: 50px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            transition: all 0.25s ease;
        }

        .submit-button:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.20);
        }

        .submit-button:active {
            transform: translateY(0);
        }

        /* ==========================================
           ALERT ANIMATION
        =========================================== */

        .alert-message {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==========================================
           TABLET RESPONSIVENESS
        =========================================== */

        @media (min-width: 768px) and (max-width: 1023px) {

            .brand-panel {
                padding: 35px;
            }

            .form-panel {
                padding-left: 35px;
                padding-right: 35px;
            }

        }

        /* ==========================================
           MOBILE RESPONSIVENESS
        =========================================== */

        @media (max-width: 767px) {

            body {
                background: #ffffff;
            }

            .brand-panel {
                width: 100%;
                min-height: auto;
                padding: 22px 22px 25px;
                border-radius: 0 0 24px 24px;
            }

            .brand-header {
                gap: 12px;
                margin-bottom: 25px;
            }

            .brand-logo {
                width: 48px;
                height: 48px;
                border-radius: 13px;
                padding: 7px;
            }

            .brand-panel h1 {
                font-size: 25px;
                line-height: 1.3;
            }

            .brand-description {
                font-size: 12px;
                line-height: 1.7;
                margin-top: 12px;
            }

            .brand-panel .portal-badge {
                margin-bottom: 13px;
                padding: 7px 10px;
            }

            .brand-footer {
                margin-top: 24px;
                padding-top: 15px;
                gap: 7px;
            }

            .brand-footer p {
                font-size: 9px;
            }

            .form-panel {
                width: 100%;
                padding: 35px 23px 30px;
                align-items: flex-start;
            }

            .form-container {
                max-width: 100%;
            }

            .form-header {
                margin-bottom: 27px;
            }

            .form-header .form-icon {
                width: 44px;
                height: 44px;
                margin-bottom: 17px;
            }

            .form-header h2 {
                font-size: 26px;
            }

            .form-header p.description {
                font-size: 12px;
                line-height: 1.7;
            }

            .form-input {
                min-height: 52px;
                font-size: 14px;
                border-radius: 12px;
            }

            .submit-button {
                min-height: 52px;
                border-radius: 12px;
                font-size: 13px;
            }

            .login-footer {
                margin-top: 27px;
                padding-bottom: 10px;
            }

            .security-notice {
                padding: 13px;
            }

        }

        /* ==========================================
           SMALL MOBILE DEVICES
        =========================================== */

        @media (max-width: 380px) {

            .brand-panel {
                padding: 19px 17px 22px;
            }

            .brand-panel h1 {
                font-size: 22px;
            }

            .form-panel {
                padding: 30px 18px 25px;
            }

            .form-header h2 {
                font-size: 24px;
            }

        }

        /* ==========================================
           LANDSCAPE MOBILE
        =========================================== */

        @media (max-width: 767px) and (orientation: landscape) {

            .brand-panel {
                padding-top: 16px;
                padding-bottom: 18px;
            }

            .brand-header {
                margin-bottom: 15px;
            }

            .brand-footer {
                margin-top: 15px;
            }

            .form-panel {
                padding-top: 25px;
            }

        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }

    </style>
</head>

<body class="text-slate-800 antialiased">

<main class="min-h-screen flex flex-col md:flex-row">

    <!-- ==========================================
         LEFT SIDE: BRANDING PANEL
    =========================================== -->

    <section class="brand-panel relative w-full md:w-1/2 flex flex-col justify-between text-white px-7 py-9 md:px-14 md:py-12 lg:px-20 lg:py-14 overflow-hidden">

        <!-- Decorative Elements -->
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full border border-white/5"></div>

        <div class="absolute -top-12 -right-12 w-48 h-48 rounded-full border border-white/5"></div>

        <div class="absolute bottom-20 -left-24 w-64 h-64 rounded-full border border-white/5"></div>


        <div class="relative z-10">

            <!-- LOGO AND BRAND NAME -->
            <div class="brand-header flex items-center gap-4 mb-14">

                <div class="brand-logo w-16 h-16 rounded-2xl p-2.5 flex items-center justify-center shadow-lg">

                    <img
                        src="{{ asset('images/campustrace-logo.png') }}"
                        alt="CampusTrace Logo"
                        class="w-full h-full object-contain"
                    >

                </div>


                <div>

                    <h2 class="text-xl font-extrabold tracking-tight">
                        CampusTrace
                    </h2>

                    <p class="text-[10px] uppercase tracking-[2.5px] font-semibold text-blue-300 mt-1">
                        FindIT Administration
                    </p>

                </div>

            </div>


            <!-- BRANDING CONTENT -->
            <div class="max-w-lg">

                <div class="portal-badge inline-flex items-center gap-2 px-3 py-2 rounded-full bg-blue-500/10 border border-blue-400/20 mb-7">

                    <span class="w-2 h-2 rounded-full bg-blue-400"></span>

                    <span class="text-[10px] uppercase tracking-[2px] font-bold text-blue-300">
                        Account Recovery
                    </span>

                </div>


                <h1 class="text-3xl md:text-5xl font-extrabold leading-tight tracking-tight">

                    Reset Your

                    <span class="text-blue-400">
                        Password.
                    </span>

                    <br>

                    Regain Access.

                </h1>


                <p class="brand-description text-slate-300 mt-6 text-sm md:text-base leading-relaxed max-w-md">

                    Forgot your administrator password? No worries. We'll help you securely regain access to your CampusTrace administrative account.

                </p>


                <!-- SECURITY INFORMATION -->
                <div class="mt-10 space-y-5">

                    <div class="flex items-center gap-4">

                        <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center shrink-0">

                            <i class="fa-solid fa-envelope-circle-check text-blue-300"></i>

                        </div>

                        <div>

                            <p class="text-sm font-bold text-white">
                                Email Verification
                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                Receive a secure password reset link.
                            </p>

                        </div>

                    </div>


                    <div class="flex items-center gap-4">

                        <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/10 flex items-center justify-center shrink-0">

                            <i class="fa-solid fa-shield-halved text-blue-300"></i>

                        </div>

                        <div>

                            <p class="text-sm font-bold text-white">
                                Secure Account Recovery
                            </p>

                            <p class="text-xs text-slate-400 mt-1">
                                Protect your administrator account.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- BRANDING FOOTER -->
        <footer class="brand-footer relative z-10 mt-14 pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between gap-3">

            <p class="text-[10px] text-slate-400 font-medium">
                &copy; {{ date('Y') }} CampusTrace. All rights reserved.
            </p>

            <p class="text-[10px] text-slate-500 font-medium">
                AI-Assisted Lost-and-Found Management System
            </p>

        </footer>

    </section>


    <!-- ==========================================
         RIGHT SIDE: FORGOT PASSWORD FORM
    =========================================== -->

    <section class="form-panel bg-white w-full md:w-1/2 flex items-center justify-center px-6 py-12 sm:px-10 md:px-12 lg:px-20">

        <div class="form-container w-full max-w-md">

            <!-- FORM HEADER -->
            <div class="form-header mb-9">

                <div class="form-icon w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 mb-6">

                    <i class="fa-solid fa-lock-open text-xl"></i>

                </div>


                <p class="text-[10px] uppercase tracking-[2px] font-bold text-blue-600 mb-2">
                    Account Assistance
                </p>


                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Forgot Password?
                </h2>


                <p class="description text-sm text-slate-500 mt-2 leading-relaxed">
                    Enter your registered administrator email address. We'll send you a password reset link.
                </p>

            </div>


            <!-- SUCCESS MESSAGE -->
            @if (session('status'))

                <div role="status" class="alert-message bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-6 flex items-start gap-3">

                    <div class="w-7 h-7 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">

                        <i class="fa-solid fa-check text-emerald-600 text-xs"></i>

                    </div>


                    <div>

                        <p class="text-xs font-bold text-emerald-800">
                            Request Successful
                        </p>

                        <p class="text-xs text-emerald-700 mt-1 leading-relaxed">
                            {{ session('status') }}
                        </p>

                    </div>

                </div>

            @endif


            <!-- ERROR MESSAGE -->
            @if ($errors->any())

                <div role="alert" class="alert-message bg-rose-50 border border-rose-200 rounded-xl p-4 mb-6 flex items-start gap-3">

                    <div class="w-7 h-7 rounded-full bg-rose-100 flex items-center justify-center flex-shrink-0">

                        <i class="fa-solid fa-exclamation text-rose-600 text-xs"></i>

                    </div>


                    <div>

                        <p class="text-xs font-bold text-rose-800">
                            Unable to Process Request
                        </p>

                        <p class="text-xs text-rose-700 mt-1 leading-relaxed">
                            {{ $errors->first() }}
                        </p>

                    </div>

                </div>

            @endif


            <!-- FORGOT PASSWORD FORM -->
            <form
                method="POST"
                action="{{ route('admin.password.email') }}"
                autocomplete="on"
            >

                @csrf


                <!-- EMAIL ADDRESS -->
                <div class="mb-6">

                    <label
                        for="email"
                        class="block text-xs font-bold text-slate-700 mb-2"
                    >
                        Admin Email Address
                    </label>


                    <div class="input-wrapper">

                        <i class="fa-regular fa-envelope input-icon"></i>


                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your admin email"
                            autocomplete="email"
                            required
                            autofocus
                            class="form-input {{ $errors->has('email') ? '!border-rose-400 !ring-2 !ring-rose-100' : '' }}"
                        >

                    </div>


                    @error('email')

                        <p class="text-rose-600 text-[11px] font-semibold mt-2 flex items-center gap-1">

                            <i class="fa-solid fa-circle-exclamation"></i>

                            {{ $message }}

                        </p>

                    @enderror

                </div>


                <!-- SEND RESET LINK BUTTON -->
                <button
                    type="submit"
                    id="resetButton"
                    class="submit-button w-full text-white font-bold py-3.5 rounded-xl text-sm shadow-md focus:outline-none focus:ring-4 focus:ring-blue-200 flex items-center justify-center gap-2"
                >

                    <i class="fa-solid fa-paper-plane"></i>

                    Send Password Reset Link

                </button>

            </form>


            <!-- BACK TO LOGIN -->
            <div class="text-center mt-8 pt-7 border-t border-slate-100">

                <p class="text-xs text-slate-500">

                    Remember your password?

                    <a
                        href="{{ route('admin.login') }}"
                        class="text-blue-600 font-bold hover:text-blue-800 transition ml-1"
                    >
                        <i class="fa-solid fa-arrow-left text-[10px] mr-1"></i>
                        Back to Login
                    </a>

                </p>

            </div>


            <!-- SECURITY NOTICE -->
            <div class="security-notice mt-8 p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">

                <i class="fa-solid fa-shield-halved text-slate-400 mt-0.5"></i>


                <p class="text-[10px] text-slate-500 leading-relaxed">

                    <span class="font-bold text-slate-700">
                        Your Account Security Matters
                    </span>

                    <br>

                    Never share your password reset link with anyone. Only use the official email sent to your registered administrator address.

                </p>

            </div>


            <!-- BOTTOM FOOTER -->
            <div class="login-footer text-center mt-8">

                <p class="text-[10px] text-slate-400">
                    CampusTrace: AI-Assisted Lost-and-Found Management System
                </p>

                <p class="text-[10px] text-slate-300 mt-2">
                    Secure Administration Portal
                </p>

            </div>

        </div>

    </section>

</main>

</body>
</html>
