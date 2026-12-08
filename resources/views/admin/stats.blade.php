<x-admin-layout title="{{ __('ui.stats') }}">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    <i class="fas fa-users text-blue-500 text-xl"></i>
                </div>
                <span class="text-green-500 text-sm font-semibold">
                    <i class="fas fa-plus mr-1"></i>{{ $stats['users_this_week'] }} {{ __('ui.this_week') }}
                </span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['users_this_week'] }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.new_users_week') }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                    <i class="fas fa-images text-orange-500 text-xl"></i>
                </div>
                <span class="text-green-500 text-sm font-semibold">
                    <i class="fas fa-plus mr-1"></i>{{ $stats['posts_this_week'] }} {{ __('ui.this_week') }}
                </span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['posts_this_week'] }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.new_posts_week') }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                    <i class="fas fa-comments text-green-500 text-xl"></i>
                </div>
                <span class="text-green-500 text-sm font-semibold">
                    <i class="fas fa-plus mr-1"></i>{{ $stats['comments_this_week'] }} {{ __('ui.this_week') }}
                </span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['comments_this_week'] }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.new_comments_week') }}</p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                    <i class="fas fa-heart text-red-500 text-xl"></i>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($stats['total_likes']) }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.total_likes') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Posts -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">{{ __('ui.top_posts') }}</h3>
            <div class="space-y-4">
                @forelse($topPosts as $index => $post)
                    <div
                        class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <span class="text-2xl font-bold text-orange-500">#{{ $index + 1 }}</span>
                        @if ($post->image_type === 'video')
                            <video src="{{ asset('storage/' . $post->image_path) }}"
                                class="w-16 h-16 rounded-lg object-cover" muted></video>
                        @else
                            <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
                                class="w-16 h-16 rounded-lg object-cover">
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900 dark:text-white truncate inline-flex items-center gap-1">
                                {{ $post->user->name }}
                                <x-verified-badge :user="$post->user" size="xs" />
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                {!! $post->caption_with_mentions ?: __('ui.no_caption') !!}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900 dark:text-white">{{ $post->likes_count }}</p>
                            <p class="text-xs text-gray-500">{{ __('ui.likes') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">{{ __('ui.no_posts_yet') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Active Users -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">{{ __('ui.most_active_users') }}</h3>
            <div class="space-y-4">
                @forelse($activeUsers as $index => $user)
                    <div
                        class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <span class="text-2xl font-bold text-blue-500">#{{ $index + 1 }}</span>
                        <img src="{{ asset('storage/' . $user->profile->avatar) }}" alt="{{ $user->name }}"
                            class="w-12 h-12 rounded-full object-cover">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900 dark:text-white truncate inline-flex items-center gap-1">
                                {{ $user->name }}
                                <x-verified-badge :user="$user" size="xs" />
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 truncate inline-flex items-center gap-1">
                                <span>@</span>{{ $user->profile->username ?? 'N/A' }}
                                <x-verified-badge :user="$user" size="xs" />
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900 dark:text-white">{{ $user->posts_count }}</p>
                            <p class="text-xs text-gray-500">{{ __('ui.posts') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">{{ __('ui.no_users_yet') }}</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- More Stats -->
    <div class="mt-6 bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">{{ __('ui.more_stats') }}</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($stats['total_stories']) }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ __('ui.total_stories') }}</p>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format(\App\Models\Report::count()) }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ __('ui.total_reports') }}</p>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format(\App\Models\Notification::count()) }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ __('ui.notifications_sent') }}</p>
            </div>
            <div class="text-center p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                <p class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format(\App\Models\Story::where('expires_at', '>', now())->count()) }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ __('ui.active_stories') }}</p>
            </div>
        </div>
    </div>
</x-admin-layout>
