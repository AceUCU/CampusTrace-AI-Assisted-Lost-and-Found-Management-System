<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>FindIT Portal | Forgot Password</title>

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

        /* MAIN LAYOUT */

        .page-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* LEFT BRAND PANEL */

        .brand-panel {
            width: 50%;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 15% 20%, rgba(0,76,180,.35), transparent 35%),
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
            max-width: 420px;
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

        .form-panel {
            width: 50%;
            min-height: 100vh;
            background: #F8FAFC;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 30px;
        }

        .form-card {
            width: 100%;
            max-width: 445px;
            background: white;
            border: 1px solid #E8EDF5;
            border-radius: 25px;
            padding: 38px;
            box-shadow: 0 15px 50px rgba(15,23,42,.055);
        }

        .logo-wrapper {
            width: 76px;
            height: 76px;
            padding: 5px;
            border-radius: 19px;
            background: white;
            border: 1px solid #E2E8F0;
            box-shadow: 0 5px 15px rgba(0,27,68,.08);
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

        .form-heading {
            font-size: 25px;
            font-weight: 800;
            color: #001B44;
            letter-spacing: -.8px;
        }

        .form-description {
            color: #64748B;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 8px;
        }

        /* RESET ICON */

        .reset-icon {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            background: #EFF6FF;
            color: #2563EB;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 23px;
        }

        /* INPUT */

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
            height: 52px;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 0 15px 0 43px;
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
            box-shadow: 0 0 0 3px rgba(37,99,235,.10);
        }

        /* BUTTON */

        .submit-button {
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
            box-shadow: 0 5px 13px rgba(0,45,227,.17);
        }

        .submit-button:hover {
            background: #0024B8;
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(0,45,227,.22);
        }

        .submit-button:disabled {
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

        /* LINKS */

        .back-link {
            color: #002DE3;
            font-weight: 800;
            text-decoration: none;
            transition: .2s;
        }

        .back-link:hover {
            color: #0024B8;
            text-decoration: underline;
        }

        /* MOBILE */

        @media(max-width: 900px) {
            .brand-panel {
                padding: 35px 6%;
            }

            .form-card {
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

            .form-panel {
                width: 100%;
                min-height: auto;
                padding: 0 17px 35px;
                background: #F8FAFC;
                margin-top: -30px;
                position: relative;
                border-radius: 25px 25px 0 0;
            }

            .form-card {
                max-width: 480px;
                padding: 29px 23px;
                border-radius: 21px;
                box-shadow: 0 10px 35px rgba(15,23,42,.07);
            }

            .logo-wrapper {
                width: 66px;
                height: 66px;
                margin-bottom: 22px;
            }

            .form-heading {
                font-size: 23px;
            }
        }

        @media(max-width: 380px) {
            .brand-title {
                font-size: 31px;
            }

            .form-card {
                padding: 25px 19px;
            }
        }
    </style>
</head>

<body>

<main class="page-wrapper">

    <!-- LEFT BRAND PANEL -->

    <section class="brand-panel">

        <!-- TOP BRANDING -->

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


        <!-- BRAND CONTENT -->

        <div class="brand-content">

            <p class="text-blue-300 text-xs font-extrabold uppercase tracking-[3px] mb-5">
                ACCOUNT RECOVERY
            </p>

            <h1 class="brand-title">
                Forgot your
                <br>
                <span class="text-blue-300">Password?</span>
            </h1>

            <p class="brand-description mt-6">
                Regain access to your FindIT student account.
                Simply provide your registered student email address
                and we will send you instructions to securely reset your password.
            </p>


            <!-- FEATURES -->

            <div class="brand-feature">

                <div class="feature-icon">
                    <i class="fas fa-envelope"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-white">
                        Email Recovery
                    </p>

                    <p class="text-xs text-blue-200 mt-1">
                        Receive your password reset instructions.
                    </p>
                </div>

            </div>


            <div class="brand-feature">

                <div class="feature-icon">
                    <i class="fas fa-shield-halved"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-white">
                        Secure Account Recovery
                    </p>

                    <p class="text-xs text-blue-200 mt-1">
                        Protect your student account and information.
                    </p>
                </div>

            </div>

        </div>


        <!-- FOOTER -->

        <footer class="brand-footer">

            <div class="flex justify-between items-center gap-3 flex-wrap">

                <span>CampusTrace © {{ date('Y') }}</span>

                <span>AI-Assisted Lost-and-Found Management System</span>

            </div>

        </footer>

    </section>


    <!-- RIGHT FORM PANEL -->

    <section class="form-panel">

        <div class="form-card">

            <!-- LOGO -->

            <div class="logo-wrapper">

                <img
                    src="{{ asset('images/campustrace-logo.png') }}"
                    alt="CampusTrace Logo"
                >

            </div>


            <!-- RESET ICON -->

            <div class="reset-icon">
                <i class="fas fa-key"></i>
            </div>


            <!-- HEADING -->

            <div class="mb-7">

                <h2 class="form-heading">
                    Reset Your Password
                </h2>

                <p class="form-description">
                    Enter the email address associated with your student account.
                    We will send you a password reset link.
                </p>

            </div>


            <!-- STATUS MESSAGE -->

            @if(session('status'))

                <div class="alert alert-success">

                    <div class="flex items-start gap-3">

                        <i class="fas fa-circle-check mt-1"></i>

                        <span>{{ session('status') }}</span>

                    </div>

                </div>

            @endif


            <!-- SUCCESS MESSAGE -->

            @if(session('success'))

                <div class="alert alert-success">

                    <div class="flex items-start gap-3">

                        <i class="fas fa-circle-check mt-1"></i>

                        <span>{{ session('success') }}</span>

                    </div>

                </div>

            @endif


            <!-- ERROR MESSAGE -->

            @if($errors->any())

                <div class="alert alert-error">

                    <div class="flex items-start gap-3">

                        <i class="fas fa-circle-exclamation mt-1"></i>

                        <div class="space-y-1">

                            @foreach($errors->all() as $error)

                                <p>{{ $error }}</p>

                            @endforeach

                        </div>

                    </div>

                </div>

            @endif


            <!-- FORGOT PASSWORD FORM -->

            <form
                method="POST"
                action="{{ route('student.password.email') }}"
                id="forgotPasswordForm"
            >

                @csrf

                <!-- EMAIL -->

                <div class="mb-6">

                    <label for="studentEmail" class="form-label">
                        Student Email Address
                    </label>

                    <div class="input-wrapper">

                        <i class="fas fa-envelope input-icon"></i>

                        <input
                            id="studentEmail"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your registered email"
                            autocomplete="email"
                            required
                            autofocus
                            class="form-input"
                        >

                    </div>

                    <p class="text-[10px] text-slate-400 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Use the email address registered with your student account.
                    </p>

                </div>


                <!-- SUBMIT BUTTON -->

                <button
                    type="submit"
                    id="submitBtn"
                    class="submit-button flex items-center justify-center gap-3"
                >

                    <span id="submitText">
                        Send Password Reset Link
                    </span>

                    <span id="submitLoader" class="hidden">
                        <i class="fas fa-circle-notch fa-spin"></i>
                    </span>

                    <i id="submitArrow" class="fas fa-arrow-right text-xs"></i>

                </button>

            </form>


            <!-- BACK TO LOGIN -->

            <div class="text-center mt-8">

                <p class="text-xs text-slate-500">

                    Remember your password?

                    <a
                        href="{{ route('student.login') }}"
                        class="back-link ml-1"
                    >
                        <i class="fas fa-arrow-left text-[10px] mr-1"></i>
                        Back to Login
                    </a>

                </p>

            </div>


            <!-- FOOTER -->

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
    // FORM LOADING STATE
    // ========================================

    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    const submitBtn = document.getElementById('submitBtn');

    forgotPasswordForm.addEventListener('submit', function () {

        if (!forgotPasswordForm.checkValidity()) {
            return;
        }

        submitBtn.disabled = true;

        document.getElementById('submitText').textContent = 'Sending Reset Link...';

        document.getElementById('submitLoader').classList.remove('hidden');

        document.getElementById('submitArrow').classList.add('hidden');

    });

</script>

</body>
</html>