<div class="post-item inline-block align-top w-full max-w-full mb-4 break-inside-avoid overflow-hidden">
    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm overflow-hidden border border-gray-100 dark:border-gray-800">
        <div class="relative">
            <img src="{{ asset('storage/' . $ad->image) }}" alt="" class="w-full h-auto max-h-96 object-cover">
            <span class="absolute top-2 right-2 px-2 py-0.5 rounded-full bg-black/50 text-white text-[10px] font-medium backdrop-blur-sm">Sponsorizzato</span>
        </div>
        @if($ad->link)
            <div class="px-3 py-2 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ $ad->link }}" target="_blank" rel="noopener noreferrer" class="text-sm font-medium text-blue-500 hover:text-blue-600 truncate block">
                    {{ $ad->link }}
                </a>
            </div>
        @endif
    </div>
</div>
