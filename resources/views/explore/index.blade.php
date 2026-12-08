<x-layout title="Esplora">
    <div class="max-w-7xl mx-auto">
        {{-- Hero Search --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-500/10 via-pink-500/5 to-orange-500/10 dark:from-orange-500/15 dark:via-pink-500/10 dark:to-orange-500/5 mb-8 p-8 md:p-12">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,rgba(249,115,22,0.08),transparent_50%),radial-gradient(ellipse_at_bottom_left,rgba(236,72,153,0.06),transparent_50%)]"></div>
            <div class="relative">
                <div class="text-center max-w-xl mx-auto mb-6">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">
                        {{ request()->has('q') ? __('ui.search_results') . ' "' . request()->get('q') . '"' : __('ui.explore') }}
                    </h1>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Scopri nuovi contenuti e creatori</p>
                </div>
                <form action="{{ route('explore.search') }}" method="GET" class="max-w-lg mx-auto">
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-r from-orange-500 to-pink-500 rounded-2xl opacity-20 group-focus-within:opacity-30 blur-xl transition-opacity"></div>
                        <div class="relative flex items-center bg-white dark:bg-gray-800 rounded-2xl shadow-lg shadow-black/5 ring-1 ring-gray-200 dark:ring-gray-700 group-focus-within:ring-2 group-focus-within:ring-orange-500/50 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 ml-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21L16.65 16.65"/></svg>
                            <input type="text" name="q" value="{{ request()->get('q') }}" placeholder="Cerca post, persone, hashtag..."
                                class="w-full bg-transparent px-3 py-3.5 text-sm text-gray-900 dark:text-white placeholder:text-gray-400 focus:outline-none">
                            <button type="submit" class="mr-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg shadow-orange-500/20">Cerca</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Users Results (search mode) --}}
        @if (isset($users) && $users->count() > 0)
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 21V19C16 17.9391 15.5786 16.9217 14.8284 16.1716C14.0783 15.4214 13.0609 15 12 15H6C4.93913 15 3.92172 15.4214 3.17157 16.1716C2.42143 16.9217 2 17.9391 2 19V21"/><path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z"/><path d="M19 13L22 16M22 16L19 19M22 16H16" stroke-linecap="round"/></svg>
                    Persone
                </h2>
                <span class="text-xs text-gray-400">{{ $users->total() }} risultati</span>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                @foreach ($users as $user)
                <a href="{{ route('profile.show', $user->profile->username) }}"
                    class="group relative bg-white dark:bg-gray-900 rounded-2xl p-4 flex flex-col items-center text-center border border-gray-100 dark:border-gray-800 hover:border-orange-200 dark:hover:border-orange-800 hover:shadow-lg hover:shadow-orange-500/5 transition-all duration-300">
                    <div class="w-16 h-16 rounded-full overflow-hidden ring-2 ring-gray-100 dark:ring-gray-700 group-hover:ring-orange-300 dark:group-hover:ring-orange-700 transition-all mb-3">
                        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('storage/images/def-avatar.png') }}"
                            alt="{{ $user->username }}" class="w-full h-full object-cover">
                    </div>
                    <span class="font-semibold text-sm text-gray-900 dark:text-white inline-flex items-center gap-1">
                        {{ $user->profile->username }}
                        <x-verified-badge :user="$user" size="xs" />
                    </span>
                    @if ($user->profile->name)
                    <span class="text-xs text-gray-500 mt-0.5 line-clamp-1">{{ $user->profile->name }}</span>
                    @endif
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Post Grid - Masonry Columns like feed --}}
        @if ($posts->count() > 0)
        <div id="explore-posts-container"
            class="w-full columns-1 sm:columns-2 lg:columns-3 2xl:columns-4 [column-gap:0.75rem]">
            @foreach ($posts as $post)
                @include('posts.partials.explore-post-item')
            @endforeach
        </div>

        {{-- Loading sentinel --}}
        <div id="explore-loading-indicator" class="flex justify-center py-8 {{ $hasMore ? '' : 'hidden' }}">
            <div class="loading-spinner flex items-center gap-3 text-sm text-gray-500 {{ $hasMore ? '' : 'hidden' }}">
                <svg class="animate-spin h-5 w-5 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span>Caricamento...</span>
            </div>
        </div>

        {{-- End of feed --}}
        <div id="explore-end-of-feed" class="text-center py-8 hidden">
            <div class="w-12 h-12 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mx-auto mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999"/><path d="M22 4L12 14.01L9 11.01" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <p class="text-sm text-gray-400">Hai visto tutti i post recenti</p>
        </div>
        @endif

        {{-- Empty state --}}
        @if ($posts->count() === 0 && (!isset($users) || $users->count() === 0))
        <div class="text-center py-20">
            <div class="w-24 h-24 rounded-full bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="M21 21L16.65 16.65"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ request()->has('q') ? __('ui.no_results_found') : 'Niente da vedere qui...' }}</h2>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ request()->has('q') ? __('ui.try_different_keywords') : 'Segui più persone per scoprire nuovi contenuti.' }}</p>
        </div>
        @endif

        {{-- Suggestions --}}
        @if (!request()->has('q') && $suggestions->count() > 0)
        <div class="mb-8 bg-white dark:bg-gray-900 rounded-3xl border border-gray-100 dark:border-gray-800 p-6 md:p-8 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 21V19C16 16.7909 14.2091 15 12 15H6C3.79086 15 2 16.7909 2 19V21" stroke-linecap="round"/><path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z"/><path d="M19 14L21 16M21 16L19 18M21 16H15" stroke-linecap="round"/></svg>
                        Suggeriti per te
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Persone che potresti conoscere</p>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach ($suggestions as $suggestion)
                <div class="group bg-gray-50 dark:bg-gray-800/50 rounded-2xl p-4 flex flex-col items-center text-center border border-transparent hover:border-gray-200 dark:hover:border-gray-700 hover:shadow-md transition-all duration-300">
                    <a href="{{ route('profile.show', $suggestion->profile->username) }}" class="mb-3">
                        <div class="w-16 h-16 rounded-full overflow-hidden ring-2 ring-gray-200 dark:ring-gray-700 group-hover:ring-orange-300 dark:group-hover:ring-orange-700 transition-all">
                            <img src="{{ $suggestion->avatar ? asset('storage/' . $suggestion->avatar) : asset('storage/images/def-avatar.png') }}"
                                alt="{{ $suggestion->username }}" class="w-full h-full object-cover">
                        </div>
                    </a>
                    <a href="{{ route('profile.show', $suggestion->profile->username) }}" class="font-semibold text-sm text-gray-900 dark:text-white inline-flex items-center gap-1 hover:text-orange-500 transition-colors">
                        {{ $suggestion->profile->username }}
                        <x-verified-badge :user="$suggestion" size="xs" />
                    </a>
                    <span class="text-[11px] text-gray-500 mt-0.5">Nuovo su Postgram</span>
                    @if (auth()->check())
                    <form action="{{ route('follow.store', $suggestion->id) }}" method="POST" class="mt-3 w-full">
                        @csrf
                        <button type="submit" class="w-full py-1.5 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-sm shadow-orange-500/20">Segui</button>
                    </form>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <style>
        .explore-post-item { animation: fadeUp 0.4s ease-out both; }
        .explore-post-item:nth-child(1) { animation-delay: 0.02s; }
        .explore-post-item:nth-child(2) { animation-delay: 0.04s; }
        .explore-post-item:nth-child(3) { animation-delay: 0.06s; }
        .explore-post-item:nth-child(4) { animation-delay: 0.08s; }
        .explore-post-item:nth-child(5) { animation-delay: 0.10s; }
        .explore-post-item:nth-child(6) { animation-delay: 0.12s; }
        .explore-post-item:nth-child(7) { animation-delay: 0.14s; }
        .explore-post-item:nth-child(8) { animation-delay: 0.16s; }
        .explore-post-item:nth-child(n+9) { animation-delay: 0.18s; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('explore-posts-container');
        if (!container) return;

        const loadingEl = document.getElementById('explore-loading-indicator');
        const endOfFeed = document.getElementById('explore-end-of-feed');
        const spinner = loadingEl?.querySelector('.loading-spinner');

        let currentLastId = {{ $posts->last()?->id ?? 'null' }};
        let hasMore = {{ ($hasMore ?? false) ? 'true' : 'false' }};
        let isLoading = false;

        async function loadMoreExplore() {
            if (isLoading || !hasMore) return;
            isLoading = true;
            if (spinner) spinner.classList.remove('hidden');

            try {
                const res = await fetch(`/api/explore/load-more?last_id=${currentLastId}`);
                const data = await res.json();

                if (data.html) {
                    container.insertAdjacentHTML('beforeend', data.html);
                }

                currentLastId = data.next_last_id;
                hasMore = data.has_more;

                if (!hasMore) {
                    if (loadingEl) loadingEl.classList.add('hidden');
                    if (endOfFeed) endOfFeed.classList.remove('hidden');
                }
            } catch {
                // Retry on next scroll
            }

            isLoading = false;
            if (spinner) spinner.classList.add('hidden');
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && hasMore && !isLoading) {
                    loadMoreExplore();
                }
            });
        }, { root: null, rootMargin: '400px', threshold: 0.01 });

        if (loadingEl) observer.observe(loadingEl);
        if (endOfFeed) observer.observe(endOfFeed);
    });
    </script>
</x-layout>
