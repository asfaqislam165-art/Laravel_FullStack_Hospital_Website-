<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Patient Review') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Patient Name *</label>
                        <input type="text" name="patient_name" required placeholder="e.g., Rahim Uddin" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Patient Type / Title (Optional)</label>
                        <input type="text" name="designation" placeholder="e.g., Eye Surgery Patient" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Rating (1 to 5 Stars) *</label>
                        <select name="rating" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                            <option value="5" selected>5 Stars - Excellent</option>
                            <option value="4">4 Stars - Very Good</option>
                            <option value="3">3 Stars - Average</option>
                            <option value="2">2 Stars - Poor</option>
                            <option value="1">1 Star - Terrible</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Review Comment *</label>
                        <textarea name="comment" rows="4" required placeholder="Write patient feedback here..." class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Patient Photo (Optional)</label>
                        <input type="file" name="image" class="mt-1 block w-full text-sm text-gray-500">
                    </div>

                    <div class="flex items-center space-x-3 pt-2">
                        <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                            Save Review
                        </button>
                        <a href="{{ route('admin.reviews.index') }}" class="text-gray-600 hover:underline text-sm">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>