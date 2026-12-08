
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Successful | FindIT</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-appear {
            animation: appear 0.5s ease-out forwards;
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
                Your account is
                <br>
                protected & ready
            </h1>

            <p class="text-slate-300 mt-6 text-sm md:text-base leading-relaxed max-w-md">
                Your password update has been verified and applied. You can now safely sign back into FindIT and manage your campus lost-and-found reports.
            </p>

        </div>

        <footer class="text-xs uppercase font-semibold tracking-wider text-slate-400 mt-16 pt-6 border-t border-slate-800/80">
            CampusTrace &copy; {{ date('Y') }} — Secure Account Recovery
        </footer>

    </section>


    <!-- RIGHT SIDE: SUCCESS CONFIRMATION -->
    <section class="bg-white w-full md:w-1/2 flex items-center justify-center px-6 py-12 md:px-16 overflow-y-auto">

        <div class="w-full max-w-md text-center animate-appear">

            <!-- SUCCESS CHECKMARK BADGE -->
            <div class="mx-auto mb-6 w-20 h-20 rounded-full bg-emerald-50 border border-emerald-200/80 flex items-center justify-center shadow-sm ring-8 ring-emerald-500/5">

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    class="w-10 h-10 text-emerald-600"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M20 6L9 17l-5-5"></path>
                    <circle cx="12" cy="12" r="10"></circle>
                </svg>

            </div>

            <p class="text-xs uppercase font-bold tracking-[2.5px] text-blue-600 mb-2">
                findIT
            </p>

            <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Password Reset Successful!
            </h2>

            <p class="text-sm text-slate-500 leading-relaxed mt-3 mb-7">
                Your findIT account password has been changed successfully. You can now sign in using your new password.
            </p>


            <!-- SECURITY CALLOUT BOX -->
            <div class="flex items-start gap-3.5 text-left bg-emerald-50/80 border border-emerald-200/80 border-l-4 border-l-emerald-600 rounded-2xl p-4 mb-7 text-xs text-emerald-900 leading-relaxed shadow-sm" role="status">

                <svg
                    viewBox="0 0 24 24"
                    class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"></path>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>

                <div>
                    <strong class="font-bold text-emerald-950 block mb-0.5">
                        Your account is secure!
                    </strong>

                    Your new password is ready to use. Keep it private and never share it with anyone.
                </div>

            </div>


            <!-- CLICKABLE THANK YOU BANNER -->
            <a
                href="{{ route('admin.login') }}"
                class="w-full bg-slate-900 hover:bg-blue-700 text-white font-semibold py-3.5 px-5 rounded-xl text-sm shadow-sm flex items-center justify-center gap-2.5 transition duration-200 focus:outline-none focus:ring-4 focus:ring-blue-200"
                aria-label="Return to Admin Login"
            >

                <svg
                    viewBox="0 0 24 24"
                    class="w-4 h-4 text-blue-400 shrink-0"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M20 7h-9"></path>
                    <path d="M14 3l-4 4 4 4"></path>
                    <path d="M4 7v10a4 4 0 0 0 4 4h8"></path>
                </svg>

                <span>Thanks for using findIT! — Return to Admin Login</span>

            </a>


            <!-- FOOTER SECURITY METADATA -->
            <div class="mt-10 pt-6 border-t border-slate-100 flex flex-col items-center gap-2">

                <p class="text-[11px] font-medium text-slate-400">
                    findIT Account Security
                </p>

                <div class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">

                    <svg
                        viewBox="0 0 24 24"
                        class="w-3.5 h-3.5 text-emerald-600"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                        <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                    </svg>

                    <span>Secure password management</span>

                </div>

            </div>

        </div>

    </section>

</main>

</body>
</html>
