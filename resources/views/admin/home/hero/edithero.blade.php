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
                        Edit Hero Card
                    </h3>

                    <form action="{{ route('admin.home.update', $heroCard) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div>
                            <label for="title" class="block mb-2 text-sm font-semibold text-slate-700">
                                Title <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="title"
                                type="text" 
                                name="title"
                                value="{{ old('title', $heroCard->title) }}"
                                class="w-full px-5 py-3 border @error('title') border-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Subtitle -->
                        <div>
                            <label for="subtitle" class="block mb-2 text-sm font-semibold text-slate-700">
                                Subtitle
                            </label>
                            <input 
                                id="subtitle"
                                type="text" 
                                name="subtitle"
                                value="{{ old('subtitle', $heroCard->subtitle) }}"
                                class="w-full px-5 py-3 border @error('subtitle') border-red-500 @else border-slate-300 @enderror rounded-md">
                            @error('subtitle')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block mb-2 text-sm font-semibold text-slate-700">
                                Description <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="description"
                                name="description" 
                                rows="5"
                                class="w-full px-5 py-3 border @error('description') border-red-500 @else border-slate-300 @enderror rounded-md"
                            >{{ old('description', $heroCard->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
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
                                value="{{ old('order', $heroCard->order) }}"
                                min="0"
                                class="w-full px-5 py-3 border @error('order') border-red-500 @else border-slate-300 @enderror rounded-md">
                            @error('order')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Active Status -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="active" value="1" {{ old('active', $heroCard->active) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600">
                                <span class="ml-2 text-sm text-gray-600">Active</span>
                            </label>
                        </div>

                        <!-- Image Upload -->
                        <div>
                            <label for="image" class="block mb-2 text-sm font-semibold text-slate-700">
                                Hero Image
                            </label>

                            @if ($heroCard->image)
                                <div class="mb-4">
                                    <p class="text-sm text-slate-600 mb-2">Current image:</p>
                                    <img 
                                        src="{{ asset('img/hero/' . $heroCard->image) }}" 
                                        alt="{{ $heroCard->title }}" 
                                        class="max-h-48 object-cover rounded shadow-sm"
                                    >
                                </div>
                            @endif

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
                                       hover:file:bg-indigo-100"
                            >
                            <p class="mt-2 text-xs text-slate-500">
                                Leave blank to keep current image • Max 5MB
                            </p>
                            @error('image')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-6 text-center">
                            <button 
                                type="submit"
                                class="inline-block bg-indigo-600 text-white font-semibold px-10 py-3 rounded-md hover:bg-indigo-700 transition">
                                Update Hero Card
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>