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
                    <!-- Heading -->
                    <h1 style="color: #333; text-align: center; margin-bottom: 30px;">Bookings Management</h1>

                    @if ($bookings->isEmpty())
                        <p class="text-center text-gray-500 py-8">No bookings found.</p>
                    @else
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; background-color: white; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                                <thead>
                                    <tr style="background-color: #4CAF50; color: white;">
                                        <th style="padding: 12px 15px; text-align: left;">ID</th>
                                        <th style="padding: 12px 15px; text-align: left;">Name</th>
                                        <th style="padding: 12px 15px; text-align: left;">Email</th>
                                        <th style="padding: 12px 15px; text-align: left;">Date</th>
                                        <th style="padding: 12px 15px; text-align: left;">Trip Type</th>
                                        <th style="padding: 12px 15px; text-align: left;">Origin</th>
                                        <th style="padding: 12px 15px; text-align: left;">Destination</th>
                                        <th style="padding: 12px 15px; text-align: left;">Actions</th>
                                        <th style="padding: 12px 15px; text-align: left;">Actions</th>
                                    </tr>   
                                </thead>
                                <tbody>
                                    @foreach ($bookings as $booking)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3 border-b">{{ $booking->id }}</td>
                                            <td class="px-4 py-3 border-b font-medium">{{ $booking->name }}</td>
                                            <td class="px-4 py-3 border-b">{{ $booking->email }}</td>
                                            <td class="px-4 py-3 border-b">{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                                            <td class="px-4 py-3 border-b">
                                                @if($booking->triptype == 'National')
                                                    <span class="inline-block bg-green-100 text-green-800 px-2 py-1 rounded text-xs">National</span>
                                                @else
                                                    <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">International</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 border-b">{{ $booking->origin }}</td>
                                            <td class="px-4 py-3 border-b">{{ $booking->destination }}</td>
                                            <td class="px-4 py-3 border-b">
                                                <a href="{{ route('admin.booking.edit', $booking->id) }}"
                                                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded text-sm transition">
                                                    Update
                                                </a>
                                            </td>
                                            <td class="px-4 py-3 border-b">
                                                <form action="{{ route('admin.booking.destroy', $booking->id) }}" 
                                                      method="POST" 
                                                      onsubmit="return confirm('Delete this booking permanently?');">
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
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endsection
</x-app-layout>