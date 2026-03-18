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
                    <!--  all post   -->
                    <h1 style="color: #333; text-align: center; margin-bottom: 30px;">Posts Management</h1>
    
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                            <thead>
                                <tr style="background-color: #4CAF50; color: white;">
                                    <th style="padding: 12px 15px; text-align: left;">ID</th>
                                    <th style="padding: 12px 15px; text-align: left;">Title</th>
                                    <th style="padding: 12px 15px; text-align: left;">Description</th>
                                    <th style="padding: 12px 15px; text-align: left;">Image</th>
                                    <th style="padding: 12px 15px; text-align: left;">Actions</th>
                                    <th style="padding: 12px 15px; text-align: left;">Actions</th>
                                </tr>   
                            </thead>
                            <tbody>
                                @foreach($posts as $post)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3 border-b">{{ $post->id }}</td>
                                    <td class="px-4 py-3 border-b font-medium">{{ $post->title }}</td>
                                    <td class="px-4 py-3 border-b text-gray-600 max-w-xs">
                                        <div class="line-clamp-3 md:line-clamp-4 text-sm leading-relaxed">
                                            {!! nl2br(e($post->description)) !!}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 border-b">
                                        @if($post->image)
                                            <img src="{{ asset('img/' . $post->image) }}" 
                                                alt="{{ $post->title }}" 
                                                class="w-20 h-20 object-cover rounded shadow-sm">
                                        @else
                                            <span class="text-gray-400 text-sm">No image</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 border-b">
                                        <a href="{{ route('admin.posts.edit', $post->id) }}"
                                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded text-sm transition">
                                            Update
                                        </a>
                                    </td>
                                    <td class="px-4 py-3 border-b">
                                        <form action="{{ route('admin.posts.destroy', $post->id) }}" 
                                            method="POST" 
                                            onsubmit="return confirm('Delete this post permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-block bg-red-600 hover:bg-red-700 text-white px-4 py-1.5 rounded text-sm transition">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>