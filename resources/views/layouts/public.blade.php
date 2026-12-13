<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Noise Cartel - Hard Sound System Culture')</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #000; }
        .font-mono { font-family: 'Space Mono', monospace; }
    </style>
</head>
<body class="bg-black text-zinc-100 antialiased min-h-screen flex flex-col justify-between selection:bg-lime-600 selection:text-black relative overflow-x-hidden">
    <!-- Global Interactive Particles Canvas -->
    <canvas id="particles" class="fixed inset-0 w-full h-full z-0 pointer-events-none"></canvas>

    <div class="relative z-10 flex flex-col min-h-screen justify-between">
        <header class="border-b border-zinc-900 bg-black/90 backdrop-blur-md sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center space-x-3">
                    <img src="{{ asset('img/logo.png') }}" class="h-8 md:h-10 w-auto" alt="Noise Cartel Logo">
                    <span class="font-bold text-xl tracking-wider text-lime-400 ml-2">NOISE CARTEL</span>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold tracking-wider uppercase font-mono">
                    <a href="{{ route('home') }}" class="hover:text-lime-400 transition">HOME</a>
                    <a href="{{ route('artists.index') }}" class="hover:text-lime-400 transition">ARTISTS</a>
                    <a href="{{ route('news.index') }}" class="hover:text-lime-400 transition">NEWS</a>
                    <a href="{{ route('pages.show', 'progetto') }}" class="hover:text-lime-400 transition">PROJECT</a>
                    <a href="{{ route('pages.show', 'contatti') }}" class="hover:text-lime-400 transition">CONTACTS</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-lime-400 border border-lime-500 px-3 py-1 rounded-none hover:bg-lime-500 hover:text-black transition shadow-[0_0_15px_rgba(163,230,53,0.4)]">ADMIN PANEL</a>
                    @else
                        <a href="{{ route('login') }}" class="text-zinc-400 hover:text-white transition">LOGIN</a>
                    @endauth
                </nav>

                <!-- Mobile Hamburger Button -->
                <button id="mobile-menu-button" aria-label="Toggle Navigation Menu" class="block md:hidden text-zinc-400 hover:text-lime-400 focus:outline-none p-2 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu Dropdown -->
            <div id="mobile-menu" class="hidden md:hidden bg-zinc-950/98 border-b border-zinc-900 px-4 pt-3 pb-6 space-y-3 font-mono text-sm shadow-2xl">
                <a href="{{ route('home') }}" class="block py-2 text-zinc-300 hover:text-lime-400 transition">HOME</a>
                <a href="{{ route('artists.index') }}" class="block py-2 text-zinc-300 hover:text-lime-400 transition">ARTISTS</a>
                <a href="{{ route('news.index') }}" class="block py-2 text-zinc-300 hover:text-lime-400 transition">NEWS</a>
                <a href="{{ route('pages.show', 'progetto') }}" class="block py-2 text-zinc-300 hover:text-lime-400 transition">PROJECT</a>
                <a href="{{ route('pages.show', 'contatti') }}" class="block py-2 text-zinc-300 hover:text-lime-400 transition">CONTACTS</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 text-lime-400 font-bold transition">ADMIN PANEL</a>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-zinc-400 hover:text-white transition">LOGIN</a>
                @endauth
            </div>
        </header>

        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="border-t border-zinc-900 bg-black/90 py-8 text-center text-xs text-zinc-600 font-mono">
            <div class="max-w-7xl mx-auto px-4">
                <p>&copy; 2026 NOISE CARTEL</p>
            </div>
        </footer>
    </div>

    @if(isset($activeVisitId))
        <script>
            setInterval(function() {
                fetch('{{ route("telemetry.ping") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ visit_id: {{ $activeVisitId }} })
                }).catch(err => console.log('Telemetry ping error:', err));
            }, 10000);
        </script>
    @endif

    <!-- Global 3D Plexus Background Canvas Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('particles');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');

            let width, height;
            function resize() {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            }
            resize();
            window.addEventListener('resize', resize);

            const particles = [];
            const particleCount = Math.min(window.innerWidth < 768 ? 45 : 75, 100);
            const maxDistance = 140;

            class PlexusParticle {
                constructor() {
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                    this.vx = (Math.random() - 0.5) * 0.9;
                    this.vy = (Math.random() - 0.5) * 0.9;
                    this.radius = Math.random() * 2 + 1;
                }
                update() {
                    this.x += this.vx;
                    this.y += this.vy;

                    if (this.x < 0 || this.x > width) this.vx = -this.vx;
                    if (this.y < 0 || this.y > height) this.vy = -this.vy;
                }
                draw() {
                    ctx.fillStyle = 'rgba(163, 230, 53, 0.7)';
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            for (let i = 0; i < particleCount; i++) {
                particles.push(new PlexusParticle());
            }

            function animate() {
                ctx.clearRect(0, 0, width, height);

                for (let i = 0; i < particles.length; i++) {
                    particles[i].update();
                    particles[i].draw();

                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);

                        if (dist < maxDistance) {
                            const opacity = (1 - (dist / maxDistance)) * 0.35;
                            ctx.strokeStyle = `rgba(163, 230, 53, ${opacity})`;
                            ctx.lineWidth = 0.8;
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                }
                requestAnimationFrame(animate);
            }
            animate();

            // Mobile menu toggle
            var mobileBtn = document.getElementById('mobile-menu-button');
            if (mobileBtn) {
                mobileBtn.addEventListener('click', function() {
                    var menu = document.getElementById('mobile-menu');
                    if (menu) menu.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>
