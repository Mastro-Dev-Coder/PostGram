<x-layout title="Libreria Audio">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Libreria Audio</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">Scegli un brano per i tuoi Reels</p>
        </div>

        @if($genres->isNotEmpty())
            <div class="flex gap-2 mb-6 overflow-x-auto pb-2">
                <button class="genre-filter px-4 py-2 rounded-full text-sm font-medium bg-gradient-to-r from-orange-500 to-pink-500 text-white" data-genre="">
                    Tutti
                </button>
                @foreach($genres as $genre)
                    <button class="genre-filter px-4 py-2 rounded-full text-sm font-medium bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors" data-genre="{{ $genre }}">
                        {{ $genre }}
                    </button>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @forelse($tracks as $track)
                <div class="audio-track-card bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm hover:shadow-md transition-all cursor-pointer"
                     data-id="{{ $track->id }}"
                     data-title="{{ $track->title }}"
                     data-artist="{{ $track->artist }}"
                     data-cover="{{ $track->cover_url }}"
                     data-preview="{{ $track->preview_url }}"
                     data-duration="{{ $track->duration }}">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-orange-400 to-pink-500 flex-shrink-0 overflow-hidden">
                            @if($track->cover_url)
                                <img src="{{ $track->cover_url }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none">
                                        <circle cx="7" cy="17" r="3" stroke="currentColor" stroke-width="1.5"/>
                                        <path d="M10 17V5L21 3V15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        <circle cx="19" cy="15" r="3" stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 dark:text-white truncate">{{ $track->title }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ $track->artist }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $track->formatted_duration }}</span>
                                @if($track->genre)
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400">{{ $track->genre }}</span>
                                @endif
                            </div>
                        </div>
                        <button class="play-preview-btn w-9 h-9 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-700 dark:text-gray-300" viewBox="0 0 24 24" fill="none">
                                <path d="M8 5.5V18.5L18 12L8 5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <p class="text-gray-500 dark:text-gray-400">Nessun brano disponibile.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $tracks->links() }}</div>
    </div>
</x-layout>
