<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Patient Reviews') }}
            </h2>
            <a href="{{ route('admin.reviews.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white font-semibold px-4 py-2 rounded-lg text-sm transition">
                + Add New Review
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if (session('status'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Patient</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rating</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Comment</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($reviews as $review)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap flex items-center space-x-3">
                                        <img src="{{ $review->image ? asset($review->image) : 'https://ui-avatars.com/api/?name='.urlencode($review->patient_name).'&background=0D9488&color=fff' }}" class="w-10 h-10 rounded-full object-cover">
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $review->patient_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $review->designation ?? 'Patient' }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-yellow-500 font-bold">
                                        {{ $review->rating }} ★
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 max-w-md truncate">
                                        {{ $review->comment }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-3">
                                        <a href="{{ route('admin.reviews.edit', $review->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold">Edit</a>
                                        <a href="{{ route('admin.reviews.destroy', $review->id) }}" onclick="return confirm('Delete this review?');" class="text-red-600 hover:text-red-900 font-bold">Delete</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">No reviews added yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>