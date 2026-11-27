<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight flex items-center gap-2">
                <span class="w-2.5 h-8 bg-teal-600 rounded-full inline-block"></span>
                Manage Doctors
            </h2>
            <a href="{{ route('admin.doctors.create') }}" 
                class="inline-flex items-center gap-2 bg-gradient-to-r from-teal-600 to-emerald-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-lg shadow-teal-500/30 hover:from-teal-700 hover:to-emerald-700 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200">
                <i class="fa-solid fa-plus"></i> Add New Doctor
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 via-gray-100 to-teal-50/30 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-2xl border border-gray-100 overflow-hidden transition-all duration-300">
                
                <!-- Card Header Accent Bar -->
                <div class="h-2 bg-gradient-to-r from-teal-500 to-emerald-400"></div>

                <div class="p-6 sm:p-8">
                    @if (session('status'))
                        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center gap-3 shadow-sm">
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
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Image</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Name</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Specialization</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600">Contact</th>
                                    <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-gray-600 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($doctors as $doctor)
                                    <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                                        <td class="px-6 py-4">
                                            @if($doctor->image)
                                                <img src="{{ asset('img/' . $doctor->image) }}" class="w-12 h-12 object-cover rounded-full shadow-md border-2 border-teal-500/20">
                                            @else
                                                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 border border-gray-200">
                                                    <i class="fa-solid fa-user-doctor text-lg"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $doctor->name }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-teal-50 text-teal-700 border border-teal-200">
                                                {{ $doctor->specialization }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">
                                            <span class="font-medium text-gray-900">{{ $doctor->phone }}</span>
                                            <br>
                                            <span class="text-xs text-gray-500">{{ $doctor->email }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-3">
                                            <a href="{{ route('admin.doctors.edit', $doctor->id) }}" 
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-all duration-150">
                                                <i class="fa-regular fa-pen-to-square"></i> Edit
                                            </a>
                                            <a href="{{ route('admin.doctors.destroy', $doctor->id) }}" onclick="return confirm('Delete this doctor?');" 
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition-all duration-150">
                                                Delete <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>