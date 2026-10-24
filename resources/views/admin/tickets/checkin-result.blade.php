<x-guest-layout>
    <div class="max-w-xl mx-auto px-4 py-16 text-center space-y-8 font-mono">
        <div class="bg-zinc-950 border 
            @if($status === 'SUCCESS') border-lime-400 shadow-[0_0_60px_rgba(163,230,53,0.5)] 
            @elseif($status === 'ALREADY_USED') border-yellow-500 shadow-[0_0_60px_rgba(234,179,8,0.5)] 
            @else border-red-600 shadow-[0_0_60px_rgba(220,38,38,0.5)] @endif 
            p-8 md:p-12 space-y-6">
            
            <div class="px-4 py-6 font-black text-xl md:text-3xl uppercase tracking-widest leading-tight
                @if($status === 'SUCCESS') bg-lime-500 text-black shadow-[0_0_25px_rgba(163,230,53,0.8)]
                @elseif($status === 'ALREADY_USED') bg-yellow-500 text-black shadow-[0_0_25px_rgba(234,179,8,0.8)]
                @else bg-red-600 text-white shadow-[0_0_25px_rgba(220,38,38,0.8)] @endif">
                {{ $message }}
            </div>

            @if($ticket)
                <div class="space-y-4 pt-6 text-left border-t border-zinc-800 text-xs md:text-sm font-mono">
                    <div class="flex justify-between text-zinc-400">
                        <span>ACQUIRENTE:</span>
                        <span class="text-white font-bold uppercase">{{ $ticket->name }}</span>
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
                        <span class="text-white font-bold uppercase">{{ $ticket->event->title ?? 'NOISE CARTEL' }}</span>
                    </div>
                    @if(isset($checkin_time) && $status === 'ALREADY_USED')
                        <div class="flex justify-between text-yellow-400 pt-2 border-t border-zinc-900">
                            <span>SCANNERIZZATO IL:</span>
                            <span class="font-bold">{{ $checkin_time }}</span>
                        </div>
                    @endif
                </div>
            @endif

            <div class="pt-6">
                <a href="{{ route('admin.tickets.index') }}" class="inline-block bg-lime-500 hover:bg-lime-400 text-black font-extrabold px-8 py-4 uppercase tracking-widest transition shadow-[0_0_20px_rgba(163,230,53,0.6)]">
                    TORNA A TICKETS & TELEMETRY
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
