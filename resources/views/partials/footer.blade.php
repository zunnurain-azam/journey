<footer class="bg-gradient-to-br from-[#1b3f6d] via-[#24518b] to-[#3a6fb3] text-white pt-12 pb-5 rounded-t-[55px]">
    <div class="container max-w-6xl mx-auto px-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10"  
             data-aos="fade-up" 
             data-aos-duration="1000" 
             data-aos-delay="100" 
             data-aos-offset="70">
            <!-- About -->
            <div>
                <h3 class="text-lg mb-5 pb-2.5 relative after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-10 after:h-0.5 after:bg-amber-500">
                    About Blog
                </h3>
                <p class="text-slate-400 mb-4">
                    A blog dedicated to Laravel, PHP, and modern web development practices. We share tutorials, tips, and industry insights.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="inline-flex items-center justify-center w-10 h-10 bg-white/10 rounded-full hover:bg-indigo-500 hover:-translate-y-1 transition-all duration-300 ease-in-out will-change-transform">
                        <i class="fab fa-twitter text-white"></i>
                    </a>
                    <a href="#" class="inline-flex items-center justify-center w-10 h-10 bg-white/10 rounded-full hover:bg-indigo-500 hover:-translate-y-1 transition-all duration-300 ease-in-out will-change-transform">
                        <i class="fab fa-github text-white"></i>
                    </a>
                    <a href="#" class="inline-flex items-center justify-center w-10 h-10 bg-white/10 rounded-full hover:bg-indigo-500 hover:-translate-y-1 transition-all duration-300 ease-in-out will-change-transform">
                        <i class="fab fa-linkedin text-white"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg mb-5 pb-2.5 relative after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-10 after:h-0.5 after:bg-amber-500">
                    Quick Links
                </h3>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">Home</a></li>
                    <li><a href="{{ route('blogs') }}" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">Blog</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">About Us</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">Contact</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div>
                <h3 class="text-lg mb-5 pb-2.5 relative after:content-[''] after:absolute after:left-0 after:bottom-0 after:w-10 after:h-0.5 after:bg-amber-500">
                    Categories
                </h3>
                <ul class="space-y-2.5">
                    <li><a href="#" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">Laravel</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">PHP</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">JavaScript</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">Vue.js</a></li>
                    <li><a href="#" class="text-slate-400 hover:text-white transition-all duration-300 ease-in-out">Testing</a></li>
                </ul>
            </div>
        </div>

        <div class="text-center pt-5 border-t border-white/10 text-slate-400 text-sm">
            <p>© {{ date('Y') }} LaraBlog. All rights reserved. Built with Laravel.</p>
        </div>
    </div>
</footer>