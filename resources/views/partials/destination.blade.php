<section class="py-16 md:py-24 bg-gradient-to-b from-slate-50 via-white to-slate-50">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <!-- Section title -->
        <div class="text-center mb-10 md:mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-slate-800 tracking-tight">
                Featured Destinations
            </h2>
            <p class="mt-4 text-lg md:text-xl text-slate-600 max-w-3xl mx-auto">
                Explore breathtaking places captured in twilight magic and natural wonder.
            </p>
        </div>

        <!-- Carousel container -->
        <div class="carousel-wrapper">
            <div class="slide">
                @foreach($featuredDestinations as $index => $dest)
                    <div class="item" style="background-image: url('{{ $dest['image'] }}');">
                        <div class="content">
                            <div class="name">
                                {{ $dest['name'] }}
                            </div>
                            <div class="des">
                                {{ $dest['des'] }}
                            </div>
                            <a href="{{ route('blogs') }}?country={{ Str::slug($dest['name']) }}">
                                <button class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                    See More →
                                </button>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Navigation -->
            <div class="button">
                <button class="prev">❮</button>
                <button class="next">❯</button>
            </div>
        </div>
    </div>
</section>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

   .carousel-wrapper {
    position: relative;
    width: 100%;
    max-width: 1000px;
    height: 500px;
    margin: 0 auto;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 30px 50px #dbdbdb;
    background: #1e293b;          /* ← Add this: dark slate (matches twilight theme) */
    /* or use: background: linear-gradient(to bottom, #334155, #0f172a); for gradient match */
}

    .carousel-wrapper .slide {
        width: 100%;
        height: 100%;
        position: relative;
    }

    .carousel-wrapper .slide .item {
        width: 200px;
        height: 250px;
        position: absolute;
        top: 50%;
        transform: translate(0, -50%);
        border-radius: 20px;
        box-shadow: 0 30px 50px #505050;
        background-position: 50% 50%;
        background-size: cover;
        display: inline-block;
        transition: all 1.5s;
    }

    .slide .item:nth-child(1),
    .slide .item:nth-child(2) {
        top: 0;
        left: 0;
        transform: translate(0, 0);
        border-radius: 0;
        width: 100%;
        height: 100%;
        border-radius: 20px;
        transition: all 1.5s;
    }

    .slide .item:nth-child(3) {
        left: 65%;
        top:65%;
    }
    
    .slide .item:nth-child(4) {
        left: calc(60% + 220px);
        top:65%;
    }
    
    .slide .item:nth-child(5) {
        left: calc(60% + 400px);
        top:65%;
    }

    .slide .item:nth-child(n + 6) {
        left: calc(60% + 660px);
        opacity: 0;
    }

    .item .content {
        position: absolute;
        top: 50%;
        left: 100px;
        width: 400px;
        text-align: left;
        color: #eee;
        transform: translate(0, -50%);
        font-family: system-ui;
        display: none;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        z-index: 10;
    }

    /* Dark overlay for better text visibility */
    .slide .item:nth-child(2)::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 50%, transparent 100%);
        border-radius: 20px;
        pointer-events: none;
        z-index: 1;
    }

    .slide .item:nth-child(2) .content {
        display: block;
        z-index: 2;
    }

    .content .name {
        font-size: 50px;
        text-transform: uppercase;
        font-weight: bold;
        opacity: 0;
        animation: animate 1s ease-in-out 1 forwards;
    }

    .content .des {
        margin-top: 10px;
        margin-bottom: 20px;
        font-size: 18px;
        opacity: 0;
        animation: animate 1s ease-in-out 0.3s 1 forwards;
    }

    .content button {
        padding: 12px 24px;
        border: none;
        cursor: pointer;
        opacity: 0;
        border-radius: 10px;
        background-color: rgba(255, 255, 255, 0.9);
        color: #333;
        font-weight: bold;
        font-size: 16px;
        transition: all 0.5s;
        animation: animate 1s ease-in-out 0.6s 1 forwards;
    }

    .content button:hover {
        background-color: rgb(255, 255, 255);
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    @keyframes animate {
        from {
            opacity: 0;
            transform: translate(0, 100px);
            filter: blur(33px);
        }
        to {
            opacity: 1;
            transform: translate(0);
            filter: blur(0);
        }
    }

    .button {
        display: flex;
        justify-content: center;
        gap: 20px;
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
    }

    .button button {
        width: 45px;
        height: 40px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        margin: 0 5px;
        
        transition: 0.3s;
        background: rgba(0, 0, 0, 0.6);
        font-size: 24px;
        font-weight: bold;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
    }

    .button button:hover {
       
        transform: scale(1.1);
    }
    
    .button button:focus {
        transform: scale(1.1);
    }
    
    .button button:active {
        transform: scale(1.02);
    }

    .next {
        padding: 0 0 0 3px;
    }
    
    .prev {
        padding: 0 3px 0 0;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .carousel-wrapper {
            height: 450px;
        }
        
        .item .content {
            left: 50px;
            width: 350px;
        }
        
        .content .name {
            font-size: 40px;
        }
        
        .slide .item:nth-child(3) {
            left: 55%;
        }
        
        .slide .item:nth-child(4) {
            left: calc(55% + 200px);
        }
        
        .slide .item:nth-child(5) {
            left: calc(55% + 400px);
        }
    }

    @media (max-width: 768px) {
        .carousel-wrapper {
            height: 400px;
        }
        
        .item .content {
            left: 30px;
            width: 280px;
        }
        
        .content .name {
            font-size: 32px;
        }
        
        .content .des {
            font-size: 14px;
        }
        
        .slide .item:nth-child(3) {
            left: 50%;
            width: 160px;
            height: 210px;
        }
        
        .slide .item:nth-child(4) {
            display: none;
        }
        
        .slide .item:nth-child(5) {
            display: none;
        }
        
        .slide .item:nth-child(n + 6) {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .carousel-wrapper {
            height: 350px;
        }
        
        .slide .item:nth-child(3) {
            display: none;
        }
        
        .item .content {
            left: 20px;
            width: 200px;
        }
        
        .content .name {
            font-size: 24px;
        }
        
        .content .des {
            font-size: 12px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const next = document.querySelector('.next');
    const prev = document.querySelector('.prev');
    const slide = document.querySelector('.slide');
    const items = document.querySelectorAll('.item');
    
    if (!next || !prev || !slide || items.length === 0) return;

    // Automatic animation on next click
    next.addEventListener('click', () => {
        const items = document.querySelectorAll('.item');
        if (items.length) {
            slide.appendChild(items[0]);
        }
    });

    // Automatic animation on prev click
    prev.addEventListener('click', () => {
        const items = document.querySelectorAll('.item');
        if (items.length) {
            slide.prepend(items[items.length - 1]);
        }
    });

    // Auto-play (optional)
    // let autoPlay = setInterval(() => {
    //     next.click();
    // }, 5000);

    // // Stop auto-play on hover
    // slide.addEventListener('mouseenter', () => {
    //     clearInterval(autoPlay);
    // });

    // slide.addEventListener('mouseleave', () => {
    //     autoPlay = setInterval(() => {
    //         next.click();
    //     }, 5000);
    // });
});
</script>