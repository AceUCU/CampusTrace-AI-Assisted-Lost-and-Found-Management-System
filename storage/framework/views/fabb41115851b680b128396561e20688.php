
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FindIT | Administrator Login</title>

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

        .brand-panel {
            background:
                radial-gradient(circle at 15% 20%, rgba(59, 130, 246, 0.16), transparent 35%),
                radial-gradient(circle at 90% 85%, rgba(37, 99, 235, 0.13), transparent 35%),
                linear-gradient(135deg, #0f172a 0%, #172554 55%, #0f172a 100%);
        }

        .login-panel {
            background: #ffffff;
        }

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
            padding: 14px 45px 14px 45px;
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

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            background: transparent;
            border: none;
            padding: 8px;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #2563eb;
        }

        .login-button {
            min-height: 50px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            transition: all 0.25s ease;
        }

        .login-button:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.20);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .brand-logo {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.045);
            border: 1px solid rgba(255, 255, 255, 0.09);
            backdrop-filter: blur(10px);
        }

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

            .login-panel {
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

            main {
                min-height: 100vh;
                min-height: 100dvh;
            }

            .brand-panel {
                width: 100%;
                min-height: auto;
                padding: 22px 22px 25px;
                border-radius: 0 0 24px 24px;
            }

            .brand-logo {
                width: 48px;
                height: 48px;
                border-radius: 13px;
                padding: 7px;
            }

            .brand-header {
                gap: 12px;
                margin-bottom: 25px;
            }

            .brand-panel h1 {
                font-size: 25px;
                line-height: 1.25;
            }

            .brand-description {
                font-size: 12px;
                line-height: 1.7;
                margin-top: 12px;
                max-width: 100%;
            }

            .brand-panel .portal-badge {
                margin-bottom: 13px;
                padding: 7px 10px;
            }

            .brand-panel .feature-list {
                display: none;
            }

            .brand-footer {
                margin-top: 24px;
                padding-top: 15px;
                gap: 7px;
            }

            .brand-footer p {
                font-size: 9px;
            }

            .login-panel {
                width: 100%;
                padding: 35px 23px 30px;
                align-items: flex-start;
            }

            .login-container {
                max-width: 100%;
            }

            .login-header {
                margin-bottom: 27px;
            }

            .login-header .login-icon {
                width: 44px;
                height: 44px;
                margin-bottom: 17px;
            }

            .login-header h2 {
                font-size: 26px;
            }

            .login-header p.description {
                font-size: 12px;
                line-height: 1.7;
            }

            .form-input {
                min-height: 52px;
                font-size: 14px;
                border-radius: 12px;
            }

            .login-button {
                min-height: 52px;
                font-size: 13px;
                border-radius: 12px;
            }

            .remember-section {
                margin-bottom: 25px;
            }

            .security-notice {
                padding: 13px;
            }

            .login-footer {
                margin-top: 27px;
                padding-bottom: 10px;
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

            .login-panel {
                padding: 30px 18px 25px;
            }

            .login-header h2 {
                font-size: 24px;
            }

            .remember-section {
                font-size: 11px;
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

            .brand-panel .brand-description {
                margin-top: 8px;
            }

            .brand-footer {
                margin-top: 15px;
            }

            .login-panel {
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
                            src="<?php echo e(asset('images/campustrace-logo.png')); ?>"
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
                            Administrator Portal
                        </span>

                    </div>


                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-[1.2] tracking-tight">

                        Manage Your

                        <span class="text-blue-400">
                            Campus
                        </span>

                        <br>

                        Lost & Found

                        <br>

                        System.

                    </h1>


                    <p class="brand-description text-slate-300 text-sm md:text-base leading-7 mt-6 max-w-md">

                        A centralized platform for managing reported items, student verifications, claim schedules, and user access permissions.

                    </p>

                </div>


                <!-- FEATURE CARDS -->
                <div class="feature-list grid grid-cols-1 sm:grid-cols-2 gap-3 mt-12 max-w-lg">

                    <div class="feature-card rounded-xl p-4 flex items-center gap-3">

                        <div class="w-10 h-10 rounded-lg bg-blue-500/15 flex items-center justify-center text-blue-400">

                            <i class="fa-solid fa-box-open"></i>

                        </div>

                        <div>

                            <p class="text-xs font-bold text-white">
                                Item Management
                            </p>

                            <p class="text-[10px] text-slate-400 mt-1">
                                Track lost and found items
                            </p>

                        </div>

                    </div>


                    <div class="feature-card rounded-xl p-4 flex items-center gap-3">

                        <div class="w-10 h-10 rounded-lg bg-blue-500/15 flex items-center justify-center text-blue-400">

                            <i class="fa-solid fa-shield-halved"></i>

                        </div>

                        <div>

                            <p class="text-xs font-bold text-white">
                                Secure Access
                            </p>

                            <p class="text-[10px] text-slate-400 mt-1">
                                Protected administration
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- BRANDING FOOTER -->
            <footer class="brand-footer relative z-10 mt-14 pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between gap-3">

                <p class="text-[10px] text-slate-400 font-medium">
                    &copy; <?php echo e(date('Y')); ?> CampusTrace. All rights reserved.
                </p>

                <p class="text-[10px] text-slate-500 font-medium">
                    AI-Assisted Lost-and-Found Management System
                </p>

            </footer>

        </section>


        <!-- ==========================================
             RIGHT SIDE: LOGIN PANEL
        =========================================== -->

        <section class="login-panel w-full md:w-1/2 flex items-center justify-center px-6 py-12 sm:px-10 md:px-12 lg:px-20">

            <div class="login-container w-full max-w-md">

                <!-- LOGIN HEADER -->
                <div class="login-header mb-9">

                    <div class="login-icon w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 mb-6">

                        <i class="fa-solid fa-user-shield text-xl"></i>

                    </div>


                    <p class="text-[10px] uppercase tracking-[2px] font-bold text-blue-600 mb-2">
                        Welcome Back
                    </p>


                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Admin Sign In
                    </h2>


                    <p class="description text-sm text-slate-500 mt-2 leading-relaxed">
                        Sign in using your administrator credentials to access your dashboard.
                    </p>

                </div>


                <!-- SUCCESS MESSAGE -->
                <?php if(session('success')): ?>

                    <div role="status" class="alert-message bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-6 flex items-start gap-3">

                        <div class="w-7 h-7 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">

                            <i class="fa-solid fa-check text-emerald-600 text-xs"></i>

                        </div>


                        <div>

                            <p class="text-xs font-bold text-emerald-800">
                                Success
                            </p>

                            <p class="text-xs text-emerald-700 mt-1 leading-relaxed">
                                <?php echo e(session('success')); ?>

                            </p>

                        </div>

                    </div>

                <?php endif; ?>


                <!-- GENERAL ERROR MESSAGE -->
                <?php if($errors->any()): ?>

                    <div role="alert" class="alert-message bg-rose-50 border border-rose-200 rounded-xl p-4 mb-6 flex items-start gap-3">

                        <div class="w-7 h-7 rounded-full bg-rose-100 flex items-center justify-center flex-shrink-0">

                            <i class="fa-solid fa-exclamation text-rose-600 text-xs"></i>

                        </div>


                        <div>

                            <p class="text-xs font-bold text-rose-800">
                                Unable to Sign In
                            </p>

                            <p class="text-xs text-rose-700 mt-1 leading-relaxed">
                                <?php echo e($errors->first()); ?>

                            </p>

                        </div>

                    </div>

                <?php endif; ?>


                <!-- LOGIN FORM -->
                <form
                    method="POST"
                    action="<?php echo e(route('admin.login.submit')); ?>"
                    autocomplete="on"
                >

                    <?php echo csrf_field(); ?>


                    <!-- EMAIL ADDRESS -->
                    <div class="mb-6">

                        <label
                            for="loginEmail"
                            class="block text-xs font-bold text-slate-700 mb-2"
                        >
                            Email Address
                        </label>


                        <div class="input-wrapper">

                            <i class="fa-regular fa-envelope input-icon"></i>


                            <input
                                id="loginEmail"
                                type="email"
                                name="email"
                                value="<?php echo e(old('email')); ?>"
                                placeholder="Enter your admin email"
                                autocomplete="username"
                                required
                                autofocus
                                class="form-input <?php echo e($errors->has('email') ? '!border-rose-400 !ring-2 !ring-rose-100' : ''); ?>"
                            >

                        </div>


                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>

                            <p class="text-rose-600 text-[11px] font-semibold mt-2 flex items-center gap-1">

                                <i class="fa-solid fa-circle-exclamation"></i>

                                <?php echo e($message); ?>


                            </p>

                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    </div>


                    <!-- PASSWORD -->
                    <div class="mb-5">

                        <label
                            for="loginPassword"
                            class="block text-xs font-bold text-slate-700 mb-2"
                        >
                            Password
                        </label>


                        <div class="input-wrapper">

                            <i class="fa-solid fa-lock input-icon"></i>


                            <input
                                id="loginPassword"
                                type="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                                class="form-input"
                            >


                            <!-- SHOW / HIDE PASSWORD -->
                            <button
                                type="button"
                                id="passwordToggle"
                                class="password-toggle"
                                aria-label="Show password"
                                aria-pressed="false"
                            >

                                <i class="fa-regular fa-eye" id="passwordIcon"></i>

                            </button>

                        </div>

                    </div>


                    <!-- REMEMBER ME & FORGOT PASSWORD -->
                    <div class="remember-section flex items-center justify-between gap-3 mb-8">

                        <label
                            for="remember"
                            class="flex items-center gap-2 cursor-pointer text-xs text-slate-600 font-medium select-none"
                        >

                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="1"
                                <?php echo e(old('remember') ? 'checked' : ''); ?>

                                class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                            >

                            <span>Remember me</span>

                        </label>


                        <a
                            href="<?php echo e(route('admin.password.request')); ?>"
                            class="text-xs font-bold text-blue-600 hover:text-blue-800 transition whitespace-nowrap"
                        >
                            Forgot Password?
                        </a>

                    </div>


                    <!-- SIGN IN BUTTON -->
                    <button
                        type="submit"
                        id="loginBtn"
                        class="login-button w-full text-white font-bold py-3.5 rounded-xl text-sm shadow-md focus:outline-none focus:ring-4 focus:ring-blue-200 flex items-center justify-center gap-2"
                    >

                        <i class="fa-solid fa-right-to-bracket"></i>

                        Sign In to Dashboard

                    </button>

                </form>


                <!-- SIGN UP LINK -->
                <div class="text-center mt-8">

                    <p class="text-xs text-slate-500">

                        Don't have an admin account?

                        <a
                            href="<?php echo e(route('admin.signup')); ?>"
                            class="text-blue-600 font-bold hover:text-blue-800 transition ml-1"
                        >
                            Create Account
                        </a>

                    </p>

                </div>


                <!-- SECURITY NOTICE -->
                <div class="security-notice mt-8 p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">

                    <i class="fa-solid fa-shield-halved text-slate-400 mt-0.5"></i>


                    <p class="text-[10px] text-slate-500 leading-relaxed">

                        <span class="font-bold text-slate-700">
                            Secure Administrator Access
                        </span>

                        <br>

                        This portal is intended for authorized CampusTrace administrators only. Keep your login credentials confidential.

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


    <!-- ==========================================
         SHOW / HIDE PASSWORD SCRIPT
         Original functionality preserved
    =========================================== -->

    <script>

        const passwordInput = document.getElementById('loginPassword');

        const passwordToggle = document.getElementById('passwordToggle');

        const passwordIcon = document.getElementById('passwordIcon');


        passwordToggle.addEventListener('click', function () {

            if (passwordInput.type === 'password') {

                passwordInput.type = 'text';

                passwordIcon.classList.remove('fa-eye');

                passwordIcon.classList.add('fa-eye-slash');

                passwordToggle.setAttribute('aria-label', 'Hide password');

                passwordToggle.setAttribute('aria-pressed', 'true');

            } else {

                passwordInput.type = 'password';

                passwordIcon.classList.remove('fa-eye-slash');

                passwordIcon.classList.add('fa-eye');

                passwordToggle.setAttribute('aria-label', 'Show password');

                passwordToggle.setAttribute('aria-pressed', 'false');

            }

        });

    </script>

</body>
</html>
<?php /**PATH C:\Users\tacer\Desktop\campustrace-api\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>