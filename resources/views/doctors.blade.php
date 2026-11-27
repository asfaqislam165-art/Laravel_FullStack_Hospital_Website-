<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Doctors - MediCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes mcDocRise {
            0% {
                opacity: 0;
                transform: translateY(16px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-doc-header {
            animation: mcDocRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-doc-card {
            animation: mcDocRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .mc-doc-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 26px -8px rgba(13, 148, 136, 0.18);
            border-color: rgb(153, 246, 228);
        }

        .mc-doc-btn {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s ease, box-shadow 0.22s ease;
        }

        .mc-doc-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px -6px rgba(13, 148, 136, 0.42);
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-doc-header,
            .mc-doc-card,
            .mc-doc-btn {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col overflow-x-clip">

    @include('layouts.navigation')

    <main class="flex-grow max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-12">
        <!-- Section Header -->
        <header class="mc-doc-header text-center mb-7 sm:mb-12">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-blue-600 tracking-tight leading-snug">
                Meet Our Specialist Doctors
            </h1>
            <p class="mt-2 text-xs sm:text-base text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Our team of certified medical experts is here to provide you with the best healthcare services.
            </p>
        </header>

        <!-- Responsive Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
            @forelse($doctors as $doctor)
                <div class="mc-doc-card bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 p-4 sm:p-6 flex flex-col items-center text-center border border-gray-100 min-w-0">
                    
                    <!-- Doctor Image / Fallback Avatar -->
                    <div class="w-24 h-24 sm:w-32 sm:h-32 mb-3 sm:mb-4 shrink-0">
                        @if($doctor->image)
                            <img src="{{ asset('img/' . $doctor->image) }}" 
                                 alt="{{ $doctor->name }}" 
                                 class="w-full h-full object-cover rounded-full border-2 border-teal-500 shadow-sm transition-transform duration-300 hover:scale-105">
                        @else
                            <div class="w-full h-full rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-bold text-xl sm:text-2xl border-2 border-teal-500">
                                {{ strtoupper(substr($doctor->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <h2 class="text-base sm:text-xl font-bold text-gray-900 leading-snug break-words w-full">
                        {{ $doctor->name }}
                    </h2>
                    
                    <span class="inline-block bg-teal-50 text-teal-700 text-xs sm:text-sm font-semibold px-2.5 py-0.5 rounded-full my-2 max-w-full break-words">
                        {{ $doctor->specialization }}
                    </span>
                    
                    <p class="text-xs sm:text-sm text-gray-600 mb-4 line-clamp-3 break-words w-full">
                        {{ $doctor->bio }}
                    </p>

                    <!-- Timing & Fee Box (Newly Added) -->
                    <div class="w-full bg-gray-50 rounded-xl p-3 mb-4 sm:mb-5 space-y-1.5 text-xs text-gray-600 border border-gray-100 text-left min-w-0">
                        @if($doctor->available_days)
                            <div class="flex items-start gap-2 min-w-0">
                                <svg class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="break-words min-w-0"><strong class="text-gray-700">Days:</strong> {{ $doctor->available_days }}</span>
                            </div>
                        @endif
                        @if($doctor->visiting_hours)
                            <div class="flex items-start gap-2 min-w-0">
                                <svg class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="break-words min-w-0"><strong class="text-gray-700">Time:</strong> {{ $doctor->visiting_hours }}</span>
                            </div>
                        @endif
                        @if($doctor->consultation_fee > 0)
                            <div class="flex items-start gap-2 min-w-0">
                                <svg class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="break-words min-w-0"><strong class="text-gray-700">Fee:</strong> ৳{{ number_format($doctor->consultation_fee, 2) }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- CTA Button -->
                    <a href="{{ route('appointment') }}" 
                        class="mc-doc-btn mt-auto w-full inline-flex items-center justify-center bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white text-xs sm:text-sm font-semibold py-2.5 px-4 rounded-lg transition-colors duration-150 shadow-sm">
                        Book Appointment
                    </a>
                </div>
            @empty
                <div class="mc-doc-card col-span-full text-center py-10 sm:py-12 px-4 text-xs sm:text-sm text-gray-500 bg-white rounded-xl border border-gray-100 shadow-sm">
                    No doctors available at the moment. Please check back later.
                </div>
            @endforelse
        </div>
    </main>

</body>
</html>