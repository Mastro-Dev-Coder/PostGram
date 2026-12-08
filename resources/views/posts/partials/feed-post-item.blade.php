@php
    $allImages = [];
    if (!empty($post->carousel_images) && is_array($post->carousel_images)) {
        $allImages = array_merge([$post->image_path], $post->carousel_images);
    } elseif ($post->image_path) {
        $allImages = [$post->image_path];
    }
    $isCarousel = count($allImages) > 1;
    $isLiked = auth()->check()
        ? $post->likes->where('user_id', auth()->id())->isNotEmpty()
        : false;
    $avatarSrc = $post->user->avatar
        ? asset('storage/' . $post->user->avatar)
        : asset('storage/images/def-avatar.png');
@endphp

<div class="post-item inline-block align-top w-full max-w-full mb-4 break-inside-avoid overflow-hidden"
    data-post-id="{{ $post->id }}">
    <x-post-card :post="$post" :isCarousel="$isCarousel" :avatarSrc="$avatarSrc" :isLiked="$isLiked" />
</div>

