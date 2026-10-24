<x-guest-layout>
    <div class="max-w-xl mx-auto px-4 py-16 text-center space-y-8 font-mono">
        <div class="bg-zinc-950 border 
            @if($status === 'valid') border-lime-400 shadow-[0_0_50px_rgba(163,230,53,0.4)] 
            @elseif($status === 'used') border-yellow-500 shadow-[0_0_50px_rgba(234,179,8,0.4)] 
            @else border-red-500 shadow-[0_0_50px_rgba(239,68,68,0.4)] @endif 
            p-8 md:p-12 space-y-6">
            
            <div class="inline-block px-6 py-4 font-black text-xl md:text-2xl uppercase tracking-widest
                @if($status === 'valid') bg-lime-500 text-black shadow-[0_0_20px_rgba(163,230,53,0.8)]
                @elseif($status === 'used') bg-yellow-500 text-black shadow-[0_0_20px_rgba(234,179,8,0.8)]
                @else bg-red-600 text-white shadow-[0_0_20px_rgba(239,68,68,0.8)] @endif">
                {{ $message }}
            </div>

            @if($ticket)
                <div class="space-y-4 pt-4 text-left border-t border-zinc-800 text-xs md:text-sm">
                    <div class="flex justify-between text-zinc-400">
                        <span>ACQUIRENTE:</span>
                        <span class="text-white font-bold">{{ $ticket->name }}</span>
                    </div>
                    <div class="flex justify-between text-zinc-400">
                        <span>EMAIL:</span>
                        <span class="text-white font-bold">{{ $ticket->email }}</span>
                    </div>
                    <div class="flex justify-between text-zinc-400">
                        <span>CODICE PASS:</span>
                        <span class="text-lime-400 font-bold tracking-wider">{{ $ticket->ticket_code }}</span>
                    </div>
                    <div class="flex justify-between text-zinc-400">
                        <span>EVENTO:</span>
                        <span class="text-white font-bold">{{ $ticket->event->title ?? 'NOISE CARTEL' }}</span>
                    </div>
                </div>
            @endif

            <div class="pt-6">
                <a href="{{ route('admin.dashboard') }}" class="inline-block bg-zinc-900 hover:bg-zinc-800 text-lime-400 border border-lime-400/50 font-bold px-8 py-4 uppercase tracking-widest transition shadow-[0_0_15px_rgba(163,230,53,0.2)]">
                    TORNA ALLA DASHBOARD
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
