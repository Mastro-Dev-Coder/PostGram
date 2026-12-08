<x-layout title="{{ $highlight->user->profile->username }} - {{ $highlight->name }}">
    <div class="mx-auto p-3 max-w-lg bg-white dark:bg-gray-900 rounded-2xl overflow-hidden shadow-sm">
        <!-- Back button and Title -->
        <div class="border-b border-gray-200 dark:border-gray-800">
            <div class="flex items-center justify-between mb-3">
                <a href="{{ route('profile.show', $highlight->user->profile->username) }}"
                    class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                    <i class="fas fa-arrow-left"></i>
                    <span>Indietro</span>
                </a>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $highlight->name }}</h1>
                @if (auth()->id() === $highlight->user_id)
                    <div class="relative">
                        <button onclick="toggleHighlightMenu()"
                            class="py-1.5 px-2.5 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full transition-colors cursor-pointer">
                            <i class="fas fa-ellipsis-h text-gray-600 dark:text-gray-400"></i>
                        </button>
                        <!-- Menu a tendina -->
                        <div id="highlight-menu"
                            class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                            <a href="{{ route('highlights.edit', $highlight->id) }}"
                                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-t-lg">
                                <i class="fas fa-pen"></i>
                                Modifica highlight
                            </a>
                            <button onclick="toggleVisibility()"
                                class="w-full flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-eye{{ !$highlight->is_visible ? '-slash' : '' }}"></i>
                                {{ $highlight->is_visible ? 'Nascondi' : 'Mostra' }}
                            </button>
                            <form action="{{ route('highlights.destroy', $highlight->id) }}" method="POST"
                                onsubmit="return confirm('Eliminare questa highlight?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-b-lg">
                                    <i class="fas fa-trash"></i>
                                    Elimina
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="w-8"></div>
                @endif
            </div>
        </div>

        @if (count($stories) > 0)
            @php
                $allStoryIds = array_column($stories, 'id');
            @endphp
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($stories as $story)
                    <div class="relative aspect-[9/16] rounded-2xl overflow-hidden group cursor-pointer">
                        <button onclick="openUserStories({{ json_encode($allStoryIds) }})"
                            class="w-full h-full p-0 border-0 bg-transparent cursor-pointer text-left">
                            @if (!empty($story['image']))
                                <img src="{{ asset('storage/' . $story['image']) }}" alt="Story"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-orange-500 via-pink-500 to-purple-600"></div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                            <div class="absolute bottom-3 left-3">
                                <p class="text-white/70 text-xs">
                                    {{ \Carbon\Carbon::parse($story['created_at'])->diffForHumans() }}
                                </p>
                            </div>
                        </button>

                        @if (auth()->id() === $highlight->user_id)
                            <form action="{{ route('highlights.remove-story', $highlight->id) }}" method="POST"
                                class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity z-10"
                                onsubmit="return confirm('Rimuovere questa storia dall\'highlight?');">
                                @csrf
                                <input type="hidden" name="story_id" value="{{ $story['id'] }}">
                                <button type="submit"
                                    class="w-8 h-8 rounded-full bg-black/50 flex items-center justify-center text-white hover:bg-black/70"
                                    onclick="event.stopPropagation();">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div
                    class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-photo-video text-4xl text-orange-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Nessuna storia</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-6">Non ci sono storie in questa highlight.</p>
                @if (auth()->id() === $highlight->user_id)
                    <a href="{{ route('highlights.edit', $highlight->id) }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                        <i class="fas fa-plus"></i>
                        Aggiungi storie
                    </a>
                @endif
            </div>
        @endif
    </div>

    <script>
        function toggleHighlightMenu() {
            const menu = document.getElementById('highlight-menu');
            menu.classList.toggle('hidden');
        }

        function toggleVisibility() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('highlights.toggle-visibility', $highlight->id) }}';
            form.innerHTML = '@csrf';
            document.body.appendChild(form);
            form.submit();
        }

        @if (count($stories) > 0)
            document.addEventListener('DOMContentLoaded', function() {
                const allStoryIds = {{ json_encode(array_column($stories, 'id')) }};
                setTimeout(function() {
                    openUserStories(allStoryIds);
                }, 300);
            });
        @endif

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('highlight-menu');
            const button = event.target.closest('button[onclick="toggleHighlightMenu()"]');
            if (!menu.contains(event.target) && !button) {
                menu.classList.add('hidden');
            }
        });
    </script>
</x-layout>
