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
                        Edit Post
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

                    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div>
                            <label for="title" class="block mb-2 text-sm font-semibold text-slate-700">
                                Post Title <span class="text-red-500">*</span>
                            </label>
                            <input 
                                id="title"
                                type="text" 
                                name="title"
                                value="{{ old('title', $post->title) }}"
                                placeholder="Enter an engaging title..."
                                class="w-full px-5 py-3 border @error('title') border-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm"
                            >
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block mb-2 text-sm font-semibold text-slate-700">
                                Description / Content <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="description"
                                name="description" 
                                rows="8"
                                placeholder="Write your post content here..."
                                class="w-full px-5 py-3 border @error('description') border-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm resize-y"
                            >{{ old('description', $post->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image Upload -->
                        <div>
                            <label for="image" class="block mb-2 text-sm font-semibold text-slate-700">
                                Featured Image
                            </label>

                            @if ($post->image)
                                <div class="mb-4">
                                    <p class="text-sm text-slate-600 mb-2">Current image:</p>
                                    <img 
                                        src="{{ asset('img/' . $post->image) }}" 
                                        alt="{{ $post->title ?? 'Current image' }}" 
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
                                       hover:file:bg-indigo-100
                                       transition-all duration-300 ease-in-out
                                       @error('image') border-red-500 @enderror"
                            >
                            <p class="mt-2 text-xs text-slate-500">
                                Leave blank to keep current image • Supported: JPG, PNG, GIF, WEBP • Max 5MB
                            </p>
                            @error('image')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-6 text-center">
                            <button 
                                type="submit"
                                class="inline-block bg-indigo-600 text-white font-semibold px-10 py-3 rounded-md hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg will-change-transform"
                            >
                                Update Post
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>