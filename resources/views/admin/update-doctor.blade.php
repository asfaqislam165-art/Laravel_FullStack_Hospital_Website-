<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight flex items-center gap-2">
                <span class="w-2.5 h-8 bg-teal-600 rounded-full inline-block"></span>
                Update Doctor Profile
            </h2>
            <span class="text-sm text-gray-500">Edit doctor information</span>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 via-gray-100 to-teal-50/30 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-2xl border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-2xl">
                
                <!-- Card Header Accent Bar -->
                <div class="h-2 bg-gradient-to-r from-teal-500 to-emerald-400"></div>

                <div class="p-8 sm:p-10">
                    <form action="{{ route('admin.doctors.update', $doctor->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        
                        <!-- Doctor Name -->
                        <div class="group">
                            <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-2">Doctor Name</label>
                            <input type="text" name="name" value="{{ $doctor->name }}" required placeholder="e.g. Dr. John Doe" 
                                class="w-full px-4 py-3 bg-gray-50/50 border border-gray-300 rounded-xl shadow-sm text-gray-800 placeholder-gray-400 transition-all duration-200 ease-in-out focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none">
                        </div>

                        <!-- Specialization -->
                        <div class="group">
                            <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-2">Specialization</label>
                            <input type="text" name="specialization" value="{{ $doctor->specialization }}" required placeholder="e.g. Cardiologist" 
                                class="w-full px-4 py-3 bg-gray-50/50 border border-gray-300 rounded-xl shadow-sm text-gray-800 placeholder-gray-400 transition-all duration-200 ease-in-out focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none">
                        </div>

                        <!-- Grid for Phone & Email -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="group">
                                <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-2">Phone</label>
                                <input type="text" name="phone" value="{{ $doctor->phone }}" placeholder="+1 (555) 000-0000" 
                                    class="w-full px-4 py-3 bg-gray-50/50 border border-gray-300 rounded-xl shadow-sm text-gray-800 placeholder-gray-400 transition-all duration-200 ease-in-out focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none">
                            </div>
                            <div class="group">
                                <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-2">Email</label>
                                <input type="email" name="email" value="{{ $doctor->email }}" placeholder="doctor@example.com" 
                                    class="w-full px-4 py-3 bg-gray-50/50 border border-gray-300 rounded-xl shadow-sm text-gray-800 placeholder-gray-400 transition-all duration-200 ease-in-out focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none">
                            </div>
                        </div>

                        <!-- Grid for Days & Visiting Hours -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="group">
                                <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-2">Available Days</label>
                                <input type="text" name="available_days" value="{{ $doctor->available_days }}" placeholder="e.g. Sat - Thu" 
                                    class="w-full px-4 py-3 bg-gray-50/50 border border-gray-300 rounded-xl shadow-sm text-gray-800 placeholder-gray-400 transition-all duration-200 ease-in-out focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none">
                            </div>
                            <div class="group">
                                <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-2">Visiting Hours</label>
                                <input type="text" name="visiting_hours" value="{{ $doctor->visiting_hours }}" placeholder="e.g. 10:00 AM - 04:00 PM" 
                                    class="w-full px-4 py-3 bg-gray-50/50 border border-gray-300 rounded-xl shadow-sm text-gray-800 placeholder-gray-400 transition-all duration-200 ease-in-out focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none">
                            </div>
                        </div>

                        <!-- Consultation Fee -->
                        <div class="group">
                            <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-2">Consultation Fee</label>
                            <input type="number" step="0.01" name="consultation_fee" value="{{ $doctor->consultation_fee }}" placeholder="e.g. 500" 
                                class="w-full px-4 py-3 bg-gray-50/50 border border-gray-300 rounded-xl shadow-sm text-gray-800 placeholder-gray-400 transition-all duration-200 ease-in-out focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none">
                        </div>

                        <!-- Bio -->
                        <div class="group">
                            <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600 mb-2">Bio</label>
                            <textarea name="bio" rows="4" placeholder="Write a brief professional summary..." 
                                class="w-full px-4 py-3 bg-gray-50/50 border border-gray-300 rounded-xl shadow-sm text-gray-800 placeholder-gray-400 transition-all duration-200 ease-in-out focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none resize-none">{{ $doctor->bio }}</textarea>
                        </div>

                        <!-- Photo Section -->
                        <div class="group space-y-3">
                            <label class="block font-semibold text-xs uppercase tracking-wider text-gray-600">Current Photo & Update</label>
                            
                            @if($doctor->image)
                                <div class="flex items-center gap-4 p-4 bg-gray-50 border border-gray-200 rounded-xl">
                                    <img src="{{ asset('img/' . $doctor->image) }}" class="w-16 h-16 object-cover rounded-xl shadow-md border border-gray-200">
                                    <div>
                                        <p class="text-xs font-semibold text-gray-700">Existing Profile Photo</p>
                                        <p class="text-xs text-gray-500">Upload a new file below to replace it.</p>
                                    </div>
                                </div>
                            @endif

                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50/50 hover:bg-gray-50 transition-all duration-200 cursor-pointer">
                                <div class="space-y-1 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <input type="file" name="image" class="file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer">
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                            <button type="submit" 
                                class="w-full sm:w-auto bg-gradient-to-r from-teal-600 to-emerald-600 text-white px-8 py-3.5 rounded-xl font-semibold shadow-lg shadow-teal-500/30 hover:from-teal-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200">
                                Update Doctor Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>