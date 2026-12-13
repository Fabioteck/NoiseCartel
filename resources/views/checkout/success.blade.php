@extends('layouts.public')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-20 font-mono">
    <div class="bg-zinc-950 border border-lime-400/40 p-8 md:p-12 space-y-8 shadow-[0_0_30px_rgba(0,0,0,0.8)] backdrop-blur text-center">
        <h1 class="text-3xl md:text-4xl font-black text-white uppercase tracking-wider">PRENOTAZIONE REGISTRATA</h1>
        <p class="text-lime-400 text-sm uppercase tracking-widest">// IN ATTESA DI VERIFICA PAGAMENTO</p>

        <div class="bg-black/80 border border-zinc-800 p-6 space-y-4 text-xs text-left">
            <p class="text-zinc-300 leading-relaxed uppercase">
                Abbiamo registrato con successo la tua richiesta. Per completare la prevendita e ricevere il pass definitivo con <strong>QR Code</strong>, effettua il pagamento al nostro responsabile:
            </p>
            <div class="p-4 bg-zinc-900 border border-lime-400/30 space-y-2">
                <p class="text-white"><strong>RESPONSABILE:</strong> <span class="text-lime-400">{{ $event->manager_name ?? 'Mattia Doge' }}</span></p>
                <p class="text-white"><strong>TELEFONO / WHATSAPP:</strong> <a href="tel:{{ $event->manager_phone ?? '3791709578' }}" class="text-lime-400 underline font-bold">{{ $event->manager_phone ?? '3791709578' }}</a> | <a href="https://wa.me/{{ $event->manager_whatsapp ?? '3791709578' }}" target="_blank" class="text-lime-400 underline font-bold">CHAT WHATSAPP &rarr;</a></p>
                <p class="text-white"><strong>EMAIL GESTIONE:</strong> <a href="mailto:{{ $event->manager_email ?? 'ghidinimattia548@gmail.com' }}" class="text-lime-400 underline font-bold">{{ $event->manager_email ?? 'ghidinimattia548@gmail.com' }}</a></p>
                <p class="text-white"><strong>REVOLUT / INSTAGRAM:</strong> <span class="text-yellow-400 font-bold">{{ $event->manager_instagram ?? '@DOGE.J96' }}</span></p>
            </div>
            @if(!empty($event->manager_qr_path))
                <div class="text-center py-4 bg-black border border-zinc-800">
                    <p class="text-[10px] text-zinc-400 uppercase mb-2">// QR CODE PAGAMENTO REVOLUT</p>
                    <img src="{{ asset($event->manager_qr_path) }}" alt="QR Code Pagamento" class="w-36 h-36 mx-auto border-2 border-lime-400 p-1 bg-white">
                </div>
            @endif
        </div>

        <div class="pt-4">
            <a href="{{ route('home') }}" class="inline-block bg-lime-500 hover:bg-lime-400 text-black font-extrabold px-8 py-4 uppercase tracking-widest transition shadow-[0_0_20px_rgba(163,230,53,0.6)] text-xs">
                TORNA ALLA HOME
            </a>
        </div>
    </div>
</div>
@endsection
