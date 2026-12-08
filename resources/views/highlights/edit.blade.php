<x-layout title="Modifica Highlight">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Modifica Highlight</h1>
            <a href="{{ route('highlights.index') }}"
                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                <i class="fas fa-arrow-left mr-2"></i>Indietro
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Highlight Details -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Dettagli Highlight</h2>

                <form action="{{ route('highlights.update', $highlight) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                            Immagine di copertina
                        </label>

                        <div class="flex items-center gap-5">

                            <!-- Preview circle -->
                            <div id="cover-preview-wrapper"
                                class="relative w-28 h-28 rounded-full overflow-hidden cursor-pointer group
                   bg-gray-200 dark:bg-gray-700 ring-2 ring-transparent
                   hover:ring-orange-400 transition">

                                <img id="cover-preview" src="{{ $highlight->cover_image_url }}"
                                    class="w-full h-full object-cover">

                                <!-- overlay -->
                                <div
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100
                       flex items-center justify-center transition">

                                    <i class="fas fa-camera text-white text-lg"></i>
                                </div>
                            </div>


                            <!-- Drop zone text -->
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <p class="font-medium text-gray-700 dark:text-gray-300">
                                    Cambia copertina
                                </p>
                                <p class="text-xs">
                                    Clicca o trascina un'immagine • JPG/PNG • max 2MB
                                </p>
                            </div>

                            <!-- hidden input -->
                            <input id="cover-input" type="file" name="cover_image" accept="image/*" class="hidden">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nome
                        </label>

                        <input type="text" name="name" value="{{ old('name', $highlight->name) }}" maxlength="50"
                            required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300
               dark:border-gray-700 bg-white dark:bg-gray-800
               focus:ring-2 focus:ring-orange-500">
                    </div>


                    <div class="mb-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_visible" value="1"
                                {{ old('is_visible', $highlight->is_visible) ? 'checked' : '' }}
                                class="w-5 h-5 rounded border-gray-300 text-orange-500 focus:ring-orange-500">

                            <span class="text-sm text-gray-700 dark:text-gray-300">
                                Visibile nel profilo
                            </span>
                        </label>
                    </div>


                    <button type="submit"
                        class="w-full py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                        <i class="fas fa-save mr-2"></i>
                        Salva modifiche
                    </button>
                </form>

                <!-- Delete -->
                <form action="{{ route('highlights.destroy', $highlight->id) }}" method="POST" class="mt-4"
                    onsubmit="return confirm('Eliminare questa highlight?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full py-2 border border-red-500 text-red-500 rounded-full font-medium hover:bg-red-50 dark:hover:bg-red-900/20 transition-all">
                        <i class="fas fa-trash mr-2"></i>Elimina Highlight
                    </button>
                </form>
            </div>

            <!-- Stories in Highlight -->
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    Storie nell'highlight ({{ $highlight->stories->count() }})
                </h2>

                @if ($highlight->stories->count() > 0)
                    <div class="grid grid-cols-4 gap-2 mb-4">
                        @foreach ($highlight->stories as $story)
                            <div class="relative group">
                                @if (!empty($story->image))
                                    <img src="/storage/{{ $story->image }}" alt="Story"
                                        class="w-full aspect-square rounded-lg object-cover">
                                @else
                                    <div class="w-full aspect-square rounded-lg bg-gradient-to-br from-orange-500 via-pink-500 to-purple-600"></div>
                                @endif
                                <form action="{{ route('highlights.remove-story', $highlight->id) }}" method="POST"
                                    class="absolute -top-2 -right-2 opacity-0 group-hover:opacity-100 transition-opacity z-10">
                                    @csrf
                                    <input type="hidden" name="story_id" value="{{ $story->id }}">
                                    <button type="submit"
                                        class="w-6 h-6 bg-red-500 text-white rounded-full text-xs flex items-center justify-center shadow-lg hover:bg-red-600">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 mb-4">
                        <i class="fas fa-photo-video text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500 dark:text-gray-400">Nessuna storia in questa highlight</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Add Stories Section -->
        <div class="mt-8 bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Aggiungi storie</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Clicca sulle storie per selezionarle, poi premi
                "Aggiungi selezionate"</p>

            @if ($storiesNotInHighlight->count() > 0)
                <form action="{{ route('highlights.update-stories', $highlight->id) }}" method="POST"
                    id="add-stories-form">
                    @csrf

                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-3 mb-4"
                        id="stories-grid">
                        @foreach ($storiesNotInHighlight as $story)
                            <label class="cursor-pointer group relative select-none"
                                onclick="toggleStorySelection(this, {{ $story->id }})">
                                <input type="checkbox" name="story_ids[]" value="{{ $story->id }}"
                                    class="story-checkbox peer hidden" data-story-id="{{ $story->id }}"
                                    id="story-{{ $story->id }}">
                                <div
                                    class="relative rounded-xl overflow-hidden aspect-square transition-all
                                    story-item border-2 border-transparent peer-checked:border-orange-500
                                    hover:border-orange-300 dark:hover:border-orange-700">
                                    @if (!empty($story->image))
                                        <img src="/storage/{{ $story->image }}" alt="Story"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-orange-500 via-pink-500 to-purple-600"></div>
                                    @endif
                                    <!-- Check overlay -->
                                    <div
                                        class="absolute inset-0 bg-orange-500/0 peer-checked:bg-orange-500/30 transition-colors flex items-center justify-center">
                                        <i
                                            class="fas fa-check-circle text-white text-2xl opacity-0 peer-checked:opacity-100 scale-50 peer-checked:scale-100 transition-all shadow-lg"></i>
                                    </div>
                                    <!-- Date badge -->
                                    <div
                                        class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2">
                                        <span
                                            class="text-white text-xs">{{ $story->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                            class="py-3 px-6 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                            <i class="fas fa-plus mr-2"></i>Aggiungi selezionate
                        </button>
                        <span class="text-sm text-gray-500 dark:text-gray-400" id="selection-count">
                            0 storie selezionate
                        </span>
                    </div>
                </form>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-check-circle text-4xl text-green-500 mb-2"></i>
                    <p class="text-gray-500 dark:text-gray-400">Tutte le storie sono già in questa highlight!</p>
                </div>
            @endif
        </div>

        <!-- Other Highlights -->
        @if ($highlights->count() > 1)
            <div class="mt-8 bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Altre Highlights</h2>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach ($highlights->where('id', '!=', $highlight->id) as $h)
                        <a href="{{ route('highlights.edit', $h->id) }}" class="text-center group">
                            <div
                                class="w-20 h-20 mx-auto rounded-full overflow-hidden border-2 border-gray-200 dark:border-gray-700 group-hover:border-orange-500 transition-colors">
                                <img src="{{ $h->cover_image_url }}" alt="{{ $h->name }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <p class="mt-2 text-sm text-gray-700 dark:text-gray-300 truncate">{{ $h->name }}</p>
                            <p class="text-xs text-gray-500">{{ $h->stories->count() }} storie</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script>
        function toggleStorySelection(element, storyId) {
            const checkbox = element.querySelector('.story-checkbox');
            const storyItem = element.querySelector('.story-item');
            const checkIcon = storyItem.querySelector('.fa-check-circle');
            const overlay = storyItem.querySelector('.bg-orange-500\\/0');
            const countSpan = document.getElementById('selection-count');

            // Toggle checkbox
            checkbox.checked = !checkbox.checked;

            // Update visual state
            if (checkbox.checked) {
                storyItem.classList.add('border-orange-500');
                storyItem.classList.remove('border-transparent');
                overlay.classList.remove('bg-orange-500/0');
                overlay.classList.add('bg-orange-500/30');
                checkIcon.classList.remove('opacity-0', 'scale-50');
                checkIcon.classList.add('opacity-100', 'scale-100');
            } else {
                storyItem.classList.remove('border-orange-500');
                storyItem.classList.add('border-transparent');
                overlay.classList.add('bg-orange-500/0');
                overlay.classList.remove('bg-orange-500/30');
                checkIcon.classList.add('opacity-0', 'scale-50');
                checkIcon.classList.remove('opacity-100', 'scale-100');
            }

            // Update count
            updateSelectionCount();
        }

        function updateSelectionCount() {
            const checkedBoxes = document.querySelectorAll('.story-checkbox:checked');
            const countSpan = document.getElementById('selection-count');
            const count = checkedBoxes.length;

            if (count === 0) {
                countSpan.textContent = 'Nessuna storia selezionata';
            } else if (count === 1) {
                countSpan.textContent = '1 storia selezionata';
            } else {
                countSpan.textContent = count + ' storie selezionate';
            }
        }

        const input = document.getElementById('cover-input');
        const preview = document.getElementById('cover-preview');
        const wrapper = document.getElementById('cover-preview-wrapper');

        wrapper.addEventListener('click', () => input.click());

        input.addEventListener('change', e => {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = ev => preview.src = ev.target.result;
            reader.readAsDataURL(file);
        });

        // drag & drop
        wrapper.addEventListener('dragover', e => {
            e.preventDefault();
            wrapper.classList.add('ring-orange-400');
        });

        wrapper.addEventListener('dragleave', () => {
            wrapper.classList.remove('ring-orange-400');
        });

        wrapper.addEventListener('drop', e => {
            e.preventDefault();
            wrapper.classList.remove('ring-orange-400');

            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        });

        // Initialize selection count on page load
        document.addEventListener('DOMContentLoaded', updateSelectionCount);
    </script>
</x-layout>
