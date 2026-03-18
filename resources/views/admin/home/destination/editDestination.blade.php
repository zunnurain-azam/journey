<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(Auth::check() && Auth::user()->usertype == 'admin')
            {{ __('Admin Dashboard') }}
            @else
            {{ __('User Dashboard') }}
            @endif
        </h2>
    </x-slot>

    @section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if (session('status'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h1 style="color: #333; text-align: center; margin-bottom: 30px;">Edit Destination: {{ $destination->name }}</h1>

                    <form action="{{ route('admin.destination.update', $destination) }}" method="POST" style="max-width: 800px; margin: 0 auto;">
                        @csrf
                        @method('PUT')

                        <!-- Name Field -->
                        <div style="margin-bottom: 20px;">
                            <label for="name" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Destination Name *</label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   value="{{ old('name', $destination->name) }}"
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; @error('name') border-color: #dc3545; @enderror"
                                   required>
                            @error('name')
                                <p style="color: #dc3545; font-size: 14px; margin-top: 5px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image URL Field -->
                        <div style="margin-bottom: 20px;">
                            <label for="image" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Image URL *</label>
                            <input type="url" 
                                   name="image" 
                                   id="image" 
                                   value="{{ old('image', $destination->image) }}"
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; @error('image') border-color: #dc3545; @enderror"
                                   required>
                            <p style="color: #666; font-size: 13px; margin-top: 5px;">Enter a valid image URL (e.g., Unsplash, Imgur, etc.)</p>
                            @error('image')
                                <p style="color: #dc3545; font-size: 14px; margin-top: 5px;">{{ $message }}</p>
                            @enderror
                            
                           @if($destination->image)
                                <div class="mb-3">
                                    <p class="text-sm text-slate-600 mb-2">Current Image:</p>
                                    <img src="{{ asset($destination->image) }}" 
                                        alt="{{ $destination->name }}" 
                                        class="w-32 h-32 object-cover rounded border border-slate-200">
                                    <p class="text-xs text-slate-500 mt-1">Path: {{ $destination->image }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Short Description Field -->
                        <div style="margin-bottom: 20px;">
                            <label for="short_description" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Short Description</label>
                            <input type="text" 
                                   name="short_description" 
                                   id="short_description" 
                                   value="{{ old('short_description', $destination->short_description) }}"
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;"
                                   placeholder="Brief description (max 255 characters)">
                            @error('short_description')
                                <p style="color: #dc3545; font-size: 14px; margin-top: 5px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Full Description Field -->
                        <div style="margin-bottom: 20px;">
                            <label for="description" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Full Description *</label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="6"
                                      style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; font-family: inherit; @error('description') border-color: #dc3545; @enderror"
                                      required>{{ old('description', $destination->description) }}</textarea>
                            @error('description')
                                <p style="color: #dc3545; font-size: 14px; margin-top: 5px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Order Field -->
                        <div style="margin-bottom: 20px;">
                            <label for="order" style="display: block; margin-bottom: 5px; font-weight: 600; color: #333;">Display Order</label>
                            <input type="number" 
                                   name="order" 
                                   id="order" 
                                   value="{{ old('order', $destination->order) }}"
                                   min="0"
                                   style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;"
                                   placeholder="Order number (lower numbers appear first)">
                            @error('order')
                                <p style="color: #dc3545; font-size: 14px; margin-top: 5px;">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Toggles -->
                        <div style="margin-bottom: 20px; display: flex; gap: 30px; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center;">
                                <input type="checkbox" 
                                       name="featured" 
                                       id="featured" 
                                       value="1"
                                       {{ old('featured', $destination->featured) ? 'checked' : '' }}
                                       style="width: 18px; height: 18px; margin-right: 8px;">
                                <label for="featured" style="font-weight: 600; color: #333; cursor: pointer;">Featured Destination</label>
                            </div>

                            <div style="display: flex; align-items: center;">
                                <input type="checkbox" 
                                       name="active" 
                                       id="active" 
                                       value="1"
                                       {{ old('active', $destination->active) ? 'checked' : '' }}
                                       style="width: 18px; height: 18px; margin-right: 8px;">
                                <label for="active" style="font-weight: 600; color: #333; cursor: pointer;">Active</label>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div style="margin-top: 30px; text-align: center; display: flex; gap: 15px; justify-content: center;">
                            <button type="submit" 
                                    style="background-color: #4CAF50; color: white; padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background-color 0.3s;">
                                Update Destination
                            </button>
                            
                            <a href="{{ route('admin.destination.index') }}" 
                               style="background-color: #6c757d; color: white; padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: 600; text-decoration: none; display: inline-block; transition: background-color 0.3s;">
                                Cancel
                            </a>
                        </div>
                    </form>

                    <div style="margin-top: 20px; text-align: center;">
                        <a href="{{ route('admin.destination.index') }}" style="color: #4CAF50; text-decoration: none;">← Back to Destinations List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>