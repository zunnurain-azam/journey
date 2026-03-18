<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap');
        body { font-family: 'Nunito', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-900">

    <!-- Header -->
    @include('partials.header')

    <!-- Hero / Welcome Section -->
    @include('partials.hero-home', ['heroCards' => $heroCards])

    <!-- Simple placeholder content – replace this later -->
    @include('partials.destination')

    <!-- New Travel Hero Section (Airplane effect) -->
    @include('partials.travel-hero')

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
    
    <script>
        const navbar = document.getElementById('navbar');
        
        if (navbar) {
            window.addEventListener('scroll', function () {
                const scrollPosition = window.scrollY;
                
                if (scrollPosition > 5) {
                    // Solid navbar - Remove transparent classes, add solid
                    navbar.classList.remove('bg-transparent');
                    navbar.classList.add('bg-white', 'shadow-lg', 'text-slate-900');
                    
                    // Update text color for links
                    navbar.querySelectorAll('a.font-semibold').forEach(a => {
                        a.classList.remove('text-white', 'hover:text-indigo-300');
                        a.classList.add('text-slate-800', 'hover:text-indigo-600');
                    });
                    
                    // Update auth button - Keep it indigo always
                    const authButton = document.getElementById('auth-button');
                    if (authButton) {
                        authButton.classList.remove('bg-white/20', 'border-white/30', 'hover:bg-white/30');
                        authButton.classList.add('bg-indigo-600', 'text-white', 'border-indigo-700', 'hover:bg-indigo-700');
                    }
                    
                    // Update login button
                    const loginButton = document.getElementById('login-button');
                    if (loginButton) {
                        loginButton.classList.remove('bg-white/20', 'hover:bg-white/30');
                        loginButton.classList.add('bg-indigo-600', 'text-white', 'hover:bg-indigo-700');
                    }
                } else {
                    // Top of page - Transparent navbar
                    navbar.classList.remove('bg-white', 'shadow-lg', 'text-slate-900');
                    navbar.classList.add('bg-transparent', 'text-white');
                    
                    // Update text color for links
                    navbar.querySelectorAll('a.font-semibold').forEach(a => {
                        a.classList.remove('text-slate-800', 'hover:text-indigo-600');
                        a.classList.add('text-white', 'hover:text-indigo-300');
                    });
                    
                    // Auth button remains indigo
                    const authButton = document.getElementById('auth-button');
                    if (authButton) {
                        authButton.classList.remove('bg-white/20', 'border-white/30', 'hover:bg-white/30');
                        authButton.classList.add('bg-indigo-600', 'text-white', 'border-indigo-700', 'hover:bg-indigo-700');
                    }
                    
                    // Login button remains indigo
                    const loginButton = document.getElementById('login-button');
                    if (loginButton) {
                        loginButton.classList.remove('bg-white/20', 'hover:bg-white/30');
                        loginButton.classList.add('bg-indigo-600', 'text-white', 'hover:bg-indigo-700');
                    }
                }
            });
        }
    </script>
</body>
</html>