<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - MediCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes mcSoftRise {
            0% {
                opacity: 0;
                transform: translateY(16px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-anim-1 {
            animation: mcSoftRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-anim-2 {
            animation: mcSoftRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.14s both;
        }

        .mc-anim-3 {
            animation: mcSoftRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.28s both;
        }

        .mc-sub-card {
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
        }

        .mc-sub-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -8px rgba(13, 148, 136, 0.16);
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-anim-1,
            .mc-anim-2,
            .mc-anim-3,
            .mc-sub-card {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-teal-50/20 text-gray-800 min-h-screen flex flex-col overflow-x-clip">
    @include('layouts.navigation')

    <!-- Main Container -->
    <div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8 sm:space-y-12 flex-grow w-full">
        
        <!-- Header Section -->
        <div class="mc-anim-1 bg-white shadow-xl rounded-2xl border border-gray-100 p-5 sm:p-10 relative overflow-hidden min-w-0">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-teal-500 to-emerald-400"></div>
            <h1 class="text-2xl sm:text-4xl font-extrabold mb-3 sm:mb-4 text-gray-900 tracking-tight flex items-center gap-3">
                <span class="w-3 h-7 sm:h-8 bg-teal-600 rounded-full inline-block shrink-0"></span>
                <span>About MediCare Clinic</span>
            </h1>
            <p class="text-gray-600 leading-relaxed text-sm sm:text-lg">
                MediCare Clinic is dedicated to delivering state-of-the-art healthcare services with a patient-first approach. Our team of experienced specialists and modern diagnostic facilities ensure you get accurate care and swift recovery.
            </p>
        </div>

        <!-- 3D Cards Section (Responsive Flex/Grid Wrap) -->
        <div class="mc-anim-2 flex flex-wrap items-center justify-center gap-5 sm:gap-10 py-2 sm:py-4">
            <div class="hover-3d w-full max-w-[15rem] sm:w-60">
                <!-- content -->
                <figure class="w-full sm:w-60 rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                    <img src="About-one/1.avif" alt="Tailwind CSS 3D card" class="w-full h-44 sm:h-48 object-cover transition-transform duration-500 hover:scale-105" />
                </figure>
                <!-- 8 empty divs needed for the 3D effect -->
                <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
            </div>

            <div class="hover-3d w-full max-w-[15rem] sm:w-60">
                <!-- content -->
                <figure class="w-full sm:w-60 rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                    <img src="About-one/2.jpg" alt="Tailwind CSS 3D hover" class="w-full h-44 sm:h-48 object-cover transition-transform duration-500 hover:scale-105" />
                </figure>
                <!-- 8 empty divs needed for the 3D effect -->
                <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
            </div>

            <div class="hover-3d w-full max-w-[15rem] sm:w-60">
                <!-- content -->
                <figure class="w-full sm:w-60 rounded-2xl shadow-xl overflow-hidden border border-gray-200">
                    <img src="About-one/3.avif" alt="Tailwind CSS 3D hover" class="w-full h-44 sm:h-48 object-cover transition-transform duration-500 hover:scale-105" />
                </figure>
                <!-- 8 empty divs needed for the 3D effect -->
                <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
            </div>
        </div>

        <!-- Content Details Card -->
        <div class="mc-anim-3 bg-white shadow-xl rounded-2xl border border-gray-100 p-5 sm:p-12 text-gray-700 space-y-5 sm:space-y-6 min-w-0">
            <h4 class="text-lg sm:text-2xl font-bold text-gray-900 border-b pb-4 border-gray-100">
                Caring for Your Health, Every Step of the Way
            </h4>

            <p class="leading-relaxed text-xs sm:text-base">
                Welcome to our clinic, where your health, comfort, and well-being are our top priorities. We are committed to providing quality healthcare services in a friendly, safe, and welcoming environment.
            </p>

            <p class="leading-relaxed text-xs sm:text-base">
                Our clinic focuses on understanding each patient's needs and providing personalized care with compassion and professionalism. From routine health checkups to consultations with experienced medical professionals, we aim to make your healthcare journey comfortable and convenient.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 pt-2 sm:pt-4">
                <div class="mc-sub-card p-5 sm:p-6 bg-teal-50/50 rounded-xl border border-teal-100 min-w-0">
                    <h3 class="font-bold text-base sm:text-lg text-teal-800 mb-2">Our Mission</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Our mission is to provide reliable, accessible, and quality healthcare services while treating every patient with respect, kindness, and compassion.
                    </p>
                </div>
                <div class="mc-sub-card p-5 sm:p-6 bg-emerald-50/50 rounded-xl border border-emerald-100 min-w-0">
                    <h3 class="font-bold text-base sm:text-lg text-emerald-800 mb-2">Our Vision</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Our vision is to build a healthier community by promoting preventive care, improving health awareness, and delivering patient-centered medical services.
                    </p>
                </div>
            </div>
        </div>

    </div>
</body>
</html>