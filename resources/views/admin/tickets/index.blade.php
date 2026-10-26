<x-guest-layout>
    <div class="space-y-6 font-mono">
        <div class="flex flex-col md:flex-row items-center justify-between border-b border-zinc-800 pb-4 gap-4">
            <h1 class="font-mono text-xl font-bold text-white tracking-widest uppercase">TICKETS & TELEMETRY</h1>
            <div class="flex items-center space-x-4 w-full md:w-auto justify-between md:justify-end">
                <input type="text" id="ticketSearch" placeholder="CERCA PER NOME O EMAIL..." class="bg-black border border-lime-400/50 text-white text-xs px-4 py-2 uppercase tracking-wider focus:border-lime-400 focus:ring-lime-400 w-64">
                <a href="{{ route('admin.dashboard') }}" class="font-mono text-xs text-zinc-400 hover:text-white uppercase">&larr; Dashboard</a>
            </div>
        </div>

        <div class="bg-zinc-950 border border-zinc-800 overflow-x-auto shadow-[0_0_30px_rgba(0,0,0,0.8)]">
            <table id="ticketsTable" class="w-full text-left text-xs">
                <thead class="bg-zinc-900 text-zinc-400 uppercase font-mono border-b border-zinc-800">
                    <tr>
                        <th class="p-4">NOME</th>
                        <th class="p-4">CODICE BIGLIETTO</th>
                        <th class="p-4">EMAIL</th>
                        <th class="p-4">METODO DI PAGAMENTO</th>
                        <th class="p-4">STATO TRANSAZIONE</th>
                        <th class="p-4 text-center">STATO INGRESSO</th>
                        <th class="p-4 text-right">AZIONE</th>
                        <th class="p-4">DATA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-900 text-zinc-300">
                    @forelse($tickets as $ticket)
                        @php
                            $isPaypal = str_contains(strtoupper($ticket->ticket_code), 'PAYPAL') || str_starts_with($ticket->stripe_session_id, 'pp_');
                        @endphp
                        <tr class="hover:bg-zinc-900/50 transition ticket-row">
                            <td class="p-4 font-bold text-white ticket-name">{{ $ticket->name }}</td>
                            <td class="p-4 font-mono text-lime-400 font-bold tracking-wider">
                                @if($ticket->stripe_session_id)
                                    <a href="{{ route('admin.tickets.show', $ticket->stripe_session_id) }}" class="hover:underline text-lime-400 font-bold">{{ $ticket->ticket_code }}</a>
                                @else
                                    <a href="#" class="text-zinc-400">{{ $ticket->ticket_code }}</a>
                                @endif
                            </td>
                            <td class="p-4 text-zinc-400 ticket-email">{{ $ticket->email }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 {{ $isPaypal ? 'bg-blue-950 text-blue-400 border border-blue-500/40' : 'bg-zinc-900 text-lime-400 border border-lime-500/40' }} text-[10px] font-bold uppercase tracking-wider">
                                    {{ $isPaypal ? 'PayPal' : 'Stripe' }}
                                </span>
                            </td>
                            <td class="p-4 font-mono text-[10px] text-zinc-400 truncate max-w-[130px]">{{ $ticket->stripe_session_id ?? 'COMPLETED' }}</td>
                            <td class="p-4 text-center">
                                @if($ticket->is_checked_in)
                                    <span class="px-3 py-1 bg-lime-500 text-black font-bold text-[10px] uppercase shadow-[0_0_10px_rgba(163,230,53,0.5)]">ENTRATO</span>
                                @else
                                    <span class="px-3 py-1 bg-zinc-900 border border-lime-400/40 text-lime-400 font-bold text-[10px] uppercase">DA CONTROLLARE</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                @if($ticket->stripe_session_id)
                                    <a href="{{ route('admin.tickets.show', $ticket->stripe_session_id) }}" class="px-3 py-1 bg-zinc-900 hover:bg-zinc-800 text-white border border-zinc-700 text-[10px] font-bold uppercase tracking-wider transition">
                                        DETTAGLIO
                                    </a>
                                @endif
                                <a href="{{ route('admin.checkin', $ticket->ticket_code) }}" class="px-3 py-1 bg-zinc-900 hover:bg-lime-500 text-lime-400 hover:text-black border border-lime-400/50 text-[10px] font-bold uppercase tracking-wider transition">
                                    SCAN
                                </a>
                            </td>
                            <td class="p-4 text-zinc-400 font-mono text-xs">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-12 text-center text-zinc-500 font-mono">Nessun biglietto venduto al momento.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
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
