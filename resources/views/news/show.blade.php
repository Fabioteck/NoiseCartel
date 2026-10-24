@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-20 space-y-8 font-mono">
    <a href="{{ route('news.index') }}" class="text-xs font-bold text-zinc-400 hover:text-lime-400 uppercase tracking-widest transition">&larr; Torna alle news</a>

    <article class="space-y-6">
        <div class="space-y-3">
            <span class="text-xs text-lime-400 font-mono tracking-widest">{{ $news->published_at?->format('d.m.Y') }}</span>
            <h1 class="text-3xl md:text-5xl font-black text-white uppercase tracking-tight">{{ $news->title }}</h1>
        </div>

        @if($news->image)
            <div class="border border-lime-400/40 rounded-none overflow-hidden shadow-[0_0_20px_rgba(0,0,0,0.8)]">
                <img src="{{ Str::startsWith($news->image, ['http://', 'https://', 'img/']) ? asset($news->image) : asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-96 object-cover">
            </div>
        @endif

        <div class="bg-zinc-950/90 border border-zinc-900 rounded-none p-8 md:p-12 text-zinc-300 leading-relaxed text-base md:text-lg space-y-6 shadow-[0_0_30px_rgba(0,0,0,0.8)] backdrop-blur">
            {!! nl2br(e($news->content)) !!}
        </div>
    </article>
</div>
@endsection
