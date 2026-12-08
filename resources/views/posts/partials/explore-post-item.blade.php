<div class="explore-post-item inline-block align-top w-full max-w-full mb-3 break-inside-avoid overflow-hidden rounded-xl"
    data-post-id="{{ $post->id }}">
    <a href="{{ route('posts.show', $post->id) }}" class="group relative block overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800">
        @if ($post->is_reel && $post->image_path)
        <img src="{{ $post->video_thumbnail ? asset('storage/' . $post->video_thumbnail) : asset('storage/' . $post->image_path) }}"
            alt="Post" class="w-full object-cover transition-all duration-500 group-hover:scale-110" loading="lazy">
        @elseif($post->is_carousel && count($post->carousel_images_with_main) > 1)
        <img src="{{ asset('storage/' . $post->carousel_first_image) }}" alt="Post"
            class="w-full object-cover transition-all duration-500 group-hover:scale-110" loading="lazy">
        @else
        <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
            class="w-full object-cover transition-all duration-500 group-hover:scale-110" loading="lazy">
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300"></div>

        <div class="absolute inset-0 flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-all duration-300">
            <span class="flex items-center gap-1.5 text-white font-semibold text-sm drop-shadow-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                {{ number_format($post->likes_count) }}
            </span>
            <span class="flex items-center gap-1.5 text-white font-semibold text-sm drop-shadow-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                {{ number_format($post->comments_count) }}
            </span>
        </div>

        <div class="absolute top-2 right-2 flex items-center gap-1.5">
            @if ($post->is_reel)
            <span class="bg-gradient-to-r from-orange-500 to-pink-500 text-white px-2 py-0.5 rounded-md text-[10px] font-bold flex items-center gap-1 shadow-lg">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                REEL
            </span>
            @endif
            @if ($post->is_carousel && count($post->carousel_images_with_main) > 1)
            <span class="bg-black/60 backdrop-blur-sm text-white px-2 py-0.5 rounded-md text-[10px] font-bold flex items-center gap-1 shadow-lg">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h4v4H4V4zm6 0h4v4h-4V4zm6 0h4v4h-4V4zM4 10h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4zM4 16h4v4H4v-4zm6 0h4v4h-4v-4zm6 0h4v4h-4v-4z"/></svg>
                {{ count($post->carousel_images_with_main) }}
            </span>
            @endif
        </div>
    </a>
</div>
