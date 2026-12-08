@props(["reel"])

<article class="rounded-2xl overflow-hidden bg-gray-900">
    <a href="{{ route('reels.show', $reel->id) }}" class="block relative">
        <video src="{{ asset('storage/' . $reel->image_path) }}" 
            poster="{{ asset('storage/' . ($reel->user->avatar ?? 'images/def-avatar.png')) }}" 
            class="w-full aspect-[9/16] md:aspect-[4/5] object-cover" 
            muted preload="none" loop></video>
        
        @if($reel->video_duration)
            <div class="absolute bottom-20 right-2 bg-black/70 text-white px-2 py-1 rounded text-xs font-semibold">
                {{ $reel->formatted_video_duration }}
            </div>
        @endif
        
        <div class="absolute inset-0 flex items-center justify-center bg-black/20 opacity-0 hover:opacity-100 transition-opacity">
            <i class="fas fa-play text-white text-4xl drop-shadow-lg"></i>
        </div>
    </a>
    
    <div class="p-3 bg-gray-800">
        <div class="flex items-center gap-2 mb-2">
            <img src="{{ $reel->user->avatar ? asset('storage/' . $reel->user->avatar) : asset('storage/images/def-avatar.png') }}" 
                class="w-6 h-6 rounded-full object-cover">
            <a href="{{ route('profile.show', $reel->user->username) }}" 
                class="text-white text-sm font-semibold hover:underline inline-flex items-center gap-1">
                {{ $reel->user->username }}
                <x-verified-badge :user="$reel->user" size="xs" />
            </a>
        </div>
        
        @if($reel->caption)
            <p class="text-gray-400 text-xs mb-2 line-clamp-2">{{ $reel->caption }}</p>
        @endif
        
        <div class="flex items-center gap-3">
            <button class="text-white flex items-center gap-1 hover:text-red-500 transition-colors like-btn" 
                data-reel-id="{{ $reel->id }}">
                <i class="{{ $reel->isLikedBy(auth()->user()) ? 'fas fa-heart text-red-500' : 'far fa-heart' }}"></i>
                <span class="text-xs">{{ $reel->likes->count() }}</span>
            </button>
            <a href="{{ route('reels.show', $reel->id) }}#comments" class="text-white flex items-center gap-1">
                <i class="far fa-comment"></i>
                <span class="text-xs">{{ $reel->comments->count() }}</span>
            </a>
            <button class="text-white flex items-center gap-1 hover:text-yellow-500 transition-colors save-btn" 
                data-reel-id="{{ $reel->id }}">
                <i class="{{ $reel->isSavedBy(auth()->user()) ? 'fas fa-bookmark text-yellow-500' : 'far fa-bookmark' }}"></i>
            </button>
        </div>
    </div>
</article>
