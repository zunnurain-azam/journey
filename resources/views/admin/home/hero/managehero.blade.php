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

                    <h1 style="color: #333; text-align: center; margin-bottom: 30px;">Hero Cards Management</h1>
    
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                            <thead>
                                <tr style="background-color: #4CAF50; color: white;">
                                    <th style="padding: 12px 15px; text-align: left;">ID</th>
                                    <th style="padding: 12px 15px; text-align: left;">Title</th>
                                    <th style="padding: 12px 15px; text-align: left;">Subtitle</th>
                                    <th style="padding: 12px 15px; text-align: left;">Description</th>
                                    <th style="padding: 12px 15px; text-align: left;">Image</th>
                                    <th style="padding: 12px 15px; text-align: left;">Order</th>
                                    <!-- <th style="padding: 12px 15px; text-align: left;">Status</th> -->
                                    <th style="padding: 12px 15px; text-align: left;" colspan="2">Actions</th>
                                </tr>   
                            </thead>
                            <tbody>
                                @forelse($heroCards as $hero)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3 border-b">{{ $hero->id }}</td>
                                    <td class="px-4 py-3 border-b font-medium">{{ $hero->title }}</td>
                                    <td class="px-4 py-3 border-b">{{ $hero->subtitle ?? '-' }}</td>
                                    <td class="px-4 py-3 border-b text-gray-600 max-w-xs">
                                        <div class="line-clamp-2 text-sm leading-relaxed">
                                            {{ Str::limit($hero->description, 100) }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 border-b">
                                        @if($hero->image)
                                            <img src="{{ asset('img/hero/' . $hero->image) }}" 
                                                alt="{{ $hero->title }}" 
                                                class="w-20 h-20 object-cover rounded shadow-sm">
                                        @else
                                            <span class="text-gray-400 text-sm">No image</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b">{{ $hero->order }}</td>
                                    <!-- <td class="px-4 py-3 border-b">
                                        @if($hero->active)
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Active</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Inactive</span>
                                        @endif
                                    </td> -->
                                    <td class="px-4 py-3 border-b">
                                        <a href="{{ route('admin.home.edit', $hero->id) }}"
                                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded text-sm transition">
                                            Update
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 border-b">
                                        <form action="{{ route('admin.home.destroy', $hero->id) }}" 
                                            method="POST" 
                                            onsubmit="return confirm('Delete this hero card permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-1.5 rounded text-sm transition">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                        No hero cards found. 
                                        <a href="{{ route('admin.home.create') }}" class="text-indigo-600 hover:underline">Create one</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-6 text-center">
                        <a href="{{ route('admin.home.create') }}" 
                           class="inline-block bg-indigo-600 text-white font-semibold px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                            Add New Hero Card
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>