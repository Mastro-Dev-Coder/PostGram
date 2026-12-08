<div id="search-component" x-data="{ isOpen: false }">
    <!-- Search Input -->
    <div class="relative w-96">
        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
        <form action="{{ route('search.index') }}" method="GET">
            <input type="text" name="q" wire:model.live="query" id="search-input"
                placeholder="{{ __('ui.search') }}"
                class="w-full pl-12 pr-4 py-2.5 bg-gray-100 dark:bg-gray-800 border-none rounded-lg text-sm text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500/50 cursor-text"
                autocomplete="off">
        </form>
        @if ($query)
            <button wire:click="$set('query', '')"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                <i class="fas fa-times"></i>
            </button>
        @endif
    </div>

    <!-- Search Dropdown -->
    <div id="search-dropdown"
        class="hidden absolute left-0 right-0 mt-2 bg-white dark:bg-gray-900 rounded-xl shadow-2xl overflow-hidden z-50 max-h-[70vh] overflow-y-auto">

        <!-- Recent Searches -->
        @if (!$query && $recentSearches->count() > 0)
            <div class="p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('ui.recents') }}</h3>
                    <button wire:click="clearAllRecentSearches"
                        class="text-xs text-orange-500 hover:text-orange-600 font-medium">
                        {{ __('ui.delete_all') }}
                    </button>
                </div>
                <div class="space-y-1">
                    @foreach ($recentSearches as $search)
                        <div class="flex items-center justify-between p-2 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg group cursor-pointer search-recent-item"
                            data-url="{{ $search->search_type === 'user' ? route('profile.show', $search->search_id) : ($search->search_type === 'hashtag' ? route('hashtag.show', str_replace('#', '', $search->search_term)) : route('posts.show', $search->search_id)) }}">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-clock text-gray-400 text-xs"></i>
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $search->search_term }}</span>
                            </div>
                            <button wire:click.stop="deleteRecentSearch({{ $search->id }})"
                                class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-opacity">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Search Results -->
        @if ($query && strlen($query) >= 2)
            <div class="p-4">
                <!-- Users -->
                @if (isset($results['users']) && $results['users']->count() > 0)
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-2">
                            {{ __('ui.account') }}</h4>
                        @foreach ($results['users'] as $user)
                            <a href="{{ $user['url'] }}"
                                wire:click="saveSearch('user', {{ $user['id'] }}, '{{ addslashes($user['name']) }}')"
                                class="flex items-center gap-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg">
                                <img src="{{ $user['avatar'] ? '/storage/' . $user['avatar'] : '/storage/images/def-avatar.png' }}"
                                    alt="{{ $user['name'] }}" class="w-10 h-10 rounded-full object-cover">
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white inline-flex items-center gap-1">
                                        {{ $user['name'] }}
                                        @if (!empty($user['is_verified']))
                                            <span class="inline-flex items-center justify-center rounded-full bg-blue-500 text-white w-3 h-3 text-[10px]"
                                                title="{{ __('ui.verified_badge') }}" aria-label="{{ __('ui.verified_badge') }}">
                                                <i class="fas fa-check"></i>
                                            </span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 inline-flex items-center gap-1">
                                        @ {{ $user['username'] }}
                                        @if (!empty($user['is_verified']))
                                            <span class="inline-flex items-center justify-center rounded-full bg-blue-500 text-white w-3 h-3 text-[10px]"
                                                title="{{ __('ui.verified_badge') }}" aria-label="{{ __('ui.verified_badge') }}">
                                                <i class="fas fa-check"></i>
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- Reels -->
                @if (isset($results['reels']) && $results['reels']->count() > 0)
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-2">
                            {{ __('ui.reels') }}</h4>
                        @foreach ($results['reels'] as $reel)
                            <a href="{{ $reel['url'] }}"
                                wire:click="saveSearch('reel', {{ $reel['id'] }}, '{{ addslashes(str_limit($reel['caption'] ?? 'Reel', 30)) }}')"
                                class="flex items-center gap-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg">
                                <div
                                    class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
                                    <i class="fas fa-play text-white text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-700 dark:text-gray-300 truncate">
                                        {{ str_limit($reel['caption'] ?? '', 40) }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 inline-flex items-center gap-1">
                                        {{ __('ui.by') }} <span>@</span>{{ $reel['username'] }}
                                        @if (!empty($reel['is_verified']))
                                            <span class="inline-flex items-center justify-center rounded-full bg-blue-500 text-white w-3 h-3 text-[10px]"
                                                title="{{ __('ui.verified_badge') }}" aria-label="{{ __('ui.verified_badge') }}">
                                                <i class="fas fa-check"></i>
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- Posts -->
                @if (isset($results['posts']) && $results['posts']->count() > 0)
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-2">Post</h4>
                        @foreach ($results['posts'] as $post)
                            <a href="{{ $post['url'] }}"
                                wire:click="saveSearch('post', {{ $post['id'] }}, '{{ addslashes(str_limit($post['caption'] ?? 'Post', 30)) }}')"
                                class="flex items-center gap-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg">
                                <img src="{{ $post['image'] ? '/storage/' . $post['image'] : '/storage/images/def-avatar.png' }}"
                                    alt="Post" class="w-10 h-10 rounded-lg object-cover">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-700 dark:text-gray-300 truncate">
                                        {{ str_limit($post['caption'] ?? '', 40) }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 inline-flex items-center gap-1">
                                        {{ __('ui.by') }} <span>@</span>{{ $post['username'] }}
                                        @if (!empty($post['is_verified']))
                                            <span class="inline-flex items-center justify-center rounded-full bg-blue-500 text-white w-3 h-3 text-[10px]"
                                                title="{{ __('ui.verified_badge') }}" aria-label="{{ __('ui.verified_badge') }}">
                                                <i class="fas fa-check"></i>
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- Hashtags -->
                @if (isset($results['hashtags']) && $results['hashtags']->count() > 0)
                    <div class="mb-4">
                        <h4 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase mb-2">
                            {{ __('ui.tag') }}</h4>
                        @foreach ($results['hashtags'] as $tag)
                            <a href="{{ $tag['url'] }}"
                                wire:click="saveSearch('hashtag', '{{ $tag['id'] }}', '{{ addslashes($tag['name']) }}')"
                                class="flex items-center gap-3 p-2 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg">
                                <div
                                    class="w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                    <i class="fas fa-hashtag text-gray-400"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $tag['name'] }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $tag['count'] ?? 0 }}
                                        {{ __('ui.post') }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                <!-- No Results -->
                @if (!isset($results['total']) || $results['total'] == 0)
                    <div class="text-center py-8">
                        <i class="fas fa-search text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                        <p class="text-gray-500 dark:text-gray-400">{{ __('ui.no_result_for') }} "{{ $query }}"
                        </p>
                    </div>
                @endif
            </div>
        @endif

        <!-- Initial State (when opened but no query) -->
        @if (!$query && $recentSearches->count() == 0)
            <div class="text-center py-8">
                <i class="fas fa-search text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                <p class="text-gray-500 dark:text-gray-400">{{ __('ui.search_users') }}, {{ __('ui.search_posts') }}
                </p>
            </div>
        @endif
    </div>

    <!-- Backdrop -->
    <div id="search-backdrop" class="hidden fixed inset-0 bg-black/20 z-40"></div>

    @script
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const searchInput = document.getElementById('search-input');
                const searchDropdown = document.getElementById('search-dropdown');
                const searchBackdrop = document.getElementById('search-backdrop');
                const searchComponent = document.getElementById('search-component');

                // Open dropdown on input focus
                searchInput.addEventListener('focus', function() {
                    searchDropdown.classList.remove('hidden');
                    searchBackdrop.classList.remove('hidden');
                });

                // Handle Enter key - redirect to search page
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        window.location.href = '/search?q=' + encodeURIComponent(this.value);
                    }
                });

                // Close on backdrop click
                searchBackdrop.addEventListener('click', function() {
                    searchDropdown.classList.add('hidden');
                    searchBackdrop.classList.add('hidden');
                });

                // Close on click outside
                document.addEventListener('click', function(e) {
                    if (!searchComponent.contains(e.target)) {
                        searchDropdown.classList.add('hidden');
                        searchBackdrop.classList.add('hidden');
                    }
                });

                // Handle recent search clicks
                document.querySelectorAll('.search-recent-item').forEach(function(item) {
                    item.addEventListener('click', function(e) {
                        if (!e.target.closest('button')) {
                            window.location.href = this.dataset.url;
                        }
                    });
                });
            });
        </script>
    @endscript
</div>
