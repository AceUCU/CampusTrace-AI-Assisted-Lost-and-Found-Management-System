<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#001B44">

    <title>FindIT Portal | Student Registration</title>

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
            background: #F1F5F9;
        }

        /* MAIN LAYOUT */

        .page-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* BRAND PANEL */

        .brand-panel {
            width: 43%;
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: hidden;
            background:
                radial-gradient(circle at 15% 20%, rgba(0,76,180,.35), transparent 35%),
                linear-gradient(145deg, #001431 0%, #001B44 55%, #002D72 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px 7%;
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
            max-width: 500px;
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
            font-size: clamp(37px, 4vw, 54px);
            font-weight: 800;
            line-height: 1.13;
            letter-spacing: -2px;
        }

        .brand-description {
            color: #BFDBFE;
            line-height: 1.9;
            font-size: 13px;
            max-width: 410px;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 25px;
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
            font-size: 10px;
            border-top: 1px solid rgba(255,255,255,.12);
            padding-top: 22px;
        }

        /* FORM PANEL */

        .form-panel {
            width: 57%;
            min-height: 100vh;
            background: #F8FAFC;
            display: flex;
            justify-content: center;
            padding: 40px 35px;
        }

        .form-container {
            width: 100%;
            max-width: 590px;
            margin: auto;
        }

        .form-card {
            background: white;
            border: 1px solid #E8EDF5;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 15px 50px rgba(15,23,42,.055);
        }

        /* LOGO */

        .logo-wrapper {
            width: 66px;
            height: 66px;
            padding: 5px;
            border-radius: 17px;
            background: white;
            border: 1px solid #E2E8F0;
            box-shadow: 0 5px 15px rgba(0,27,68,.08);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 23px;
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
            margin-top: 7px;
        }

        /* SECTION LABEL */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #001B44;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .section-heading i {
            color: #2563EB;
        }

        .section-divider {
            height: 1px;
            background: #EEF2F7;
            margin: 23px 0;
        }

        /* INPUTS */

        .form-label {
            display: block;
            color: #334155;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .required-star {
            color: #EF4444;
            margin-left: 2px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #64748B;
            font-size: 13px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            height: 48px;
            border: 1px solid #E2E8F0;
            border-radius: 11px;
            padding: 0 13px 0 40px;
            font-size: 11px;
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

        .form-input.is-invalid {
            border-color: #FCA5A5;
            background: #FFF7F7;
        }

        .input-wrapper.no-icon .form-input {
            padding-left: 14px;
        }

        .input-wrapper.password-field .form-input {
            padding-right: 43px;
        }

        /* PASSWORD TOGGLE */

        .password-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            cursor: pointer;
            background: transparent;
            border: none;
            font-size: 13px;
            padding: 5px;
        }

        .password-toggle:hover {
            color: #002DE3;
        }

        /* PASSWORD STRENGTH */

        .password-strength {
            display: flex;
            gap: 5px;
            margin-top: 9px;
        }

        .strength-bar {
            height: 4px;
            flex: 1;
            border-radius: 10px;
            background: #E2E8F0;
            transition: background .2s;
        }

        .strength-text {
            font-size: 10px;
            color: #94A3B8;
            margin-top: 6px;
        }

        /* TERMS */

        .terms-box {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px;
            background: #F8FAFC;
            border: 1px solid #E8EDF5;
            border-radius: 12px;
        }

        .terms-box input {
            width: 16px;
            height: 16px;
            margin-top: 2px;
            flex-shrink: 0;
            accent-color: #002DE3;
            cursor: pointer;
        }

        .terms-box label {
            color: #475569;
            font-size: 10px;
            line-height: 1.8;
            cursor: pointer;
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
            font-size: 12px;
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
            margin-bottom: 20px;
            font-size: 11px;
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

        .login-link {
            color: #002DE3;
            font-weight: 800;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
            color: #0024B8;
        }

        /* MOBILE */

        @media(max-width: 900px) {
            .brand-panel {
                padding: 35px 6%;
            }

            .form-card {
                padding: 28px;
            }
        }

        @media(max-width: 767px) {
            .page-wrapper {
                flex-direction: column;
            }

            .brand-panel {
                position: relative;
                width: 100%;
                height: auto;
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
                padding: 0 15px 35px;
                margin-top: -30px;
                position: relative;
                border-radius: 25px 25px 0 0;
            }

            .form-container {
                max-width: 520px;
            }

            .form-card {
                padding: 27px 21px;
                border-radius: 21px;
            }

            .logo-wrapper {
                width: 59px;
                height: 59px;
            }

            .form-heading {
                font-size: 22px;
            }

            .form-input {
                height: 47px;
            }
        }

        @media(max-width: 380px) {
            .brand-title {
                font-size: 31px;
            }

            .form-card {
                padding: 23px 17px;
            }

            .name-grid {
                grid-template-columns: 1fr 65px;
            }

            .name-grid .first-name {
                grid-column: span 1;
            }

            .name-grid .middle-name {
                grid-column: span 1;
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
                STUDENT REGISTRATION
            </p>

            <h1 class="brand-title">
                Join the
                <br>
                <span class="text-blue-300">FindIT Community.</span>
            </h1>

            <p class="brand-description mt-6">
                Create your student account and become part of a smarter
                campus lost-and-found community. Report missing belongings,
                discover found items, and track your claims securely.
            </p>


            <!-- FEATURE 1 -->

            <div class="brand-feature">

                <div class="feature-icon">
                    <i class="fas fa-search"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-white">
                        Find Lost Belongings
                    </p>

                    <p class="text-xs text-blue-200 mt-1">
                        Search and discover reported items.
                    </p>
                </div>

            </div>


            <!-- FEATURE 2 -->

            <div class="brand-feature">

                <div class="feature-icon">
                    <i class="fas fa-brain"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-white">
                        AI-Powered Matching
                    </p>

                    <p class="text-xs text-blue-200 mt-1">
                        Get help identifying possible matches.
                    </p>
                </div>

            </div>


            <!-- FEATURE 3 -->

            <div class="brand-feature">

                <div class="feature-icon">
                    <i class="fas fa-shield-halved"></i>
                </div>

                <div>
                    <p class="text-sm font-bold text-white">
                        Secure Verification
                    </p>

                    <p class="text-xs text-blue-200 mt-1">
                        Verify ownership and track item claims.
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


    <!-- RIGHT REGISTRATION PANEL -->

    <section class="form-panel">

        <div class="form-container">

            <div class="form-card">

                <!-- LOGO -->

                <div class="logo-wrapper">

                    <img
                        src="{{ asset('images/campustrace-logo.png') }}"
                        alt="CampusTrace Logo"
                    >

                </div>


                <!-- HEADING -->

                <div class="mb-7">

                    <h2 class="form-heading">
                        Create Student Account
                    </h2>

                    <p class="form-description">
                        Fill in your information below to register for the CampusTrace system.
                    </p>

                </div>


                <!-- SUCCESS MESSAGE -->

                @if(session('success'))

                    <div class="alert alert-success">

                        <div class="flex items-start gap-3">

                            <i class="fas fa-circle-check mt-1"></i>

                            <span>{{ session('success') }}</span>

                        </div>

                    </div>

                @endif


                <!-- VALIDATION ERRORS -->

                @if($errors->any())

                    <div class="alert alert-error">

                        <div class="font-extrabold mb-2">
                            <i class="fas fa-circle-exclamation mr-1"></i>
                            Please correct the following:
                        </div>

                        <ul class="list-disc pl-5 space-y-1">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <!-- REGISTRATION FORM -->

                <form
                    method="POST"
                    action="{{ route('student.signup.submit') }}"
                    autocomplete="on"
                    id="signupForm"
                >

                    @csrf


                    <!-- PERSONAL INFORMATION -->

                    <div class="section-heading">

                        <i class="fas fa-user"></i>

                        PERSONAL INFORMATION

                    </div>


                    <!-- FIRST NAME / MIDDLE INITIAL -->

                    <div class="grid grid-cols-3 gap-3 mb-5 name-grid">

                        <div class="col-span-2 first-name">

                            <label for="firstName" class="form-label">
                                First Name <span class="required-star">*</span>
                            </label>

                            <div class="input-wrapper">

                                <i class="fas fa-user input-icon"></i>

                                <input
                                    id="firstName"
                                    type="text"
                                    name="first_name"
                                    value="{{ old('first_name') }}"
                                    placeholder="First name"
                                    autocomplete="given-name"
                                    required
                                    maxlength="100"
                                    class="form-input"
                                >

                            </div>

                        </div>


                        <div class="middle-name">

                            <label for="middleInitial" class="form-label">
                                M.I.
                            </label>

                            <div class="input-wrapper no-icon">

                                <input
                                    id="middleInitial"
                                    type="text"
                                    name="middle_initial"
                                    value="{{ old('middle_initial') }}"
                                    placeholder="M"
                                    maxlength="1"
                                    autocomplete="additional-name"
                                    class="form-input text-center"
                                >

                            </div>

                        </div>

                    </div>


                    <!-- LAST NAME -->

                    <div class="mb-5">

                        <label for="lastName" class="form-label">
                            Last Name <span class="required-star">*</span>
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-user input-icon"></i>

                            <input
                                id="lastName"
                                type="text"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                placeholder="Enter your last name"
                                autocomplete="family-name"
                                required
                                maxlength="100"
                                class="form-input"
                            >

                        </div>

                    </div>


                    <div class="section-divider"></div>


                    <!-- STUDENT INFORMATION -->

                    <div class="section-heading">

                        <i class="fas fa-id-card"></i>

                        STUDENT INFORMATION

                    </div>


                    <!-- STUDENT ID -->

                    <div class="mb-5">

                        <label for="studentId" class="form-label">
                            Student ID Number <span class="required-star">*</span>
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-id-badge input-icon"></i>

                            <input
                                id="studentId"
                                type="text"
                                name="student_id"
                                value="{{ old('student_id') }}"
                                placeholder="Enter your student ID"
                                required
                                maxlength="50"
                                class="form-input"
                            >

                        </div>

                        <p class="text-[10px] text-slate-400 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Enter your official student identification number.
                        </p>

                    </div>


                    <!-- EMAIL -->

                    <div class="mb-5">

                        <label for="studentEmail" class="form-label">
                            School Email Address <span class="required-star">*</span>
                        </label>

                        <div class="input-wrapper">

                            <i class="fas fa-envelope input-icon"></i>

                            <input
                                id="studentEmail"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="student@example.com"
                                autocomplete="email"
                                required
                                maxlength="255"
                                class="form-input"
                            >

                        </div>

                    </div>


                    <div class="section-divider"></div>


                    <!-- ACCOUNT SECURITY -->

                    <div class="section-heading">

                        <i class="fas fa-lock"></i>

                        ACCOUNT SECURITY

                    </div>


                    <!-- PASSWORD -->

                    <div class="mb-5">

                        <label for="studentPassword" class="form-label">
                            Password <span class="required-star">*</span>
                        </label>

                        <div class="input-wrapper password-field">

                            <i class="fas fa-lock input-icon"></i>

                            <input
                                type="password"
                                id="studentPassword"
                                name="password"
                                placeholder="Create a password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                                class="form-input"
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                data-password-target="studentPassword"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="fas fa-eye"></i>
                            </button>

                        </div>


                        <!-- PASSWORD STRENGTH -->

                        <div class="password-strength">

                            <div class="strength-bar" id="strengthBar1"></div>
                            <div class="strength-bar" id="strengthBar2"></div>
                            <div class="strength-bar" id="strengthBar3"></div>
                            <div class="strength-bar" id="strengthBar4"></div>

                        </div>

                        <p class="strength-text" id="strengthText">
                            Use at least 8 characters.
                        </p>

                    </div>


                    <!-- CONFIRM PASSWORD -->

                    <div class="mb-6">

                        <label for="studentPasswordConfirmation" class="form-label">
                            Confirm Password <span class="required-star">*</span>
                        </label>

                        <div class="input-wrapper password-field">

                            <i class="fas fa-lock input-icon"></i>

                            <input
                                type="password"
                                id="studentPasswordConfirmation"
                                name="password_confirmation"
                                placeholder="Re-enter your password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                                class="form-input"
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                data-password-target="studentPasswordConfirmation"
                                aria-label="Show password"
                                aria-pressed="false"
                            >
                                <i class="fas fa-eye"></i>
                            </button>

                        </div>

                        <p id="passwordMatchText" class="text-[10px] mt-2 text-slate-400">
                            Please confirm your password.
                        </p>

                    </div>


                    <!-- TERMS -->

                    <div class="terms-box mb-6">

                        <input
                            type="checkbox"
                            id="terms"
                            name="terms"
                            value="1"
                            required
                        >

                        <label for="terms">

                            I confirm that the information provided is accurate
                            and agree to use the CampusTrace system responsibly.

                            <span class="text-red-500">*</span>

                        </label>

                    </div>


                    <!-- SUBMIT BUTTON -->

                    <button
                        type="submit"
                        id="submitBtn"
                        class="submit-button flex items-center justify-center gap-3"
                    >

                        <span id="submitText">
                            Create Student Account
                        </span>

                        <span id="submitLoader" class="hidden">
                            <i class="fas fa-circle-notch fa-spin"></i>
                        </span>

                        <i id="submitArrow" class="fas fa-arrow-right text-xs"></i>

                    </button>


                </form>


                <!-- LOGIN LINK -->

                <div class="text-center mt-7">

                    <p class="text-xs text-slate-500">

                        Already have an account?

                        <a
                            href="{{ route('student.login') }}"
                            class="login-link ml-1"
                        >
                            Log In
                        </a>

                    </p>

                </div>


                <!-- FOOTER -->

                <div class="border-t border-slate-100 mt-7 pt-5 text-center">

                    <div class="flex justify-center items-center gap-2 text-[10px] text-slate-400 mb-3">

                        <i class="fas fa-shield-halved text-emerald-500"></i>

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

        </div>

    </section>

</main>


<script>

    // ========================================
    // SHOW / HIDE PASSWORD
    // ========================================

    document.querySelectorAll('.password-toggle').forEach(function(button) {

        button.addEventListener('click', function() {

            const targetId = this.getAttribute('data-password-target');

            const passwordInput = document.getElementById(targetId);

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            this.innerHTML = isHidden
                ? '<i class="fas fa-eye-slash"></i>'
                : '<i class="fas fa-eye"></i>';

            this.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );

            this.setAttribute('aria-pressed', isHidden ? 'true' : 'false');

        });

    });


    // ========================================
    // PASSWORD STRENGTH INDICATOR
    // ========================================

    const passwordInput = document.getElementById('studentPassword');

    const strengthText = document.getElementById('strengthText');

    const strengthBars = [
        document.getElementById('strengthBar1'),
        document.getElementById('strengthBar2'),
        document.getElementById('strengthBar3'),
        document.getElementById('strengthBar4')
    ];

    passwordInput.addEventListener('input', function() {

        const password = this.value;

        let strength = 0;

        if (password.length >= 8) strength++;

        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;

        if (/[0-9]/.test(password)) strength++;

        if (/[^A-Za-z0-9]/.test(password)) strength++;

        const strengthColors = [
            '#EF4444',
            '#F97316',
            '#EAB308',
            '#16A34A'
        ];

        strengthBars.forEach(function(bar, index) {

            bar.style.background = index < strength
                ? strengthColors[strength - 1]
                : '#E2E8F0';

        });

        if (password.length === 0) {

            strengthText.textContent = 'Use at least 8 characters.';
            strengthText.style.color = '#94A3B8';

        } else if (password.length < 8) {

            strengthText.textContent = 'Password must contain at least 8 characters.';
            strengthText.style.color = '#EF4444';

        } else if (strength <= 2) {

            strengthText.textContent = 'Weak password. Consider adding numbers or symbols.';
            strengthText.style.color = '#F97316';

        } else if (strength === 3) {

            strengthText.textContent = 'Good password.';
            strengthText.style.color = '#CA8A04';

        } else {

            strengthText.textContent = 'Strong password!';
            strengthText.style.color = '#16A34A';

        }

    });


    // ========================================
    // CONFIRM PASSWORD VALIDATION
    // ========================================

    const confirmationInput = document.getElementById('studentPasswordConfirmation');

    const passwordMatchText = document.getElementById('passwordMatchText');

    function checkPasswordMatch() {

        if (confirmationInput.value.length === 0) {

            passwordMatchText.textContent = 'Please confirm your password.';
            passwordMatchText.style.color = '#94A3B8';

            confirmationInput.setCustomValidity('');

            return;

        }

        if (passwordInput.value === confirmationInput.value) {

            passwordMatchText.innerHTML =
                '<i class="fas fa-circle-check mr-1"></i> Passwords match.';

            passwordMatchText.style.color = '#16A34A';

            confirmationInput.setCustomValidity('');

        } else {

            passwordMatchText.innerHTML =
                '<i class="fas fa-circle-xmark mr-1"></i> Passwords do not match.';

            passwordMatchText.style.color = '#EF4444';

            confirmationInput.setCustomValidity('Passwords do not match.');

        }

    }

    passwordInput.addEventListener('input', checkPasswordMatch);

    confirmationInput.addEventListener('input', checkPasswordMatch);


    // ========================================
    // REGISTRATION LOADING STATE
    // ========================================

    const signupForm = document.getElementById('signupForm');

    const submitBtn = document.getElementById('submitBtn');

    signupForm.addEventListener('submit', function(event) {

        checkPasswordMatch();

        if (!signupForm.checkValidity()) {

            return;

        }

        submitBtn.disabled = true;

        document.getElementById('submitText').textContent = 'Creating Account...';

        document.getElementById('submitLoader').classList.remove('hidden');

        document.getElementById('submitArrow').classList.add('hidden');

    });

</script>

</body>
</html>