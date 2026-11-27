<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - MediCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @keyframes mcApptRise {
            0% {
                opacity: 0;
                transform: translateY(14px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-appt-card {
            animation: mcApptRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-appt-alert {
            animation: mcApptRise 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-appt-btn {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s ease, box-shadow 0.22s ease;
        }

        .mc-appt-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -6px rgba(13, 148, 136, 0.42);
        }

        .mc-appt-btn:active {
            transform: translateY(0) scale(0.99);
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-appt-card,
            .mc-appt-alert,
            .mc-appt-btn {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col overflow-x-clip">

    @include('layouts.navigation')

    <main class="flex-grow max-w-3xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-6 sm:py-12">
        <div class="mc-appt-card bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-8 md:p-10 min-w-0">
            
            <!-- Header -->
            <div class="text-center mb-6 sm:mb-8">
                <h1 class="text-xl sm:text-3xl font-extrabold text-teal-700 tracking-tight leading-snug">
                    Schedule Your Appointment
                </h1>
                <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
                    Fill out the form below to book a consultation with our specialists.
                </p>
            </div>

            <!-- Status Alert -->
            @if (session('status'))
                <div class="mc-appt-alert mb-5 sm:mb-6 p-3.5 sm:p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm rounded-xl flex items-start sm:items-center gap-3">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-base sm:text-lg shrink-0 mt-0.5 sm:mt-0"></i>
                    <span class="break-words">{{ session('status') }}</span>
                </div>
            @endif

            <!-- Validation Errors (Optional but recommended) -->
            @if ($errors->any())
                <div class="mc-appt-alert mb-5 sm:mb-6 p-3.5 sm:p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm rounded-xl">
                    <div class="font-semibold mb-1 flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600 shrink-0"></i>
                        <span>Please fix the following errors:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="break-words">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Appointment Form -->
            <form action="{{ route('appointment.store') }}" method="POST" class="space-y-4 sm:space-y-5">
                @csrf

                <!-- Doctor Selection -->
                <div class="min-w-0">
                    <label class="block font-medium text-xs sm:text-sm text-gray-700 mb-1">
                        <i class="fa-solid fa-user-doctor text-teal-600 mr-1.5 w-4"></i> Select Doctor
                    </label>
                    <select name="doctor_id" required 
                            class="w-full min-w-0 border-gray-300 rounded-xl shadow-sm focus:border-teal-500 focus:ring-teal-500 text-xs sm:text-sm py-2.5 transition">
                        <option value="">Choose Doctor</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ (old('doctor_id', request('doctor_id')) == $doctor->id) ? 'selected' : '' }}>
                                {{ $doctor->name }} ({{ $doctor->specialization }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Patient Full Name & Email -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                    <div class="min-w-0">
                        <label class="block font-medium text-xs sm:text-sm text-gray-700 mb-1">
                            <i class="fa-solid fa-file-signature text-teal-600 mr-1.5 w-4"></i> Patient Full Name
                        </label>
                        <input type="text" name="patient_name" value="{{ old('patient_name') }}" required 
                               placeholder="e.g. John Doe"
                               class="w-full min-w-0 border-gray-300 rounded-xl shadow-sm focus:border-teal-500 focus:ring-teal-500 text-xs sm:text-sm py-2.5 transition">
                    </div>
                    <div class="min-w-0">
                        <label class="block font-medium text-xs sm:text-sm text-gray-700 mb-1">
                            <i class="fa-solid fa-envelope text-teal-600 mr-1.5 w-4"></i> Email Address
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required 
                               placeholder="john@example.com"
                               class="w-full min-w-0 border-gray-300 rounded-xl shadow-sm focus:border-teal-500 focus:ring-teal-500 text-xs sm:text-sm py-2.5 transition">
                    </div>
                </div>

                <!-- Phone, Date, Time -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-5">
                    <div class="min-w-0">
                        <label class="block font-medium text-xs sm:text-sm text-gray-700 mb-1">
                            <i class="fa-solid fa-phone text-teal-600 mr-1.5 w-4"></i> Phone Number
                        </label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" required 
                               placeholder="+1 (555) 000-0000"
                               class="w-full min-w-0 border-gray-300 rounded-xl shadow-sm focus:border-teal-500 focus:ring-teal-500 text-xs sm:text-sm py-2.5 transition">
                    </div>
                    <div class="min-w-0">
                        <label class="block font-medium text-xs sm:text-sm text-gray-700 mb-1">
                            <i class="fa-solid fa-calendar text-teal-600 mr-1.5 w-4"></i> Appointment Date
                        </label>
                        <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" required 
                               class="w-full min-w-0 border-gray-300 rounded-xl shadow-sm focus:border-teal-500 focus:ring-teal-500 text-xs sm:text-sm py-2.5 transition">
                    </div>
                    <div class="sm:col-span-2 md:col-span-1 min-w-0">
                        <label class="block font-medium text-xs sm:text-sm text-gray-700 mb-1">
                            <i class="fa-solid fa-clock text-teal-600 mr-1.5 w-4"></i> Preferred Time
                        </label>
                        <input type="time" name="appointment_time" value="{{ old('appointment_time') }}" required 
                               class="w-full min-w-0 border-gray-300 rounded-xl shadow-sm focus:border-teal-500 focus:ring-teal-500 text-xs sm:text-sm py-2.5 transition">
                    </div>
                </div>

                <!-- Additional Message -->
                <div class="min-w-0">
                    <label class="block font-medium text-xs sm:text-sm text-gray-700 mb-1">
                        <i class="fa-regular fa-comment text-teal-600 mr-1.5 w-4"></i> Additional Message / Symptoms <span class="text-gray-400 font-normal">(Optional)</span>
                    </label>
                    <textarea name="message" rows="3" 
                              placeholder="Briefly describe your symptoms or reason for visit..."
                              class="w-full min-w-0 border-gray-300 rounded-xl shadow-sm focus:border-teal-500 focus:ring-teal-500 text-xs sm:text-sm p-3 transition">{{ old('message') }}</textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="mc-appt-btn w-full inline-flex items-center justify-center gap-2 bg-teal-600 hover:bg-teal-700 active:bg-teal-800 text-white font-semibold py-3 px-6 rounded-xl transition-colors duration-150 shadow-sm text-sm sm:text-base cursor-pointer">
                    <i class="fa-solid fa-square-check"></i>
                    <span>Confirm Booking</span>
                </button>
            </form>
        </div>
    </main>

</body>
</html>