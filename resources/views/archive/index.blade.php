<x-layout title="{{ __('ui.archive') }}">
    <div class="max-w-4xl mx-auto bg-white dark:bg-gray-900 rounded-2xl overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.archive') }}</h1>
            @if (isset($archivedPosts) && $archivedPosts->count() > 0)
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $archivedPosts->count() }} {{ __('ui.archived_posts_count') }}
                </span>
            @endif
        </div>

        @php
            $hasArchivedStories = isset($archivedStories) && $archivedStories->count() > 0;
            $hasArchivedPosts = isset($archivedPosts) && $archivedPosts->count() > 0;
        @endphp

        @if ($hasArchivedStories)
            <div class="p-4 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.archived_stories') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($archivedStories as $story)
                        <x-story-archivied :story="$story" />
                    @endforeach
                </div>
            </div>
        @endif

        @if ($hasArchivedPosts)
            <div class="grid grid-cols-3 gap-1 p-1">
                @foreach ($archivedPosts as $post)
                    <a href="{{ route('posts.show', $post->id) }}" class="relative group aspect-square overflow-hidden">
                        @if ($post->image_type === 'video')
                            <video src="{{ asset('storage/' . $post->image_path) }}" class="w-full h-full object-cover"
                                muted></video>
                            <div class="absolute top-2 right-2">
                                <i class="fas fa-video text-white drop-shadow-lg"></i>
                            </div>
                        @elseif($post->is_carousel)
                            <img src="{{ $post->carousel_first_image }}" alt="{{ __('ui.post_media') }}"
                                class="w-full h-full object-cover">
                            <div class="absolute top-2 right-2">
                                <i class="fas fa-images text-white drop-shadow-lg"></i>
                            </div>
                        @else
                            <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ __('ui.post_media') }}"
                                class="w-full h-full object-cover">
                        @endif

                        <!-- Overlay with restore option -->
                        <div
                            class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <div class="flex items-center gap-4 text-white">
                                <button
                                    onclick="event.preventDefault(); event.stopPropagation(); document.getElementById('unarchive-form-{{ $post->id }}').submit();"
                                    class="flex items-center gap-2 hover:text-green-400 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="text-xl w-6" viewBox="0 0 24 24"
                                        fill="none">
                                        <path opacity="0.5"
                                            d="M20.5 7V13C20.5 16.7712 20.5 18.6569 19.3284 19.8284C18.1569 21 16.2712 21 12.5 21H11.5C7.72876 21 5.84315 21 4.67157 19.8284C3.5 18.6569 3.5 16.7712 3.5 13V7"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                        <path
                                            d="M2 5C2 4.05719 2 3.58579 2.29289 3.29289C2.58579 3 3.05719 3 4 3H20C20.9428 3 21.4142 3 21.7071 3.29289C22 3.58579 22 4.05719 22 5C22 5.94281 22 6.41421 21.7071 6.70711C21.4142 7 20.9428 7 20 7H4C3.05719 7 2.58579 7 2.29289 6.70711C2 6.41421 2 5.94281 2 5Z"
                                            stroke="currentColor" stroke-width="1.5" />
                                        <path d="M12 7L12 16M12 16L15 12.6667M12 16L9 12.6667" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span class="text-sm">{{ __('ui.restore') }}</span>
                                </button>
                                <button
                                    onclick="event.preventDefault(); event.stopPropagation(); if(confirm(@json(__('ui.are_you_sure_delete_post')))) { document.getElementById('delete-form-{{ $post->id }}').submit(); }"
                                    class="flex items-center gap-2 hover:text-red-400 transition-colors">
                                    <i class="fas fa-trash text-xl"></i>
                                    <span class="text-sm">{{ __('ui.delete') }}</span>
                                </button>
                            </div>
                        </div>

                        <!-- Hidden forms -->
                        <form id="unarchive-form-{{ $post->id }}"
                            action="{{ route('posts.toggleArchive', $post->id) }}" method="POST" class="hidden">
                            @csrf
                            @method('PATCH')
                        </form>
                        <form id="delete-form-{{ $post->id }}" action="{{ route('posts.destroy', $post->id) }}"
                            method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="p-4">
                {{ $archivedPosts->links() }}
            </div>
        @elseif (!$hasArchivedStories)
            <div class="text-center py-16">
                <div
                    class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-archive text-4xl text-orange-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.no_archived_content') }}
                </h2>
                <p class="text-gray-500 dark:text-gray-400">{{ __('ui.archived_content_appears_here') }}</p>
            </div>
        @endif
    </div>

    <script>
        function openArchivedStory(storyId) {
            Livewire.dispatch('openArchivedStory', {
                storyId: storyId
            });
        }

        document.querySelectorAll('[data-archived-card]').forEach((card) => {
            card.addEventListener('click', (event) => {
                if (event.target.closest('form') || event.target.closest('button') || event.target.closest(
                        'a')) {
                    return;
                }
                const actions = card.querySelector('[data-archived-actions]');
                if (!actions) return;
                actions.classList.toggle('hidden');
            });
        });
    </script>
</x-layout>
