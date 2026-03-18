<!-- Compact Travel Hero Section -->
<section class="relative py-12 md:py-16 overflow-hidden bg-white">
    <div class="relative z-10 container max-w-5xl mx-auto px-4 lg:px-6">
        <div class="grid lg:grid-cols-2 gap-6 lg:gap-10 items-center">
            <!-- Left: Text Content -->
            <div class="text-center lg:text-left order-2 lg:order-1" data-aos="fade-right" data-aos-duration="1500">
                <h1 class="text-2xl md:text-3xl lg:text-4xl font-black text-black leading-tight tracking-tight drop-shadow-lg">
                    DISCOVER THE WORLD WITH <span class="text-amber-500">JOURNEY</span> <br>PERFECTLY PLANNED TRIPS,<span class="text-amber-500"> NEAR OR FAR</span>
                </h1>
                <a href="#"
                onclick="handleTripClick()"
                   class="mt-8 inline-flex items-center px-8 py-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-orange-700 text-white font-bold text-lg rounded-full shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-indigo-300">
                    <span>Start Trip</span>
                    <svg class="ml-3 w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

            <!-- Right: Image Container (Parent) -->
            <div class="relative order-1 lg:order-2" style="min-height: 400px;">
                <!-- Background Image Container -->
                <div class="relative rounded-2xl overflow-hidden shadow-xl bg-gray-100" 
                     style="width: 360px; height: 400px;">
                    <img src="{{ asset('img/sky.jpg') }}" 
                         alt="Background Sky" 
                         class="w-full h-full object-cover">
                </div>
                
                <!-- White Rectangle -->
                <div class="absolute top-0 w-64 md:w-68 lg:w-72 h-full bg-white z-30"
                     style="left: 361px;">
                </div>

                <!-- Airplane PNG with AOS Diagonal Slide -->
                <img src="{{ asset('img/airplane.png') }}" 
                     alt="Airplane" 
                     class="absolute object-contain"  
                     data-aos="custom-diagonal"                 
                     data-aos-duration="2300"
                     data-aos-delay="300"                       
                     data-aos-once="true"
                     data-aos-easing="ease-out-cubic"
                     style="
                        width: 700px;
                        height: auto;
                        top: 50px;
                        left: -90px;
                        z-index: 20;
                     ">
            </div>
        </div>
    </div>
</section>

<style>
/* Remove any inline transform from the image itself */

/* Custom AOS animation - RIGHT TO LEFT DIAGONAL */
[data-aos="custom-diagonal"] {
    opacity: 1;
    transform: translate(300px, 100px) rotate(-5deg) scale(0.9);  /* Start: right se bahar */
    transition-property: opacity, transform;
}

[data-aos="custom-diagonal"].aos-animate {
    opacity: 1;
    transform: translate(0, 0) rotate(-5deg) scale(1);  /* End: final position */
}

/* Ensure smooth transition */
[data-aos][data-aos][data-aos-easing="ease-out-cubic"] {
    transition-timing-function: cubic-bezier(0.215, 0.610, 0.355, 1);
}
</style>

<script>
    // Handle click on Start Trip button or Center Circle
function handleTripClick() {
    @auth
        // User logged in → open modal
        window.location.href = "{{ route('trip') }}"
        
    @else
        // User NOT logged in → redirect to login with redirect back to current page
        const redirectUrl = encodeURIComponent(window.location.href);
        window.location.href = "{{ route('login') }}?redirect=" + redirectUrl;
    @endauth
}

// Make sure AOS is initialized
document.addEventListener('DOMContentLoaded', function() {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            once: true,           // Sirf ek baar animate ho
            offset: 50,           // Thoda pehle trigger ho
            disable: false,       // Mobile par bhi chale
            startEvent: 'DOMContentLoaded',
            initClassName: 'aos-init',
            animatedClassName: 'aos-animate'
        });
    } else {
        console.error('AOS library not loaded! Make sure to include AOS CSS and JS');
    }
});
</script>

<!-- AOS ke liye required CSS aur JS include karna na bhoolen -->
<!-- Add these in your main layout if not already present -->
<!--
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
-->