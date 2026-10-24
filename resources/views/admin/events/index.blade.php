<x-guest-layout>
    <div class="space-y-6 font-mono">
        <div class="flex items-center justify-between border-b border-zinc-800 pb-4">
            <h1 class="font-mono text-xl font-bold text-white tracking-widest uppercase">GESTIONE EVENTI & PREVENDITE</h1>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.events.create') }}" class="font-mono text-xs bg-lime-500 hover:bg-lime-400 text-black px-3 py-1.5 font-bold uppercase tracking-wider transition">
                    + NUOVO EVENTO
                </a>
                <a href="{{ route('admin.dashboard') }}" class="font-mono text-xs text-zinc-400 hover:text-white uppercase">&larr; Dashboard</a>
            </div>
        </div>

        @if (session('success'))
            <div class="p-3 bg-zinc-950 border border-lime-400/50 text-lime-400 font-mono text-xs rounded-none">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-zinc-950 border border-zinc-800 overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-zinc-900 text-zinc-400 uppercase font-mono border-b border-zinc-800">
                    <tr>
                        <th class="p-4">Titolo / Luogo</th>
                        <th class="p-4">Data</th>
                        <th class="p-4">Prezzo</th>
                        <th class="p-4">Stato</th>
                        <th class="p-4 text-right">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-900 text-zinc-300">
                    @forelse($events as $event)
                        <tr class="hover:bg-zinc-900/50 transition">
                            <td class="p-4 font-bold text-white">
                                {{ $event->title }}
                                <div class="text-xs text-lime-400 font-normal">{{ $event->location }} - {{ $event->city }}</div>
                            </td>
                            <td class="p-4">{{ $event->date->format('d/m/Y H:i') }}</td>
                            <td class="p-4 font-bold">{{ number_format($event->price_cents / 100, 2) }} €</td>
                            <td class="p-4">
                                @if($event->is_active)
                                    <span class="px-2 py-1 bg-lime-500/20 border border-lime-400 text-lime-400 text-[10px] font-bold">ATTIVO</span>
                                @else
                                    <span class="px-2 py-1 bg-zinc-800 text-zinc-400 text-[10px]">INATTIVO</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('admin.events.edit', $event) }}" class="text-lime-400 hover:underline">Modifica</a>
                                <form enctype="multipart/form-data" action="{{ route('admin.events.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Sei sicuro di voler eliminare questo evento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:underline">Elimina</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-zinc-500">Nessun evento registrato.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4">
            {{ $events->links() }}
        </div>
    </div>
</x-guest-layout>
