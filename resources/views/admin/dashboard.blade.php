<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - MediCare Clinic</title>

    <!-- Tailwind CSS & Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

@php
    // সরাসরি ডাটাবেজ থেকে রিয়েল রিয়েল ডাটা কুয়েরি করা হচ্ছে
    $doctorCount      = \App\Models\Doctor::count();
    $facilityCount    = \App\Models\Facility::count(); // অথবা আপনার প্রজেক্ট অনুযায়ী মডেল নাম দিন
    $appointmentCount = \App\Models\Appointment::count();
    $userCount        = \App\Models\User::count();
    $reviewCount      = \App\Models\Review::count();
    
    // পেন্ডিং অ্যাপয়েন্টমেন্ট কাউন্ট (নোটিফিকেশনের জন্য)
    $pendingAppointmentCount = \App\Models\Appointment::where('status', 'pending')->count();

    // সাম্প্রতিক অ্যাপয়েন্টমেন্ট লিস্ট (সর্বশেষ ৫টি)
    $recentAppointments = \App\Models\Appointment::with(['user', 'doctor'])->latest()->take(5)->get();

    // চার্টের জন্য রিয়েল মান্থ ও কাউন্ট ডেটা (যদি কন্ট্রোলার থেকে পাস না করা হয়ে থাকে তবে এখানে হ্যান্ডেল করা হয়েছে)
    // সুনির্দিষ্টভাবে কন্ট্রোলার থেকে পাস করলে নিচের ডিফল্ট অ্যারে ওভাররাইড হয়ে যাবে
    $chartMonths            = $chartMonths ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $chartAppointmentCounts = $chartAppointmentCounts ?? [
        \App\Models\Appointment::whereMonth('created_at', 1)->count(),
        \App\Models\Appointment::whereMonth('created_at', 2)->count(),
        \App\Models\Appointment::whereMonth('created_at', 3)->count(),
        \App\Models\Appointment::whereMonth('created_at', 4)->count(),
        \App\Models\Appointment::whereMonth('created_at', 5)->count(),
        \App\Models\Appointment::whereMonth('created_at', 6)->count(),
        \App\Models\Appointment::whereMonth('created_at', 7)->count(),
        \App\Models\Appointment::whereMonth('created_at', 8)->count(),
        \App\Models\Appointment::whereMonth('created_at', 9)->count(),
        \App\Models\Appointment::whereMonth('created_at', 10)->count(),
        \App\Models\Appointment::whereMonth('created_at', 11)->count(),
        \App\Models\Appointment::whereMonth('created_at', 12)->count(),
    ];

    $statusBreakdown = $statusBreakdown ?? [
        'approved'  => \App\Models\Appointment::where('status', 'Approved')->count(),
        'pending'   => \App\Models\Appointment::where('status', 'Pending')->count(),
        'cancelled' => \App\Models\Appointment::where('status', 'Cancelled')->count(),
    ];
@endphp

