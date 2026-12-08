
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FindIT Admin Sign Up</title>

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
        }

        /* BRANDING PANEL */

        .brand-panel {
            background: linear-gradient(145deg, #0f172a 0%, #172554 55%, #0f172a 100%);
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.13);
            top: -140px;
            right: -120px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            border: 1px solid rgba(96, 165, 250, 0.12);
            bottom: -100px;
            left: -100px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        /* YOUR CAMPUS TRACE LOGO */

        .brand-logo {
            width: 75px;
            height: 75px;
            display: block;
            object-fit: contain;
            object-position: center;
            margin-bottom: 32px;
        }

        .brand-feature {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .feature-icon {
            width: 39px;
            height: 39px;
            min-width: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: rgba(59, 130, 246, 0.15);
            color: #93c5fd;
            border: 1px solid rgba(147, 197, 253, 0.12);
        }

        /* FORM */

        .form-panel {
            background: #ffffff;
        }

        .form-container {
            width: 100%;
            max-width: 470px;
            margin: auto;
        }

        .form-input {
            width: 100%;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 13px 15px;
            font-size: 13px;
            color: #1e293b;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .form-input:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }

        .form-input.is-invalid {
            border-color: #f87171;
            background: #fffafa;
        }

        .form-label {
            display: block;
            color: #475569;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 9px;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            background: transparent;
            border: none;
            padding: 7px;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #2563eb;
        }

        .primary-button {
            width: 100%;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 13px;
            font-weight: 800;
            padding: 15px;
            border-radius: 12px;
            border: none;
            box-shadow: 0 5px 14px rgba(37, 99, 235, 0.2);
            transition: all 0.2s ease;
        }

        .primary-button:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.27);
            transform: translateY(-1px);
        }

        .primary-button:active {
            transform: translateY(0);
        }

        /* TERMS MODAL */

        .terms-modal {
            transition: opacity 0.2s ease;
        }

        .modal-scroll {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
            -webkit-overflow-scrolling: touch;
        }

        .modal-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .modal-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        .modal-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        /* TABLET */

        @media (max-width: 1023px) {
            .brand-panel {
                padding: 45px 35px;
            }

            .form-panel {
                padding: 45px 35px;
            }

            .brand-title {
                font-size: 36px;
            }
        }

        /* MOBILE */

        @media (max-width: 767px) {
            .brand-panel {
                padding: 25px 24px 23px;
                min-height: auto;
            }

            .brand-logo {
                width: 58px;
                height: 58px;
                margin-bottom: 17px;
            }

            .brand-title {
                font-size: 25px;
                line-height: 1.25;
                margin-top: 10px;
            }

            .brand-description {
                font-size: 12px;
                line-height: 1.7;
                margin-top: 10px;
            }

            .brand-features {
                display: none;
            }

            .brand-footer {
                margin-top: 20px;
                padding-top: 13px;
                font-size: 9px;
            }

            .form-panel {
                padding: 32px 22px 35px;
                align-items: flex-start;
            }

            .form-container {
                max-width: 100%;
            }

            .form-heading {
                font-size: 24px;
            }

            .form-description {
                font-size: 12px;
                line-height: 1.6;
            }

            .form-input {
                padding: 12px 13px;
                font-size: 13px;
            }

            .form-label {
                font-size: 10px;
            }

            .signup-footer {
                margin-top: 28px;
            }

            .terms-modal-content {
                max-height: 92vh;
            }

            .modal-header {
                padding: 18px 19px;
            }

            .modal-body {
                padding: 20px;
                font-size: 12px;
            }

            .modal-footer {
                padding: 15px 19px;
            }
        }

        /* SMALL MOBILE */

        @media (max-width: 380px) {
            .brand-panel {
                padding: 21px 18px;
            }

            .form-panel {
                padding: 27px 17px;
            }

            .brand-logo {
                width: 52px;
                height: 52px;
            }

            .brand-title {
                font-size: 23px;
            }

            .form-heading {
                font-size: 22px;
            }

            .name-grid {
                gap: 9px;
            }

            .form-input {
                padding: 11px 10px;
                font-size: 12px;
            }

            .terms-modal-content {
                border-radius: 15px;
            }
        }

        /* LANDSCAPE MOBILE */

        @media (max-height: 600px) and (max-width: 900px) {
            .brand-panel {
                padding-top: 20px;
                padding-bottom: 20px;
            }

            .brand-footer {
                margin-top: 15px;
            }

            .form-panel {
                padding-top: 25px;
                padding-bottom: 25px;
            }
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

<main class="min-h-screen flex flex-col md:flex-row">

    <!-- LEFT SIDE: BRANDING -->

    <section class="brand-panel text-white w-full md:w-1/2 flex flex-col justify-between p-8 lg:p-14 xl:p-16 border-r border-slate-800">

        <div class="brand-content">

            <!-- CAMPUS TRACE LOGO -->
            <img
                src="{{ asset('images/campustrace-logo.png') }}"
                alt="CampusTrace FindIT Logo"
                class="brand-logo"
            >

            <p class="text-[10px] md:text-xs uppercase font-extrabold tracking-[3px] text-blue-400">
                Administrator Portal
            </p>

            <h1 class="brand-title text-3xl lg:text-5xl font-extrabold leading-tight tracking-tight mt-4">
                Join the FindIT
                <br class="hidden md:block">
                campus community
            </h1>

            <p class="brand-description text-slate-300 mt-6 text-sm leading-relaxed max-w-md">
                Create your secure administrator account to manage reported items, claims, verification workflows, and overall campus activity.
            </p>

            <!-- FEATURES -->

            <div class="brand-features mt-12 space-y-6">

                <div class="brand-feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-white">
                            Secure Administration
                        </p>

                        <p class="text-xs text-slate-400 mt-1">
                            Protected access to administrative tools.
                        </p>
                    </div>
                </div>

                <div class="brand-feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-white">
                            Efficient Management
                        </p>

                        <p class="text-xs text-slate-400 mt-1">
                            Manage reports, verifications, and claims.
                        </p>
                    </div>
                </div>

                <div class="brand-feature">
                    <div class="feature-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>
                        <p class="text-sm font-bold text-white">
                            Campus Community
                        </p>

                        <p class="text-xs text-slate-400 mt-1">
                            Help reconnect people with their belongings.
                        </p>
                    </div>
                </div>

            </div>

        </div>

        <footer class="brand-footer text-[10px] uppercase font-bold tracking-wider text-slate-400 mt-16 pt-6 border-t border-slate-700/70">
            CampusTrace &copy; {{ date('Y') }} — Secure Admin Portal
        </footer>

    </section>


    <!-- RIGHT SIDE: SIGNUP FORM -->

    <section class="form-panel w-full md:w-1/2 flex items-center justify-center px-6 py-12 lg:px-14 xl:px-16">

        <div class="form-container">

            <!-- FORM HEADER -->

            <div class="mb-8">

                <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 px-3 py-1.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider mb-5">
                    <i class="fa-solid fa-user-shield"></i>
                    Administrator Registration
                </div>

                <h2 class="form-heading text-3xl font-extrabold text-slate-900 tracking-tight">
                    Create Admin Account
                </h2>

                <p class="form-description text-sm text-slate-500 mt-2 leading-relaxed">
                    Register a new administrative account to access FindIT systems.
                </p>

            </div>


            <!-- ERROR MESSAGE -->

            @if ($errors->any())
                <div class="bg-rose-50 text-rose-800 border border-rose-200 rounded-xl p-4 mb-6 shadow-sm text-xs font-semibold" role="alert">

                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm"></i>
                        <span>Please check the following information:</span>
                    </div>

                    <ul class="list-disc pl-5 space-y-1 font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            <!-- SUCCESS MESSAGE -->

            @if (session('success'))
                <div class="bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-xl p-4 mb-6 flex items-center gap-3 shadow-sm text-xs font-semibold" role="status">

                    <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>

                    <span>{{ session('success') }}</span>

                </div>
            @endif


            <!-- SIGNUP FORM -->

            <form
                id="signupForm"
                method="POST"
                action="{{ route('admin.signup.submit') }}"
                autocomplete="on"
            >
                @csrf


                <!-- FIRST NAME AND MIDDLE INITIAL -->

                <div class="grid grid-cols-3 gap-3 name-grid mb-5">

                    <div class="col-span-2">

                        <label for="first_name" class="form-label">
                            First Name
                        </label>

                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            placeholder="Enter first name"
                            value="{{ old('first_name') }}"
                            autocomplete="given-name"
                            required
                            class="form-input {{ $errors->has('first_name') ? 'is-invalid' : '' }}"
                            aria-invalid="{{ $errors->has('first_name') ? 'true' : 'false' }}"
                        >

                        @error('first_name')
                            <p class="text-rose-600 text-xs font-semibold mt-2">
                                <i class="fa-solid fa-circle-exclamation mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <div>

                        <label for="middle_initial" class="form-label">
                            M.I.
                        </label>

                        <input
                            type="text"
                            id="middle_initial"
                            name="middle_initial"
                            placeholder="M"
                            maxlength="1"
                            value="{{ old('middle_initial') }}"
                            autocomplete="additional-name"
                            required
                            class="form-input text-center {{ $errors->has('middle_initial') ? 'is-invalid' : '' }}"
                            aria-invalid="{{ $errors->has('middle_initial') ? 'true' : 'false' }}"
                        >

                        @error('middle_initial')
                            <p class="text-rose-600 text-xs font-semibold mt-2">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                </div>


                <!-- LAST NAME -->

                <div class="mb-5">

                    <label for="last_name" class="form-label">
                        Last Name
                    </label>

                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        placeholder="Enter last name"
                        value="{{ old('last_name') }}"
                        autocomplete="family-name"
                        required
                        class="form-input {{ $errors->has('last_name') ? 'is-invalid' : '' }}"
                        aria-invalid="{{ $errors->has('last_name') ? 'true' : 'false' }}"
                    >

                    @error('last_name')
                        <p class="text-rose-600 text-xs font-semibold mt-2">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- CONTACT NUMBER -->

                <div class="mb-5">

                    <label for="contact_number" class="form-label">
                        Contact Number
                    </label>

                    <div class="relative">

                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm">
                            <i class="fa-solid fa-phone"></i>
                        </span>

                        <input
                            type="tel"
                            id="contact_number"
                            name="contact_number"
                            placeholder="09XXXXXXXXX"
                            value="{{ old('contact_number') }}"
                            autocomplete="tel"
                            maxlength="20"
                            required
                            class="form-input pl-10 {{ $errors->has('contact_number') ? 'is-invalid' : '' }}"
                            aria-invalid="{{ $errors->has('contact_number') ? 'true' : 'false' }}"
                        >

                    </div>

                    @error('contact_number')
                        <p class="text-rose-600 text-xs font-semibold mt-2">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- EMAIL -->

                <div class="mb-5">

                    <label for="email" class="form-label">
                        Admin Email Address
                    </label>

                    <div class="relative">

                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm">
                            <i class="fa-solid fa-envelope"></i>
                        </span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="admin@findit.edu"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                            class="form-input pl-10 {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        >

                    </div>

                    @error('email')
                        <p class="text-rose-600 text-xs font-semibold mt-2 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror

                </div>


                <!-- PASSWORD -->

                <div class="mb-5">

                    <label for="password" class="form-label">
                        Password
                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Create a password"
                            autocomplete="new-password"
                            required
                            class="form-input pr-12 {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-target="password"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <i class="fa-regular fa-eye"></i>
                        </button>

                    </div>

                    @error('password')
                        <p class="text-rose-600 text-xs font-semibold mt-2">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="text-[10px] text-slate-400 mt-2">
                        <i class="fa-solid fa-lock mr-1"></i>
                        Choose a strong password to protect your administrator account.
                    </p>

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="mb-6">

                    <label for="password_confirmation" class="form-label">
                        Confirm Password
                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Confirm your password"
                            autocomplete="new-password"
                            required
                            class="form-input pr-12"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-password-target="password_confirmation"
                            aria-label="Show password"
                            aria-pressed="false"
                        >
                            <i class="fa-regular fa-eye"></i>
                        </button>

                    </div>

                </div>


                <!-- TERMS AND CONDITIONS -->

                <div class="mb-7">

                    <div class="flex items-start gap-3 text-xs bg-slate-50 border border-slate-200 rounded-xl p-4">

                        <input
                            type="checkbox"
                            id="terms"
                            name="terms"
                            value="1"
                            required
                            class="w-4 h-4 mt-0.5 rounded text-blue-600 focus:ring-blue-500 border-slate-300 cursor-pointer shrink-0"
                        >

                        <div class="text-slate-600 font-medium leading-relaxed">

                            I have read and agree to the

                            <button
                                type="button"
                                id="openTerms"
                                class="text-blue-600 font-extrabold hover:text-blue-800 underline underline-offset-2"
                            >
                                Terms and Conditions
                            </button>

                            of FindIT's administrative portal.

                        </div>

                    </div>

                    <p id="termsError" class="hidden text-rose-600 text-xs font-semibold mt-2 ml-2" role="alert">
                        <i class="fa-solid fa-circle-exclamation mr-1"></i>
                        Please read and accept the Terms and Conditions before creating your account.
                    </p>

                    @error('terms')
                        <p class="text-rose-600 text-xs font-semibold mt-2 ml-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- SUBMIT BUTTON -->

                <button
                    type="submit"
                    id="signupBtn"
                    class="primary-button"
                >
                    <span>Create Admin Account</span>
                    <i class="fa-solid fa-arrow-right ml-2"></i>
                </button>

            </form>


            <!-- LOGIN LINK -->

            <div class="text-center text-xs text-slate-500 mt-8">

                Already have an admin account?

                <a
                    href="{{ route('admin.login') }}"
                    class="text-blue-600 font-extrabold hover:text-blue-800 transition ml-1"
                >
                    Log In
                </a>

            </div>


            <!-- FOOTER -->

            <div class="signup-footer text-center text-[10px] text-slate-400 mt-10 leading-relaxed">

                <p class="font-semibold">
                    CampusTrace: AI-Assisted Lost-and-Found Management System
                </p>

                <p class="mt-1">
                    Secure administrator registration portal.
                </p>

            </div>

        </div>

    </section>

</main>


<!-- TERMS AND CONDITIONS MODAL -->

<div
    id="termsModal"
    class="terms-modal hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm items-center justify-center p-3 sm:p-5"
    role="dialog"
    aria-modal="true"
    aria-labelledby="termsTitle"
>

    <div class="terms-modal-content bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

        <!-- MODAL HEADER -->

        <div class="modal-header bg-gradient-to-r from-slate-900 to-blue-950 px-6 py-5 flex items-center justify-between shrink-0">

            <div>

                <p class="text-blue-400 text-[10px] font-extrabold uppercase tracking-[2px]">
                    FindIT Administrator Portal
                </p>

                <h2 id="termsTitle" class="text-lg sm:text-xl font-extrabold text-white mt-1">
                    Terms and Conditions
                </h2>

            </div>

            <button
                type="button"
                id="closeTerms"
                class="text-slate-300 hover:text-white hover:bg-white/10 rounded-lg w-9 h-9 flex items-center justify-center text-xl transition"
                aria-label="Close terms and conditions"
            >
                &times;
            </button>

        </div>


        <!-- MODAL CONTENT -->

        <div class="modal-body modal-scroll p-6 overflow-y-auto text-sm text-slate-600 leading-relaxed space-y-6">

            <div>

                <p class="text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-2">
                    Effective Date: November 16, 2026
                </p>

                <p>
                    By creating an administrator account for FindIT (CampusTrace),
                    you agree to comply with the following terms and conditions.
                    These terms govern your access to and use of the administrative
                    portal and its management features.
                </p>

            </div>


            <div>

                <h3 class="font-extrabold text-slate-900 mb-2">
                    1. Administrator Responsibilities
                </h3>

                <p>
                    Administrators are responsible for managing lost-and-found
                    reports, reviewing verification requests, processing claims,
                    and monitoring campus activities through the FindIT system.
                    All administrative actions must be performed responsibly
                    and in accordance with authorized campus procedures.
                </p>

            </div>


            <div>

                <h3 class="font-extrabold text-slate-900 mb-2">
                    2. Account Security and Confidentiality
                </h3>

                <p>
                    You must keep your login credentials confidential. You must
                    not share your administrator account, password, or access
                    privileges with unauthorized individuals. You are responsible
                    for activities performed using your account.
                </p>

            </div>


            <div>

                <h3 class="font-extrabold text-slate-900 mb-2">
                    3. Proper Use of Student Information
                </h3>

                <p>
                    Information collected through FindIT, including student
                    names, email addresses, reported item details, photographs,
                    and claim information, must be treated as confidential.
                    You may only access and use this information for legitimate
                    lost-and-found management purposes.
                </p>

            </div>


            <div>

                <h3 class="font-extrabold text-slate-900 mb-2">
                    4. Verification and Claim Management
                </h3>

                <p>
                    Administrators must carefully review verification requests
                    and claim submissions before approving or rejecting them.
                    Decisions must be based on available information and
                    established campus procedures. Do not approve claims without
                    proper verification.
                </p>

            </div>


            <div>

                <h3 class="font-extrabold text-slate-900 mb-2">
                    5. Prohibited Activities
                </h3>

                <p>
                    Administrators must not misuse the system, manipulate
                    records, access unauthorized accounts, disclose private
                    information, or alter lost-and-found records for personal
                    benefit. Unauthorized access and misuse of administrative
                    privileges are prohibited.
                </p>

            </div>


            <div>

                <h3 class="font-extrabold text-slate-900 mb-2">
                    6. Account Suspension or Termination
                </h3>

                <p>
                    Administrative access may be suspended or terminated if
                    an account is found to violate these conditions, compromise
                    system security, or engage in unauthorized activities,
                    subject to applicable campus policies.
                </p>

            </div>


            <div>

                <h3 class="font-extrabold text-slate-900 mb-2">
                    7. System Integrity and Responsible Usage
                </h3>

                <p>
                    You must use FindIT only for its intended purpose. Do not
                    attempt to disrupt system operations, bypass security
                    controls, or introduce malicious content into the platform.
                </p>

            </div>


            <div>

                <h3 class="font-extrabold text-slate-900 mb-2">
                    8. Agreement and Acceptance
                </h3>

                <p>
                    By checking the agreement box and submitting your
                    registration, you confirm that you have read, understood,
                    and agreed to follow these administrative terms and
                    conditions.
                </p>

            </div>


            <!-- IMPORTANT NOTICE -->

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">

                <div class="flex items-center gap-2 mb-2">

                    <i class="fa-solid fa-circle-info text-blue-600"></i>

                    <p class="text-blue-900 font-extrabold text-xs">
                        Important Notice
                    </p>

                </div>

                <p class="text-blue-800 text-xs leading-relaxed">
                    These terms are intended to establish responsible use of
                    the FindIT administrative portal. They should be reviewed
                    and approved by the institution before being adopted as
                    official administrative policy.
                </p>

            </div>

        </div>


        <!-- MODAL FOOTER -->

        <div class="modal-footer border-t border-slate-200 px-6 py-4 flex flex-col sm:flex-row gap-3 sm:justify-between sm:items-center bg-slate-50 shrink-0">

            <p class="text-[11px] text-slate-500 text-center sm:text-left">
                Please review the terms before continuing.
            </p>

            <button
                type="button"
                id="acceptTerms"
                class="bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-xs font-extrabold px-6 py-3 rounded-xl transition w-full sm:w-auto"
            >
                <i class="fa-solid fa-check mr-1"></i>
                I Agree to the Terms
            </button>

        </div>

    </div>

</div>


<!-- JAVASCRIPT -->

<script>

    // ==========================================
    // SHOW / HIDE PASSWORD
    // ==========================================

    document.querySelectorAll('.password-toggle').forEach(function (button) {

        button.addEventListener('click', function () {

            const targetId = this.getAttribute('data-password-target');
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (passwordInput.type === 'password') {

                passwordInput.type = 'text';

                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');

                this.setAttribute('aria-label', 'Hide password');
                this.setAttribute('aria-pressed', 'true');

            } else {

                passwordInput.type = 'password';

                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');

                this.setAttribute('aria-label', 'Show password');
                this.setAttribute('aria-pressed', 'false');

            }

        });

    });


    // ==========================================
    // TERMS AND CONDITIONS MODAL
    // ==========================================

    const termsModal = document.getElementById('termsModal');
    const openTerms = document.getElementById('openTerms');
    const closeTerms = document.getElementById('closeTerms');
    const acceptTerms = document.getElementById('acceptTerms');

    const termsCheckbox = document.getElementById('terms');
    const termsError = document.getElementById('termsError');

    const signupForm = document.getElementById('signupForm');


    // OPEN MODAL

    openTerms.addEventListener('click', function () {

        termsModal.classList.remove('hidden');
        termsModal.classList.add('flex');

        document.body.style.overflow = 'hidden';

        closeTerms.focus();

    });


    // CLOSE MODAL

    function closeTermsModal() {

        termsModal.classList.add('hidden');
        termsModal.classList.remove('flex');

        document.body.style.overflow = '';

        openTerms.focus();

    }

    closeTerms.addEventListener('click', closeTermsModal);


    // ACCEPT TERMS

    acceptTerms.addEventListener('click', function () {

        termsCheckbox.checked = true;

        termsError.classList.add('hidden');

        closeTermsModal();

    });


    // CLOSE WHEN CLICKING OUTSIDE THE MODAL

    termsModal.addEventListener('click', function (event) {

        if (event.target === termsModal) {
            closeTermsModal();
        }

    });


    // CLOSE USING ESCAPE KEY

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            !termsModal.classList.contains('hidden')
        ) {
            closeTermsModal();
        }

    });


    // CHECKBOX CHANGE

    termsCheckbox.addEventListener('change', function () {

        if (this.checked) {
            termsError.classList.add('hidden');
        }

    });


    // PREVENT SIGNUP WITHOUT ACCEPTING TERMS

    signupForm.addEventListener('submit', function (event) {

        if (!termsCheckbox.checked) {

            event.preventDefault();

            termsError.classList.remove('hidden');

            termsCheckbox.focus();

        }

    });

</script>

</body>
</html>
