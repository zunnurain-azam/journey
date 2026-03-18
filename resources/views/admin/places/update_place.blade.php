<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Place
        </h2>
    </x-slot>
@section('content')
    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="container max-w-4xl mx-auto px-5">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="p-8 md:p-10">

                    <h3 class="text-2xl font-bold text-slate-800 mb-8 text-center relative after:content-[''] after:block after:w-16 after:h-1 after:bg-amber-500 after:mx-auto after:mt-3">
                        Edit Place
                    </h3>

                    @if (session('status'))
                        <!-- Success message same as add_place -->
                        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
                             class="mb-8 flex items-center gap-3 rounded-lg border-l-4 border-green-500 bg-green-50 p-4 text-green-800 shadow-sm">
                            <!-- ... same as add_place ... -->
                        </div>
                    @endif

                    <form action="{{ route('admin.place.update', $place) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <label for="name" class="block mb-2 text-sm font-semibold text-slate-700">
                                Place Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="city" id="city" value="{{ old('city', $place->city) }}" required
                                   class="w-full px-5 py-3 border @error('name') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm">
                            @error('country')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div>
                            <label for="country" class="block mb-2 text-sm font-semibold text-slate-700">
                                Location <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="country" id="country" value="{{ old('country', $place->country) }}" required
                                   class="w-full px-5 py-3 border @error('location') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm">
                            @error('country')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block mb-2 text-sm font-semibold text-slate-700">
                                Description (Optional)
                            </label>
                            <textarea name="description" id="description" rows="5"
                                      class="w-full px-5 py-3 border @error('description') border-red-500 ring-1 ring-red-500 @else border-slate-300 @enderror rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all duration-300 ease-in-out shadow-sm resize-y">{{ old('description', $place->description) }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Current Image -->
                        @if($place->image)
                            <div>
                                <label class="block mb-2 text-sm font-semibold text-slate-700">Current Image</label>
                                <img src="{{ Storage::url($place->image) }}" alt="{{ $place->name }}" class="max-h-48 object-cover rounded shadow-sm">
                            </div>
                        @endif

                        <!-- New Image -->
                        <div>
                            <label for="image" class="block mb-2 text-sm font-semibold text-slate-700">
                                New Featured Image (Optional)
                            </label>
                            <input type="file" name="image" id="image" accept="image/*"
                                   class="block w-full text-sm text-slate-500 file:mr-4 file:py-3 file:px-6 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all duration-300 ease-in-out">
                            <p class="mt-2 text-xs text-slate-500">Leave blank to keep current image</p>
                            @error('image')
                                <p class="mt-1.5 text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <div class="pt-6 text-center">
                            <button type="submit"
                                    class="inline-block bg-indigo-600 text-white font-semibold px-10 py-3 rounded-md hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300 ease-in-out shadow-md hover:shadow-lg">
                                Update Place
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>