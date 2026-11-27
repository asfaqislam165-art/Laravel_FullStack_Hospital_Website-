<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Reviews - MediCare Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes mcRevRise {
            0% {
                opacity: 0;
                transform: translateY(15px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-rev-header {
            animation: mcRevRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-rev-card {
            position: relative;
            animation: mcRevRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-rev-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transform: skewX(-20deg);
            transition: left 0.7s ease;
            pointer-events: none;
        }

        .mc-rev-card:hover::after {
            left: 145%;
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-rev-header,
            .mc-rev-card,
            .mc-rev-card::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen overflow-x-clip">

    @include('layouts.navigation')

    <!-- Page Header -->
    <div class="mc-rev-header bg-gradient-to-r from-teal-600 to-teal-800 text-white py-10 sm:py-14 text-center px-3 sm:px-4">
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold mb-2 sm:mb-3 leading-snug">What Our Patients Say</h1>
        <p class="text-teal-100 max-w-2xl mx-auto text-xs sm:text-sm md:text-base leading-relaxed">
            Real feedback and experiences from patients treated at MediCare Clinic.
        </p>
    </div>

    <!-- Responsive Reviews Grid -->
    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-14 flex-grow w-full">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-8">
            @forelse ($reviews as $review)
                <div class="mc-rev-card bg-white rounded-2xl p-4 sm:p-6 shadow-md border border-gray-100 flex flex-col justify-between hover:shadow-lg hover:-translate-y-1 transition-all duration-300 min-w-0">
                    <div class="min-w-0">
                        <!-- Star Rating -->
                        <div class="flex items-center gap-1 text-yellow-400 mb-3 sm:mb-4 text-xs sm:text-sm">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $review->rating)
                                    <i class="fa-solid fa-star"></i>
                                @else
                                    <i class="fa-regular fa-star text-gray-300"></i>
                                @endif
                            @endfor
                        </div>

                        <!-- Quote & Comment -->
                        <p class="text-gray-600 text-xs sm:text-sm leading-relaxed italic mb-5 sm:mb-6 break-words">
                            "{{ $review->comment }}"
                        </p>
                    </div>

                    <!-- Patient Info -->
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100 min-w-0">
                        <img src="{{ $review->image ? asset($review->image) : 'https://ui-avatars.com/api/?name='.urlencode($review->patient_name).'&background=0D9488&color=fff' }}" 
                             alt="{{ $review->patient_name }}" 
                             class="w-11 h-11 sm:w-12 sm:h-12 rounded-full object-cover border border-teal-100 shrink-0 transition-transform duration-300 hover:scale-105">
                        <div class="min-w-0">
                            <h4 class="font-bold text-gray-900 text-xs sm:text-sm break-words">{{ $review->patient_name }}</h4>
                            <span class="text-xs text-teal-600 font-medium break-words block">{{ $review->designation ?? 'Verified Patient' }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="mc-rev-card col-span-full text-center py-10 sm:py-12 px-4 bg-white rounded-xl border border-gray-100">
                    <p class="text-xs sm:text-sm text-gray-500">No patient reviews available at the moment.</p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-6 sm:py-8 px-3 text-center text-xs sm:text-sm mt-auto">
        <p class="break-words">Copyright © 2026 MediCare Clinic - All rights reserved.</p>
    </footer>

</body>
</html>