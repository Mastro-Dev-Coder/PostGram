@props([
    'user' => null,
    'size' => 'md',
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

    $ringSize = $sizeClasses;

    $hasStory = false;
    $isViewed = false;
    $storyIds = [];
    $popupId = 'sidebar-popup-' . uniqid();

    if ($user) {
        $user->loadMissing([
            'stories.views' => fn($q) => $q->where('user_id', auth()->id()),
            'stories.closeFriends' => fn($q) => $q->where('users.id', auth()->id()),
        ]);

        $activeStories = $user->stories
            ->filter(fn($story) => $story->expires_at && $story->expires_at->isFuture())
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
        <button type="button" data-popup="{{ $popupId }}"
            class="sidebar-btn story-ring {{ $hasStory ? ($isViewed ? 'viewed' : 'unseen') : '' }} {{ $ringSize }} flex items-center justify-center hover:scale-105 transition cursor-pointer"
            data-story-ids="{{ implode(',', $storyIds) }}" title="Opzioni">
            <div class="w-full h-full rounded-full overflow-hidden bg-white dark:bg-gray-900">
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username ?? $user->name }}"
                    class="w-full h-full object-cover">
            </div>
        </button>

        <div id="{{ $popupId }}"
            class="sidebar-popup absolute z-50 left-0 top-full mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 py-1 hidden">

            <div
                class="absolute -top-2 left-1/2 -translate-x-1/2 w-0 h-0 border-l-8 border-r-8 border-b-8 border-l-transparent border-r-transparent border-b-white dark:border-b-gray-800">
            </div>

            @if ($hasStory)
                <button type="button" onclick="openUserStories({{ json_encode($storyIds) }}); hideSidebarPopup();"
                    class="w-full flex items-center gap-3 px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-orange-500 w-5" viewBox="0 0 24 24"
                        fill="none">
                        <path
                            d="M4 8C4 5.17157 4 3.75736 4.87868 2.87868C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.87868C20 3.75736 20 5.17157 20 8V16C20 18.8284 20 20.2426 19.1213 21.1213C18.2426 22 16.8284 22 14 22H10C7.17157 22 5.75736 22 4.87868 21.1213C4 20.2426 4 18.8284 4 16V8Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M19.8978 16H7.89778C6.96781 16 6.50282 16 6.12132 16.1022C5.08604 16.3796 4.2774 17.1883 4 18.2235"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5" d="M8 7H16" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" />
                        <path opacity="0.5" d="M8 10.5H13" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" />
                    </svg>
                    <span>{{ __('ui.view_story') }}</span>
                </button>
            @endif

            <a href="{{ $profileUrl }}"
                class="flex items-center gap-3 px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-blue-500 w-5" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="6" r="4" stroke="currentColor" stroke-width="1.5" />
                    <path opacity="0.5"
                        d="M20 17.5C20 19.9853 20 22 12 22C4 22 4 19.9853 4 17.5C4 15.0147 7.58172 13 12 13C16.4183 13 20 15.0147 20 17.5Z"
                        stroke="currentColor" stroke-width="1.5" />
                </svg>
                <span>{{ __('ui.view_profile') }}</span>
            </a>
        </div>
    @else
        <div
            class="rounded-full overflow-hidden {{ $sizeClasses }} bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
            <svg class="w-1/2 h-1/2 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                <path
                    d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15 c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </div>
    @endif
</div>
