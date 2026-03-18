<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Complete Your Profile') }}
        </h2>
    </x-slot>

    @section('content')
    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="container max-w-2xl mx-auto px-5">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="p-8 md:p-10">

                    <!-- Title -->
                    <h3 class="text-2xl font-bold text-slate-800 mb-8 text-center relative after:content-[''] after:block after:w-16 after:h-1 after:bg-indigo-500 after:mx-auto after:mt-3">
                        Complete Your Profile
                    </h3>

                    <!-- Success Message -->
                    @if (session('success'))
                        <div class="mb-6 rounded-lg border-l-4 border-green-500 bg-green-50 p-4 text-green-800 shadow-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Errors -->
                    @if ($errors->any())
                        <div class="mb-6 rounded-lg border-l-4 border-red-500 bg-red-50 p-4 text-red-800 shadow-sm">
                            <p class="font-medium">Please fix the following errors:</p>
                            <ul class="mt-2 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Form -->
                    <form method="POST" action="/complete-profile" class="space-y-6">
                        @csrf

                        <!-- Country -->
                        <div>
                            <label for="country" class="block mb-2 text-sm font-semibold text-slate-700">
                                Country <span class="text-red-500">*</span>
                            </label>

                            <input 
                                id="country"
                                type="text" 
                                name="country"
                                value="{{ old('country') }}"
                                placeholder="Enter your country (e.g., Pakistan, UK, UAE...)"
                                class="w-full px-5 py-3 border @error('country') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm"
                            >

                            @error('country')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div class="mt-4 p-4 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                            <p class="text-sm text-blue-800">
                                <span class="font-semibold">Note:</span> This information is required to personalize your trip planning experience.
                            </p>
                        </div>

                        <!-- Buttons -->
                        <div class="pt-6 flex justify-center gap-4">
                            <button 
                                type="submit"
                                class="inline-block bg-indigo-600 text-white font-semibold px-8 py-3 rounded-md hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg"
                            >
                                Save & Continue
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>