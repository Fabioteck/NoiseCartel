<x-guest-layout>
    <div class="space-y-6 font-mono">
        <div class="flex flex-col md:flex-row items-center justify-between border-b border-zinc-800 pb-4 gap-4">
            <h1 class="font-mono text-xl font-bold text-white tracking-widest uppercase">// GESTIONE PRENOTAZIONI & CAPACITÀ</h1>
            <div class="flex flex-wrap items-center space-x-3 w-full md:w-auto justify-between md:justify-end gap-2">
                <a href="{{ route('admin.tickets.export') }}" class="px-4 py-2 bg-lime-500 hover:bg-lime-400 text-black font-extrabold text-xs uppercase tracking-wider transition shadow-[0_0_15px_rgba(163,230,53,0.5)]">ESPORTA LISTA</a>
                <input type="text" id="ticketSearch" placeholder="CERCA PER NOME O EMAIL..." class="bg-black border border-lime-400/50 text-white text-xs px-4 py-2 uppercase tracking-wider focus:border-lime-400 focus:ring-lime-400 w-56">
                <a href="{{ route('admin.dashboard') }}" class="font-mono text-xs text-zinc-400 hover:text-white uppercase">&larr; Dashboard</a>
            </div>
        </div>

        <!-- Compact Capacity Counter Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-zinc-950 border border-zinc-800 p-4 space-y-1 shadow-[0_0_15px_rgba(0,0,0,0.6)] backdrop-blur">
                <span class="text-[10px] text-zinc-400 uppercase tracking-widest">// RICHIESTE TOTALI</span>
                <div class="text-2xl font-black text-white tracking-wider">{{ $totalRichieste }} <span class="text-xs text-zinc-500">/ 200</span></div>
            </div>
            <div class="bg-zinc-950 border border-zinc-800 p-4 space-y-1 shadow-[0_0_15px_rgba(0,0,0,0.6)] backdrop-blur">
                <span class="text-[10px] text-lime-400 uppercase tracking-widest">// EFFETTIVAMENTE VENDUTI</span>
                <div class="text-2xl font-black text-lime-400 tracking-wider">{{ $totaleVenduti }}</div>
            </div>
            <div class="bg-zinc-950 border border-zinc-800 p-4 space-y-1 shadow-[0_0_15px_rgba(0,0,0,0.6)] backdrop-blur">
                <span class="text-[10px] text-orange-400 uppercase tracking-widest">// PRENOTATI IN ATTESA</span>
                <div class="text-2xl font-black text-orange-400 tracking-wider">{{ $totaleInAttesa }}</div>
            </div>
        </div>

        <div class="bg-zinc-950 border border-zinc-800 overflow-x-auto shadow-[0_0_30px_rgba(0,0,0,0.8)]">
            <table id="ticketsTable" class="w-full text-left text-xs font-mono">
                <thead class="bg-zinc-900 text-zinc-400 uppercase border-b border-zinc-800 text-[10px]">
                    <tr>
                        <th class="py-2 px-3">PARTECIPANTE & CONTATTI</th>
                        <th class="py-2 px-3 whitespace-nowrap">CODICE PASS / TARIFFA</th>
                        <th class="py-2 px-3 text-center">STATO INGRESSO</th>
                        <th class="py-2 px-3 whitespace-nowrap">DATA</th>
                        <th class="py-2 px-3 text-right">AZIONE</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-900 text-zinc-300">
                    @forelse($tickets as $ticket)
                        <tr class="hover:bg-zinc-900/50 transition ticket-row">
                            <td class="py-1.5 px-3">
                                <div class="font-bold text-white text-xs uppercase tracking-wider ticket-name">{{ $ticket->name }}</div>
                                <div class="text-zinc-400 text-[10px] ticket-email">{{ $ticket->email }}</div>
                                <div class="text-zinc-500 text-[10px]">{{ $ticket->telefono ?? 'N/D' }}</div>
                            </td>
                            <td class="py-1.5 px-3 whitespace-nowrap">
                                <span class="font-mono text-lime-400 font-bold tracking-wider block text-xs">{{ $ticket->ticket_code }}</span>
                                <span class="text-[9px] text-zinc-500 uppercase tracking-widest">{{ strtoupper($ticket->tipo_tariffa ?? 'INTERO') }} &bull; CASSA</span>
                            </td>
                            <td class="py-1.5 px-3 text-center whitespace-nowrap">
                                @if(($ticket->status ?? 'pagato') === 'in_attesa')
                                    <span class="px-2 py-0.5 bg-orange-500 text-black font-bold text-[9px] uppercase tracking-wider rounded animate-pulse">IN ATTESA</span>
                                @elseif($ticket->is_checked_in)
                                    <span class="px-2 py-0.5 bg-lime-500 text-black font-bold text-[9px] uppercase tracking-wider shadow-[0_0_8px_rgba(163,230,53,0.4)]">ENTRATO</span>
                                @else
                                    <span class="px-2 py-0.5 bg-zinc-900 border border-lime-400 text-lime-400 font-bold text-[9px] uppercase tracking-wider">PAGATO</span>
                                @endif
                            </td>
                            <td class="py-1.5 px-3 text-zinc-400 text-[10px] whitespace-nowrap">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-1.5 px-3 text-right whitespace-nowrap space-x-1">
                                @if(($ticket->status ?? 'pagato') === 'in_attesa')
                                    <form action="{{ route('admin.tickets.sblocca', $ticket) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 bg-lime-500 hover:bg-lime-400 text-black font-extrabold text-[10px] uppercase tracking-wider transition shadow-[0_0_12px_rgba(163,230,53,0.6)] cursor-pointer">
                                            SBLOCCA PASS
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.tickets.show', $ticket->stripe_session_id ?? 'offline') }}" class="px-2 py-1 bg-zinc-900 hover:bg-lime-500 text-lime-400 hover:text-black border border-lime-400/50 text-[10px] font-bold uppercase tracking-wider transition">
                                    DETTAGLI
                                </a>
                                <a href="{{ route('admin.checkin', $ticket->ticket_code) }}" class="px-2 py-1 bg-zinc-900 hover:bg-lime-500 text-lime-400 hover:text-black border border-lime-400/50 text-[10px] font-bold uppercase tracking-wider transition">
                                    SCAN
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-zinc-500 font-mono">Nessuna prenotazione effettuata al momento.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $tickets->links() }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('ticketSearch');
            const rows = document.querySelectorAll('.ticket-row');

            searchInput.addEventListener('input', function() {
                const term = searchInput.value.toLowerCase();
                rows.forEach(row => {
                    const name = row.querySelector('.ticket-name').textContent.toLowerCase();
                    const email = row.querySelector('.ticket-email').textContent.toLowerCase();
                    if (name.includes(term) || email.includes(term)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    </script>
</x-guest-layout>
