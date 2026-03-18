<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight animate-fade-in">
            @if(Auth::check() && Auth::user()->usertype=='admin')
            {{ __('Admin Dashboard') }}
            @else
            {{ __('User Dashboard') }}
            @endif
        </h2>
    </x-slot>

    @section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg animate-scale-in delay-200">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in As user!") }}
                </div>
            </div>
        </div>
    </div>
    @endsection
    </x-app-layout>
