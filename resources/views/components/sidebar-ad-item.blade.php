<div class="mb-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden border border-gray-100 dark:border-gray-700">
        <a href="{{ $ad->link ?: '#' }}" target="{{ $ad->link ? '_blank' : '_self' }}" rel="noopener noreferrer" class="block relative">
            <img src="{{ asset('storage/' . $ad->image) }}" alt="" class="w-full h-32 object-cover">
            <span class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-black/50 text-white text-[10px] font-medium backdrop-blur-sm">Sponsorizzato</span>
        </a>
    </div>
</div>
