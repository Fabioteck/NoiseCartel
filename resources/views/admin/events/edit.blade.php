<x-guest-layout>
    <div class="max-w-2xl mx-auto space-y-6 font-mono">
        <div class="flex items-center justify-between border-b border-zinc-800 pb-4">
            <h1 class="font-mono text-xl font-bold text-white tracking-widest uppercase">MODIFICA EVENTO & LOCANDINA</h1>
            <a href="{{ route('admin.events.index') }}" class="text-xs text-zinc-400 hover:text-white uppercase">&larr; Indietro</a>
        </div>

        @if ($errors->any())
            <div class="p-3 bg-zinc-950 border border-lime-400/50 text-lime-300 text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="bg-zinc-950 border border-zinc-800 p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2">Titolo Evento</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required class="w-full bg-black border border-zinc-800 text-white text-sm px-4 py-3 focus:border-lime-400 focus:ring-lime-400">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2">Città</label>
                    <input type="text" name="city" value="{{ old('city', $event->city) }}" required class="w-full bg-black border border-zinc-800 text-white text-sm px-4 py-3 focus:border-lime-400 focus:ring-lime-400">
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2">Location / Club</label>
                    <input type="text" name="location" value="{{ old('location', $event->location) }}" required class="w-full bg-black border border-zinc-800 text-white text-sm px-4 py-3 focus:border-lime-400 focus:ring-lime-400">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2">Data e Ora</label>
                    <input type="datetime-local" name="date" value="{{ old('date', $event->date->format('Y-m-d\TH:i')) }}" required class="w-full bg-black border border-zinc-800 text-white text-sm px-4 py-3 focus:border-lime-400 focus:ring-lime-400">
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2">Prezzo (Centesimi)</label>
                    <input type="number" name="price_cents" value="{{ old('price_cents', $event->price_cents) }}" required class="w-full bg-black border border-zinc-800 text-white text-sm px-4 py-3 focus:border-lime-400 focus:ring-lime-400">
                    <span class="text-[10px] text-zinc-500 mt-1 block">1500 = 15.00 €</span>
                </div>
                <div>
                    <label class="block text-xs text-zinc-300 uppercase tracking-wider mb-2">Limite Biglietti</label>
                    <input type="number" name="tickets_limit" value="{{ old('tickets_limit', $event->tickets_limit) }}" required class="w-full bg-black border border-zinc-800 text-white text-sm px-4 py-3 focus:border-lime-400 focus:ring-lime-400">
                </div>
            </div>

            <div>
                <label class="block text-xs text-lime-400 uppercase tracking-wider mb-2 font-bold">Locandina Evento (Flyer)</label>
                @if($event->flyer_path)
                    <div class="mb-3">
                        <img src="{{ Str::startsWith($event->flyer_path, ['http://', 'https://', 'img/']) ? asset($event->flyer_path) : asset('storage/' . $event->flyer_path) }}" alt="Flyer" class="w-32 h-auto border border-lime-400">
                    </div>
                @endif
                <input type="file" name="flyer" accept="image/*" class="w-full bg-black border border-lime-400/50 text-zinc-300 text-xs p-3 file:mr-4 file:py-2 file:px-4 file:rounded-none file:border-0 file:text-xs file:font-bold file:bg-lime-500 file:text-black hover:file:bg-lime-400">
            </div>

            <div class="flex items-center space-x-3 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $event->is_active) ? 'checked' : '' }} class="bg-black border-zinc-800 text-lime-500 focus:ring-lime-400 w-5 h-5">
                <label for="is_active" class="text-xs text-zinc-300 uppercase tracking-wider font-bold">Imposta come Evento Attivo in Evidenza (Hero)</label>
            </div>

            <div class="flex items-center space-x-3 pt-2">
                <input type="checkbox" name="prenotazioni_attive" id="prenotazioni_attive" value="1" {{ old('prenotazioni_attive', $event->prenotazioni_attive) ? 'checked' : '' }} class="bg-black border-zinc-800 text-lime-500 focus:ring-lime-400 w-5 h-5">
                <label for="prenotazioni_attive" class="text-xs text-zinc-300 uppercase tracking-wider font-bold">Abilita Prenotazioni Online (Form attivo in home)</label>
            </div>

            <div class="flex items-center space-x-3 pt-2">
                <input type="checkbox" name="accetta_stripe" id="accetta_stripe" value="1" {{ old('accetta_stripe', $event->accetta_stripe) ? 'checked' : '' }} class="bg-black border-zinc-800 text-lime-500 focus:ring-lime-400 w-5 h-5">
                <label for="accetta_stripe" class="text-xs text-zinc-300 uppercase tracking-wider font-bold">Accetta Pagamenti con Carta (Stripe)</label>
            </div>

            <div class="flex items-center space-x-3 pt-2">
                <input type="checkbox" name="accetta_paypal" id="accetta_paypal" value="1" {{ old('accetta_paypal', $event->accetta_paypal) ? 'checked' : '' }} class="bg-black border-zinc-800 text-lime-500 focus:ring-lime-400 w-5 h-5">
                <label for="accetta_paypal" class="text-xs text-zinc-300 uppercase tracking-wider font-bold">Accetta Pagamenti con PayPal</label>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-lime-500 hover:bg-lime-400 text-black font-extrabold uppercase tracking-widest transition shadow-[0_0_20px_rgba(163,230,53,0.6)]">
                    AGGIORNA EVENTO
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
