<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Your Trip | Journey</title>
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
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

    <!-- Header -->
    @include('partials.header')

    @if(session('status'))
    <div class="fixed top-24 right-6 z-50">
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

            {{ session('status') }}

            <button @click="show=false" class="ml-2 font-bold">×</button>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    @include('partials.hero-trip')
    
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
</body>
</html>