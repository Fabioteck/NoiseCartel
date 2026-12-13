<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Noise Cartel - Hard Sound System Culture</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Space Mono', monospace; background-color: #000; }
        </style>
    </head>
    <body class="font-mono text-gray-100 bg-black antialiased selection:bg-lime-600 selection:text-black min-h-screen flex flex-col justify-between relative overflow-x-hidden">
        <!-- Global Interactive Particles Canvas -->
        <canvas id="particles" class="fixed inset-0 w-full h-full z-0 pointer-events-none"></canvas>

        <div class="relative z-10 flex flex-col min-h-screen justify-between">
            @auth
            <header class="border-b border-zinc-800 bg-zinc-950/90 backdrop-blur-md sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('img/logo.png') }}" class="h-8 md:h-10 w-auto" alt="Noise Cartel Logo">
                    </a>

                    <!-- Desktop Nav -->
                    <nav class="hidden md:flex items-center space-x-6 text-xs uppercase tracking-wider font-mono">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-lime-400 transition">Dashboard</a>
                        <a href="{{ route('admin.artists.index') }}" class="hover:text-lime-400 transition">Artisti</a>
                        <a href="{{ route('admin.news.index') }}" class="hover:text-lime-400 transition">News</a>
                        <a href="{{ route('admin.pages.index') }}" class="hover:text-lime-400 transition">Pagine</a>
                        <a href="{{ route('home') }}" class="text-zinc-400 hover:text-white transition">Sito Pubblico</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-lime-400 hover:text-lime-300 font-bold">Logout</button>
                        </form>
                    </nav>

                    <!-- Mobile Hamburger -->
                    <button id="admin-menu-button" aria-label="Toggle Admin Navigation Menu" class="block md:hidden text-zinc-400 hover:text-lime-400 focus:outline-none p-2 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

                <!-- Mobile Nav Dropdown -->
                <div id="admin-mobile-menu" class="hidden md:hidden bg-zinc-950/98 border-b border-zinc-800 px-4 pt-3 pb-5 space-y-2 text-xs uppercase font-mono shadow-2xl">
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-zinc-200 hover:text-lime-400 transition">Dashboard</a>
                    <a href="{{ route('admin.artists.index') }}" class="block py-2 text-zinc-200 hover:text-lime-400 transition">Artisti</a>
                    <a href="{{ route('admin.news.index') }}" class="block py-2 text-zinc-200 hover:text-lime-400 transition">News</a>
                    <a href="{{ route('admin.pages.index') }}" class="block py-2 text-zinc-200 hover:text-lime-400 transition">Pagine</a>
                    <a href="{{ route('home') }}" class="block py-2 text-zinc-400 hover:text-white transition">Sito Pubblico</a>
                    <form method="POST" action="{{ route('logout') }}" class="block pt-2 border-t border-zinc-800">
                        @csrf
                        <button type="submit" class="text-lime-400 font-bold w-full text-left transition">Logout</button>
                    </form>
                </div>
            </header>
            @endauth

            <div class="flex-grow flex flex-col sm:justify-center items-center py-8 sm:py-16 px-4 bg-transparent">
                <div class="w-full max-w-2xl mt-6 px-6 py-6 bg-zinc-900/90 backdrop-blur border border-zinc-800 shadow-2xl overflow-hidden sm:rounded-lg">
                    {{ $slot }}
                </div>
            </div>

            <footer class="border-t border-zinc-900 bg-black/90 py-4 text-center text-xs text-zinc-600 font-mono">
                &copy; 2026 NOISE CARTEL
            </footer>
        </div>

        <!-- Global Canvas & Pac-Man Animation Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const canvas = document.getElementById('particles');
                if (!canvas) return;
                const ctx = canvas.getContext('2d');

                function resize() {
                    canvas.width = window.innerWidth;
                    canvas.height = window.innerHeight;
                }
                resize();
                window.addEventListener('resize', resize);

                const particlesArray = [];
                const numberOfParticles = 60;

                class Particle {
                    constructor() {
                        this.x = Math.random() * canvas.width;
                        this.y = Math.random() * canvas.height;
                        this.size = Math.random() * 3 + 1;
                        this.speedX = (Math.random() - 0.5) * 1.2;
                        this.speedY = (Math.random() - 0.5) * 1.2;
                    }
                    update() {
                        this.x += this.speedX;
                        this.y += this.speedY;

                        if (this.x < 0 || this.x > canvas.width) this.speedX = -this.speedX;
                        if (this.y < 0 || this.y > canvas.height) this.speedY = -this.speedY;
                    }
                    draw() {
                        ctx.fillStyle = 'rgba(163, 230, 53, 0.4)';
                        ctx.beginPath();
                        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                        ctx.fill();
                    }
                }

                class Ufo {
                    constructor() {
                        this.reset();
                    }
                    reset() {
                        this.x = Math.random() * canvas.width;
                        this.y = Math.random() * canvas.height;
                        const angle = Math.random() * Math.PI * 2;
                        const speed = 2 + Math.random() * 1.5;
                        this.speedX = Math.cos(angle) * speed;
                        this.speedY = Math.sin(angle) * speed;
                        this.radius = 25;
                    }
                    update() {
                        this.x += this.speedX;
                        this.y += this.speedY;

                        if (this.x < 35 || this.x > canvas.width - 35) this.speedX = -this.speedX;
                        if (this.y < 35 || this.y > canvas.height - 35) this.speedY = -this.speedY;
                    }
                    draw(frameCount) {
                        ctx.save();
                        ctx.translate(this.x, this.y);

                        // Saucer Body (Ellipse)
                        ctx.fillStyle = 'rgba(163, 230, 53, 0.85)';
                        ctx.beginPath();
                        ctx.ellipse(0, 4, 30, 9, 0, 0, Math.PI * 2);
                        ctx.fill();

                        // Saucer Rim
                        ctx.strokeStyle = 'rgba(163, 230, 53, 1)';
                        ctx.lineWidth = 1.5;
                        ctx.stroke();

                        // Dome (Semicircle)
                        ctx.fillStyle = 'rgba(163, 230, 53, 0.45)';
                        ctx.beginPath();
                        ctx.arc(0, -2, 12, Math.PI, 0, false);
                        ctx.closePath();
                        ctx.fill();
                        ctx.strokeStyle = 'rgba(163, 230, 53, 0.9)';
                        ctx.stroke();

                        // Pulsing lights underneath
                        const pulse = Math.abs(Math.sin(frameCount * 0.15)) * 0.5 + 0.5;
                        ctx.fillStyle = `rgba(163, 230, 53, ${pulse})`;
                        for (let i = -16; i <= 16; i += 16) {
                            ctx.beginPath();
                            ctx.arc(i, 8, 2.5, 0, Math.PI * 2);
                            ctx.fill();
                        }

                        ctx.restore();
                    }
                }

                for (let i = 0; i < numberOfParticles; i++) {
                    particlesArray.push(new Particle());
                }

                const ufo = new Ufo();
                let frameCount = 0;

                function animate() {
                    frameCount++;
                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    for (let i = 0; i < particlesArray.length; i++) {
                        particlesArray[i].update();
                        particlesArray[i].draw();

                        const dx = particlesArray[i].x - ufo.x;
                        const dy = particlesArray[i].y - ufo.y;
                        const distance = Math.sqrt(dx * dx + dy * dy);
                        if (distance < ufo.radius + particlesArray[i].size) {
                            particlesArray[i].x = Math.random() * canvas.width;
                            particlesArray[i].y = Math.random() * canvas.height;
                        }
                    }

                    ufo.update();
                    ufo.draw(frameCount);

                    requestAnimationFrame(animate);
                }
                animate();

                // Admin mobile menu toggle
                var adminBtn = document.getElementById('admin-menu-button');
                if (adminBtn) {
                    adminBtn.addEventListener('click', function() {
                        var menu = document.getElementById('admin-mobile-menu');
                        if (menu) menu.classList.toggle('hidden');
                    });
                }
            });
        </script>
    </body>
</html>
