<section class="relative min-h-screen bg-cover bg-center bg-no-repeat text-white flex items-center justify-center overflow-hidden z-20"
         style="background-image: url('{{ asset('img/smoke.png') }}');">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#1b3f6d] via-[#24518b] to-[#3a6fb3]"></div>

    <!-- Main content -->
    <div class="relative z-10 container max-w-7xl mx-auto px-6 lg:px-12 py-16 md:py-24 flex flex-col items-center gap-12 md:gap-16 mt-12 md:mt-24 lg:mt-2">
        <!-- Text content -->
        <div class="text-center max-w-4xl" data-aos="fade-up" data-aos-duration="1000">
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-2 tracking-tight">
                Start Your  <span class="text-amber-500">Journey</span> With Us
            </h1>
            <p class="text-xl md:text-xl opacity-90 mb-10 max-w-2xl mx-auto">
                Explore stunning landscapes, wildlife adventures, hiking trails, and the beauty of untouched nature.
            </p>
        </div>

        <!-- Horizontal Carousel Cards -->
        <div class="w-full max-w-5xl" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="400">
            <div class="swiper heroCardsSwiper">
                <div class="swiper-wrapper flex items-center justify-center">
                    @foreach($heroCards as $index => $card)
                       <?php
                            // Dynamic classes based on position (for width, tilt, AOS delay, etc.)
                            $widthClass = ($index === 0 || $index === 4) ? '!w-56 md:!w-60 lg:!w-64' : (($index === 1 || $index === 3) ? '!w-64 md:!w-72 lg:!w-80' : '!w-80 md:!w-96 lg:!w-[420px]');
                            $heightClass = ($index === 0 || $index === 4) ? 'h-56 md:h-60 lg:h-64' : (($index === 1 || $index === 3) ? 'h-64 md:h-72' : 'h-72 md:h-80 lg:h-[350px]');
                            $tiltY = ($index === 0) ? '8deg' : (($index === 1) ? '4deg' : (($index === 3) ? '-4deg' : (($index === 4) ? '-8deg' : '0deg')));
                            $tiltX = ($index === 4) ? '0.4deg' : (($index === 3) ? '-0.1deg' : '0deg');
                            
                            // ✅ Modified: index 3 ke liye 'fade-up' (bottom to top), baaki ke liye normal
                            $aosEffect = ($index === 2) ? 'fade-up' : (($index <= 1) ? 'fade-right' : 'fade-left');
                            
                            $aosDelay = [900, 700, 500, 700, 900][$index] ?? 500;
                        ?>
                        <div class="swiper-slide {{$widthClass}} group" data-aos="{{$aosEffect}}" data-aos-delay="{{$aosDelay}}">
                            <div class="relative rounded-3xl overflow-hidden shadow-2xl transition-all duration-300 border border-white/20 bg-white/10 backdrop-blur-sm
                                        [transform:perspective(100px)_rotateY({{$tiltY}})_rotateX({{$tiltX}})]
                                        group-hover:[transform:perspective(100px)_rotateY(0deg)_rotateX(0deg)_scale(1.05)]
                                        group-hover:shadow-3xl group-hover:z-50">
                                <img src="{{ $card->image_url }}" alt="{{ $card->title }}" class="w-full {{$heightClass}} object-cover transition-transform duration-300 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                                <div class="absolute bottom-4 left-4 text-white">
                                    <h4 class="text-base md:text-lg font-bold">{{ $card->title }}</h4>
                                    <p class="text-xs md:text-sm opacity-90">{{ $card->subtitle }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom shadow -->
<style>
    .hover\:shadow-3xl:hover {
        box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.5);
    }
    .heroCardsSwiper .group > div {
    transition: transform 0.6s ease-out, box-shadow 0.6s ease-out, z-index 0.1s;  /* smooth hover aur return */
}
.heroCardsSwiper .group:hover > div {
    transform: perspective(100px) rotateY(0deg) rotateX(0deg) scale(1.08) !important;
    box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.6) !important;
    z-index: 50 !important;
}

/* Yeh ensure karega ki mouse leave par bhi transition smoothly wapis aaye */
.heroCardsSwiper .group > div {
    will-change: transform;  /* GPU acceleration for smoother animation */
}
   .heroCardsSwiper .group.hover-active {
        z-index: 999 !important;
        transform: perspective(100px) rotateY(0deg) rotateX(0deg) scale(1.08) !important;
        box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.6) !important;
    }

    /* Existing hover ko override karne ke liye */
    .heroCardsSwiper .group:hover {
        z-index: 999 !important;
    }
</style>

<!-- Swiper Initialization -->
<script>
    const heroSwiper = new Swiper('.heroCardsSwiper', {
        effect: 'coverflow',
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: 'auto',
        loop: true,
        speed: 800,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
            pauseOnMouseEnter: true
        },
        coverflowEffect: {
            rotate: 0,
            stretch: -30, // Reduced for better spacing
            depth: 150,    // Reduced for better visibility
            modifier: 1,
            slideShadows: false,
        },
    });

    const heroSwiper = new Swiper('.heroCardsSwiper', {
        // ... aapka existing config ...
        on: {
            init: function () {
                // Initial setup
            },
            slideChange: function () {
                // Optional: reset z-index on change
            },
        }
    });

    // Hover par active slide ko bring to front (z-index + scale adjust)
    document.querySelectorAll('.heroCardsSwiper .group').forEach(card => {
        card.addEventListener('mouseenter', function () {
            // Pause autoplay temporarily
            heroSwiper.autoplay.stop();

            // Remove previous active/hover classes
            document.querySelectorAll('.heroCardsSwiper .group').forEach(c => {
                c.classList.remove('hover-active');
            });

            // Add active class to this card
            this.classList.add('hover-active');

            // Optional: slide ko center mein laao (smooth feel)
            const slideIndex = Array.from(this.closest('.swiper-slide').parentNode.children).indexOf(this.closest('.swiper-slide'));
            heroSwiper.slideTo(slideIndex, 400); // 400ms transition
        });

        card.addEventListener('mouseleave', function () {
            // Resume autoplay
            heroSwiper.autoplay.start();

            // Remove hover class
            this.classList.remove('hover-active');
        });
    });
</script>