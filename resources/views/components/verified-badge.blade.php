@props(['user', 'size' => 'sm'])

@php
    $sizeClasses = [
        'xs' => 'w-3 h-3 text-[10px]',
        'sm' => 'w-4 h-4 text-[11px]',
        'md' => 'w-5 h-5 text-xs',
    ];
    $classes = $sizeClasses[$size] ?? $sizeClasses['sm'];
@endphp

@if ($user?->badge_title)
    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 text-white {{ $size === 'xs' ? 'text-[9px]' : 'text-[10px]' }} font-semibold"
        title="{{ $user->badge_title }}" aria-label="{{ $user->badge_title }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
        </svg>
        @if ($size !== 'xs')<span>{{ $user->badge_title }}</span>@endif
    </span>
@elseif ($user?->is_verified)
    <span class="inline-flex items-center justify-center rounded-full bg-blue-500 text-white {{ $classes }}"
        title="{{ __('ui.verified_badge') }}" aria-label="{{ __('ui.verified_badge') }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" />
            <path d="M8.5 12.5L10.5 14.5L15.5 9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
        </svg>
    </span>
@endif
