<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            @if(Auth::check() && Auth::user()->usertype == 'admin')
                {{ __('Admin Dashboard') }}
            @else
                {{ __('User Dashboard') }}
            @endif
        </h2>
    </x-slot>

    @section('content')
    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="container max-w-4xl mx-auto px-5">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="p-8 md:p-10">

                    <h3 class="text-2xl font-bold text-slate-800 mb-8 text-center relative after:content-[''] after:block after:w-16 after:h-1 after:bg-amber-500 after:mx-auto after:mt-3">
                        Add New Destination
                    </h3>

                    @if (session('status'))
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

                    @if ($errors->any())
                        <div class="mb-8 rounded-lg border-l-4 border-red-500 bg-red-50 p-4 text-red-800 shadow-sm">
                            <div class="flex items-center gap-3">
                                <svg class="h-6 w-6 flex-shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="font-medium">Please fix the following errors:</p>
                            </div>
                            <ul class="list-disc pl-10 mt-2 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.destination.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label for="name" class="block mb-2 text-sm font-semibold text-slate-700">
                                Destination Name <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="name"
                                type="text" 
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="e.g., Scotland, Norway, Japan..."
                                class="w-full px-5 py-3 border @error('name') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm"
                                required>
                            @error('name')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        

                        <!-- Short Description -->
                        <div>
                            <label for="short_description" class="block mb-2 text-sm font-semibold text-slate-700">
                                Short Description
                            </label>
                            <input 
                                id="short_description"
                                type="text" 
                                name="short_description"
                                value="{{ old('short_description') }}"
                                placeholder="Brief description (max 255 characters)"
                                class="w-full px-5 py-3 border @error('short_description') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm"
                                maxlength="255">
                            @error('short_description')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Full Description -->
                        <div>
                            <label for="description" class="block mb-2 text-sm font-semibold text-slate-700">
                                Full Description <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="description"
                                name="description" 
                                rows="5"
                                placeholder="Write detailed description about the destination..."
                                class="w-full px-5 py-3 border @error('description') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm resize-y"
                                required>{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Order -->
                        <div>
                            <label for="order" class="block mb-2 text-sm font-semibold text-slate-700">
                                Display Order
                            </label>
                            <input 
                                id="order"
                                type="number" 
                                name="order"
                                value="{{ old('order') }}"
                                min="0"
                                placeholder="Order number (lower numbers appear first)"
                                class="w-full px-5 py-3 border @error('order') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm">
                            <p class="mt-2 text-xs text-slate-500">
                                Leave empty to auto-assign (will be placed at the end)
                            </p>
                            @error('order')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image Upload -->
                        <div>
                            <label for="image" class="block mb-2 text-sm font-semibold text-slate-700">
                                Destination Image <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="image"
                                type="file" 
                                name="image"
                                accept="image/*"
                                class="block w-full text-sm text-slate-500
                                    file:mr-4 file:py-3 file:px-6
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100
                                    transition-all duration-300 ease-in-out
                                    @error('image') border-red-500 ring-1 ring-red-500 @enderror"
                                required>
                            <p class="mt-2 text-xs text-slate-500">
                                Supported: JPG, PNG, GIF, WEBP • Max 5MB
                            </p>
                            @error('image')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Toggles
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                            <div>
                                <label class="flex items-center space-x-3 p-3 border rounded-md hover:bg-slate-50 transition-colors cursor-pointer">
                                    <input type="checkbox" name="featured" value="1" {{ old('featured') ? 'checked' : '' }} 
                                           class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm font-medium text-gray-700">Featured Destination</span>
                                </label>
                                <p class="text-xs text-slate-500 mt-1 ml-8">
                                    Featured destinations appear in carousel
                                </p>
                            </div>

                            <div>
                                <label class="flex items-center space-x-3 p-3 border rounded-md hover:bg-slate-50 transition-colors cursor-pointer">
                                    <input type="checkbox" name="active" value="1" {{ old('active', true) ? 'checked' : '' }} 
                                           class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-sm font-medium text-gray-700">Active</span>
                                </label>
                                <p class="text-xs text-slate-500 mt-1 ml-8">
                                    Inactive destinations won't show on website
                                </p>
                            </div>
                        </div> -->

                        <!-- Buttons -->
                        <div class="pt-6 flex flex-col sm:flex-row gap-4 justify-center">
                            <button 
                                type="submit"
                                class="inline-flex items-center justify-center bg-indigo-600 text-white font-semibold px-8 py-3 rounded-md hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Create Destination
                            </button>
                            
                            <a href="{{ route('admin.destination.index') }}" 
                               class="inline-flex items-center justify-center bg-gray-500 text-white font-semibold px-8 py-3 rounded-md hover:bg-gray-600 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>