
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>FindIT Portal | Student Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            min-height: 100vh;
            background: #F1F5F9;
        }

        /* MAIN BACKGROUND */

        .page-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* LEFT PANEL */

        .brand-panel {
            width: 50%;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 15% 20%, rgba(0, 76, 180, .35), transparent 35%),
                linear-gradient(145deg, #001431 0%, #001B44 55%, #002D72 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px 8%;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -180px;
            bottom: -100px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 50%;
            right: -110px;
            bottom: -35px;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
            margin: auto 0;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 15px;
            border-radius: 30px;
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.14);
            color: #DBEAFE;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .brand-title {
            font-size: clamp(38px, 4vw, 56px);
            font-weight: 800;
            line-height: 1.13;
            letter-spacing: -2px;
        }

        .brand-description {
            color: #BFDBFE;
            line-height: 1.9;
            font-size: 14px;
            max-width: 410px;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 28px;
        }

        .feature-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: rgba(255,255,255,.10);
            color: #93C5FD;
            font-size: 17px;
        }

        .brand-footer {
            position: relative;
            z-index: 2;
            color: #94A3B8;
            font-size: 11px;
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 22px;
        }

        /* RIGHT PANEL */

        .login-panel {
            width: 50%;
            min-height: 100vh;
            background: #F8FAFC;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 30px;
        }

        .login-card {
            width: 100%;
            max-width: 445px;
            background: white;
            border: 1px solid #E8EDF5;
            border-radius: 25px;
            padding: 38px;
            box-shadow: 0 15px 50px rgba(15, 23, 42, .055);
        }

        .logo-wrapper {
            width: 76px;
            height: 76px;
            padding: 5px;
            border-radius: 19px;
            background: white;
            border: 1px solid #E2E8F0;
            box-shadow: 0 5px 15px rgba(0, 27, 68, .08);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 27px;
        }

        .logo-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .login-heading {
            font-size: 25px;
            font-weight: 800;
            color: #001B44;
            letter-spacing: -.8px;
        }

        .login-subtitle {
            color: #64748B;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 8px;
        }

        /* INPUTS */

        .form-label {
            display: block;
            color: #1E293B;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #64748B;
            font-size: 14px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            height: 51px;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 0 43px;
            font-size: 12px;
            font-family: inherit;
            color: #0F172A;
            background: #F8FAFC;
            outline: none;
            transition: all .2s ease;
        }

        .form-input::placeholder {
            color: #94A3B8;
        }

        .form-input:focus {
            background: white;
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748B;
            cursor: pointer;
            font-size: 14px;
            padding: 5px;
        }

        .password-toggle:hover {
            color: #002DE3;
        }

        /* BUTTON */

        .login-button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 12px;
            background: #002DE3;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: all .2s ease;
            box-shadow: 0 5px 13px rgba(0, 45, 227, .17);
        }

        .login-button:hover {
            background: #0024B8;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(0, 45, 227, .22);
        }

        .login-button:disabled {
            background: #94A3D9;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* ALERTS */

        .alert {
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 19px;
            font-size: 12px;
            line-height: 1.7;
        }

        .alert-success {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
        }

        .alert-error {
            background: #FFF1F2;
            border: 1px solid #FECDD3;
            color: #9F1239;
        }

        .alert-disabled {
            background: #FFF7ED;
            border: 1px solid #FED7AA;
            color: #9A3412;
        }

        /* LINKS */

        .forgot-link {
            color: #002DE3;
            font-weight: 700;
            font-size: 11px;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .signup-link {
            color: #002DE3;
            font-weight: 800;
            text-decoration: none;
        }

        .signup-link:hover {
            text-decoration: underline;
        }

        /* MOBILE */

        @media(max-width: 900px) {
            .brand-panel {
                padding: 35px 6%;
            }

            .login-card {
                padding: 30px;
            }
        }

        @media(max-width: 767px) {
            .page-wrapper {
                flex-direction: column;
            }

            .brand-panel {
                width: 100%;
                min-height: auto;
                padding: 27px 25px 65px;
            }

            .brand-content {
                margin: 40px auto 0;
            }

            .brand-title {
                font-size: 36px;
                letter-spacing: -1.3px;
            }

            .brand-description {
                font-size: 12px;
            }

            .brand-feature {
                display: none;
            }

            .brand-footer {
                display: none;
            }

            .login-panel {
                width: 100%;
                min-height: auto;
                padding: 0 17px 35px;
                background: #F8FAFC;
                margin-top: -30px;
                position: relative;
                border-radius: 25px 25px 0 0;
            }

            .login-card {
                max-width: 480px;
                padding: 29px 23px;
                border-radius: 21px;
                margin-top: 0;
                box-shadow: 0 10px 35px rgba(15, 23, 42, .07);
            }

            .logo-wrapper {
                width: 66px;
                height: 66px;
                margin-bottom: 22px;
            }

            .login-heading {
                font-size: 23px;
            }
        }

        @media(max-width: 380px) {
            .brand-title {
                font-size: 31px;
            }

            .login-card {
                padding: 25px 19px;
            }
        }
    </style>
</head>

<body>

<main class="page-wrapper">

    <!-- LEFT BRAND PANEL -->

    <section class="brand-panel">

        <div class="flex items-center justify-between relative z-10">

            <div class="brand-badge">
                <i class="fas fa-graduation-cap text-amber-300"></i>
                CAMPUS PORTAL
            </div>

            <div class="text-white/70 text-sm font-semibold">
                <i class="fas fa-shield-halved"></i>
                SECURE ACCESS
            </div>

        </div>

        <div class="brand-content">

            <p class="text-blue-300 text-xs font-extrabold uppercase tracking-[3px] mb-5">
                STUDENT PORTAL
            </p>

            <h1 class="brand-title">
                Welcome to<br>
                <span class="text-blue-300">FindIT Portal.</span>
            </h1>

            <p class="brand-description mt-6">
                Your campus lost-and-found community, all in one place.
                Sign in to report missing belongings, discover found items,
                and reconnect lost possessions with their rightful owners.
            </p>

            <div class="brand-feature">

                <div class="feature-icon">
                    <i class="fas fa-magnifying-glass"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-white">
                        Smart AI Matching
                    </p>
                    <p class="text-xs text-blue-200 mt-1">
                        Find possible matches faster.
                    </p>
                </div>

            </div>

            <div class="brand-feature">

                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-white">
                        Real-time Notifications
                    </p>
                    <p class="text-xs text-blue-200 mt-1">
                        Stay updated on your item reports.
                    </p>
                </div>

            </div>

            <div class="brand-feature">

                <div class="feature-icon">
                    <i class="fas fa-shield-halved"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-white">
                        Secure Item Verification
                    </p>
                    <p class="text-xs text-blue-200 mt-1">
                        Help belongings return to their owners.
                    </p>
                </div>

            </div>

        </div>

        <footer class="brand-footer">
            <div class="flex justify-between items-center gap-3 flex-wrap">
                <span>CampusTrace © {{ date('Y') }}</span>
                <span>AI-Assisted Lost-and-Found Management System</span>
            </div>
        </footer>

    </section>

    <!-- RIGHT LOGIN PANEL -->

    <section class="login-panel">

        <div class="login-card">

            <!-- LOGO -->

            <div class="logo-wrapper">
                <img
                    src="{{ asset('images/campustrace-logo.png') }}"
                    alt="CampusTrace Logo"
                >
            </div>

            <!-- HEADING -->

            <div class="mb-7">

                <h2 class="login-heading">
                    Welcome Back!
                </h2>

                <p class="login-subtitle">
                    Enter your student credentials to access your account.
                </p>

            </div>

            <!-- SUCCESS MESSAGES -->

            @if(session('success'))

                <div class="alert alert-success">
                    <i class="fas fa-circle-check mr-2"></i>
                    {{ session('success') }}
                </div>

            @endif

            @if(session('status'))

                <div class="alert alert-success">
                    <i class="fas fa-circle-check mr-2"></i>
                    {{ session('status') }}
                </div>

            @endif

            <!-- ERROR MESSAGES -->

            @if($errors->any())

                <div class="alert alert-error">

                    <div class="font-extrabold mb-1">
                        <i class="fas fa-circle-exclamation mr-2"></i>
                        Unable to Sign In
                    </div>

                    <p>{{ $errors->first() }}</p>

                </div>

            @endif

            <!-- DISABLED ACCOUNT NOTICE -->

            @if(session('account_disabled'))

                <div class="alert alert-disabled">

                    <div class="font-extrabold text-sm">
                        <i class="fas fa-triangle-exclamation mr-2"></i>
                        Account Disabled
                    </div>

                    <p class="mt-2">
                        {{ session('disabled_message', 'Your account has been disabled. Please contact the administrator for assistance.') }}
                    </p>

                    <p class="text-[11px] mt-3">
                        Please contact the administrator to request assistance with your account.
                    </p>

                </div>

            @endif

            <!-- LOGIN FORM -->

            <form
                method="POST"
                action="{{ route('student.login.submit') }}"
                id="loginForm"
                autocomplete="on"
            >

                @csrf

                <!-- EMAIL / STUDENT ID -->

                <div class="mb-5">

                    <label for="studentLogin" class="form-label">
                        Email Address or Student ID
                    </label>

                    <div class="input-wrapper">

                        <i class="fas fa-user input-icon"></i>

                        <input
                            id="studentLogin"
                            type="text"
                            name="login"
                            value="{{ old('login') }}"
                            placeholder="Enter email or Student ID"
                            autocomplete="username"
                            required
                            autofocus
                            class="form-input"
                        >

                    </div>

                </div>

                <!-- PASSWORD -->

                <div class="mb-4">

                    <label for="studentPassword" class="form-label">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <i class="fas fa-lock input-icon"></i>

                        <input
                            id="studentPassword"
                            type="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                            class="form-input"
                        >

                        <button
                            type="button"
                            id="passwordToggle"
                            class="password-toggle"
                            aria-label="Show password"
                        >
                            <i class="fas fa-eye"></i>
                        </button>

                    </div>

                </div>

                <!-- REMEMBER / FORGOT PASSWORD -->

                <div class="flex items-center justify-between gap-3 mb-7">

                    <label for="remember"
                        class="flex items-center gap-2 cursor-pointer">

                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 accent-blue-600 cursor-pointer"
                        >

                        <span class="text-[11px] font-semibold text-slate-600">
                            Remember Me
                        </span>

                    </label>

                    <a
                        href="{{ route('student.password.request') }}"
                        class="forgot-link"
                    >
                        Forgot Password?
                    </a>

                </div>

                <!-- LOGIN BUTTON -->

                <button
                    type="submit"
                    id="loginBtn"
                    class="login-button flex items-center justify-center gap-3"
                >

                    <span id="loginText">
                        Sign In to Dashboard
                    </span>

                    <span id="loginLoader" class="hidden">
                        <i class="fas fa-circle-notch fa-spin"></i>
                    </span>

                    <i id="loginArrow" class="fas fa-arrow-right text-xs"></i>

                </button>

            </form>

            <!-- SIGNUP -->

            <div class="text-center mt-7">

                <p class="text-xs text-slate-500">
                    Don't have a student account?

                    <a
                        href="{{ route('student.signup') }}"
                        class="signup-link"
                    >
                        Create Account
                    </a>
                </p>

            </div>

            <!-- BOTTOM FOOTER -->

            <div class="border-t border-slate-100 mt-7 pt-5 text-center">

                <div class="flex justify-center items-center gap-2 text-[10px] text-slate-400 mb-3">

                    <i class="fas fa-lock text-emerald-500"></i>

                    <span>
                        Your account information is protected.
                    </span>

                </div>

                <p class="text-[10px] text-slate-400 leading-relaxed">
                    CampusTrace: AI-Assisted Lost-and-Found Management System
                </p>

                <p class="text-[10px] text-slate-300 mt-2 md:hidden">
                    © {{ date('Y') }} CampusTrace
                </p>

            </div>

        </div>

    </section>

</main>

<script>

    // ========================================
    // SHOW / HIDE PASSWORD
    // ========================================

    const passwordInput = document.getElementById('studentPassword');
    const passwordToggle = document.getElementById('passwordToggle');

    passwordToggle.addEventListener('click', function () {

        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';

        passwordToggle.innerHTML = isHidden
            ? '<i class="fas fa-eye-slash"></i>'
            : '<i class="fas fa-eye"></i>';

        passwordToggle.setAttribute(
            'aria-label',
            isHidden ? 'Hide password' : 'Show password'
        );

    });

    // ========================================
    // LOGIN LOADING STATE
    // ========================================

    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');

    loginForm.addEventListener('submit', function (event) {

        if (!loginForm.checkValidity()) {
            return;
        }

        loginBtn.disabled = true;

        document.getElementById('loginText').textContent = 'Signing In...';

        document.getElementById('loginLoader').classList.remove('hidden');

        document.getElementById('loginArrow').classList.add('hidden');

    });

</script>

</body>
</html>
