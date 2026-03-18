<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Booking #{{ $booking->id }}
        </h2>
    </x-slot>

    @section('content')
    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="container max-w-4xl mx-auto px-5">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="p-8 md:p-10">

                    <h3 class="text-2xl font-bold text-slate-800 mb-8 text-center relative after:content-[''] after:block after:w-16 after:h-1 after:bg-amber-500 after:mx-auto after:mt-3">
                        Update Booking Details
                    </h3>

                    {{-- Current Status Display --}}
                    <div class="mb-8 p-5 bg-slate-50 rounded-lg border-l-4 
                        @if($booking->status == 'pending') border-yellow-500
                        @elseif($booking->status == 'confirmed') border-green-500
                        @elseif($booking->status == 'cancelled') border-red-500
                        @endif">
                        <div class="flex items-center justify-between flex-wrap gap-4">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-medium text-slate-600">Current Status:</span>
                                @if($booking->status == 'pending')
                                    <span class="px-4 py-2 inline-flex items-center text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Pending
                                    </span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="px-4 py-2 inline-flex items-center text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Confirmed
                                    </span>
                                @elseif($booking->status == 'cancelled')
                                    <span class="px-4 py-2 inline-flex items-center text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Cancelled
                                    </span>
                                @endif
                            </div>
                            
                            @if($booking->google_event_id)
                                <div class="flex items-center gap-2 text-green-600">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/>
                                    </svg>
                                    <span class="text-sm font-medium">Synced with Google Calendar</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if(session('status'))
                        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
                             class="mb-8 flex items-center gap-3 rounded-lg border-l-4 border-green-500 bg-green-50 p-4 text-green-800 shadow-sm">
                            <svg class="h-6 w-6 flex-shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <div class="flex-1">
                                <p class="font-medium">{{ session('status') }}</p>
                            </div>
                            <button @click="show = false" type="button" class="ml-auto rounded-md p-1.5 text-green-700 hover:bg-green-100">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    @endif

                    <form action="{{ route('admin.booking.update', $booking) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <label for="name" class="block mb-2 text-sm font-semibold text-slate-700">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="name"
                                type="text" 
                                name="name"
                                value="{{ old('name', $booking->name) }}"
                                placeholder="Enter your full name..."
                                class="w-full px-5 py-3 border @error('name') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm">
                            @error('name')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">
                                    {{ $message === 'The name field is required.' ? 'This field is required' : $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block mb-2 text-sm font-semibold text-slate-700">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="email"
                                type="email" 
                                name="email"
                                value="{{ old('email', $booking->email) }}"
                                placeholder="you@example.com"
                                class="w-full px-5 py-3 border @error('email') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm">
                            @error('email')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">
                                    {{ $message === 'The email field is required.' ? 'This field is required' : $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div>
                            <label for="date" class="block mb-2 text-sm font-semibold text-slate-700">
                                Travel Date <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="date"
                                type="date" 
                                name="date"
                                value="{{ old('date', $booking->date) }}"
                                class="w-full px-5 py-3 border @error('date') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm">
                            @error('date')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">
                                    {{ $message === 'The date field is required.' ? 'This field is required' : $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Trip Type -->
                        <div>
                            <label for="triptype" class="block mb-2 text-sm font-semibold text-slate-700">
                                Trip Type <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="triptype"
                                name="triptype" 
                                class="w-full px-5 py-3 border @error('triptype') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm bg-white">
                                <option value="" disabled>Select trip type</option>
                                <option value="National" {{ old('triptype', $booking->triptype) == 'National' ? 'selected' : '' }}>National</option>
                                <option value="International" {{ old('triptype', $booking->triptype) == 'International' ? 'selected' : '' }}>International</option>
                            </select>
                            @error('triptype')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">
                                    {{ $message === 'The trip type field is required.' ? 'This field is required' : $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Origin -->
                        <div>
                            <label for="origin" class="block mb-2 text-sm font-semibold text-slate-700">
                                Origin / Departure City <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="origin"
                                type="text" 
                                name="origin"
                                value="{{ old('origin', $booking->origin) }}"
                                placeholder="e.g., New York, London, Dubai..."
                                class="w-full px-5 py-3 border @error('origin') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm">
                            @error('origin')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">
                                    {{ $message === 'The origin field is required.' ? 'This field is required' : $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Destination -->
                        <div>
                            <label for="destination" class="block mb-2 text-sm font-semibold text-slate-700">
                                Destination <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="destination"
                                type="text" 
                                name="destination"
                                value="{{ old('destination', $booking->destination) }}"
                                placeholder="e.g., Paris, Tokyo, Barcelona..."
                                class="w-full px-5 py-3 border @error('destination') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm">
                            @error('destination')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">
                                    {{ $message === 'The destination field is required.' ? 'This field is required' : $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Status Field - NEW -->
                        <div class="pt-4 border-t border-slate-200">
                            <label for="status" class="block mb-2 text-sm font-semibold text-slate-700">
                                Booking Status <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="status"
                                name="status" 
                                class="w-full px-5 py-3 border @error('status') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm bg-white">
                                <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>🟡 Pending</option>
                                <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>🟢 Confirmed</option>
                                <option value="cancelled" {{ old('status', $booking->status) == 'cancelled' ? 'selected' : '' }}>🔴 Cancelled</option>
                            </select>
                            @error('status')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Changing status to "Confirmed" will automatically add event to user's Google Calendar (if connected)
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-6 flex justify-center gap-4">
                            <a href="{{ route('admin.booking.index') }}" 
                               class="inline-block bg-slate-500 text-white font-semibold px-8 py-3 rounded-md hover:bg-slate-600 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg">
                                Cancel
                            </a>
                            <button 
                                type="submit"
                                class="inline-block bg-indigo-600 text-white font-semibold px-8 py-3 rounded-md hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg"
                            >
                                Update Booking
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>