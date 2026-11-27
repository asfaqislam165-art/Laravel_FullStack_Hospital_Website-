<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Clinic - Contact Us</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @keyframes mcContactRise {
            0% {
                opacity: 0;
                transform: translateY(18px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-contact-card {
            animation: mcContactRise 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-footer-rise {
            animation: mcContactRise 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.16s both;
        }

        .mc-contact-img {
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        }

        .mc-contact-img:hover {
            transform: scale(1.02);
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-contact-card,
            .mc-footer-rise,
            .mc-contact-img {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-teal-50/20 text-gray-800 min-h-screen flex flex-col overflow-x-clip">
    @include('layouts.navigation')

    <!-- Main Content Container -->
    <div class="flex-grow max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-12 w-full space-y-8 sm:space-y-12">

        <!-- Contact Section Card -->
        <div class="mc-contact-card bg-white shadow-2xl rounded-2xl sm:rounded-3xl overflow-hidden border border-gray-100 min-w-0">
            <section class="overflow-hidden sm:grid sm:grid-cols-2 sm:items-center">
                <div class="p-5 sm:p-8 md:p-12 lg:px-16 lg:py-24 space-y-4 sm:space-y-6 min-w-0">
                    <div class="mx-auto max-w-xl text-center sm:text-left">
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-teal-600 md:text-4xl tracking-tight flex flex-wrap items-center justify-center sm:justify-start gap-2.5 sm:gap-3">
                            <span>Contact With Us</span>
                            <span class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-teal-50 flex items-center justify-center text-teal-600 shadow-inner shrink-0">
                                <i class="fa-solid fa-turn-down text-base sm:text-lg animate-bounce"></i>
                            </span>
                        </h2>

                        <p class="text-gray-600 text-xs sm:text-base mt-3 sm:mt-6 leading-relaxed break-words">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Et, egestas tempus tellus etiam sed. Quam a scelerisque amet ullamcorper eu enim et fermentum, augue. Aliquet amet volutpat quisque ut interdum tincidunt duis.
                        </p>
                    </div>
                </div>

                <div class="relative h-56 sm:h-full w-full min-w-0">
                    <img
                        alt="Contact Us"
                        src="Contact-one/1.jpg"
                        class="mc-contact-img h-full w-full object-cover sm:h-[calc(100%-2rem)] sm:self-end sm:rounded-ss-[30px] md:h-[calc(100%-4rem)] md:rounded-ss-[60px] shadow-lg"
                    />
                </div>
            </section>
        </div>

    </div>

    <!-- Footer Section -->
    <div class="mc-footer-rise w-full bg-base-200 border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            
            <footer class="footer sm:footer-horizontal text-base-content py-10 sm:py-12 px-2 sm:px-0 gap-8">
                <aside class="space-y-3 min-w-0">
                    <svg
                        width="46"
                        height="46"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        class="fill-current text-teal-600">
                        <path
                            d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path>
                    </svg>
                    <p class="text-lg sm:text-xl font-bold text-teal-600">
                        MediCare Clinic
                    </p>
                    <p class="text-xs sm:text-sm text-gray-500">Providing reliable tech since 2026</p>
                </aside>

                <nav class="space-y-2 min-w-0">
                    <h6 class="footer-title text-gray-900 font-bold"><i class="fa-brands fa-renren mr-1"></i> Social Media</h6>
                    <a class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-square-facebook text-blue-600"></i> Facebook</a>
                    <a class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-youtube text-red-600"></i> Youtube</a>
                    <a class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-x-twitter"></i> X</a>
                    <a class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-square-instagram text-pink-600"></i> Instagram</a>
                </nav>

                <nav class="space-y-2 min-w-0">
                    <h6 class="footer-title text-gray-900 font-bold"><i class="fa-regular fa-eye mr-1"></i> See</h6>
                    <a class="link link-hover flex items-center gap-1 transition-transform duration-200 hover:translate-x-1">About us <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                    <a class="link link-hover flex items-center gap-1 transition-transform duration-200 hover:translate-x-1">Contact <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                    <a class="link link-hover flex items-center gap-1 transition-transform duration-200 hover:translate-x-1">Jobs <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                    <a class="link link-hover flex items-center gap-1 transition-transform duration-200 hover:translate-x-1">Press kit <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                </nav>

                <nav class="space-y-2 min-w-0">
                    <h6 class="footer-title text-gray-900 font-bold">Legal</h6>
                    <a class="link link-hover transition-transform duration-200 hover:translate-x-1">Terms of use</a>
                    <a class="link link-hover transition-transform duration-200 hover:translate-x-1">Privacy policy</a>
                    <a class="link link-hover transition-transform duration-200 hover:translate-x-1">Cookie policy</a>
                </nav>
            </footer>

        </div>

        <!-- Copyright Sub-Footer -->
        <div class="bg-neutral text-neutral-content py-5 sm:py-6">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <aside class="flex flex-col sm:flex-row items-center gap-2 sm:gap-3 min-w-0">
                    <svg
                        width="28"
                        height="28"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        class="fill-current text-teal-400 shrink-0">
                        <path
                            d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path>
                    </svg>
                    <p class="text-xs sm:text-sm break-words">Copyright © Mahin IT & Software Limited - All right reserved</p>
                </aside>

                <nav class="flex items-center gap-4 shrink-0">
                    <a class="hover:text-teal-400 transition-transform duration-200 hover:-translate-y-0.5">
                        <svg aria-label="Twitter" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="fill-current">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path>
                        </svg>
                    </a>
                    <a class="hover:text-teal-400 transition-transform duration-200 hover:-translate-y-0.5">
                        <svg aria-label="YouTube" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="fill-current">
                            <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path>
                        </svg>
                    </a>
                    <a class="hover:text-teal-400 transition-transform duration-200 hover:-translate-y-0.5">
                        <svg aria-label="Facebook" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="fill-current">
                            <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path>
                        </svg>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</body>
</html>