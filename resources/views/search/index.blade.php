<x-layout title="Cerca: {{ $query }}">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Risultati per "{{ $query }}"</h1>
            <div class="flex gap-6 mt-4 border-b border-gray-200 dark:border-gray-700">
                <button class="pb-2 border-b-2 border-orange-500 text-orange-500 font-medium">
                    Tutti
                </button>
            </div>
        </div>

        <!-- Users -->
        @if ($users->count() > 0)
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Account</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($users as $user)
                        <a href="{{ route('profile.show', $user->profile->username ?? $user->id) }}"
                            class="flex items-center gap-4 p-4 rounded-xl hover:bg-gray-400/70 dark:hover:bg-gray-500/70 hover:shadow-lg transition-shadow">
                            <img src="{{ $user->profile->avatar ? '/storage/' . $user->profile->avatar : '/storage/images/def-avatar.png' }}"
                                alt="{{ $user->profile->name }}" class="w-24 h-24 rounded-full object-cover">
                            <div>
                                <p class="font-semibold text-gray-900 dark:text-white inline-flex items-center gap-1">
                                    {{ $user->profile->name }}
                                    <x-verified-badge :user="$user" size="xs" />
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 inline-flex items-center gap-1">
                                    <span>@</span>{{ $user->profile->username }}
                                    <x-verified-badge :user="$user" size="xs" />
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $users->appends(['q' => $query])->links() }}
                </div>
            </div>
        @endif

        <!-- Reels -->
        @if (isset($reels) && $reels->count() > 0)
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Reels</h2>
                <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
                    @foreach ($reels as $post)
                        <div class="break-inside-avoid">
                            <x-post-card :post="$post" />
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $reels->appends(['q' => $query])->links() }}
                </div>
            </div>
        @endif

        <!-- Posts -->
        @if ($posts->count() > 0)
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Post</h2>
                <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
                    @foreach ($posts as $post)
                        <div class="break-inside-avoid">
                            <x-post-card :post="$post" />
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $posts->appends(['q' => $query])->links() }}
                </div>
            </div>
        @endif

        <!-- Hashtags -->
        @if ($hashtagPosts->count() > 0)
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Tag</h2>
                <div class="flex flex-wrap gap-3">
                    @foreach ($hashtagPosts as $tag)
                        <a href="{{ route('hashtag.show', $tag['slug']) }}"
                            class="px-4 py-2 bg-gray-100 dark:bg-gray-800 rounded-full text-gray-700 dark:text-gray-300 hover:bg-orange-100 dark:hover:bg-orange-900/30 hover:text-orange-500 transition-colors">
                            {{ $tag['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- No Results -->
        @if ($users->count() == 0 && $posts->count() == 0 && $reels->count() == 0 && $hashtagPosts->count() == 0)
            <div class="text-center py-16">
                <div
                    class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-search text-4xl text-orange-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Nessun risultato</h2>
                <p class="text-gray-500 dark:text-gray-400">Non abbiamo trovato nulla per "{{ $query }}"</p>
            </div>
        @endif
    </div>
</x-layout>
