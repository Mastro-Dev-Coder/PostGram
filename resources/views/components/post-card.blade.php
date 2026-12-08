@props([
    'post',
    'isCarousel' => null,
    'avatarSrc' => null,
    'isLiked' => null,
])

@php
    $allImages = [];
    if (!empty($post->carousel_images) && is_array($post->carousel_images)) {
        $allImages = array_merge([$post->image_path], $post->carousel_images);
    } elseif (!empty($post->image_path)) {
        $allImages = [$post->image_path];
    }

    $isCarousel = is_null($isCarousel) ? count($allImages) > 1 : (bool) $isCarousel;
    $isLiked = is_null($isLiked)
        ? (auth()->check() ? $post->likes->where('user_id', auth()->id())->isNotEmpty() : false)
        : (bool) $isLiked;
    $avatarSrc = $avatarSrc ?: ($post->user->avatar ? asset('storage/' . $post->user->avatar) : asset('storage/images/def-avatar.png'));
@endphp

<article class="rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
    <a href="{{ route('posts.show', $post->id) }}" class="block relative">
        @if ($post->image_type === 'video' && !$isCarousel)
            <video src="{{ asset('storage/' . $post->image_path) }}"
                @if ($post->video_thumbnail) poster="{{ asset('storage/' . $post->video_thumbnail) }}" @endif
                class="w-full h-auto object-cover rounded-lg" muted preload="metadata"></video>
            <span
                class="absolute top-2 right-2 text-[11px] px-2 py-1 rounded-full bg-black/70 text-white">{{ $post->formatted_video_duration ?? '--:--' }}</span>
        @elseif($isCarousel)
            <img src="{{ asset('storage/' . $allImages[0]) }}" alt="{{ $post->caption }}"
                class="w-full h-auto object-cover rounded-lg">
            <span
                class="absolute top-2 right-2 text-[11px] px-2 py-1 rounded-full bg-black/70 text-white">{{ count($allImages) }}</span>
        @else
            <img src="{{ asset('storage/' . $post->image_path) }}" alt="{{ $post->caption }}"
                class="w-full h-auto object-cover rounded-lg">
        @endif
    </a>
    <div class="px-3 py-2 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 min-w-0">
            <img src="{{ $avatarSrc }}" alt="{{ $post->user->username }}"
                class="w-7 h-7 rounded-full object-cover border border-gray-200 dark:border-gray-700">
            <a href="{{ route('profile.show', $post->user->username) }}"
                class="text-xs font-semibold text-gray-800 dark:text-gray-100 truncate">
                {{ $post->user->username }}
            </a>
        </div>
        <div class="flex items-center gap-3 text-xs text-gray-500 dark:text-gray-300">
            <button
                class="like-btn inline-flex items-center gap-1 transition-colors cursor-pointer {{ $isLiked ? 'text-red-500' : 'hover:text-red-500' }}"
                data-post-id="{{ $post->id }}">
                @if ($isLiked)
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current" viewBox="0 0 24 24"
                        aria-hidden="true">
                        <path
                            d="M12 21s-6.716-4.37-9.193-8.037C.66 9.785 2.04 5.5 6.001 5.5c2.073 0 3.356 1.03 3.999 2.03C10.643 6.53 11.927 5.5 14 5.5c3.961 0 5.341 4.285 3.194 7.463C18.716 16.63 12 21 12 21z" />
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                        aria-hidden="true">
                        <path
                            d="M12 21s-6.716-4.37-9.193-8.037C.66 9.785 2.04 5.5 6.001 5.5c2.073 0 3.356 1.03 3.999 2.03C10.643 6.53 11.927 5.5 14 5.5c3.961 0 5.341 4.285 3.194 7.463C18.716 16.63 12 21 12 21z"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                @endif
                <span>{{ $post->likes->count() }}</span>
            </button>
            <a href="{{ route('posts.show', $post->id) }}"
                class="inline-flex items-center gap-1 hover:text-blue-500 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true">
                    <path d="M8 10.5H16M8 14H13" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                    <path
                        d="M7 20.5V18.2c-2.33-1.35-4-3.43-4-6.2C3 7.306 6.806 4 12 4s9 3.306 9 8c0 4.694-3.806 8-9 8-.979 0-1.923-.118-2.816-.34L7 20.5Z"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span>{{ $post->comments->count() }}</span>
            </a>
        </div>
    </div>
</article>
