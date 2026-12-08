<x-layout title="Crea Highlight">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ $story ? 'Aggiungi a Highlight' : 'Crea nuova Highlight' }}
            </h1>
            <a href="{{ route('highlights.index') }}"
                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                <i class="fas fa-arrow-left mr-2"></i>Indietro
            </a>
        </div>

        <form action="{{ route('highlights.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Create Highlight Form -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        {{ $story ? 'Crea nuova highlight' : 'Dettagli Highlight' }}
                    </h2>

                    @if ($story)
                        <input type="hidden" name="story_id" value="{{ $story->id }}">
                    @endif

                    <div class="mb-6">
                        <label for="name"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nome
                            Highlight</label>
                        <input type="text" id="name" name="name" required maxlength="50"
                            placeholder="es: Viaggi, Cucina, Fitness"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Max 50 caratteri</p>
                    </div>

                    <div class="mb-6">
                        <label for="cover_image"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Immagine di
                            copertina (opzionale)</label>
                        <input type="file" id="cover_image" name="cover_image" accept="image/*"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Lascia vuoto per usare la prima storia
                            come copertina</p>
                    </div>

                    <button type="submit"
                        class="w-full py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                        <i class="fas fa-plus mr-2"></i>
                        {{ $story ? 'Crea e Aggiungi' : 'Crea Highlight' }}
                    </button>
                </div>

                <!-- Preview -->
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Anteprima</h2>

                    <div class="flex justify-center">
                        <div class="text-center">
                            <div
                                class="w-32 h-32 mx-auto rounded-full overflow-hidden border-4 border-gray-200 dark:border-gray-700">
                                <div id="preview-cover"
                                    class="w-full h-full bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 flex items-center justify-center">
                                    <i class="fas fa-star text-4xl text-orange-400"></i>
                                </div>
                            </div>
                            <p id="preview-name" class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">
                                Nome Highlight</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Le tue storie appariranno qui</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stories Selection -->
            @if ($stories && $stories->count() > 0)
                <div class="mt-8 bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                        Seleziona le storie da aggiungere
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                        Seleziona una o più storie da includere in questa highlight
                    </p>

                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-4" id="stories-grid">
                        @foreach ($stories as $s)
                            @php
                                $isSelected = $story && $story->id === $s->id;
                            @endphp
                            <label class="cursor-pointer group">
                                <input type="checkbox" name="story_ids[]" value="{{ $s->id }}"
                                    class="sr-only story-checkbox" data-story-id="{{ $s->id }}"
                                    {{ $isSelected ? 'checked' : '' }}>
                                <div
                                    class="relative rounded-xl overflow-hidden aspect-square transition-all group-hover:scale-105
                                    {{ $isSelected ? 'ring-4 ring-orange-500' : 'ring-2 ring-transparent hover:ring-orange-500' }}">
                                    <img src="/storage/{{ $s->image }}" alt="Story"
                                        class="w-full h-full object-cover">
                                    @if ($isSelected)
                                        <div class="absolute inset-0 bg-orange-500/30 flex items-center justify-center">
                                            <i class="fas fa-check text-white text-2xl"></i>
                                        </div>
                                    @endif
                                    <div
                                        class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2">
                                        <span class="text-white text-xs">
                                            {{ $s->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (!$story)
                <!-- Link to manage highlights -->
                <div class="mt-8 text-center">
                    <a href="{{ route('highlights.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                        <i class="fas fa-edit"></i>
                        Gestisci Highlights esistenti
                    </a>
                </div>
            @endif
        </form>
    </div>

    <script>
        document.getElementById('name').addEventListener('input', function(e) {
            const previewName = document.getElementById('preview-name');
            const previewCover = document.getElementById('preview-cover');

            if (e.target.value.trim()) {
                previewName.textContent = e.target.value;
                previewCover.innerHTML = '<i class="fas fa-star text-4xl text-orange-400"></i>';
            } else {
                previewName.textContent = 'Nome Highlight';
            }
        });

        // Story checkbox selection
        document.querySelectorAll('.story-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const parent = this.closest('label');
                const div = parent.querySelector('div');

                if (this.checked) {
                    div.classList.remove('ring-2', 'ring-transparent', 'hover:ring-orange-500');
                    div.classList.add('ring-4', 'ring-orange-500');

                    // Add check overlay
                    let overlay = div.querySelector('.absolute.inset-0');
                    if (!overlay) {
                        overlay = document.createElement('div');
                        overlay.className =
                            'absolute inset-0 bg-orange-500/30 flex items-center justify-center';
                        overlay.innerHTML = '<i class="fas fa-check text-white text-2xl"></i>';
                        div.appendChild(overlay);
                    }
                } else {
                    div.classList.remove('ring-4', 'ring-orange-500');
                    div.classList.add('ring-2', 'ring-transparent', 'hover:ring-orange-500');

                    // Remove check overlay
                    const overlay = div.querySelector('.absolute.inset-0');
                    if (overlay) {
                        overlay.remove();
                    }
                }
            });
        });
    </script>
</x-layout>
