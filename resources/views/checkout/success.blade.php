@extends('layouts.public')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-28 text-center space-y-8 font-mono">
    <div class="bg-zinc-950 border border-lime-400/40 p-10 space-y-6 shadow-[0_0_30px_rgba(0,0,0,0.8)] backdrop-blur">
        <h1 class="text-3xl md:text-4xl font-black text-white uppercase tracking-wider">PRENOTAZIONE CONFERMATA</h1>
        <p class="text-lime-400 text-sm uppercase tracking-widest">// IL TUO INGRESSO È STATO REGISTRATO CON SUCCESSO</p>
        <p class="text-zinc-400 text-sm leading-relaxed">
            Abbiamo elaborato il tuo pagamento. Riceverai una mail di conferma con il QR Code d'accesso all'evento NOISE CARTEL.
        </p>
        <div class="pt-4">
            <a href="{{ route('home') }}" class="inline-block bg-lime-500 hover:bg-lime-400 text-black font-extrabold px-8 py-4 uppercase tracking-widest transition shadow-[0_0_20px_rgba(163,230,53,0.6)]">
                TORNA ALLA HOME
            </a>
        </div>
    </div>
</div>
@endsection
