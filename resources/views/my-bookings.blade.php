<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings | Journey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap');
        body { 
            font-family: 'Nunito', sans-serif; 
            background-image: url('{{ asset('img/white-abstract-background.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(4px);
            z-index: -1;
        }

        /* Custom styles for bookings page */
        .booking-card {
            transition: all 0.3s ease;
        }
        .booking-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Status badges */
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }

        /* Table styles */
        .booking-table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        .booking-table td {
            padding: 1rem 1.5rem;
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        /* Disabled button style */
        .action-disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <!-- Header -->
    @include('partials.header')

    <!-- Success Message -->
    @if(session('success'))
    <div class="fixed top-24 right-6 z-50 animate-fade-in">
        <div 
            x-data="{ show: true }"
            x-show="show"
            x-transition
            x-init="setTimeout(() => show = false, 4000)"
            class="bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
            <button @click="show=false" class="ml-2 font-bold hover:text-green-200">×</button>
        </div>
    </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
    <div class="fixed top-24 right-6 z-50 animate-fade-in">
        <div 
            x-data="{ show: true }"
            x-show="show"
            x-transition
            x-init="setTimeout(() => show = false, 4000)"
            class="bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            {{ session('error') }}
            <button @click="show=false" class="ml-2 font-bold hover:text-red-200">×</button>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main class="min-h-screen pt-24 pb-16 relative overflow-hidden">
        <div class="container max-w-7xl mx-auto px-5">
            
            <!-- Header Section with AOS -->
            <div class="mb-8 text-center" data-aos="fade-down">
                <h1 class="text-4xl md:text-5xl font-black text-indigo-700 mb-4 drop-shadow-lg">
                    My Bookings
                </h1>
                <p class="text-xl text-slate-700 max-w-3xl mx-auto">
                    View and manage all your <span class="text-red-500">trip bookings</span>
                </p>
            </div>

            <!-- Stats Cards -->
            @if($bookings->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-white/90 backdrop-blur-md rounded-xl shadow-lg p-6 text-center booking-card">
                    <div class="text-3xl font-bold text-indigo-600">{{ $bookings->total() }}</div>
                    <div class="text-sm text-gray-600 mt-1">Total Bookings</div>
                </div>
                
                <div class="bg-white/90 backdrop-blur-md rounded-xl shadow-lg p-6 text-center booking-card">
                    <div class="text-3xl font-bold text-green-600">{{ $bookings->where('status', 'confirmed')->count() }}</div>
                    <div class="text-sm text-gray-600 mt-1">Confirmed</div>
                </div>
                
                <div class="bg-white/90 backdrop-blur-md rounded-xl shadow-lg p-6 text-center booking-card">
                    <div class="text-3xl font-bold text-yellow-600">{{ $bookings->where('status', 'pending')->count() }}</div>
                    <div class="text-sm text-gray-600 mt-1">Pending</div>
                </div>
                
                <div class="bg-white/90 backdrop-blur-md rounded-xl shadow-lg p-6 text-center booking-card">
                    <div class="text-3xl font-bold text-purple-600">{{ $bookings->where('triptype', 'International')->count() }}</div>
                    <div class="text-sm text-gray-600 mt-1">International</div>
                </div>
            </div>
            @endif

            <!-- Bookings Table -->
            <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                @if($bookings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 booking-table">
                            <thead class="bg-indigo-50">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">ID</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Trip</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Type</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Date</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Origin</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Destination</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Booked</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-indigo-700 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white/90 divide-y divide-gray-100">
                                @foreach($bookings as $booking)
                                <tr class="hover:bg-indigo-50/50 transition-colors duration-200 booking-card">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        #{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-8 w-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                                <svg class="h-4 w-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                                </svg>
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $booking->origin }} → {{ $booking->destination }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $booking->triptype == 'International' 
                                                ? 'bg-purple-100 text-purple-800 border border-purple-200' 
                                                : 'bg-green-100 text-green-800 border border-green-200' }}">
                                            <i class="fas fa-{{ $booking->triptype == 'International' ? 'globe' : 'flag' }} mr-1"></i>
                                            {{ $booking->triptype }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        <i class="far fa-calendar-alt text-indigo-400 mr-1"></i>
                                        {{ \Carbon\Carbon::parse($booking->date)->format('d M, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        <i class="fas fa-plane-departure text-indigo-400 mr-1"></i>
                                        {{ $booking->origin }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        <i class="fas fa-plane-arrival text-indigo-400 mr-1"></i>
                                        {{ $booking->destination }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex items-center text-xs leading-5 font-semibold rounded-full
                                            @if($booking->status == 'confirmed') 
                                                bg-green-100 text-green-800 border border-green-200
                                            @elseif($booking->status == 'pending')
                                                bg-yellow-100 text-yellow-800 border border-yellow-200
                                            @elseif($booking->status == 'cancelled')
                                                bg-red-100 text-red-800 border border-red-200
                                            @else
                                                bg-gray-100 text-gray-800 border border-gray-200
                                            @endif">
                                            <i class="fas fa-{{ $booking->status == 'confirmed' ? 'check-circle' : ($booking->status == 'pending' ? 'clock' : 'times-circle') }} mr-1"></i>
                                            {{ ucfirst($booking->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        <i class="far fa-clock text-indigo-400 mr-1"></i>
                                        {{ $booking->created_at->format('d M, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center gap-3">
                                            {{-- EDIT BUTTON - Opens Modal (Only for PENDING status) --}}
                                            @if($booking->status == 'pending')
                                            {{-- EDIT BUTTON --}}
                                            <button onclick="openEditModal({{ $booking->id }}, '{{ $booking->date }}', '{{ $booking->triptype }}', '{{ $booking->origin }}', '{{ $booking->destination }}')" 
                                                    class="text-blue-600 hover:text-blue-900 transition-colors duration-200 flex items-center gap-1"
                                                    title="Edit Booking">
                                                <i class="fas fa-edit"></i>
                                                <span class="text-xs">Edit</span>
                                            </button>
                                            
                                            {{-- DELETE BUTTON (Cancel + Delete) --}}
                                            <form action="{{ route('my.booking.destroy', $booking->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        onclick="return confirm('⚠️ This will cancel and permanently delete this booking from system and Google Calendar. Continue?')"
                                                        class="text-red-600 hover:text-red-800 transition-colors duration-200 flex items-center gap-1"
                                                        title="Delete Permanently">
                                                    <i class="fas fa-trash"></i>
                                                    <span class="text-xs">Delete</span>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- For CONFIRMED bookings --}}
                                        @if($booking->status == 'confirmed')
                                            <span class="text-green-600 text-xs font-semibold flex items-center gap-1" title="Booking confirmed">
                                                <i class="fas fa-check-circle"></i>
                                                Confirmed
                                            </span>
                                        @endif

                                        {{-- For CANCELLED bookings --}}
                                        @if($booking->status == 'cancelled')
                                            <span class="text-red-500 text-xs font-semibold flex items-center gap-1">
                                                <i class="fas fa-ban"></i>
                                                Cancelled
                                            </span>
                                        @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-indigo-50/50">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-700">
                                Showing <span class="font-medium">{{ $bookings->firstItem() }}</span> to 
                                <span class="font-medium">{{ $bookings->lastItem() }}</span> of 
                                <span class="font-medium">{{ $bookings->total() }}</span> results
                            </div>
                            <div class="flex gap-2">
                                {{ $bookings->links() }}
                            </div>
                        </div>
                    </div>
                @else
                    <!-- No Bookings Found -->
                    <div class="text-center py-16 px-4">
                        <div class="mb-6">
                            <div class="inline-block p-6 bg-indigo-100 rounded-full">
                                <svg class="h-16 w-16 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">No Bookings Yet!</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">
                            You haven't made any bookings yet. Start planning your dream trip today!
                        </p>
                        <div class="flex gap-4 justify-center">
                            <a href="{{ route('trip') }}" 
                               class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-lg hover:bg-indigo-700 transition-all duration-300 transform hover:scale-105">
                                <i class="fas fa-plane mr-2"></i>
                                Plan Your First Trip
                            </a>
                            <a href="{{ route('home') }}" 
                               class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg shadow-lg hover:bg-gray-50 transition-all duration-300 transform hover:scale-105 border border-indigo-200">
                                <i class="fas fa-home mr-2"></i>
                                Go Home
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Edit Booking Modal - Add this before </body> -->
<div id="editModal" 
     class="fixed inset-0 z-50 flex items-center justify-center transition-all duration-500 ease-out"
     style="background-color: rgba(0, 0, 0, 0); backdrop-filter: blur(0px); visibility: hidden; opacity: 0;"
     onclick="if(event.target === this) closeEditModal()">
     
    <div class="relative w-full max-w-[420px] mx-4 transform transition-all duration-500 ease-out scale-95 opacity-0" 
         id="editModalContent">
        
        <div class="relative backdrop-blur-xl bg-gradient-to-br from-blue-600 to-blue-800/30 rounded-3xl shadow-2xl border border-white/30 p-5 text-white overflow-hidden">
            
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[320px] h-[320px] bg-blue-500 rounded-full opacity-20 blur-3xl animate-pulse"></div>
            
            <div class="relative z-10">
                <!-- Close Button -->
                <button onclick="closeEditModal()" class="absolute top-2 right-2 text-white/80 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <!-- Header -->
                <div class="text-center mb-5">
                    <h3 class="text-xl font-bold text-white">Edit Booking</h3>
                    <p class="text-xs text-white/70">Update your trip details</p>
                </div>
                
                <!-- Edit Form -->
                <form id="editBookingForm" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Edit Modal - Origin and Destination as SELECT instead of INPUT -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Date -->
                        <div>
                            <label class="block text-xs font-medium mb-1 text-white/80">Date</label>
                            <input type="date" name="date" id="edit_date" required
                                min="{{ date('Y-m-d') }}"
                                class="w-full px-4 py-2.5 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50 text-sm transition-all duration-300">
                        </div>

                        <!-- Trip Type -->
                        <div>
                            <label class="block text-xs font-medium mb-1 text-white/80">Trip Type</label>
                            <select name="triptype" id="edit_triptype" required
                                    class="w-full px-4 py-2.5 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-white/50 text-sm transition-all duration-300"
                                    onchange="handleTripTypeChange()">
                                <option value="National" class="bg-gray-800">National</option>
                                <option value="International" class="bg-gray-800">International</option>
                            </select>
                        </div>

                        <!-- Origin - Changed to SELECT -->
                        <div class="col-span-2">
                            <label class="block text-xs font-medium mb-1 text-white/80">Origin</label>
                            <select name="origin" id="edit_origin" required
                                    class="w-full px-4 py-2.5 bg-indigo-800 backdrop-blur-sm border border-white/30 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-white/50 text-sm transition-all duration-300">
                                <option value="" class="bg-gray-800">Select Origin</option>
                            </select>
                        </div>

                        <!-- Destination - Changed to SELECT -->
                        <div class="col-span-2">
                            <label class="block text-xs font-medium mb-1 text-white/80">Destination</label>
                            <select name="destination" id="edit_destination" required
                                    class="w-full px-4 py-2.5 bg-indigo-800 backdrop-blur-sm border border-white/30 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-white/50 text-sm transition-all duration-300">
                                <option value="" class="bg-gray-800">Select Destination</option>
                            </select>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-3 mt-6">
                        <button type="button" onclick="closeEditModal()" 
                                class="flex-1 py-3 bg-white/20 backdrop-blur-sm text-white font-semibold text-sm rounded-2xl hover:bg-white/30 transition-all duration-300 border border-white/30">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="flex-1 py-3 bg-white/90 backdrop-blur-sm text-blue-700 font-bold text-sm rounded-2xl shadow-lg hover:bg-white transition-all duration-300 transform hover:scale-105 hover:shadow-xl border border-white/50">
                            Update Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
    
    <!-- Footer -->
    @include('partials.footer')
    
    <!-- AOS JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 80,
        });
    </script>

    <!-- Navbar Scroll Effect -->
    <script>
        // Yeh function hero-trip se copy karo - already exists in your file?
const userCountry = '{{ Auth::user()->country ?? "" }}';

// Update fetchCities to return promise for better control
function fetchCities(country = null, targetSelectId, excludeCountry = null) {
    let url = '/bookings/cities';
    let params = [];
    
    if (country) {
        params.push('country=' + encodeURIComponent(country));
    }
    if (excludeCountry) {
        params.push('exclude_country=' + encodeURIComponent(excludeCountry));
    }
    
    if (params.length > 0) {
        url += '?' + params.join('&');
    }
    
    return fetch(url)
        .then(response => response.json())
        .then(data => {
            const select = document.querySelector(targetSelectId);
            if (!select) return;
            
            select.innerHTML = '<option value="">Select</option>';
            
            if (data.cities && data.cities.length > 0) {
                data.cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city;
                    option.textContent = city;
                    select.appendChild(option);
                });
            } else {
                select.innerHTML += '<option value="" disabled>No cities available</option>';
            }
            
            return data;
        })
        .catch(error => {
            console.error('Error:', error);
            throw error;
        });
}


    const navbar = document.getElementById('navbar');

    if (navbar) {
        function updateNavbar() {
            const scrollPosition = window.scrollY;

            if (scrollPosition > 5) {
                navbar.classList.add('bg-white', 'shadow-lg');
                navbar.classList.remove('bg-transparent');
            } else {
                navbar.classList.remove('bg-white', 'shadow-lg');
                navbar.classList.add('bg-transparent');
            }
        }

        updateNavbar();
        window.addEventListener('scroll', updateNavbar);
    }
    </script>



<script>
// Open Edit Modal with booking data
// Open Edit Modal with booking data
function openEditModal(id, date, triptype, origin, destination) {
    const modal = document.getElementById('editModal');
    const content = document.getElementById('editModalContent');
    
    // Set form action URL
    document.getElementById('editBookingForm').action = `/my-bookings/${id}`;
    
    // Populate form fields
    document.getElementById('edit_date').value = date;
    document.getElementById('edit_triptype').value = triptype;
    
    // Show modal first
    modal.style.visibility = 'visible';
    modal.style.opacity = '1';
    modal.style.backgroundColor = 'rgba(0, 0, 0, 0.6)';
    modal.style.backdropFilter = 'blur(8px)';
    
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 50);
    
    // Fetch cities based on trip type
    const userCountry = '{{ Auth::user()->country ?? "" }}';
    
    if (triptype === 'National') {
        // For National: fetch cities from user's country for both
        fetchCities(userCountry, '#edit_origin').then(() => {
            // After cities loaded, set the selected value
            setTimeout(() => {
                document.querySelector('#edit_origin option[value="' + origin + '"]').selected = true;
            }, 100);
        });
        
        fetchCities(userCountry, '#edit_destination').then(() => {
            setTimeout(() => {
                document.querySelector('#edit_destination option[value="' + destination + '"]').selected = true;
            }, 100);
        });
    } else if (triptype === 'International') {
        // For International: origin from user's country, destination from other countries
        fetchCities(userCountry, '#edit_origin').then(() => {
            setTimeout(() => {
                document.querySelector('#edit_origin option[value="' + origin + '"]').selected = true;
            }, 100);
        });
        
        fetchCities(null, '#edit_destination', userCountry).then(() => {
            setTimeout(() => {
                document.querySelector('#edit_destination option[value="' + destination + '"]').selected = true;
            }, 100);
        });
    }
}

// Handle trip type change in edit modal
function handleTripTypeChange() {
    const tripType = document.getElementById('edit_triptype').value;
    const userCountry = '{{ Auth::user()->country ?? "" }}';
    
    if (tripType === 'National') {
        fetchCities(userCountry, '#edit_origin');
        fetchCities(userCountry, '#edit_destination');
    } else if (tripType === 'International') {
        fetchCities(userCountry, '#edit_origin');
        fetchCities(null, '#edit_destination', userCountry);
    }
}

// Close Edit Modal
function closeEditModal() {
    const modal = document.getElementById('editModal');
    const content = document.getElementById('editModalContent');
    
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.style.visibility = 'hidden';
        modal.style.opacity = '0';
        modal.style.backgroundColor = 'rgba(0, 0, 0, 0)';
        modal.style.backdropFilter = 'blur(0px)';
    }, 400);
}

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('editModal');
        if (modal.style.visibility === 'visible') {
            closeEditModal();
        }
    }
});

// Auto-hide alerts after 5 seconds
setTimeout(() => {
    document.querySelectorAll('.bg-green-500, .bg-blue-500, .bg-yellow-500, .bg-red-500').forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    });
}, 5000);
</script>
</body>
</html>