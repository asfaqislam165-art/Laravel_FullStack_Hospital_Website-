<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Patient Review') }}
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

                <form action="{{ route('admin.reviews.update', $review->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Patient Name *</label>
                        <input type="text" name="patient_name" value="{{ $review->patient_name }}" required class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Patient Type / Title</label>
                        <input type="text" name="designation" value="{{ $review->designation }}" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Rating *</label>
                        <select name="rating" class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                            <option value="5" {{ $review->rating == 5 ? 'selected' : '' }}>5 Stars - Excellent</option>
                            <option value="4" {{ $review->rating == 4 ? 'selected' : '' }}>4 Stars - Very Good</option>
                            <option value="3" {{ $review->rating == 3 ? 'selected' : '' }}>3 Stars - Average</option>
                            <option value="2" {{ $review->rating == 2 ? 'selected' : '' }}>2 Stars - Poor</option>
                            <option value="1" {{ $review->rating == 1 ? 'selected' : '' }}>1 Star - Terrible</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Review Comment *</label>
                        <textarea name="comment" rows="4" required class="w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">{{ $review->comment }}</textarea>
                    </div>

                    @if($review->image)
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Current Photo</label>
                            <img src="{{ asset($review->image) }}" class="w-16 h-16 rounded-full object-cover mt-2 border">
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Replace Photo (Optional)</label>
                        <input type="file" name="image" class="mt-1 block w-full text-sm text-gray-500">
                    </div>

                    <div class="flex items-center space-x-3 pt-2">
                        <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                            Update Review
                        </button>
                        <a href="{{ route('admin.reviews.index') }}" class="text-gray-600 hover:underline text-sm">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>