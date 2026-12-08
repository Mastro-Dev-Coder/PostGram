<x-layout>
    <div class="max-w-2xl mx-auto">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-500 to-pink-500 px-6 py-8">
                <div class="flex items-center gap-4">
                    <x-user-avatar :user="$user" size="lg" />
                    <div class="text-white">
                        <h1 class="text-xl font-bold inline-flex items-center gap-1">
                            {{ $user->username }}
                            <x-verified-badge :user="$user" size="xs" />
                        </h1>
                        <p class="text-white/80 text-sm">{{ $user->name ?? '' }}</p>
                    </div>
                </div>
            </div>

            <!-- Info List -->
            <div class="divide-y divide-gray-200 dark:divide-gray-800">
                <!-- Join Date -->
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-gray-900 dark:text-white font-medium">{{ __('ui.join_date') }}</span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $joinDate }}</span>
                </div>

                <!-- Username History -->
                <div class="px-6 py-4">
                    <span
                        class="text-gray-900 dark:text-white font-medium block mb-2">{{ __('ui.previous_usernames') }}</span>
                    @php
                        $previousUsernames = collect();
                    @endphp
                    @if ($previousUsernames->isEmpty())
                        <span
                            class="text-gray-500 dark:text-gray-500 text-sm">{{ __('ui.no_previous_usernames') }}</span>
                    @else
                        <ul class="space-y-1">
                            @foreach ($previousUsernames as $username)
                                <li class="text-gray-600 dark:text-gray-400 text-sm">@ {{ $username }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Mutual Follows -->
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-gray-900 dark:text-white font-medium">{{ __('ui.mutual_followers') }}</span>
                    @php
                        $mutualFollows = $user
                            ->followers()
                            ->whereIn('follower_id', auth()->user()->following()->pluck('following_id'))
                            ->count();
                    @endphp
                    <span class="text-gray-600 dark:text-gray-400">{{ $mutualFollows }}</span>
                </div>

                <!-- Shared Posts -->
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-gray-900 dark:text-white font-medium">{{ __('ui.shared_posts') }}</span>
                    @php
                        $sharedPosts = \App\Models\Post::where('user_id', $user->id)
                            ->whereIn('id', auth()->user()->posts()->pluck('id'))
                            ->count();
                    @endphp
                    <span class="text-gray-600 dark:text-gray-400">{{ $sharedPosts }}</span>
                </div>

                <!-- Likes Given -->
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-gray-900 dark:text-white font-medium">{{ __('ui.liked_your_posts') }}</span>
                    @php
                        $likesFromUser = \App\Models\Like::where('user_id', $user->id)
                            ->whereIn('post_id', auth()->user()->posts()->pluck('id'))
                            ->count();
                    @endphp
                    <span class="text-gray-600 dark:text-gray-400">{{ $likesFromUser }}</span>
                </div>

                <!-- Comments Given -->
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-gray-900 dark:text-white font-medium">{{ __('ui.commented_your_posts') }}</span>
                    @php
                        $commentsFromUser = \App\Models\Comment::where('user_id', $user->id)
                            ->whereIn('post_id', auth()->user()->posts()->pluck('id'))
                            ->count();
                    @endphp
                    <span class="text-gray-600 dark:text-gray-400">{{ $commentsFromUser }}</span>
                </div>

                <!-- Tags -->
                <div class="px-6 py-4 flex items-center justify-between">
                    <span class="text-gray-900 dark:text-white font-medium">{{ __('ui.mutual_tags') }}</span>
                    @php
                        $tagsCount = 0; // Implementare se c'è un sistema di tag
                    @endphp
                    <span class="text-gray-600 dark:text-gray-400">{{ $tagsCount }}</span>
                </div>

                <!-- Follow Date -->
                @php
                    $followDate = \App\Models\Follow::where('follower_id', auth()->id())
                        ->where('following_id', $user->id)
                        ->value('created_at');
                @endphp
                @if ($followDate)
                    <div class="px-6 py-4 flex items-center justify-between">
                        <span class="text-gray-900 dark:text-white font-medium">{{ __('ui.started_following') }}</span>
                        <span class="text-gray-600 dark:text-gray-400">{{ $followDate->format('d F Y') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layout>
