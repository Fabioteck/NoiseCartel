<x-guest-layout>
    <div class="max-w-4xl mx-auto px-4 py-16 space-y-8 font-mono">
        <div class="flex items-center justify-between border-b border-zinc-800 pb-4">
            <h1 class="font-mono text-xl font-bold text-white tracking-widest uppercase">// DETTAGLIO TRANSAZIONE</h1>
            <a href="{{ route('admin.tickets.index') }}" class="font-mono text-xs text-zinc-400 hover:text-white uppercase">&larr; Torna a Tickets & Telemetry</a>
        </div>

        <div class="bg-zinc-950 border border-lime-400/40 p-8 space-y-6 shadow-[0_0_30px_rgba(0,0,0,0.8)] backdrop-blur">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs border-b border-zinc-800 pb-6">
                <div class="space-y-3">
                    <p class="text-zinc-400">ACQUIRENTE: <span class="text-white font-bold uppercase">{{ $primaryTicket->name }}</span></p>
                    <p class="text-zinc-400">EMAIL: <span class="text-white font-bold">{{ $primaryTicket->email }}</span></p>
                    <p class="text-zinc-400">TELEFONO: <span class="text-white font-bold">{{ $primaryTicket->telefono ?? 'N/D' }}</span></p>
                </div>
                <div class="space-y-3">
                    <p class="text-zinc-400">TARIFFA: <span class="text-lime-400 font-bold uppercase">{{ $primaryTicket->tipo_tariffa ?? 'INTERO' }}</span></p>
                    <p class="text-zinc-400">TOTALE PAGATO: <span class="text-white font-bold">{{ number_format(($primaryTicket->prezzo_totale ?? 0) / 100, 2) }} &euro;</span></p>
                    <p class="text-zinc-400">TRANSAZIONE ID: <span class="text-zinc-500 text-[10px]">{{ $stripe_session_id }}</span></p>
                    
                    @php
                        $isOffline = str_starts_with($stripe_session_id, 'offline_') || str_contains($stripe_session_id, 'fallback') || str_contains($stripe_session_id, 'err');
                        $isPaypal = str_starts_with($stripe_session_id, 'pp_');
                        $externalUrl = $isPaypal 
                            ? 'https://www.paypal.com/activity/payment/' . str_replace('pp_', '', $stripe_session_id) 
                            : 'https://dashboard.stripe.com/payments/' . $stripe_session_id;
                    @endphp
                    @unless($isOffline)
                        <div class="pt-2">
                            <a href="{{ $externalUrl }}" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 bg-zinc-900 hover:bg-zinc-800 text-lime-400 border border-lime-400/50 text-[10px] font-bold uppercase tracking-wider transition">
                                <span>VERIFICA SU CONSOLE {{ $isPaypal ? 'PAYPAL' : 'STRIPE' }} &rarr;</span>
                            </a>
                        </div>
                    @else
                        <div class="pt-2">
                            <span class="inline-block px-3 py-1.5 bg-yellow-950 text-yellow-400 border border-yellow-600/50 text-[10px] font-bold uppercase tracking-wider">
                                TRANSAZIONE OFFLINE / FALLBACK LOCALE
                            </span>
                        </div>
                    @endunless
                </div>
            </div>

            @if($primaryTicket->note)
                <div class="bg-black/60 p-4 border border-zinc-800 text-xs">
                    <span class="text-lime-400 font-bold uppercase">// NOTE:</span>
                    <p class="text-zinc-300 mt-1">{{ $primaryTicket->note }}</p>
                </div>
            @endif

            <div class="space-y-6 pt-4">
                <h2 class="text-sm font-bold text-white uppercase tracking-wider">// PASS EMESSI IN QUESTO LOTTO ({{ $tickets->count() }})</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($tickets as $ticket)
                        <div class="bg-black border border-zinc-800 p-6 space-y-4 relative group hover:border-lime-400/80 transition">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="text-[10px] text-zinc-500 uppercase">CODICE PASS</span>
                                    <p class="text-lime-400 font-bold tracking-widest text-base">{{ $ticket->ticket_code }}</p>
                                </div>
                                <div>
                                    @if($ticket->is_checked_in)
                                        <span class="px-2 py-1 bg-lime-500 text-black font-bold text-[9px] uppercase">ENTRATO</span>
                                    @else
                                        <span class="px-2 py-1 bg-zinc-900 border border-lime-400/40 text-lime-400 font-bold text-[9px] uppercase">NON USATO</span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex justify-center py-4 bg-white/5 border border-zinc-900">
                                {!! QrCode::size(140)->color(163, 230, 53)->backgroundColor(0, 0, 0, 0)->generate(route('admin.checkin', $ticket->ticket_code)) !!}
                            </div>

                            <div class="text-center pt-2">
                                <a href="{{ route('admin.checkin', $ticket->ticket_code) }}" class="inline-block px-4 py-2 bg-zinc-900 hover:bg-lime-500 text-lime-400 hover:text-black border border-lime-400/50 text-xs font-bold uppercase tracking-wider transition">
                                    EFFETTUA CHECK-IN &rarr;
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @php
                $hasPending = $tickets->contains(fn($t) => ($t->status ?? 'pagato') === 'in_attesa');
            @endphp

            @if($hasPending)
                <div class="bg-orange-950/40 border border-orange-500/60 p-6 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <span class="text-xs text-orange-400 font-bold uppercase block">// STATO: PRENOTAZIONE IN ATTESA DI SALDO</span>
                        <p class="text-zinc-300 text-xs mt-1">Conferma di aver ricevuto il pagamento (es. Revolut) da parte dell'utente per sbloccare e inviare il pass definitivo.</p>
                    </div>
                    <form action="{{ route('admin.tickets.unlock', $stripe_session_id) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-6 py-3 bg-lime-500 hover:bg-lime-400 text-black font-extrabold text-xs uppercase tracking-widest transition shadow-[0_0_15px_rgba(163,230,53,0.6)] cursor-pointer">
                            SBLOCCA E INVIA PASS &rarr;
                        </button>
                    </form>
                </div>
            @endif

            <div class="border-t border-zinc-800 pt-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <span class="text-xs text-red-400 uppercase">// ZONA PERICOLO AMMINISTRATIVA</span>
                <form action="{{ route('admin.tickets.destroy', $stripe_session_id) }}" method="POST" onsubmit="return confirm('ATTENZIONE: Vuoi davvero invalidare e rimuovere definitivamente questa transazione e tutti i pass associati?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-950 hover:bg-red-900 text-red-400 border border-red-600/60 text-xs font-bold uppercase tracking-wider transition cursor-pointer">
                        ANNULLA / INVALIDA TRANSAZIONE
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
