<x-guest-layout>
    <div class="space-y-6">
        <div class="flex items-center justify-between border-b border-zinc-800 pb-4">
            <h1 class="font-mono text-lg font-bold text-white uppercase tracking-wider">MODIFICA ARTISTA</h1>
            <a href="{{ route('admin.artists.index') }}" class="font-mono text-xs text-gray-400 hover:text-white">← INDIETRO</a>
        </div>

        @if ($errors->any())
            <div class="p-3 bg-zinc-900/50 border border-lime-600 rounded text-lime-300 font-mono text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form enctype="multipart/form-data" action="{{ route('admin.artists.update', $artist) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block font-mono text-xs text-gray-300 uppercase tracking-wider mb-1">Nome</label>
                <input type="text" name="name" id="name" value="{{ old('name', $artist->name) }}" required class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
            </div>

                        <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="artist_category_id" class="block font-mono text-xs text-gray-300 uppercase tracking-wider">Categoria</label>
                    <a href="{{ route('admin.artist-categories.index') }}" class="font-mono text-[11px] text-lime-400 hover:underline">+ Gestisci Categorie</a>
                </div>
                <select name="artist_category_id" id="artist_category_id" required class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
                    <option value="">-- SELEZIONA CATEGORIA --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('artist_category_id', $artist->artist_category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="bio" class="block font-mono text-xs text-gray-300 uppercase tracking-wider mb-1">Biografia</label>
                <textarea name="bio" id="bio" rows="5" required class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">{{ old('bio', $artist->bio) }}</textarea>
            </div>

            <div>
                <label class="block font-mono text-xs text-gray-300 uppercase tracking-wider mb-1">Foto Artista</label>
                <input type="hidden" name="image" id="image_path_input" value="{{ old('image', $artist->image) }}">
                <input type="file" id="image_file_ajax" class="hidden" accept="image/*">
                
                <div class="flex items-center space-x-4">
                    <button type="button" id="upload_btn" class="font-mono text-xs bg-zinc-800 hover:bg-zinc-700 text-white px-3 py-2 rounded uppercase border border-zinc-700 transition">
                        CARICA FOTO ARTISTA
                    </button>
                    <span id="upload_status" class="font-mono text-xs text-zinc-400">Nessun file selezionato</span>
                </div>

                <div id="image_preview_container" class="mt-3 {{ old('image', $artist->image) ? '' : 'hidden' }}">
                    <img id="image_preview" src="{{ old('image', $artist->image) ? asset(old('image', $artist->image)) : '' }}" alt="Preview" class="w-24 h-24 object-cover rounded border border-zinc-700">
                </div>
            </div>

            <div class="border-t border-zinc-800 pt-4 space-y-4">
                <h3 class="font-mono text-xs text-lime-400 uppercase tracking-widest font-bold">LINK SOCIAL ARTISTA (OPZIONALI)</h3>
                
                <div>
                    <label for="soundcloud" class="block font-mono text-xs text-gray-300 uppercase tracking-wider mb-1">SoundCloud URL</label>
                    <input type="url" name="soundcloud" id="soundcloud" value="{{ old('soundcloud', $artist->social_links['soundcloud'] ?? '') }}" class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
                </div>

                <div>
                    <label for="spotify" class="block font-mono text-xs text-gray-300 uppercase tracking-wider mb-1">Spotify URL</label>
                    <input type="url" name="spotify" id="spotify" value="{{ old('spotify', $artist->social_links['spotify'] ?? '') }}" class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
                </div>

                <div>
                    <label for="youtube" class="block font-mono text-xs text-gray-300 uppercase tracking-wider mb-1">YouTube URL</label>
                    <input type="url" name="youtube" id="youtube" value="{{ old('youtube', $artist->social_links['youtube'] ?? '') }}" class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
                </div>

                <div>
                    <label for="instagram" class="block font-mono text-xs text-gray-300 uppercase tracking-wider mb-1">Instagram URL</label>
                    <input type="url" name="instagram" id="instagram" value="{{ old('instagram', $artist->social_links['instagram'] ?? '') }}" class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
                </div>

                <div>
                    <label for="facebook" class="block font-mono text-xs text-gray-300 uppercase tracking-wider mb-1">Facebook URL</label>
                    <input type="url" name="facebook" id="facebook" value="{{ old('facebook', $artist->social_links['facebook'] ?? '') }}" class="w-full bg-black border border-zinc-800 rounded text-white font-mono text-sm px-3 py-2 focus:border-lime-500 focus:ring-0">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="font-mono text-xs bg-lime-500 hover:bg-lime-400 text-white uppercase px-4 py-2 rounded tracking-wider transition">
                    AGGIORNA ARTISTA
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uploadBtn = document.getElementById('upload_btn');
            const fileInput = document.getElementById('image_file_ajax');
            const pathInput = document.getElementById('image_path_input');
            const statusSpan = document.getElementById('upload_status');
            const previewContainer = document.getElementById('image_preview_container');
            const previewImg = document.getElementById('image_preview');

            uploadBtn.addEventListener('click', function() {
                fileInput.click();
            });

            fileInput.addEventListener('change', function() {
                if (fileInput.files.length === 0) return;
                const file = fileInput.files[0];
                const formData = new FormData();
                formData.append('file', file);

                statusSpan.textContent = 'Caricamento in corso...';

                fetch('{{ route("admin.media.upload") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        pathInput.value = data.path;
                        previewImg.src = data.url;
                        previewContainer.classList.remove('hidden');
                        statusSpan.textContent = 'Caricamento completato!';
                    } else {
                        statusSpan.textContent = data.message || 'Errore durante il caricamento.';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    statusSpan.textContent = 'Errore di rete.';
                });
            });
        });
    </script>
</x-guest-layout>
