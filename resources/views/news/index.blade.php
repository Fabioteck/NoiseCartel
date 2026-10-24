@extends('layouts.public')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-12">
    <div class="border-b border-zinc-900 pb-6">
        <h1 class="text-4xl md:text-5xl font-black uppercase tracking-wider text-white">NEWS & EVENTS</h1>
        <p class="text-zinc-400 mt-2 font-mono uppercase tracking-wide">Comunicazioni ufficiali, release e prossimi raduni NOISE CARTEL.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($news as $item)
            <div class="bg-zinc-950/90 border border-zinc-900 hover:border-lime-400/80 rounded-none overflow-hidden flex flex-col justify-between transition shadow-[0_0_20px_rgba(0,0,0,0.6)] group hover:shadow-[0_0_25px_rgba(163,230,53,0.3)] backdrop-blur">
                <div>
                    @if($item->image)
                        <img src="{{ str_starts_with($item->image, 'img/') || str_starts_with($item->image, 'storage/') ? asset($item->image) : asset('storage/' . $item->image) }}" class="w-full h-56 object-cover border-b border-zinc-900 group-hover:border-lime-400/50 transition" alt="{{ $item->title }}">
                    @else
                        <div class="w-full h-56 bg-zinc-900 border border-dashed border-lime-400/40 flex items-center justify-center text-lime-400 font-bold font-mono text-xl tracking-widest">NOISE CARTEL NEWS</div>
                    @endif
                    <div class="p-8 space-y-4">
                        <span class="text-xs text-lime-400 font-mono tracking-widest">{{ $item->published_at?->format('d.m.Y') }}</span>
                        <h2 class="text-2xl font-bold uppercase text-white tracking-tight hover:text-lime-400 transition">
                            <a href="{{ route('news.show', $item) }}">{{ $item->title }}</a>
                        </h2>
                        <p class="text-zinc-400 text-sm font-mono leading-relaxed">{{ $item->excerpt }}</p>
                    </div>
                </div>
                <div class="p-8 pt-0">
                    <a href="{{ route('news.show', $item) }}" class="text-sm font-bold text-lime-400 hover:text-lime-300 uppercase font-mono tracking-wider transition">READ MORE &rarr;</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pt-8 font-mono">
        {{ $news->links() }}
    </div>
</div>
@endsection
