@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-12">
    <div class="border-b border-zinc-900 pb-6">
        <h1 class="text-4xl md:text-5xl font-black uppercase tracking-wider text-white">ARTISTS & SELECTA</h1>
        <p class="text-zinc-400 mt-2 font-mono uppercase tracking-wide">I DJ, producer e sound system builder del collettivo NOISE CARTEL.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @foreach($artists as $artist)
            <div class="bg-zinc-950/90 border border-zinc-900 hover:border-lime-400/80 rounded-none overflow-hidden p-8 text-center space-y-5 transition shadow-[0_0_20px_rgba(0,0,0,0.6)] group hover:shadow-[0_0_25px_rgba(163,230,53,0.3)] backdrop-blur">
                @if($artist->image)
                    <img src="{{ str_starts_with($artist->image, 'img/') || str_starts_with($artist->image, 'storage/') ? asset($artist->image) : asset('storage/' . $artist->image) }}" class="w-36 h-36 mx-auto rounded-none object-cover border-2 border-lime-400/60 group-hover:border-lime-400 transition shadow-[0_0_15px_rgba(163,230,53,0.3)]" alt="{{ $artist->name }}">
                @else
                    <div class="w-36 h-36 mx-auto rounded-none bg-zinc-900 border border-dashed border-lime-400/40 flex items-center justify-center text-lime-400 font-bold font-mono text-2xl">
                        {{ strtoupper(substr($artist->name, 0, 2)) }}
                    </div>
                @endif
                <div class="space-y-2">
                    <h2 class="text-xl font-bold uppercase text-white tracking-wider">
                        <a href="{{ route('artists.show', $artist) }}" class="hover:text-lime-400 transition">{{ $artist->name }}</a>
                    </h2>
                    <p class="text-xs text-lime-400 font-mono uppercase tracking-widest">{{ $artist->role }}</p>
                </div>
                <p class="text-zinc-400 text-sm font-mono leading-relaxed line-clamp-3">{{ $artist->bio }}</p>
                <div class="pt-2">
                    <a href="{{ route('artists.show', $artist) }}" class="inline-block text-xs font-bold uppercase tracking-widest bg-zinc-900 hover:bg-lime-500 text-lime-400 hover:text-black px-6 py-3 rounded-none border border-lime-400/50 transition font-mono">PROFILO COMPLETO</a>
                </div>
            </div>
        @endforeach

        <!-- Mattia Doge - Manager / Logistica Staff (Iniezione Statica) -->
        <div class="bg-zinc-950/90 border border-zinc-900 hover:border-lime-400/80 rounded-none overflow-hidden p-8 text-center space-y-5 transition shadow-[0_0_20px_rgba(0,0,0,0.6)] group hover:shadow-[0_0_25px_rgba(163,230,53,0.3)] backdrop-blur">
            <div class="w-36 h-36 mx-auto rounded-none bg-zinc-900 border border-dashed border-lime-400/40 flex items-center justify-center text-lime-400 font-bold font-mono text-2xl shadow-[0_0_15px_rgba(163,230,53,0.3)]">
                MD
            </div>
            <div class="space-y-2">
                <h2 class="text-xl font-bold uppercase text-white tracking-wider">
                    <span class="text-white">Mattia Doge</span>
                </h2>
                <p class="text-xs text-lime-400 font-mono uppercase tracking-widest">MANAGER / LOGISTICA STAFF</p>
            </div>
            <p class="text-zinc-400 text-sm font-mono leading-relaxed line-clamp-3">Coordinamento generale, logistica di cantiere e management operativo del collettivo Noise Cartel.</p>
            <div class="pt-2">
                <span class="inline-block text-xs font-bold uppercase tracking-widest bg-zinc-900 text-lime-400 px-6 py-3 rounded-none border border-lime-400/50 font-mono">STAFF OPERATIVO</span>
            </div>
        </div>
    </div>

    @if(method_exists($artists, 'links'))
        <div class="pt-8 font-mono">
            {{ $artists->links() }}
        </div>
    @endif
</div>
@endsection
