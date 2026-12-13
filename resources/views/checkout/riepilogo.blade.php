@extends('layouts.public')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-20 font-mono">
    <div class="bg-zinc-950 border border-lime-400/40 p-8 md:p-12 space-y-8 shadow-[0_0_30px_rgba(0,0,0,0.8)] backdrop-blur">
        <div class="border-b border-zinc-800 pb-4">
            <h1 class="text-2xl md:text-3xl font-black text-white uppercase tracking-widest">// RIEPILOGO PRENOTAZIONE</h1>
            <p class="text-lime-400 text-xs uppercase tracking-widest mt-1">NOISE CARTEL &bull; AREA 51 VIMERCATE (PAGAMENTO ALLA CASSA)</p>
        </div>

        @if(session('error'))
            <div class="p-4 bg-zinc-900 border border-red-600 text-red-400 text-xs uppercase tracking-wider font-bold">
                {{ session('error') }}
            </div>
        @endif

        @php
            $basePrice = $event->price_cents / 100;
        @endphp

        <div class="bg-black/80 border border-zinc-800 p-6 space-y-3 text-xs">
            <div class="flex justify-between text-zinc-400">
                <span>ACQUIRENTE:</span>
                <span class="text-white font-bold uppercase">{{ $checkoutData['name'] ?? '' }}</span>
            </div>
            <div class="flex justify-between text-zinc-400">
                <span>EMAIL:</span>
                <span class="text-white font-bold">{{ $checkoutData['email'] ?? '' }}</span>
            </div>
            <div class="flex justify-between text-zinc-400">
                <span>EVENTO:</span>
                <span class="text-white font-bold uppercase">{{ $event->title ?? 'NOISE CARTEL - TEKNO NIGHT' }}</span>
            </div>
            <div class="flex justify-between text-zinc-400 items-center pt-2 border-t border-zinc-900">
                <span>PREZZO BASE UNITARIO:</span>
                <span class="text-lime-400 font-bold" id="prezzo-base" data-price="{{ $basePrice }}">{{ number_format($basePrice, 2) }} &euro;</span>
            </div>
            <div class="text-xl font-bold text-lime-400 mt-2">
                TOTALE PRENOTAZIONE: <span id="prezzo-totale">{{ number_format($basePrice, 2) }}</span> &euro;
            </div>
        </div>

        <form action="{{ route('checkout.pay') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2 font-bold">Quantità Biglietti</label>
                    <select name="quantita_biglietti" id="quantita" class="w-full bg-black border border-zinc-800 text-white text-xs px-4 py-3 focus:border-lime-400 focus:ring-lime-400 font-mono uppercase">
                        @for($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'Biglietto' : 'Biglietti' }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2 font-bold">Tipo Tariffa</label>
                    <select name="tipo_tariffa" id="tariffa" class="w-full bg-black border border-zinc-800 text-white text-xs px-4 py-3 focus:border-lime-400 focus:ring-lime-400 font-mono uppercase">
                        <option value="intero">Intero ({{ number_format($basePrice, 2) }} &euro;)</option>
                        <option value="club">Tessera Club (0.00 &euro;)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2 font-bold">Numero di Telefono</label>
                <input type="tel" name="telefono" required placeholder="+39 333 0000000" class="w-full bg-black border border-zinc-800 text-white text-xs px-4 py-3 focus:border-lime-400 focus:ring-lime-400 font-mono uppercase">
            </div>

            <div>
                <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2 font-bold">Note / Richieste Particolari (Opzionale)</label>
                <textarea name="note" rows="3" placeholder="Eventuali annotazioni..." class="w-full bg-black border border-zinc-800 text-white text-xs p-3 focus:border-lime-400 focus:ring-lime-400 font-mono uppercase"></textarea>
            </div>

            <div class="p-4 bg-zinc-900 border border-lime-400/30 text-xs text-zinc-300 space-y-2">
                <span class="text-lime-400 font-bold uppercase block mb-1">// MODALITÀ DI PAGAMENTO</span>
                <p>Il pagamento avverrà tramite coordinamento con lo staff. Per confermare, contatta il nostro responsabile <strong>{{ $event->manager_name ?? 'Mattia Doge' }}</strong> al numero <a href="tel:{{ $event->manager_phone ?? '3791709578' }}" class="text-lime-400 underline font-bold">{{ $event->manager_phone ?? '3791709578' }}</a> o tramite email a <a href="mailto:{{ $event->manager_email ?? 'ghidinimattia548@gmail.com' }}" class="text-lime-400 underline font-bold">{{ $event->manager_email ?? 'ghidinimattia548@gmail.com' }}</a> (Revolut/IG: <span class="text-yellow-400 font-bold">{{ $event->manager_instagram ?? '@DOGE.J96' }}</span>).</p>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-lime-500 hover:bg-lime-400 text-black font-extrabold uppercase tracking-widest transition shadow-[0_0_20px_rgba(163,230,53,0.6)] cursor-pointer text-xs">
                    CONFERMA PRENOTAZIONE &amp; RICEVI PASS &rarr;
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantitaSelect = document.getElementById('quantita');
        const tariffaSelect = document.getElementById('tariffa');
        const prezzoTotaleSpan = document.getElementById('prezzo-totale');
        const prezzoBaseEl = document.getElementById('prezzo-base');
        const basePrice = parseFloat(prezzoBaseEl.getAttribute('data-price')) || 15.00;

        function calcolaTotale() {
            const qty = parseInt(quantitaSelect.value) || 1;
            const tariffa = tariffaSelect.value;

            let unitPrice = basePrice;
            if (tariffa === 'club') {
                unitPrice = 0.00;
            }

            const total = unitPrice * qty;
            prezzoTotaleSpan.textContent = total.toFixed(2);
        }

        quantitaSelect.addEventListener('change', calcolaTotale);
        tariffaSelect.addEventListener('change', calcolaTotale);

        calcolaTotale();
    });
</script>
@endsection
