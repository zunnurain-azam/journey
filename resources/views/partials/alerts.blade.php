{{-- resources/views/partials/alerts.blade.php --}}

@if(session('success'))
    <div class="bg-green-500 text-white p-4 rounded-lg mb-4 shadow-lg animate-fade-in relative overflow-hidden">
        <div class="absolute top-0 left-0 w-2 h-full bg-green-700"></div>
        <div class="pl-4">
            {!! session('success') !!}
        </div>
        <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-white hover:text-green-200">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif

@if(session('info'))
    <div class="bg-blue-500 text-white p-4 rounded-lg mb-4 shadow-lg animate-fade-in relative overflow-hidden">
        <div class="absolute top-0 left-0 w-2 h-full bg-blue-700"></div>
        <div class="pl-4">
            {!! session('info') !!}
        </div>
        <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-white hover:text-blue-200">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif

@if(session('warning'))
    <div class="bg-yellow-500 text-white p-4 rounded-lg mb-4 shadow-lg animate-fade-in relative overflow-hidden">
        <div class="absolute top-0 left-0 w-2 h-full bg-yellow-700"></div>
        <div class="pl-4">
            {!! session('warning') !!}
        </div>
        <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-white hover:text-yellow-200">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-500 text-white p-4 rounded-lg mb-4 shadow-lg animate-fade-in relative overflow-hidden">
        <div class="absolute top-0 left-0 w-2 h-full bg-red-700"></div>
        <div class="pl-4">
            {!! session('error') !!}
        </div>
        <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-white hover:text-red-200">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif

@if(session('success_calendar'))
    <div class="bg-green-500 text-white p-4 rounded-lg mb-4 shadow-lg animate-fade-in relative overflow-hidden">
        <div class="absolute top-0 left-0 w-2 h-full bg-green-700"></div>
        <div class="pl-4">
            {!! session('success_calendar') !!}
            @if(session('calendar_link'))
                <div class="mt-3">
                    <a href="{{ session('calendar_link') }}" target="_blank" 
                       class="inline-block bg-white text-green-700 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-green-100 transition">
                        📅 View in Google Calendar
                    </a>
                </div>
            @endif
        </div>
        <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-white hover:text-green-200">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif

{{-- Validation Errors --}}
@if($errors->any())
    <div class="bg-red-500 text-white p-4 rounded-lg mb-4 shadow-lg animate-fade-in">
        <div class="font-bold mb-2">❌ Please fix the following errors:</div>
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif