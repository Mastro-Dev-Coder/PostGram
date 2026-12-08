@props([
    'user' => null,
    'size' => 'md',
    'showStoryStatus' => true,
    'class' => '',
])

@php
    $sizeClasses = match ($size) {
        'sm' => 'w-8 h-8',
        'md' => 'w-10 h-10',
        'lg' => 'w-16 h-16',
        'xl' => 'w-32 h-32',
        default => 'w-10 h-10',
    };

    $ringSize = match ($size) {
        'sm' => 'w-8 h-8',
        'md' => 'w-10 h-10',
        'lg' => 'w-16 h-16',
        'xl' => 'w-32 h-32',
        default => 'w-10 h-10',
    };

    $hasStory = false;
    $isViewed = false;
    $storyIds = [];

    if ($user) {
        $user->loadMissing([
            'stories.views' => fn($q) => $q->where('user_id', auth()->id()),
            'stories.closeFriends' => fn($q) => $q->where('users.id', auth()->id()),
        ]);

        $activeStories = $user->stories
            ->where('expires_at', '>', now())
            ->filter(fn($story) => $story->isVisibleTo(auth()->id()));

        $hasStory = $activeStories->isNotEmpty();

        if ($hasStory) {
            $hasUnseen = $activeStories->contains(fn($story) => $story->views->isEmpty());

            $isViewed = !$hasUnseen;

            $storyIds = $activeStories->pluck('id')->toArray();
        }
    }
    
    $profileUrl = $user && $user ? route('profile.show', $user->username) : '#';
@endphp


<div class="relative inline-flex flex-shrink-0 {{ $class }}">
    @if ($user && $user)
        @if ($hasStory && $showStoryStatus)
            <button onclick="openUserStories({{ json_encode($storyIds) }})"
                class="story-ring {{ $isViewed ? 'viewed' : 'unseen' }} {{ $ringSize }}
           flex items-center justify-center
           hover:scale-105 transition cursor-pointer"
                data-story-ids="{{ implode(',', $storyIds) }}"
                title="{{ __('ui.view_story') }}">

                <div class="w-full h-full rounded-full overflow-hidden bg-white dark:bg-gray-900">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->username ?? $user->name }}"
                        class="w-full h-full object-cover">
                </div>
            </button>
        @else
            <a href="{{ $profileUrl }}"
                class="block rounded-full overflow-hidden {{ $sizeClasses }} hover:opacity-80 transition-opacity">
                <img src="{{ $user->avatar_url }}"
                    alt="{{ $user->username ?? $user->name }}" class="w-full h-full object-cover">
            </a>
        @endif
    @else
        <div
            class="rounded-full overflow-hidden {{ $sizeClasses }} bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
            <svg class="w-1/2 h-1/2 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
    @endif
</div>