<div class="flex h-screen overflow-hidden">
    <!-- Mobile Sidebar Toggle -->
    <input type="checkbox" id="sidebar-toggle" class="peer sr-only" />
    <label for="sidebar-toggle" aria-hidden="true" class="fixed inset-0 z-35 hidden bg-gray-900/50 backdrop-blur-xs peer-checked:block lg:hidden"></label>

    <!-- Sidebar -->
    <aside id="dashboard-sidebar" class="fixed inset-y-0 start-0 z-40 flex w-64 -translate-x-full flex-col justify-between overflow-y-auto border-e border-gray-200 bg-white transition-transform duration-300 peer-checked:translate-x-0 lg:static lg:shrink-0 lg:translate-x-0">
        <div class="p-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-600 text-white font-bold shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </span>
                <span class="text-xl font-bold tracking-tight text-gray-900">Admin<span class="text-teal-600">Panel</span></span>
            </a>

            <!-- Full Navigation Menu with All Routes Connected -->
            <nav aria-label="Dashboard" class="mt-8">
                <ul class="space-y-1.5">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-teal-50 text-teal-700 font-semibold' : 'px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900' }} px-4 py-2.5 text-sm">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-teal-600' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Overview
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.doctors.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Doctors
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Facilities & Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.appointments.index') }}" class="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900">
                            <span class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Appointments
                            </span>
                            @if ($pendingAppointmentCount > 0)
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">
                                    {{ $pendingAppointmentCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.patients.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            Patients
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                            Reviews
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="sticky inset-x-0 bottom-0 border-t border-gray-200 bg-white p-4">
            <div class="flex items-center justify-between gap-2">
                <div class="truncate text-xs">
                    <strong class="block truncate font-semibold text-gray-900">{{ Auth::user()->name ?? 'Admin' }}</strong>
                    <span class="block truncate text-gray-500">{{ Auth::user()->email ?? '' }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" class="rounded-lg p-2 text-gray-400 hover:bg-red-50 hover:text-red-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex flex-1 flex-col overflow-y-auto bg-gradient-to-br from-gray-50 via-gray-100 to-teal-50/30">
        <header class="sticky top-0 z-20 flex items-center justify-between border-b border-gray-200 bg-white/90 backdrop-blur-md px-6 py-4">
            <div class="flex items-center gap-4">
                <label for="sidebar-toggle" id="sidebar-toggle-label" aria-expanded="false" class="cursor-pointer rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:hidden">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </label>
                <h1 class="text-xl font-bold text-gray-900 tracking-tight">Admin Dashboard Panel</h1>
            </div>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto space-y-6 p-6">

            <!-- Appointment Notification Banner -->
            @if ($pendingAppointmentCount > 0)
                <div role="status" class="flex items-center justify-between gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-800 shadow-xs">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </span>
                        <span>
                            You have <strong>{{ $pendingAppointmentCount }}</strong> pending appointment request{{ $pendingAppointmentCount === 1 ? '' : 's' }} waiting for your approval.
                        </span>
                    </div>
                    <a
                        href="{{ route('admin.appointments.index') }}"
                        class="shrink-0 rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-amber-700 shadow-xs"
                    >
                        View Appointments →
                    </a>
                </div>
            @endif

            <!-- 5 Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-200 border-l-4 border-l-teal-500">
                    <p class="text-xs uppercase font-semibold text-gray-500">Total Doctors</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1.5">{{ number_format($doctorCount) }}</p>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-200 border-l-4 border-l-blue-500">
                    <p class="text-xs uppercase font-semibold text-gray-500">Facilities</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1.5">{{ number_format($facilityCount) }}</p>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-200 border-l-4 border-l-indigo-500">
                    <p class="text-xs uppercase font-semibold text-gray-500">Appointments</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1.5">{{ number_format($appointmentCount) }}</p>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-200 border-l-4 border-l-purple-500">
                    <p class="text-xs uppercase font-semibold text-gray-500">Patients</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1.5">{{ number_format($userCount) }}</p>
                </div>
                <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-200 border-l-4 border-l-yellow-500">
                    <p class="text-xs uppercase font-semibold text-gray-500">Reviews</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-1.5">{{ number_format($reviewCount) }}</p>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-xs lg:col-span-2">
                    <h2 class="text-base font-bold text-gray-900">Appointments Overview</h2>
                    <div class="mt-4 h-64">
                        <canvas id="appointment-trend-chart"></canvas>
                    </div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-xs">
                    <h2 class="text-base font-bold text-gray-900">Appointments by Status</h2>
                    <div class="mt-4 h-64">
                        <canvas id="appointment-status-chart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Appointments Table -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-xs">
                <h2 class="text-base font-bold text-gray-900 mb-4">Recent Appointments</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left">
                            <tr>
                                <th class="px-4 py-3 font-semibold text-gray-700">Patient Name</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Doctor</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Date & Time</th>
                                <th class="px-4 py-3 font-semibold text-gray-700">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($recentAppointments as $appointment)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $appointment->user->name ?? $appointment->patient_name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $appointment->appointment_date }} ({{ $appointment->appointment_time }})</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-medium capitalize 
                                            {{ strtolower($appointment->status) == 'approved' ? 'bg-emerald-100 text-emerald-700' : (strtolower($appointment->status) == 'cancelled' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                            {{ $appointment->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-gray-500">No appointments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Chart.js Setup with Safe JSON Encoding -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const chartMonths = {!! json_encode($chartMonths) !!};
        const chartAppointmentCounts = {!! json_encode($chartAppointmentCounts) !!};
        const statusBreakdown = {!! json_encode($statusBreakdown) !!};

        // Line Chart
        const trendCanvas = document.getElementById('appointment-trend-chart');
        if (trendCanvas) {
            new Chart(trendCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: chartMonths,
                    datasets: [{
                        label: 'Appointments',
                        data: chartAppointmentCounts,
                        borderColor: '#0d9488',
                        tension: 0.35,
                        fill: true,
                        backgroundColor: 'rgba(13, 148, 136, 0.1)'
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        // Donut Chart
        const statusCanvas = document.getElementById('appointment-status-chart');
        if (statusCanvas) {
            new Chart(statusCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Approved', 'Pending', 'Cancelled'],
                    datasets: [{
                        data: [
                            statusBreakdown.approved || 0,
                            statusBreakdown.pending || 0,
                            statusBreakdown.cancelled || 0
                        ],
                        backgroundColor: ['#10b981', '#f59e0b', '#f43f5e']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, cutout: '70%' }
            });
        }
    });
</script>

</body>
</html>