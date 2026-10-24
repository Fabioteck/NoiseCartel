<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Noise Cartel - Hard Sound System Culture')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans antialiased min-h-screen flex flex-col justify-between selection:bg-lime-600 selection:text-black">
    <!-- Header -->
    <header class="border-b border-zinc-800 bg-zinc-900/80 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <img src="{{ asset('img/logo.png') }}" class="h-8 md:h-10 w-auto" alt="Noise Cartel Logo">
            </a>
            <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold tracking-wider uppercase">
                <a href="{{ route('home') }}" class="hover:text-lime-400 transition">Home</a>
                <a href="{{ route('artists.index') }}" class="hover:text-lime-400 transition">Artisti</a>
                <a href="{{ route('news.index') }}" class="hover:text-lime-400 transition">News</a>
                <a href="{{ route('pages.show', 'progetto') }}" class="hover:text-lime-400 transition">Progetto</a>
                <a href="{{ route('pages.show', 'contatti') }}" class="hover:text-lime-400 transition">Contatti</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-lime-400 border border-lime-500 px-3 py-1 rounded-none hover:bg-lime-500 hover:text-black transition shadow-[0_0_15px_rgba(163,230,53,0.4)]">Admin Panel</a>
                @else
                    <a href="{{ route('login') }}" class="text-zinc-400 hover:text-white transition">Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-zinc-800 bg-zinc-900 py-8 text-center text-xs text-zinc-500 font-mono">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; 2026 NOISE CARTEL</p>
        </div>
    </footer>
</body>
</html>
