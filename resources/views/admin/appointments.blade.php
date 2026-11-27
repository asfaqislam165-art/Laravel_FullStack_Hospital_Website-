<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight flex items-center gap-2">
                <span class="w-2.5 h-8 bg-teal-600 rounded-full inline-block"></span>
                Manage Appointments
            </h2>
            <span class="text-sm text-gray-500">View and update appointment requests</span>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 via-gray-100 to-teal-50/30 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-2xl border border-gray-100 overflow-hidden transition-all duration-300">
                
                <!-- Card Header Accent Bar -->
                <div class="h-2 bg-gradient-to-r from-teal-500 to-emerald-400"></div>

                <div class="p-6 sm:p-8">
                    @if (session('status'))
                        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center gap-3 shadow-sm animate-fade-in">
                            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-sm font-medium">{{ session('status') }}</span>
                        </div>
                    @endif

                    <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200 text-left">
                            <thead class="bg-gray-50/75">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Patient</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Doctor</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Date & Time</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Contact</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Status</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($appointments as $app)
                                    <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $app->patient_name }}</td>
                                        <td class="px-6 py-4 text-teal-600 font-medium">{{ $app->doctor->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <span class="font-medium text-gray-900">{{ $app->appointment_date }}</span>
                                            <br>
                                            <span class="text-xs text-gray-500">{{ $app->appointment_time }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <span class="font-medium text-gray-900">{{ $app->phone }}</span>
                                            <br>
                                            <span class="text-xs text-gray-500">{{ $app->email }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full shadow-sm
                                                @if($app->status == 'Approved') bg-emerald-100 text-emerald-800 border border-emerald-200
                                                @elseif($app->status == 'Cancelled') 
                                                @else  @endif">
                                                <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                                    @if($app->status == 'Approved')
                                                    @elseif($app->status == 'Cancelled')
                                                    @els @endif"></span>
                                                {{ $app->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right space-y-2 sm:space-y-0 sm:space-x-3 flex flex-col sm:flex-row sm:items-center sm:justify-end">
                                            <form action="{{ route('admin.appointments.status', $app->id) }}" method="POST" class="inline">
                                                @csrf
                                                <select name="status" onchange="this.form.submit()" class="text-xs font-medium py-1.5 px-3 bg-gray-50 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none cursor-pointer hover:bg-gray-100 transition-all">
                                                    <option value="Pending" {{ $app->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="Approved" {{ $app->status == 'Approved' ? 'selected' : '' }}>Approve</option>
                                                    <option value="Cancelled" {{ $app->status == 'Cancelled' ? 'selected' : '' }}>Cancel</option>
                                                </select>
                                            </form>
                                            <a href="{{ route('admin.appointments.destroy', $app->id) }}" onclick="return confirm('Delete this appointment record?');" class="inline-flex items-center justify-center p-2 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition-all text-xs font-bold" title="Delete Appointment">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                <span class="ml-1 sm:hidden">Delete</span>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-12 text-gray-500">
                                            <div class="flex flex-col items-center justify-center space-y-3">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p class="text-sm font-medium text-gray-600">No appointments found in the system.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>