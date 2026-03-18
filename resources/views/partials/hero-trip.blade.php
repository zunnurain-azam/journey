{{-- resources/views/partials/hero-trip.blade.php --}}
<main class="min-h-screen pt-24 pb-16 relative overflow-hidden">
    <div class="container max-w-6xl mx-auto px-5">

        {{-- Include Alerts --}}
        @include('partials.alerts')

        <!-- Heading -->
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-center text-indigo-700 mb-4 drop-shadow-lg">
            Start Your Journey!
        </h1>

        <p class="text-xl md:text-2xl font-bold text-center text-slate-700 max-w-4xl mx-auto mb-12 leading-relaxed">
            Choose your <span class="text-red-500">destination</span>, dates, and preferences —<br>
            we'll plan the perfect <span class="text-red-500">trip</span> for you!
        </p>

        <!-- Google Calendar Connection Status -->
        <!-- <div class="max-w-4xl mx-auto mb-6">
            @auth
                <div class="bg-white/90 backdrop-blur-md rounded-xl p-4 shadow-lg">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                        <div class="flex items-center gap-3">
                            <span class="text-lg">📅</span>
                            <span class="font-medium text-gray-700">Google Calendar:</span>
                            @if(Auth::user()->hasGoogleCalendarConnected())
                                <span class="inline-flex items-center gap-1 text-green-600">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Connected
                                </span>
                            @else
                                <span class="text-gray-500">Not Connected</span>
                            @endif
                        </div>
                        
                        @if(!Auth::user()->hasGoogleCalendarConnected())
                            <a href="{{ route('google.redirect') }}" 
                               class="inline-flex items-center gap-2 bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition transform hover:scale-105">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/>
                                </svg>
                                Connect Google Calendar
                            </a>
                        @endif
                    </div>
                </div>
            @endauth
        </div> -->

        <!-- Journey Steps -->
        <div class="mt-8 mb-12 max-w-4xl mx-auto">
            <div class="bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl p-8 text-center">
                <h2 class="text-3xl font-bold text-indigo-700 mb-6">Your Trip Planning Journey</h2>
                <div class="flex flex-col md:flex-row justify-center items-center gap-8">
                    <div class="text-center">
                        <div class="w-14 h-14 mx-auto bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 text-xl font-bold">1</div>
                        <p class="mt-2 font-semibold">Personal Info</p>
                    </div>
                    <div class="hidden md:block w-24 h-0.5 bg-indigo-200"></div>
                    <div class="text-center">
                        <div class="w-14 h-14 mx-auto bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 text-xl font-bold">2</div>
                        <p class="mt-2 font-semibold">Travel Details</p>
                    </div>
                    <div class="hidden md:block w-24 h-0.5 bg-indigo-200"></div>
                    <div class="text-center">
                        <div class="w-14 h-14 mx-auto bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 text-xl font-bold">3</div>
                        <p class="mt-2 font-semibold">Final Plan</p>
                    </div>
                </div>
                <p class="mt-6 text-slate-600">Trip planner, budget calculator, destination guides.</p>
            </div>
        </div>

        <!-- Hero Section -->
        <div id="hero-section" class="relative flex items-center justify-center mt-8 min-h-[400px]">
            <div id="hero-group" class="relative w-80 h-80 md:w-96 md:h-96 flex items-center justify-center">
                <!-- Center Circle – Clickable to Open Modal -->
                <div class="relative z-20 w-48 h-48 md:w-56 md:h-56 rounded-full overflow-hidden 
                            bg-white shadow-2xl ring-8 ring-red-500 transition-transform duration-500 
                            cursor-pointer hover:scale-105 hover:ring-red-600"
                     onclick="openModal()">
                    <img src="{{ asset('img/trip.png') }}"
                         class="w-full h-full object-contain opacity-30 -translate-x-3 translate-y-2"
                         alt="Plan your trip">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <h3 class="text-3xl md:text-4xl font-bold text-indigo-700 text-center px-2 drop-shadow-lg">
                            Plan Your <br><span class="text-red-500">Trip</span>
                        </h3>
                    </div>
                </div>

                <!-- Images - Initially stacked behind center circle -->
                <div id="img1" class="absolute w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden shadow-xl ring-4 ring-white transition-all duration-1000 ease-out transform z-10">
                    <img src="{{ asset('img/img1.jpg') }}" class="w-full h-full object-cover">
                </div>
                <div id="img2" class="absolute w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden shadow-xl ring-4 ring-white transition-all duration-1000 ease-out transform z-10">
                    <img src="{{ asset('img/img2.webp') }}" class="w-full h-full object-cover">
                </div>
                <div id="img3" class="absolute w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden shadow-xl ring-4 ring-white transition-all duration-1000 ease-out transform z-10">
                    <img src="{{ asset('img/img3.webp') }}" class="w-full h-full object-cover">
                </div>
                <div id="img4" class="absolute w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden shadow-xl ring-4 ring-white transition-all duration-1000 ease-out transform z-10">
                    <img src="{{ asset('img/img4.webp') }}" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        <!-- Trip Booking Modal -->
        <div id="trip-modal" 
             class="fixed inset-0 z-50 flex items-center justify-center transition-all duration-500 ease-out"
             style="background-color: rgba(0, 0, 0, 0); backdrop-filter: blur(0px); visibility: hidden; opacity: 0;"
             onclick="if(event.target === this) closeModal()">
             
            <div class="relative w-full max-w-[420px] mx-4 transform transition-all duration-500 ease-out scale-95 opacity-0" 
                 id="modal-content">
                
                <div class="relative backdrop-blur-xl bg-gradient-to-br from-blue-600 to-blue-800/30 rounded-3xl shadow-2xl border border-white/30 p-5 text-white overflow-hidden">
                    
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[320px] h-[320px] bg-blue-500 rounded-full opacity-20 blur-3xl animate-pulse"></div>
                    
                    <div class="relative z-10">
                        <!-- Timeline Steps -->
                        <div class="flex items-center justify-between mb-5">
                            <div class="text-center">
                                <div class="w-8 h-8 mx-auto bg-white/30 backdrop-blur-sm rounded-full flex items-center justify-center text-base font-bold border border-white/40">1</div>
                                <p class="mt-1 text-xs font-medium text-white/90">Travel Details</p>
                            </div>
                            <div class="flex-1 h-0.5 mx-2 bg-white/30 relative">
                                <div class="absolute inset-0 bg-white w-1/3 rounded-full"></div>
                            </div>
                            <div class="text-center">
                                <div class="w-8 h-8 mx-auto bg-white/30 backdrop-blur-sm rounded-full flex items-center justify-center text-base font-bold border border-white/40">2</div>
                                <p class="mt-1 text-xs font-medium text-white/90">Book Trip</p>
                            </div>
                            <div class="flex-1 h-0.5 mx-2 bg-white/30"></div>
                            <div class="text-center">
                                <div class="w-8 h-8 mx-auto bg-white/30 backdrop-blur-sm rounded-full flex items-center justify-center text-base font-bold border border-white/40">3</div>
                                <p class="mt-1 text-xs font-medium text-white/90">Onboard</p>
                            </div>
                        </div>

                        <!-- Booking Form -->
                        <form id="booking-form" action="{{ route('bookings.store') }}" method="POST">
                            @csrf

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium mb-1 text-white/80">Date</label>
                                    <input type="date" name="date" value="{{ old('date') }}" required
                                           class="w-full px-4 py-2.5 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50 text-sm transition-all duration-300 @error('date') border-red-300 @enderror">
                                    @error('date')
                                        <p class="text-xs text-red-200 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium mb-1 text-white/80">Trip Type</label>
                                    <select name="triptype" id="triptype" required
                                            class="w-full px-4 py-2.5 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-white/50 text-sm transition-all duration-300 @error('triptype') border-red-300 @enderror">
                                        <option value="" class="bg-gray-800">Select Trip Type</option>
                                        <option value="National" {{ old('triptype') == 'National' ? 'selected' : '' }} class="bg-gray-800">National</option>
                                        <option value="International" {{ old('triptype') == 'International' ? 'selected' : '' }} class="bg-gray-800">International</option>
                                    </select>
                                    @error('triptype')
                                        <p class="text-xs text-red-200 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium mb-1 text-white/80">Origin</label>
                                    <select name="origin" id="origin" required
                                            class="w-full px-4 py-2.5 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-white/50 text-sm transition-all duration-300 @error('origin') border-red-300 @enderror">
                                        <option value="" class="bg-gray-800">Select Origin</option>
                                    </select>
                                    @error('origin')
                                        <p class="text-xs text-red-200 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium mb-1 text-white/80">Destination</label>
                                    <select name="destination" id="destination" required
                                            class="w-full px-4 py-2.5 bg-white/20 backdrop-blur-sm border border-white/30 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-white/50 text-sm transition-all duration-300 @error('destination') border-red-300 @enderror">
                                        <option value="" class="bg-gray-800">Select Destination</option>
                                    </select>
                                    @error('destination')
                                        <p class="text-xs text-red-200 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" 
                                    class="mt-6 w-full py-3.5 bg-white/90 backdrop-blur-sm text-red-700 font-bold text-base rounded-2xl shadow-lg hover:bg-white transition-all duration-300 transform hover:scale-105 hover:shadow-xl border border-white/50">
                                Book My Trip
                            </button>
                        </form>

                        <!-- Google Calendar Quick Connect (inside modal) -->
                        @auth
                            @if(!Auth::user()->hasGoogleCalendarConnected())
                                <div class="mt-4 text-center">
                                    <p class="text-xs text-white/70 mb-2">Want to save trips to your calendar?</p>
                                    <a href="{{ route('google.redirect') }}" 
                                       class="inline-block bg-white/20 backdrop-blur-sm text-white px-4 py-2 rounded-lg text-sm hover:bg-white/30 transition border border-white/30">
                                        🔗 Connect Google Calendar
                                    </a>
                                </div>
                            @else
                                <div class="mt-3 text-center">
                                    <span class="inline-flex items-center gap-1 text-xs text-green-300">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        Google Calendar Connected
                                    </span>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
