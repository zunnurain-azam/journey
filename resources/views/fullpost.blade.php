<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} | Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap');
        body {
            font-family: 'Nunito', sans-serif;
        }
        /* Prose overrides for better readability */
        .prose h1, .prose h2, .prose h3 { color: #1e293b; }
        .prose p { color: #334155; line-height: 1.75; }
        .prose a { color: #4f46e5; }
        .prose a:hover { color: #4338ca; text-decoration: underline; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Header (same as home page) -->
    @include('partials.header')

    <!-- Single Post Content -->
    <article class="container max-w-4xl mx-auto px-5 py-12">
        <!-- Post Header -->
        <header class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4 leading-tight">
                {{ $post->title }}
            </h1>
            <div class="flex items-center justify-center text-slate-500 text-sm gap-4">
                <span>Published on {{ $post->created_at->format('F j, Y') }}</span>
                <span>•</span>
                <span>5 min read</span> <!-- Static for now, dynamic bana sakte ho -->
            </div>
        </header>

        <!-- Featured Image (Hero style) -->
        @if($post->image)
            <div class="mb-12 rounded-2xl overflow-hidden shadow-2xl">
                <img 
                    src="{{ asset('img/' . $post->image) }}" 
                    alt="{{ $post->title }}" 
                    class="w-full h-auto object-cover max-h-[500px] transition-transform duration-700 hover:scale-105"
                >
            </div>
        @endif

        <!-- Main Content -->
        <div class="prose prose-lg prose-indigo max-w-none mb-16">
            {!! $post->description !!}
        </div>

        <!-- Share Buttons -->
        <div class="flex justify-center gap-6 mb-16">
            <a href="#" class="text-slate-500 hover:text-indigo-600 transition-colors duration-300">
                <i class="fab fa-twitter text-2xl"></i>
            </a>
            <a href="#" class="text-slate-500 hover:text-indigo-600 transition-colors duration-300">
                <i class="fab fa-facebook text-2xl"></i>
            </a>
            <a href="#" class="text-slate-500 hover:text-indigo-600 transition-colors duration-300">
                <i class="fab fa-linkedin text-2xl"></i>
            </a>
        </div>

        <!-- Back to Blog -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-semibold transition-all duration-300">
                <i class="fas fa-arrow-left"></i>
                Back to All Posts
            </a>
        </div>
    </article>

    <!-- Footer (same as home) -->
    @include('partials.footer')

</body>
</html>