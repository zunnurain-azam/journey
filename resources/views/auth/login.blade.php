<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input 
                id="email" 
                class="block mt-1 w-full" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus 
                autocomplete="username" 
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input 
                id="password" 
                class="block mt-1 w-full" 
                type="password" 
                name="password" 
                required 
                autocomplete="current-password" 
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        
        <div class="mt-5 flex items-center justify-between flex-wrap gap-4">
            <label for="remember_me" class="inline-flex items-center">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-800 dark:border-gray-600" 
                    name="remember"
                >
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">
                    {{ __('Remember me') }}
                </span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 hover:underline whitespace-nowrap" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="mt-6 mb-4">
            <x-primary-button class="w-full justify-center py-2.5">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <!-- Divider + Google + Register -->
        <div class="mt-8">
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-3 bg-white dark:bg-gray-900 text-gray-500 dark:text-gray-400">
                        or
                    </span>
                </div>
            </div>

            <!-- Google Button -->
            <div class="mt-6 mb-4">
                <a href="{{ route('google.login') }}"
                   class="w-full flex items-center justify-center gap-3 px-5 py-3.5 
                          bg-white dark:bg-gray-800 
                          border border-gray-300 dark:border-gray-600 
                          rounded-lg shadow-sm 
                          hover:shadow-md hover:border-gray-400 dark:hover:border-gray-500 
                          transition-all duration-200 
                          active:scale-[0.98]">
                    
                    <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.73 1.22 9.24 3.61l6.88-6.88C35.64 2.36 30.2 0 24 0 14.82 0 6.73 5.3 2.69 13l8.06 6.26C12.84 13.13 17.96 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.5 24.5c0-1.64-.14-3.21-.4-4.73H24v9h12.7c-.55 2.96-2.21 5.47-4.71 7.16l7.26 5.64C43.98 37.5 46.5 31.5 46.5 24.5z"/>
                        <path fill="#FBBC05" d="M10.75 28.74a14.5 14.5 0 010-9.48L2.69 13a24 24 0 000 22l8.06-6.26z"/>
                        <path fill="#34A853" d="M24 48c6.2 0 11.4-2.05 15.2-5.57l-7.26-5.64c-2.02 1.36-4.6 2.16-7.94 2.16-6.04 0-11.16-3.63-13.25-8.76L2.69 35C6.73 42.7 14.82 48 24 48z"/>
                    </svg>

                    <span class="text-base font-medium text-gray-700 dark:text-gray-200">
                        Sign in with Google
                    </span>
                </a>
            </div>

            <!-- Register Link -->
            <div class="mt-5 text-center text-sm">
                <span class="text-gray-600 dark:text-gray-400">
                    Don't have an account?
                </span>
                <a href="{{ route('register') }}"
                   class="ms-1 font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                    {{ __('Register') }}
                </a>
            </div>
        </div>

    </form>
</x-guest-layout>