<div data-archived-card
    class="rounded-2xl overflow-hidden bg-black/5 dark:bg-black/30 shadow-sm flex flex-col cursor-pointer">
    <div class="relative w-full aspect-[9/16] bg-gray-100 dark:bg-gray-900 overflow-hidden">
        @php
            $storyDay = $story->created_at->format('d');
            $storyMonth = $story->created_at->translatedFormat('M');
            $storyDuration =
                $story->media_type === 'video'
                    ? 60
                    : (!empty($story->music_preview_url)
                        ? 30
                        : (!empty($story->note)
                            ? 5
                            : 15));
        @endphp
        @if (!empty($story->video))
            <video src="{{ asset('storage/' . $story->video) }}"
                poster="{{ $story->video_thumbnail ? asset('storage/' . $story->video_thumbnail) : '' }}"
                class="w-full h-full object-cover" muted loop playsinline></video>
        @elseif (!empty($story->image))
            <img src="{{ asset('storage/' . $story->image) }}" alt="{{ __('ui.story') }}"
                class="w-full h-full object-cover">
        @elseif (!empty($story->note))
            <div class="w-full h-full flex items-center justify-center p-6 text-center text-white font-semibold text-lg"
                style="background: {{ $story->note_background ?: 'linear-gradient(135deg,#f97316,#ec4899)' }};">
                {{ $story->note }}
            </div>
        @else
            <div class="w-full h-full bg-gradient-to-br from-orange-500 via-pink-500 to-purple-600">
            </div>
        @endif

        <div class="absolute top-3 left-3 bg-black/60 text-white rounded-xl px-3 py-2 text-center leading-none">
            <div class="text-2xl font-bold">{{ $storyDay }}</div>
            <div class="text-[11px] uppercase tracking-wider">{{ $storyMonth }}</div>
        </div>

        <div class="absolute bottom-3 left-3 bg-black/60 text-white text-[11px] px-2 py-1 rounded-full">
            {{ $storyDuration }}s
        </div>
    </div>

    <div class="px-4 pb-4 pt-3 hidden" data-archived-actions>
        <div class="flex flex-wrap gap-2">
            <form action="{{ route('stories.republish', $story->id) }}" method="POST">
                @csrf
                <button type="submit"
                    onclick="return confirm(@json(__('ui.confirm_republish_story') . ' ' . __('ui.stories_last_24h')))"
                    class="flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full text-sm font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.5"
                            d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span>{{ __('ui.add') }}</span>
                </button>
            </form>

            <button onclick="openArchivedStory({{ $story->id }})"
                class="flex items-center gap-2 px-3 py-1.5 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white rounded-full text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M9.99756 6.00065C9.98309 7.70722 9.88834 8.64801 9.26793 9.26842C8.64752 9.88883 7.70673 9.98358 6.00017 9.99805"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    <path
                        d="M9.99756 17.9974C9.98309 16.2908 9.88834 15.35 9.26793 14.7296C8.64752 14.1092 7.70673 14.0145 6.00017 14"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    <path
                        d="M14 6.00065C14.0145 7.70722 14.1092 8.64801 14.7296 9.26842C15.35 9.88883 16.2908 9.98358 17.9974 9.99805"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    <path
                        d="M14 17.9974C14.0145 16.2908 14.1092 15.35 14.7296 14.7296C15.35 14.1092 16.2908 14.0145 17.9974 14"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    <path opacity="0.5"
                        d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                        stroke="currentColor" stroke-width="1.5" />
                </svg>
                <span>{{ __('ui.view') }}</span>
            </button>

            <form action="{{ route('stories.destroy', $story->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm(@json(__('ui.confirm_delete_story')))"
                    class="flex items-center gap-2 px-3 py-1.5 bg-red-500/90 text-white rounded-full text-sm font-medium hover:bg-red-600 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round"
                                d="M20.5 6h-17m15.333 2.5l-.46 6.9c-.177 2.654-.265 3.981-1.13 4.79s-2.195.81-4.856.81h-.774c-2.66 0-3.99 0-4.856-.81c-.865-.809-.953-2.136-1.13-4.79l-.46-6.9">
                            </path>
                            <path stroke-linecap="round" d="m9.5 11l.5 5m4.5-5l-.5 5" opacity=".5"></path>
                            <path
                                d="M6.5 6h.11a2 2 0 0 0 1.83-1.32l.034-.103l.097-.291c.083-.249.125-.373.18-.479a1.5 1.5 0 0 1 1.094-.788C9.962 3 10.093 3 10.355 3h3.29c.262 0 .393 0 .51.019a1.5 1.5 0 0 1 1.094.788c.055.106.097.23.18.479l.097.291A2 2 0 0 0 17.5 6"
                                opacity=".5"></path>
                        </g>
                    </svg>
                    <span>{{ __('ui.delete') }}</span>
                </button>
            </form>
        </div>
    </div>
</div>