#img1, #img2, #img3, #img4 {
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

#img1.fan-out {
    transform: translate(-510px, -50%) !important;
}

#img2.fan-out {
    transform: translate(-330px, -50%) !important;
}

#img3.fan-out {
    transform: translate(170px, -50%) !important;
}

#img4.fan-out {
    transform: translate(350px, -50%) !important;
}

@media (max-width: 768px) {
    #img1.fan-out {
        transform: translate(-250px, -50%) !important;
    }
    
    #img2.fan-out {
        transform: translate(-150px, -50%) !important;
    }
    
    #img3.fan-out {
        transform: translate(50px, -50%) !important;
    }
    
    #img4.fan-out {
        transform: translate(150px, -50%) !important;
    }
}

#trip-modal {
    transition: background-color 0.5s ease, backdrop-filter 0.5s ease, visibility 0.5s ease, opacity 0.5s ease;
}

#trip-modal .scale-95 {
    transition: transform 0.5s ease-out, opacity 0.5s ease-out;
}

@keyframes pulse {
    0%, 100% {
        opacity: 0.2;
        transform: translate(-50%, -50%) scale(1);
    }
    50% {
        opacity: 0.3;
        transform: translate(-50%, -50%) scale(1.05);
    }
}

.animate-pulse {
    animation: pulse 3s ease-in-out infinite;
}

