<div class="story-item w-[5.5rem] flex flex-col items-center gap-2 snap-start group relative">
    <a href="{{ $ad->link ?: '#' }}" target="{{ $ad->link ? '_blank' : '_self' }}" rel="noopener noreferrer" class="block relative">
        <div class="story-avatar-box w-20 h-20 rounded-full overflow-hidden border-2 border-gray-300 dark:border-gray-600">
            <img src="{{ asset('storage/' . $ad->image) }}" alt="" class="w-full h-full object-cover">
        </div>
        <span class="absolute -bottom-0.5 -right-0.5 w-5 h-5 rounded-full bg-black/60 flex items-center justify-center">
            <i class="fas fa-ad text-white text-[8px]"></i>
        </span>
    </a>
    <span class="story-label max-w-[5rem] text-xs font-medium text-gray-700 dark:text-gray-300 truncate block text-center">
        Sponsorizzato
    </span>
</div>
