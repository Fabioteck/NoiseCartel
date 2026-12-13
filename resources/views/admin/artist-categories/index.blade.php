<x-guest-layout>
    <div class="space-y-6">
        <div class="flex items-center justify-between border-b border-zinc-800 pb-4">
            <h1 class="font-mono text-lg font-bold text-white uppercase tracking-wider">CATEGORIE ARTISTI</h1>
            <a href="{{ route('admin.artists.index') }}" class="font-mono text-xs text-gray-400 hover:text-white">&larr; GESTIONE ARTISTI</a>
        </div>

        @if (session('success'))
            <div class="p-3 bg-zinc-950 border border-green-900/50 text-green-400 font-mono text-xs rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-zinc-900/50 border border-red-500 rounded text-red-400 font-mono text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Aggiungi Nuova Categoria -->
        <form action="{{ route('admin.artist-categories.store') }}" method="POST" class="bg-zinc-950 border border-zinc-800 p-4 rounded-lg flex flex-col sm:flex-row gap-3 items-end">
            @csrf
            <div class="flex-1 w-full">
                <label class="block font-mono text-xs text-gray-400 uppercase mb-1">Nuova Categoria</label>
                <input type="text" name="name" required placeholder="ES. RESIDENT DJ" class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
            </div>
            <div class="w-full sm:w-28">
                <label class="block font-mono text-xs text-gray-400 uppercase mb-1">Ordine</label>
                <input type="number" name="sort_order" placeholder="0" class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
            </div>
            <button type="submit" class="w-full sm:w-auto font-mono text-xs bg-lime-500 hover:bg-lime-400 text-black font-bold px-4 py-2.5 rounded uppercase tracking-wider transition">
                + AGGIUNGI
            </button>
        </form>

        <!-- Lista Categorie -->
        <div class="bg-black border border-zinc-800 rounded-lg divide-y divide-zinc-800">
            @forelse($categories as $cat)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <form action="{{ route('admin.artist-categories.update', $cat) }}" method="POST" class="flex-1 flex flex-col sm:flex-row gap-2 items-center">
                        @csrf
                        @method('PUT')
                        <input type="number" name="sort_order" value="{{ $cat->sort_order }}" class="w-16 bg-zinc-950 border border-zinc-800 rounded text-gray-300 font-mono text-xs px-2 py-1.5 text-center" title="Ordine">
                        <input type="text" name="name" value="{{ $cat->name }}" required class="flex-1 w-full bg-zinc-950 border border-zinc-800 rounded text-white font-mono text-sm px-3 py-1.5 focus:border-lime-500 focus:ring-0">
                        <span class="font-mono text-xs text-zinc-500 whitespace-nowrap">({{ $cat->artists_count }} artisti)</span>
                        <button type="submit" class="font-mono text-xs bg-zinc-900 hover:bg-zinc-800 text-lime-400 border border-zinc-700 px-3 py-1.5 rounded uppercase">SALVA</button>
                    </form>
                    <form action="{{ route('admin.artist-categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Eliminare questa categoria?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-mono text-xs text-red-400 hover:text-red-300 px-2 py-1.5 bg-zinc-950 border border-zinc-800 rounded uppercase">ELIMINA</button>
                    </form>
                </div>
            @empty
                <div class="p-6 text-center font-mono text-xs text-gray-500">Nessuna categoria presente.</div>
            @endforelse
        </div>
    </div>
</x-guest-layout>