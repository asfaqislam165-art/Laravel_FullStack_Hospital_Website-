<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facilities - MediCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes mcFacRise {
            0% {
                opacity: 0;
                transform: translateY(18px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-fac-header {
            animation: mcFacRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-fac-card {
            position: relative;
            animation: mcFacRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-fac-card::after {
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
            z-index: 20;
        }

        .mc-fac-card:hover::after {
            left: 145%;
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-fac-header,
            .mc-fac-card,
            .mc-fac-card::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-teal-50/20 text-gray-800 min-h-screen flex flex-col overflow-x-clip">
    @include('layouts.navigation')

    <!-- Main Container -->
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-12 flex-grow w-full">
        
        <!-- Page Title Section -->
        <div class="mc-fac-header text-center mb-8 sm:mb-12">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-teal-50 text-teal-700 text-xs font-semibold tracking-wide uppercase mb-3 shadow-sm">
                World-Class Infrastructure
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-gray-900 tracking-tight leading-snug">Our Clinic Facilities & Services</h1>
            <p class="text-gray-500 text-xs sm:text-base mt-2 max-w-2xl mx-auto leading-relaxed">Explore our modern medical facilities and advanced healthcare equipment designed to ensure accurate treatment and patient comfort.</p>
        </div>

        <!-- Facilities Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-8">
            @foreach($facilities as $facility)
                <div class="mc-fac-card bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden transform hover:-translate-y-1.5 transition-all duration-300 flex flex-col group min-w-0">
                    
                    @if($facility->image)
                        <div class="relative overflow-hidden h-48 sm:h-56">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                            <img src="{{ asset('img/' . $facility->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                    @else
                        <div class="w-full h-48 sm:h-56 bg-gray-100 flex items-center justify-center text-gray-400 border-b border-gray-100 px-4 text-center">
                            <span class="text-xs sm:text-sm font-medium">No Image Available</span>
                        </div>
                    @endif

                    <div class="p-5 sm:p-8 flex flex-col flex-grow justify-between space-y-4 min-w-0">
                        <div class="min-w-0">
                            <h3 class="text-lg sm:text-xl font-bold text-gray-900 group-hover:text-teal-600 transition-colors duration-200 mb-2 break-words">
                                {{ $facility->name }}
                            </h3>
                            <p class="text-gray-600 text-xs sm:text-sm leading-relaxed break-words">
                                {{ $facility->description }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center text-teal-600 text-xs sm:text-sm font-semibold">
                            <span>Available 24/7</span>
                            <span class="ml-auto w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</body>
</html>