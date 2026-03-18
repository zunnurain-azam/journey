<!-- Header -->
<header id="navbar" 
        class="fixed top-0 left-0 right-0 z-[100] transition-all duration-500 ease-in-out
               {{ request()->routeIs('trip') ? 'text-slate-900' : 'text-white bg-transparent' }}">
    <div class="container max-w-6xl mx-auto px-5">
        <nav class="flex justify-between items-center py-4">
            <!-- Logo -->
            <a href="{{ route('home') }}" 
               class="text-2xl md:text-3xl font-bold drop-shadow-lg transition-colors duration-500
                      {{ request()->routeIs('trip') ? 'text-slate-900' : 'text-white' }}">
                <span class="text-amber-500">Journey.</span>
            </a>

            <!-- Centered links -->
            <div class="hidden md:flex gap-8 items-center nav-links">
                <a href="{{ route('home') }}" 
                   class="font-semibold transition-colors duration-300
                          {{ request()->routeIs('home') ? 'underline underline-offset-4 decoration-2' : '' }}
                          {{ request()->routeIs('trip') || request()->routeIs('my.bookings') ? 'text-slate-900 hover:text-indigo-600' : 'text-white hover:text-indigo-300' }}">
                    Home
                </a>

                <a href="{{ route('blogs') }}" 
                   class="font-semibold transition-colors duration-300
                          {{ request()->routeIs('blogs') ? 'underline underline-offset-4 decoration-2' : '' }}
                          {{ request()->routeIs('trip') || request()->routeIs('my.bookings') ? 'text-slate-900 hover:text-indigo-600' : 'text-white hover:text-indigo-300' }}">
                    Blog
                </a>

                <a href="#" class="font-semibold transition-colors duration-300
                                   {{ request()->routeIs('trip') || request()->routeIs('my.bookings') ? 'text-slate-900 hover:text-indigo-600' : 'text-white hover:text-indigo-300' }}">
                    About
                </a>

                <a href="#" class="font-semibold transition-colors duration-300
                                   {{ request()->routeIs('trip') || request()->routeIs('my.bookings') ? 'text-slate-900 hover:text-indigo-600' : 'text-white hover:text-indigo-300' }}">
                    Contact
                </a>
            </div>

            <!-- Auth / User Info -->
            <div class="flex items-center gap-4">
                @auth
                    <!-- User Name + Dropdown -->
                    <div class="relative group">
                        <button id="auth-button"
                                class="flex items-center gap-2 px-4 py-2 
                                       {{ request()->routeIs('trip') ? 'bg-indigo-600/90 text-white border border-indigo-700 hover:bg-indigo-700' : 'bg-indigo-600 text-white hover:bg-indigo-700' }} 
                                       rounded-full transition-all duration-300">
                            <span class="font-medium">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown -->
                        <div class="absolute right-0 mt-2 w-56 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <div class="py-1">
                                {{-- Profile Link --}}
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span>Profile</span>
                                    </div>
                                </a>

                                {{-- ✅ MY BOOKINGS LINK - YEH ADD KIYA HAI --}}
                                <a href="{{ route('my.bookings')}}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                        </svg>
                                        <span>My Bookings</span>
                                    </div>
                                </a>

                                {{-- Divider --}}
                                <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                                {{-- Logout Form --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <span>Log Out</span>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" 
                       id="login-button"
                       class="px-5 py-2 rounded-full transition-all duration-300
                              {{ request()->routeIs('trip') ? 'bg-indigo-600 text-white hover:bg-indigo-700' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                        Login
                    </a>
                @endauth
            </div>
        </nav>
    </div>
</header>