select option {
    background-color: #1e3a8a;
    color: white;
    padding: 10px;
}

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
    animation: fadeIn 0.3s ease-out;
}

.bg-green-500, .bg-blue-500, .bg-yellow-500, .bg-red-500 {
    transition: all 0.3s ease;
}
.bg-green-500:hover, .bg-blue-500:hover, .bg-yellow-500:hover, .bg-red-500:hover {
    transform: translateX(5px);
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.3);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hero = document.getElementById('hero-section');
    const img1 = document.getElementById('img1');
    const img2 = document.getElementById('img2');
    const img3 = document.getElementById('img3');
    const img4 = document.getElementById('img4');
    
    [img1, img2, img3, img4].forEach(img => {
        if(img) img.classList.remove('fan-out');
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                img1.classList.add('fan-out');
                img2.classList.add('fan-out');
                img3.classList.add('fan-out');
                img4.classList.add('fan-out');
            } else {
                img1.classList.remove('fan-out');
                img2.classList.remove('fan-out');
                img3.classList.remove('fan-out');
                img4.classList.remove('fan-out');
            }
        });
    }, { threshold: 0.3 });

    if(hero) {
        observer.observe(hero);
    }
});

        function openModal() {
            const modal = document.getElementById('trip-modal');
            const content = document.getElementById('modal-content');
            
            modal.style.visibility = 'visible';
            modal.style.opacity = '1';
            modal.style.backgroundColor = 'rgba(0, 0, 0, 0.6)';
            modal.style.backdropFilter = 'blur(8px)';
            
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 50);
            
            @auth
                fetchCities('{{ Auth::user()->country ?? "" }}', '#origin');
            @else
                alert('Please login to book a trip and see available destinations!');
                closeModal();
                window.location.href = '{{ route("login") }}';
            @endauth
        }

        function closeModal() {
            const modal = document.getElementById('trip-modal');
            const content = document.getElementById('modal-content');
            
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.style.visibility = 'hidden';
                modal.style.opacity = '0';
                modal.style.backgroundColor = 'rgba(0, 0, 0, 0)';
                modal.style.backdropFilter = 'blur(0px)';
            }, 400);
        }

        const userCountry = '{{ Auth::user()->country ?? "" }}';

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
            
            fetch(url)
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
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        document.getElementById('triptype')?.addEventListener('change', function() {
            const tripType = this.value;

            if (tripType === 'National') {
                fetchCities(userCountry, '#origin');
                fetchCities(userCountry, '#destination');
            } else if (tripType === 'International') {
                fetchCities(userCountry, '#origin');
                fetchCities(null, '#destination', userCountry);
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('trip-modal');
                if (modal.style.visibility === 'visible') {
                    closeModal();
                }
            }
        });

        setTimeout(() => {
            document.querySelectorAll('.bg-green-500, .bg-blue-500, .bg-yellow-500, .bg-red-500').forEach(alert => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
        </script>