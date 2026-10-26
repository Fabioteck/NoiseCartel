@extends('layouts.public')

@section('content')
<div class="relative bg-transparent min-h-[90vh] py-28 md:py-40 px-4 flex flex-col items-center justify-center text-center overflow-hidden border-b border-zinc-900">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(163,230,53,0.08)_0,transparent_70%)] pointer-events-none"></div>
    <div class="relative max-w-5xl mx-auto space-y-8 z-10">
        <!-- Subtitle -->
        <p class="text-lg md:text-2xl text-zinc-300 max-w-3xl mx-auto font-mono tracking-wide uppercase">
            SOUND SYSTEM CULTURE &bull; TEKNO UNDERGROUND
        </p>

        <!-- Main Title -->
        <h1 class="text-6xl md:text-8xl lg:text-9xl font-black uppercase tracking-tighter text-lime-400 drop-shadow-[0_0_35px_rgba(163,230,53,0.5)]">
            NOISE CARTEL
        </h1>

        <!-- Event Badge (Positioned below title & subtitle) -->
        @php $activeEvent = $currentEvent ?? \App\Models\Event::where('is_active', true)->first(); @endphp
        @if(isset($activeEvent) && $activeEvent)
            <div class="inline-flex items-center gap-3 px-5 py-2 rounded-none bg-zinc-950/80 backdrop-blur border border-lime-400/50 text-lime-400 font-mono text-xs md:text-sm tracking-widest uppercase shadow-[0_0_15px_rgba(163,230,53,0.3)]">
                <span class="w-2 h-2 rounded-full bg-lime-400 animate-pulse"></span>
                {{ Str::upper(\Carbon\Carbon::parse($activeEvent->date)->translatedFormat('l d F')) }} &bull; {{ Str::upper($activeEvent->location) }} ({{ Str::upper($activeEvent->city) }})
            </div>
        @else
            <div class="inline-flex items-center gap-3 px-5 py-2 rounded-none bg-zinc-950/80 backdrop-blur border border-lime-400/50 text-lime-400 font-mono text-xs md:text-sm tracking-widest uppercase shadow-[0_0_15px_rgba(163,230,53,0.3)]">
                <span class="w-2 h-2 rounded-full bg-lime-400 animate-pulse"></span>
                SABATO 21 NOVEMBRE &bull; AREA 51 VIMERCATE
            </div>
        @endif

        <!-- Prevendita Checkout Form -->
        <div class="pt-4 max-w-xl mx-auto">
            @if($activeEvent)
                @php
                    $soldTicketsCount = $activeEvent->tickets()->count();
                @endphp

                @if(!$activeEvent->prenotazioni_attive)
                    <div class="bg-zinc-950/90 border border-red-500/80 p-6 space-y-4 shadow-[0_0_30px_rgba(239,68,68,0.3)] backdrop-blur text-left">
                        @if($activeEvent->flyer_path)
                            @php
                                $flyerUrl = $activeEvent->flyer_path;
                                $flyerSrc = str_starts_with($flyerUrl, 'http') ? $flyerUrl : (str_starts_with($flyerUrl, 'storage/') || str_starts_with($flyerUrl, 'img/') ? asset($flyerUrl) : asset('storage/' . $flyerUrl));
                            @endphp
                            <img src="{{ $flyerSrc }}" class="w-full h-auto mb-4 border border-lime-400 shadow-[0_0_15px_rgba(163,230,53,0.4)]" alt="Official Event Flyer">
                        @else
                            <div class="w-full h-48 mb-4 border border-dashed border-lime-400/40 flex items-center justify-center bg-zinc-900/50">
                                <span class="text-lime-400 font-mono tracking-widest text-xs uppercase">[ NOISE CARTEL FLYER PENDING ]</span>
                            </div>
                        @endif

                        <div class="bg-red-950/50 border border-red-500/50 p-4 space-y-2 text-center">
                            <div class="text-lg font-black font-mono text-red-500 tracking-widest uppercase">
                                // PRENOTAZIONI ONLINE CHIUSE
                            </div>
                            <p class="text-xs font-mono text-zinc-300 uppercase tracking-wider">
                                Le prevendite per "{{ $activeEvent->title }}" sono attualmente disabilitate.
                            </p>
                        </div>

                        @if($activeEvent->flyer_path)
                            <div class="pt-2">
                                <a href="{{ $flyerSrc }}" download class="block w-full py-4 bg-lime-500 hover:bg-lime-400 text-black border border-lime-300 rounded-none font-mono text-xs uppercase tracking-widest transition ease-in-out duration-150 font-extrabold shadow-[0_0_20px_rgba(163,230,53,0.6)] cursor-pointer text-center">
                                    SCARICA LA LOCANDINA
                                </a>
                            </div>
                        @endif
                    </div>
                @elseif($soldTicketsCount >= $activeEvent->tickets_limit)
                    <div class="bg-zinc-950/90 border border-red-600 p-8 space-y-4 shadow-[0_0_35px_rgba(239,68,68,0.5)] backdrop-blur text-center">
                        <div class="text-2xl font-black font-mono text-red-500 tracking-widest uppercase animate-pulse">
                            // SERATA SOLD OUT - CAPIENZA MASSIMA RAGGIUNTA
                        </div>
                        <p class="text-xs font-mono text-zinc-300 uppercase tracking-wider">
                            Capienza esaurita ({{ $soldTicketsCount }}/{{ $activeEvent->tickets_limit }} biglietti). Ci vediamo sotto cassa (salvo disponibilità limitata all'ingresso).
                        </p>
                    </div>
                @else
                    <form action="{{ route('checkout.process') }}" method="POST" class="bg-zinc-950/90 border border-lime-400/40 p-6 space-y-4 shadow-[0_0_25px_rgba(0,0,0,0.8)] backdrop-blur text-left">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $activeEvent->id }}">

                        @if($activeEvent->flyer_path)
                            @php
                                $flyerUrl = $activeEvent->flyer_path;
                                $flyerSrc = str_starts_with($flyerUrl, 'http') ? $flyerUrl : (str_starts_with($flyerUrl, 'storage/') || str_starts_with($flyerUrl, 'img/') ? asset($flyerUrl) : asset('storage/' . $flyerUrl));
                            @endphp
                            <img src="{{ $flyerSrc }}" class="w-full h-auto mb-4 border border-lime-400 shadow-[0_0_15px_rgba(163,230,53,0.4)]" alt="Official Event Flyer">
                        @else
                            <div class="w-full h-48 mb-4 border border-dashed border-lime-400/40 flex items-center justify-center bg-zinc-900/50">
                                <span class="text-lime-400 font-mono tracking-widest text-xs uppercase">[ NOISE CARTEL FLYER PENDING ]</span>
                            </div>
                        @endif

                        <div class="text-xs font-mono text-lime-400 uppercase tracking-widest text-center mb-2">// PREVENDITA ONLINE &bull; {{ number_format($activeEvent->price_cents / 100, 2) }} &euro;</div>
                        <div>
                            <label class="block font-mono text-xs text-zinc-300 uppercase tracking-wider mb-1">Il tuo Nome</label>
                            <input type="text" name="name" required placeholder="NOME E COGNOME" class="w-full bg-black border border-zinc-800 rounded-none text-white px-4 py-3 focus:border-lime-400 focus:ring-lime-400 font-mono text-xs uppercase shadow-sm">
                        </div>
                        <div>
                            <label class="block font-mono text-xs text-zinc-300 uppercase tracking-wider mb-1">La tua Email</label>
                            <input type="email" name="email" required placeholder="EMAIL PER INVIO QR CODE" class="w-full bg-black border border-zinc-800 rounded-none text-white px-4 py-3 focus:border-lime-400 focus:ring-lime-400 font-mono text-xs uppercase shadow-sm">
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="w-full py-4 bg-lime-500 hover:bg-lime-400 text-black border border-lime-300 rounded-none font-mono text-xs uppercase tracking-widest transition ease-in-out duration-150 font-extrabold shadow-[0_0_20px_rgba(163,230,53,0.6)] cursor-pointer">
                                RISERVA IL TUO INGRESSO
                            </button>
                        </div>
                    </form>
                @endif
            @else
                <div class="flex flex-wrap justify-center gap-6">
                    <button type="submit" class="bg-lime-500 hover:bg-lime-400 text-black font-extrabold px-10 py-5 rounded-none uppercase tracking-widest shadow-[0_0_20px_rgba(163,230,53,0.6)] transition font-mono border border-lime-300 cursor-pointer">
                        RISERVA IL TUO INGRESSO
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-36 space-y-32 md:space-y-40">
    <!-- Progetto Preview -->
    @if(isset($progettoPage))
        <div id="project" class="bg-zinc-950/90 border border-lime-400/40 rounded-none p-8 md:p-16 space-y-6 shadow-[0_0_30px_rgba(0,0,0,0.8)] relative overflow-hidden backdrop-blur">
            <div class="absolute top-0 right-0 w-32 h-32 bg-lime-400/5 blur-3xl pointer-events-none"></div>
            <h2 class="text-xs font-mono text-lime-400 uppercase tracking-widest">// {{ $progettoPage->title }}</h2>
            <h3 class="text-3xl md:text-5xl font-black uppercase tracking-tight text-white">{{ $progettoPage->title }}</h3>
            <div class="text-zinc-300 leading-relaxed text-base md:text-lg font-mono uppercase tracking-wide max-h-24 overflow-hidden relative after:absolute after:bottom-0 after:left-0 after:w-full after:h-8 after:bg-gradient-to-t after:from-black after:to-transparent">
                {!! $progettoPage->content !!}
            </div>
            <a href="{{ route('pages.show', 'progetto') }}" class="inline-block text-sm font-bold text-lime-400 hover:text-lime-300 uppercase tracking-wider pt-3 font-mono transition">SCOPRI DI PIÙ &rarr;</a>
        </div>
    @endif

    <!-- Artists Grid (4) -->
    <div id="artists">
        <div class="flex justify-between items-end mb-12 border-b border-zinc-800 pb-4">
            <h2 class="text-2xl md:text-4xl font-black uppercase tracking-wider text-white">ARTISTS</h2>
            <a href="{{ route('artists.index') }}" class="text-lime-400 hover:text-lime-300 text-sm font-bold uppercase font-mono tracking-wider transition">ALL ARTISTS &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($artists as $artist)
                <div class="bg-zinc-950/90 border border-zinc-900 hover:border-lime-400/80 rounded-none overflow-hidden text-center transition p-8 space-y-5 shadow-[0_0_20px_rgba(0,0,0,0.6)] group hover:shadow-[0_0_25px_rgba(163,230,53,0.3)] backdrop-blur">
                    @if($artist->image)
                        <img src="{{ str_starts_with($artist->image, 'img/') || str_starts_with($artist->image, 'storage/') ? asset($artist->image) : asset('storage/' . $artist->image) }}" class="w-36 h-36 mx-auto rounded-none object-cover border-2 border-lime-400/60 group-hover:border-lime-400 transition shadow-[0_0_15px_rgba(163,230,53,0.3)]" alt="{{ $artist->name }}">
                    @else
                        <div class="w-36 h-36 mx-auto rounded-none bg-zinc-900 border border-dashed border-lime-400/40 flex items-center justify-center text-lime-400 font-bold font-mono text-xl">
                            {{ strtoupper(substr($artist->name, 0, 2)) }}
                        </div>
                    @endif
                    <div class="space-y-2">
                        <h3 class="text-xl font-bold uppercase text-white tracking-wider">
                            <a href="{{ route('artists.show', $artist) }}" class="hover:text-lime-400 transition">{{ $artist->name }}</a>
                        </h3>
                        <p class="text-xs text-lime-400 font-mono uppercase tracking-widest">{{ $artist->role }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- News Grid (3) -->
    <div id="news">
        <div class="flex justify-between items-end mb-12 border-b border-zinc-800 pb-4">
            <h2 class="text-2xl md:text-4xl font-black uppercase tracking-wider text-white">NEWS</h2>
            <a href="{{ route('news.index') }}" class="text-lime-400 hover:text-lime-300 text-sm font-bold uppercase font-mono tracking-wider transition">ALL NEWS &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($latestNews as $item)
                <div class="bg-zinc-950/90 border border-zinc-900 hover:border-lime-400/80 rounded-none overflow-hidden flex flex-col justify-between transition shadow-[0_0_20px_rgba(0,0,0,0.6)] group hover:shadow-[0_0_25px_rgba(163,230,53,0.3)] backdrop-blur">
                    <div>
                        @if($item->image)
                            <img src="{{ str_starts_with($item->image, 'img/') || str_starts_with($item->image, 'storage/') ? asset($item->image) : asset('storage/' . $item->image) }}" class="w-full h-56 object-cover border-b border-zinc-900 group-hover:border-lime-400/50 transition" alt="{{ $item->title }}">
                        @else
                            <div class="w-full h-56 bg-zinc-900 border border-dashed border-lime-400/40 flex items-center justify-center text-lime-400 font-bold font-mono text-xl tracking-widest">NOISE CARTEL NEWS</div>
                        @endif
                        <div class="p-8 space-y-4">
                            <span class="text-xs text-lime-400 font-mono tracking-widest">{{ $item->published_at?->format('d.m.Y') }}</span>
                            <h3 class="text-2xl font-bold uppercase text-white tracking-tight hover:text-lime-400 transition">
                                <a href="{{ route('news.show', $item) }}">{{ $item->title }}</a>
                            </h3>
                            <p class="text-zinc-400 text-base leading-relaxed font-mono text-sm">{{ $item->excerpt }}</p>
                        </div>
                    </div>
                    <div class="p-8 pt-0">
                        <a href="{{ route('news.show', $item) }}" class="text-sm font-bold text-lime-400 hover:text-lime-300 uppercase font-mono tracking-wider transition">READ MORE &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
