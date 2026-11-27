<x-app-layout>
    <style>
        @keyframes mcApptListRise {
            0% {
                opacity: 0;
                transform: translateY(15px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-appt-panel {
            animation: mcApptListRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-appt-row {
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .mc-appt-row:hover {
            background-color: rgba(240, 253, 250, 0.85);
        }

        .mc-appt-badge {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .mc-appt-badge:hover {
            transform: scale(1.04);
        }

        .mc-appt-btn {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s ease, box-shadow 0.22s ease;
        }

        .mc-appt-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px -6px rgba(15, 118, 110, 0.45);
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-appt-panel,
            .mc-appt-row,
            .mc-appt-badge,
            .mc-appt-btn {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>

    <x-slot name="header">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('My Appointments') }}
        </h2>
    </x-slot>
    
    <div class="py-8 sm:py-12 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="mc-appt-panel bg-white shadow-sm rounded-xl sm:rounded-lg p-4 sm:p-6 border border-gray-100 min-w-0">
                <h3 class="text-base sm:text-lg font-bold mb-4 text-gray-900">Your Booked Appointments</h3>
                @if($userAppointments->isEmpty())
                    <p class="text-gray-600 text-xs sm:text-sm md:text-base leading-relaxed">You have not booked any appointments yet. <a href="{{ route('appointment') }}" class="text-teal-600 underline font-semibold hover:text-teal-700 transition-colors">Book now</a>.</p><br>
                    <a class="mc-appt-btn inline-flex items-center gap-2 bg-teal-700 hover:bg-teal-800 text-white h-auto t-auto px-4 py-2.5 sm:p-3 rounded-2xl text-xs sm:text-sm font-medium shadow-sm" href="{{ route("home") }}"><i class="fa-solid fa-house-chimney"></i> Or Go to Home</a>
                @else
                    <div class="overflow-x-auto rounded-lg border border-gray-100">
                        <table class="min-w-full divide-y divide-gray-200 whitespace-nowrap">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Doctor</th>
                                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-xs sm:text-sm">
                                @foreach($userAppointments as $item)
                                    <tr class="mc-appt-row">
                                        <td class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-gray-900">{{ $item->doctor->name ?? 'N/A' }}</td>
                                        <td class="px-3 sm:px-6 py-3 sm:py-4 text-gray-700">{{ $item->appointment_date }}</td>
                                        <td class="px-3 sm:px-6 py-3 sm:py-4 text-gray-700">{{ $item->appointment_time }}</td>
                                        <td class="px-3 sm:px-6 py-3 sm:py-4">
                                            <span class="mc-appt-badge inline-block px-2 py-1 text-xs font-semibold rounded 
                                                @if($item->status == 'Approved')  
                                                @elseif($item->status == 'Cancelled') 
                                                @else bg-yellow-100 text-yellow-800 @endif">
                                                {{ $item->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>