<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Blog - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Sirf AOS CSS add kiya -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap');
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800">
    <!-- Header -->
    @include('partials.header')
    <!-- Hero Section -->
    @include('partials.hero-blog')

    <!-- Featured Posts -->
    <div class="container max-w-6xl mx-auto px-5">
        <h2 class="text-center text-3xl my-16 relative after:content-[''] after:block after:w-20 after:h-1 after:bg-amber-500 after:mx-auto after:mt-4">Featured Posts</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <!-- All Posts - Sirf yahan animation add ki -->
            @foreach($posts as $post)
            <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300 ease-in-out will-change-transform"
                data-aos="fade-up" 
                data-aos-duration="1000" 
                data-aos-delay="{{ $loop->index * 100}}" data-aos-offset="70">
                
                <div class="h-48 overflow-hidden">
                    <img src="img/{{$post->image}}" alt="Laravel Tips" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500 ease-in-out">
                </div>
                <div class="p-5">
                    <div class="flex gap-4 text-sm text-slate-400 mb-2">
                        <span>{{$post->created_at}}</span>
                    </div>
                    <h3 class="text-xl mb-2 text-slate-800">{{$post->title}}</h3>
                    <p class="text-slate-400 mb-4">{{Str::limit($post->description,20)}}....</p>
                   <a href="{{ route('fullpost', $post->id) }}"
                        class="group relative inline-flex items-center justify-center w-10 h-10 bg-indigo-600 text-white rounded-full overflow-hidden shadow-lg hover:shadow-xl transition-all duration-500 ease-in-out hover:w-32 hover:bg-indigo-700">
                            
                        <!-- Arrow icon (always visible) -->
                        <span class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-xl transition-all duration-500 group-hover:left-4 group-hover:translate-x-20">
                            →
                        </span>
                        
                        <!-- Text (hidden initially, slides in on hover) -->
                        <span class="absolute left-8 opacity-0 translate-x-4 transition-all duration-500 group-hover:opacity-100 group-hover:-translate-x-5 font-medium whitespace-nowrap">
                            Read More
                        </span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Newsletter - Bilkul waisa hi raha -->
        <div class="bg-white p-12 rounded-lg text-center mb-16 shadow-sm" data-aos="fade-up" 
                data-aos-duration="1000" 
                data-aos-delay="100" data-aos-offset="70">
            <h3 class="text-2xl mb-5">Subscribe to our Newsletter</h3>
            <p class="max-w-2xl mx-auto mb-8 text-slate-400">Get the latest articles and news delivered to your inbox every week. No spam, ever.</p>
            <form class="flex max-w-md mx-auto max-sm:flex-col max-sm:gap-2.5">
                <input type="email" placeholder="Your email address" required class="flex-1 px-4 py-3 border border-gray-300 rounded-l-md max-sm:rounded-md text-base focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300 ease-in-out">
                <button type="submit" class="bg-indigo-500 text-white px-5 rounded-r-md max-sm:rounded-md font-semibold hover:bg-indigo-700 hover:-translate-y-0.5 transition-all duration-300 ease-in-out will-change-transform">
                    Subscribe
                </button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    @include('partials.footer')
    
    <!-- Sirf AOS JS add kiya - bilkul sample ki tarah -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
        });
    </script>
    <script>
const navbar = document.getElementById('navbar');
const heroSection = document.querySelector('section.relative'); // your hero section

if (navbar && heroSection) {
    window.addEventListener('scroll', function () {
        const scrollPosition = window.scrollY;
        const heroHeight = heroSection.offsetHeight;
        
        // Ab condition ko change karte hain
        if (scrollPosition > 25) { // 50px scroll hote hi solid ho jayega
            // Solid navbar
            navbar.classList.add('bg-white', 'shadow-lg', 'text-slate-900');
            navbar.classList.remove('text-white', 'bg-transparent');

            // Update links to dark color
            navbar.querySelectorAll('a.font-semibold').forEach(a => {
                a.classList.remove('text-white', 'hover:text-indigo-300');
                a.classList.add('text-slate-800', 'hover:text-indigo-600');
            });

            // Update auth button
            const authLink = navbar.querySelector('a[href*="dashboard"], a[href*="login"]');
            if (authLink) {
                authLink.classList.remove('bg-white/20', 'text-white', 'border-white/30', 'hover:bg-white/30');
                authLink.classList.add('bg-indigo-600', 'text-white', 'hover:bg-indigo-700');
            }
        } else {
            // Back on top → transparent again
            navbar.classList.remove('bg-white', 'shadow-lg', 'text-slate-900');
            navbar.classList.add('text-white', 'bg-transparent');

            navbar.querySelectorAll('a.font-semibold').forEach(a => {
                a.classList.add('text-white', 'hover:text-indigo-300');
                a.classList.remove('text-slate-800', 'hover:text-indigo-600');
            });

            const authLink = navbar.querySelector('a[href*="dashboard"], a[href*="login"]');
            if (authLink) {
                authLink.classList.add('bg-white/20', 'text-white', 'border-white/30', 'hover:bg-white/30');
                authLink.classList.remove('bg-indigo-600', 'text-white', 'hover:bg-indigo-700');
            }
        }
    });
}
</script>
</body>
</html>