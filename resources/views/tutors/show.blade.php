<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $tutor->name }}'s Profile
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Tutor Information -->
                        <div class="md:col-span-2">
                            <div class="flex items-center mb-6">
                                <img class="h-24 w-24 rounded-full" src="{{ $tutor->profile_picture ?? 'https://ui-avatars.com/api/?name=' . urlencode($tutor->name) }}" alt="{{ $tutor->name }}">
                                <div class="ml-4">
                                    <h3 class="text-2xl font-bold text-gray-900">{{ $tutor->name }}</h3>
                                    <div class="flex items-center mt-1">
                                        <span class="text-sm text-gray-600">({{ $totalReviews }} {{ $totalReviews == 1 ? 'review' : 'reviews' }})</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">About</h4>
                                <p class="text-gray-600">{{ $tutor->bio }}</p>
                            </div>

                            <div class="mb-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Subjects</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($tutor->subjects as $subject)
                                        <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">
                                            {{ $subject }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Recent Reviews</h4>
                                @if($recentReviews->count() > 0)
                                    <div class="space-y-4" id="reviews-container">
                                        @foreach($recentReviews as $review)
                                            <div class="border rounded-lg p-4 bg-gray-50">
                                                <div class="flex items-center mb-2">
                                                    <img class="h-10 w-10 rounded-full" src="{{ $review->student->profile_picture ?? 'https://ui-avatars.com/api/?name=' . urlencode($review->student->name) }}" alt="{{ $review->student->name }}">
                                                    <div class="ml-3">
                                                        <span class="font-medium text-gray-900">{{ $review->student->name }}</span>
                                                        <p class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                                <p class="text-gray-700">{{ $review->comment }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-gray-500">No reviews yet</p>
                                @endif
                            </div>

                            <!-- Real-time Feedback Section -->
                            <div class="mb-6">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">Provide Feedback</h4>
                                
                                @if(session('success'))
                                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                @if($errors->any())
                                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                                        <ul>
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('feedback.store') }}" method="POST" class="space-y-4" id="feedback-form">
                                    @csrf
                                    <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">
                                    
                                    <div>
                                        <label for="feedback" class="block text-sm font-medium text-gray-700">Your Feedback *</label>
                                        <textarea name="feedback" id="feedback" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Share your experience with this tutor..."></textarea>
                                        @error('feedback')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button type="submit" class="inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Submit Feedback
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Booking Section -->
                        <div class="md:col-span-1">
                            <div class="bg-gray-50 p-6 rounded-lg">
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Book a Session</h4>
                                <p class="text-2xl font-bold text-gray-900 mb-4">${{ $tutor->hourly_rate }}/hr</p>

                                <form action="{{ route('bookings.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">

                                    <div class="mb-4">
                                        <label for="date" class="block text-sm font-medium text-gray-700">Date</label>
                                        <input type="date" name="date" id="date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="start_time" class="block text-sm font-medium text-gray-700">Start Time</label>
                                        <input type="time" name="start_time" id="start_time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="duration" class="block text-sm font-medium text-gray-700">Duration (hours)</label>
                                        <select name="duration" id="duration" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                            <option value="1">1 hour</option>
                                            <option value="2">2 hours</option>
                                            <option value="3">3 hours</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes (optional)</label>
                                        <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                                    </div>

                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Book Now
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
    @if(session('success'))
        <script>
            setTimeout(function() {
                const reviewsSection = document.querySelector('h4');
                if (reviewsSection) {
                    reviewsSection.scrollIntoView({ behavior: 'smooth' });
                }
            }, 100);
        </script>
    @endif
@endpush 