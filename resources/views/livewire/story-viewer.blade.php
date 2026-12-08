<div>
    @if ($showing && $this->currentStory)
        @php
            $story = $this->currentStory;
            $viewerId = 'story_' . uniqid();
            $totalStories = count($this->stories);
            $duration = isset($story['duration']) ? $story['duration'] * 1000 : 15000;
        @endphp

        <div id="{{ $viewerId }}" class="fixed inset-0 bg-gray-900/70 backdrop-blur-lg z-50 flex flex-col"
            wire:key="story-{{ $story['id'] }}" data-story-viewer="1" data-viewer-id="{{ $viewerId }}"
            data-duration="{{ $duration }}" data-current-index="{{ $currentIndex }}"
            data-total-stories="{{ $totalStories }}" data-story-id="{{ $story['id'] }}"
            data-audio-id="story-audio-{{ $story['id'] }}"
            data-delete-url="{{ route('stories.destroy', $story['id']) }}"
            data-like-url-template="{{ route('stories.like', ['story' => '__STORY__']) }}"
            data-reply-url-template="{{ route('stories.reply', ['story' => '__STORY__']) }}"
            data-view-url-template="{{ route('stories.view', ['story' => '__STORY__']) }}"
            data-csrf="{{ csrf_token() }}">
            <div class="hidden" data-story-preload-list>
                @foreach ($this->stories as $preloadStory)
                    @if (!empty($preloadStory['image']))
                        <span data-preload-story-id="{{ $preloadStory['id'] }}" data-preload-type="image"
                            data-preload-src="{{ asset('storage/' . $preloadStory['image']) }}"></span>
                    @endif
                    @if (!empty($preloadStory['video']))
                        <span data-preload-story-id="{{ $preloadStory['id'] }}" data-preload-type="video"
                            data-preload-src="{{ asset('storage/' . $preloadStory['video']) }}"></span>
                    @endif
                @endforeach
            </div>
            <script type="application/json" data-story-items>@json($this->stories)</script>

            <!-- Progress Bars -->
            <div class="absolute top-4 left-4 right-4 flex gap-1 z-20">
                @foreach ($this->progressBars as $index => $bar)
                    @php
                        $isViewed = $bar['viewed'] ?? false;
                        $barClass = $isViewed ? 'bg-white/50' : 'bg-white';
                        $barWidth = $index < $currentIndex ? '100%' : ($index === $currentIndex ? '0%' : '0%');
                    @endphp
                    <div class="flex-1 h-1 rounded-full bg-white/30 overflow-hidden">
                        <div class="h-full {{ $barClass }} transition-none"
                            id="story-{{ $story['id'] }}-bar-{{ $index }}"
                            data-progress-index="{{ $index }}" data-story-id="{{ $story['id'] }}"
                            style="width: {{ $barWidth }}"></div>
                    </div>
                @endforeach
            </div>

            <!-- Header -->
            <div class="absolute top-12 left-4 right-4 flex items-center justify-between z-20">
                <div class="flex items-center gap-3">
                    @if (!empty($story['is_ad']))
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-400 to-pink-500 flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12Z" stroke="currentColor" stroke-width="1.5"/><path d="M8 12H16M12 8V16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <p class="text-white font-semibold text-sm">Sponsorizzato</p>
                            <p class="text-white/60 text-xs">{{ $story['title'] ?? '' }}</p>
                        </div>
                    @else
                    <a href="{{ route('profile.show', $story['user']['username']) }}" data-story-user-link>
                        <img src="{{ asset('storage/' . $story['user']['avatar']) }}"
                            alt="{{ $story['user']['username'] ?? ($story['user']['name'] ?? 'User') }}"
                            class="w-8 h-8 rounded-full object-cover border border-white/50" data-story-user-avatar>
                    </a>
                    <div>
                        <a href="{{ route('profile.show', $story['user']['username']) }}" data-story-user-link>
                            <p class="text-white font-semibold text-sm" data-story-user-name>
                                {{ $story['user']['username'] ?? ($story['user']['name'] ?? 'User') }}
                            </p>
                        </a>
                    @endif
                        @php
                            $musicTitle = trim((string) ($story['music_title'] ?? ''));
                            $musicArtist = trim((string) ($story['music_artist'] ?? ''));
                            $musicText = trim($musicTitle . ($musicArtist ? ' • ' . $musicArtist : ''));
                            $musicShouldScroll = $musicText !== '' && mb_strlen($musicText) > 20;
                            $mentionsRaw = $story['mentions'] ?? [];
                            $mentionsList = is_array($mentionsRaw) ? $mentionsRaw : [];
                            $firstMention = $mentionsList[0]['username'] ?? null;
                            $firstMention = is_string($firstMention) ? trim($firstMention) : null;
                            $mentionText = $firstMention ? '@' . ltrim($firstMention, '@') : '';
                        @endphp
                        @if ($musicText !== '')
                            <div class="story-music-line" data-story-music>
                                <div class="story-music-rotator {{ $mentionText ? 'has-mention' : '' }}">
                                    <div class="story-rotator-face story-rotator-front">
                                        <span class="story-music-icon"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19C3 17.3 4.3 16 6 16C7.7 16 9 17.3 9 19Z" stroke="currentColor" stroke-width="1.5"/><path d="M21 17C21 18.7 19.7 20 18 20C16.3 20 15 18.7 15 17C15 15.3 16.3 14 18 14C19.7 14 21 15.3 21 17Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5"/><path d="M15.7 3.8L11.7 5.1C10.4 5.5 9.8 5.7 9.4 6.3C9 6.8 9 7.5 9 8.9V12L21 8V7.5C21 5 21 3.8 20.2 3.2C19.3 2.6 18.1 3 15.7 3.8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></span>
                                        <div class="story-music-marquee">
                                            <div class="story-music-track {{ $musicShouldScroll ? 'is-scroll' : '' }}">
                                                <span class="story-music-text">{{ $musicText }}</span>
                                                <span class="story-music-sep story-music-clone">•</span>
                                                <span class="story-music-text story-music-clone">{{ $musicText }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @if ($mentionText)
                                        <div class="story-rotator-face story-rotator-back">
                                            <span class="story-music-icon story-music-icon-tag">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="none" aria-hidden="true">
                                                    <path d="M11 7L8 17" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M16 7L13 17" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M18 10H7" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M17 14H6" stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path opacity="0.5"
                                                        d="M2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12Z"
                                                        stroke="currentColor" stroke-width="1.5" />
                                                </svg>
                                            </span>
                                            <a href="{{ route('profile.show', ltrim($mentionText, '@')) }}"
                                                class="story-mention-link">
                                                <span class="story-mention-text">{{ ltrim($mentionText, '@') }}</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if (empty($story['is_ad']))
                        <p class="text-white/60 text-xs" data-story-time>
                            {{ \Carbon\Carbon::parse($story['created_at'])->diffForHumans() }}
                            @if (isset($story['is_archived']) && $story['is_archived'])
                                <span class="ml-2 bg-gray-500/50 px-2 py-0.5 rounded-full">Archiviata</span>
                            @endif
                        </p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button data-action="toggle-pause"
                        class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors"
                        data-paused="false">
                        <span class="w-4 h-4" data-pause-icon></span>
                    </button>
                    <button data-action="toggle-audio"
                        class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors">
                        <span class="w-4 h-4" data-audio-icon></span>
                    </button>
                    <button data-action="change-speed"
                        class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors text-xs font-bold"
                        data-speed="1">
                        1x
                    </button>
                    @auth
                        @if (isset($story['is_archived']) && $story['is_archived'] && isset($story['is_own_story']) && $story['is_own_story'])
                            <a href="{{ route('stories.republish', $story['id']) }}"
                                onclick="return confirm('{{ __('ui.confirm_republish_story') }}')"
                                class="w-8 h-8 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 flex items-center justify-center text-white hover:from-orange-600 hover:to-pink-600 transition-colors"
                                title="{{ __('ui.add_to_story') }}">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            </a>
                        @endif
                        @if (isset($story['is_own_story']) && $story['is_own_story'] && !(isset($story['is_archived']) && $story['is_archived']))
                            <a href="{{ route('highlights.create', ['story_id' => $story['id']]) }}"
                                class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors"
                                title="{{ __('ui.add_to_saved') }}">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M12 2L14.9 8.6L22 9.3L16.8 14L18.2 21L12 17.5L5.8 21L7.2 14L2 9.3L9.1 8.6L12 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                            <button data-action="open-viewers"
                                class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors"
                                title="{{ __('ui.viewers') }}">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/></svg>
                            </button>
                            <button data-action="open-delete"
                                class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-red-500/80 transition-colors"
                                title="{{ __('ui.delete_story') }}">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M6 7L10.5 11.5M18 7L13.5 11.5M13.5 11.5L18 16M13.5 11.5L6 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M3 7H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8 7V5C8 4.4 8.4 4 9 4H15C15.6 4 16 4.4 16 5V7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        @endif
                    @endauth
                    <button data-action="close-viewer"
                        class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-white hover:bg-white/30 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                            <path d="M6 6l12 12M18 6l-12 12" stroke="currentColor" stroke-width="1.6"
                                stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Story Content -->
            <div class="flex-1 flex flex-col items-center justify-center p-4 pt-8 story-3d-stage">
                @php
                    $drawData = is_array($story['draw_data'] ?? null) ? $story['draw_data'] : [];
                    $template = $story['story_template'] ?? ($drawData['template'] ?? 'camera');
                    $collageMode = $drawData['collageMode'] ?? 'auto';
                    $collageOpacity = (int) ($drawData['collageOpacity'] ?? 70);
                    $collageAlpha = max(10, min(95, $collageOpacity)) / 100;
                    $lineColor = 'rgba(255,255,255,' . $collageAlpha . ')';
                    $editorElements = is_array($drawData['elements'] ?? null) ? $drawData['elements'] : [];
                    $hasTextElements = collect($editorElements)->contains(fn($el) => ($el['type'] ?? null) === 'text');
                    $collageBySlot = collect(
                        is_array($drawData['collageItems'] ?? null) ? $drawData['collageItems'] : [],
                    )->keyBy(fn($item) => (int) ($item['slot'] ?? 0));

                    $musicPos = is_array($story['music_position'] ?? null) ? $story['music_position'] : [];
                    $musicMode = $musicPos['mode'] ?? ($drawData['musicPosition'] ?? 'auto');
                    $drawMusicCustom = is_array($drawData['musicCustomPos'] ?? null) ? $drawData['musicCustomPos'] : [];
                    $drawMusicRel = is_array($drawData['musicCustomRel'] ?? null) ? $drawData['musicCustomRel'] : [];
                    $musicX = isset($musicPos['x'])
                        ? (int) $musicPos['x']
                        : (isset($drawMusicCustom['x'])
                            ? (int) $drawMusicCustom['x']
                            : null);
                    $musicY = isset($musicPos['y'])
                        ? (int) $musicPos['y']
                        : (isset($drawMusicCustom['y'])
                            ? (int) $drawMusicCustom['y']
                            : null);
                    $musicRelX = isset($musicPos['relX'])
                        ? (float) $musicPos['relX']
                        : (isset($drawMusicRel['x'])
                            ? (float) $drawMusicRel['x']
                            : null);
                    $musicRelY = isset($musicPos['relY'])
                        ? (float) $musicPos['relY']
                        : (isset($drawMusicRel['y'])
                            ? (float) $drawMusicRel['y']
                            : null);
                    $musicScale = isset($musicPos['scale']) ? (float) $musicPos['scale'] : 1.0;
                    $hasMediaBase = !empty($story['image']) || !empty($story['video']) || $hasTextElements;
                    $effectiveMusicMode = $musicMode === 'auto' ? 'bottom-left' : $musicMode;
                    if ($musicX !== null && $musicY !== null) {
                        $effectiveMusicMode = 'custom';
                    }
                    $musicStyle = $story['music_style'] ?? ($drawData['musicStyle'] ?? 'wave-inline');
                    $prevStory = $currentIndex > 0 ? $this->stories[$currentIndex - 1] ?? null : null;
                    $nextStory = $currentIndex < $totalStories - 1 ? $this->stories[$currentIndex + 1] ?? null : null;
                @endphp
                <div class="relative w-full max-w-md h-full max-h-[80vh] aspect-[9/16] story-cube-scene">
                    <div class="story-cube-stack" data-cube-stack style="--cube-rot: 0;">
                        <div class="story-cube-wall story-cube-wall-prev cursor-pointer"
                            data-story-id="{{ $prevStory['id'] ?? 0 }}" data-action="go-prev">
                            @if ($prevStory)
                                @if (!empty($prevStory['video']))
                                    <video src="{{ asset('storage/' . $prevStory['video']) }}"
                                        class="absolute inset-0 w-full h-full object-cover" autoplay muted loop
                                        playsinline preload="auto" data-cube-media></video>
                                    <img alt="Anteprima storia precedente"
                                        class="absolute inset-0 w-full h-full object-cover hidden" data-cube-preview>
                                @elseif (!empty($prevStory['image']))
                                    <img src="{{ asset('storage/' . $prevStory['image']) }}" alt="Story precedente"
                                        class="absolute inset-0 w-full h-full object-cover" data-cube-media>
                                @else
                                    <div
                                        class="absolute inset-0 w-full h-full bg-gradient-to-br from-slate-700 via-slate-900 to-black">
                                    </div>
                                @endif
                            @else
                                <div class="absolute inset-0 w-full h-full bg-black/80"></div>
                            @endif
                            <div class="story-cube-wall-shade"></div>
                        </div>

                        <div class="story-cube-wall story-cube-wall-current">
                            <div class="relative w-full h-full rounded-[1.2rem] overflow-hidden story-3d-card transition-opacity duration-150"
                                data-story-card="1">
                                @if (!empty($story['video']))
                                    <video src="{{ asset('storage/' . $story['video']) }}"
                                        class="absolute inset-0 w-full h-full object-cover rounded-[1.2rem]" autoplay
                                        loop muted playsinline></video>
                                @elseif (!empty($story['image']))
                                    <img src="{{ asset('storage/' . $story['image']) }}" alt="Story"
                                        class="absolute inset-0 w-full h-full object-cover rounded-[1.2rem]">
                                    @if (!empty($story['is_ad']))
                                        <div class="absolute top-6 left-1/2 -translate-x-1/2 z-20 text-center">
                                            <span class="text-white/90 text-sm font-semibold tracking-wider uppercase">
                                                Sponsorizzato
                                            </span>
                                        </div>
                                    @endif
                                @else
                                    @php
                                        $drawBg = $drawData['_background'] ?? null;
                                        $bgNote = $story['note_background'] ?? '';
                                        $effectiveBg = $drawBg ?: $bgNote;
                                        $bgStyle = !empty($effectiveBg)
                                            ? 'background: ' . $effectiveBg . ';'
                                            : 'background: linear-gradient(135deg, #f97316, #ec4899, #7c3aed);';
                                    @endphp
                                    <div class="absolute inset-0 w-full h-full rounded-[1.2rem]"
                                        style="{{ $bgStyle }}">
                                    </div>
                                    @php $tplBadge = $drawData['_templateName'] ?? null; @endphp
                                    @if ($tplBadge)
                                        <div class="absolute top-3 left-3 z-30 flex items-center gap-1 px-2 py-0.5 rounded-full bg-black/40 backdrop-blur-sm border border-white/20 text-white/80 text-[10px] font-medium">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="opacity-70 -mt-0.5"><path d="M2 6C2 3.79086 3.79086 2 6 2C8.20914 2 10 3.79086 10 6V18C10 20.2091 8.20914 22 6 22C3.79086 22 2 20.2091 2 18V6Z" stroke="currentColor" stroke-width="1.5"/><path d="M10 8.24256L13.3137 4.9289C14.8758 3.3668 17.4084 3.3668 18.9705 4.9289C20.5326 6.49099 20.5326 9.02365 18.9705 10.5858L9.3064 20.2499" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M6 22L18 22C20.2091 22 22 20.2091 22 18C22 15.7909 20.2091 14 18 14L15.5 14" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M7 18C7 18.5523 6.55228 19 6 19C5.44772 19 5 18.5523 5 18C5 17.4477 5.44772 17 6 17C6.55228 17 7 17.4477 7 18Z" stroke="currentColor" stroke-width="1.5"/></svg>
                                            {{ $tplBadge }}
                                        </div>
                                    @endif
                                @endif

                                <div class="absolute inset-0 pointer-events-none z-10">
                                    @if ($template === 'collage_split')
                                        @if ($collageBySlot->isNotEmpty() || !empty($story['image']) || !empty($story['video']))
                                            <div class="absolute inset-0 grid grid-cols-2 gap-2 p-3">
                                                @for ($slot = 0; $slot < 2; $slot++)
                                                    @php
                                                        $collageItem = $collageBySlot->get($slot);
                                                    @endphp
                                                    <div class="rounded-xl overflow-hidden border border-white/50">
                                                        @if ($collageItem && ($collageItem['type'] ?? 'image') === 'video' && !empty($collageItem['path']))
                                                            <video
                                                                src="{{ asset('storage/' . $collageItem['path']) }}"
                                                                class="w-full h-full object-cover" autoplay loop muted
                                                                playsinline></video>
                                                        @elseif ($collageItem && !empty($collageItem['path']))
                                                            <img src="{{ asset('storage/' . $collageItem['path']) }}"
                                                                class="w-full h-full object-cover" alt="">
                                                        @elseif (!empty($story['video']))
                                                            <video src="{{ asset('storage/' . $story['video']) }}"
                                                                class="w-full h-full object-cover" autoplay loop muted
                                                                playsinline></video>
                                                        @elseif (!empty($story['image']))
                                                            <img src="{{ asset('storage/' . $story['image']) }}"
                                                                class="w-full h-full object-cover" alt="">
                                                        @else
                                                            <div class="h-full w-full bg-white/10"></div>
                                                        @endif
                                                    </div>
                                                @endfor
                                            </div>
                                        @else
                                            <div class="absolute inset-0 grid grid-cols-2 gap-2 p-3">
                                                <div
                                                    class="rounded-xl border border-dashed border-white/70 bg-white/15 backdrop-blur flex items-center justify-center text-white/90 text-xs font-semibold">
                                                    Slot Media 1</div>
                                                <div
                                                    class="rounded-xl border border-dashed border-white/70 bg-white/15 backdrop-blur flex items-center justify-center text-white/90 text-xs font-semibold">
                                                    Slot Media 2</div>
                                            </div>
                                        @endif
                                    @elseif ($template === 'collage_grid')
                                        @if ($collageBySlot->isNotEmpty() || !empty($story['image']) || !empty($story['video']))
                                            <div class="absolute inset-0 grid grid-cols-2 grid-rows-2 gap-2 p-3">
                                                @for ($slot = 0; $slot < 4; $slot++)
                                                    @php
                                                        $collageItem = $collageBySlot->get($slot);
                                                    @endphp
                                                    <div class="rounded-xl overflow-hidden border border-white/50">
                                                        @if ($collageItem && ($collageItem['type'] ?? 'image') === 'video' && !empty($collageItem['path']))
                                                            <video
                                                                src="{{ asset('storage/' . $collageItem['path']) }}"
                                                                class="w-full h-full object-cover" autoplay loop muted
                                                                playsinline></video>
                                                        @elseif ($collageItem && !empty($collageItem['path']))
                                                            <img src="{{ asset('storage/' . $collageItem['path']) }}"
                                                                class="w-full h-full object-cover" alt="">
                                                        @elseif (!empty($story['video']))
                                                            <video src="{{ asset('storage/' . $story['video']) }}"
                                                                class="w-full h-full object-cover" autoplay loop muted
                                                                playsinline></video>
                                                        @elseif (!empty($story['image']))
                                                            <img src="{{ asset('storage/' . $story['image']) }}"
                                                                class="w-full h-full object-cover" alt="">
                                                        @else
                                                            <div class="h-full w-full bg-white/10"></div>
                                                        @endif
                                                    </div>
                                                @endfor
                                            </div>
                                        @else
                                            <div class="absolute inset-0 grid grid-cols-2 grid-rows-2 gap-2 p-3">
                                                @for ($i = 0; $i < 4; $i++)
                                                    <div
                                                        class="rounded-xl border border-dashed border-white/70 bg-white/15 backdrop-blur flex items-center justify-center text-white/90 text-xs font-semibold">
                                                        Slot {{ $i + 1 }}</div>
                                                @endfor
                                            </div>
                                        @endif
                                    @endif

                                    @if ($collageMode === 'split')
                                        <div class="absolute inset-0"
                                            style="background-image: linear-gradient(to right, transparent 48%, {{ $lineColor }} 49%, {{ $lineColor }} 51%, transparent 52%);">
                                        </div>
                                    @elseif ($collageMode === 'grid')
                                        <div class="absolute inset-0"
                                            style="background-image: linear-gradient(to right, transparent 33%, {{ $lineColor }} 34%, {{ $lineColor }} 35%, transparent 36%, transparent 66%, {{ $lineColor }} 67%, {{ $lineColor }} 68%, transparent 69%), linear-gradient(to bottom, transparent 33%, {{ $lineColor }} 34%, {{ $lineColor }} 35%, transparent 36%, transparent 66%, {{ $lineColor }} 67%, {{ $lineColor }} 68%, transparent 69%);">
                                        </div>
                                    @endif
                                </div>

                                @if (!empty($story['music_preview_url']))
                                    <audio id="story-audio-{{ $story['id'] }}"
                                        src="{{ $story['music_preview_url'] }}"
                                        data-start-ms="{{ $story['music_start_ms'] ?? 0 }}" preload="auto"
                                        playsinline></audio>
                                @endif

                                @if (!empty($story['note']) && !$hasTextElements)
                                    @php
                                        $noteMusicText = (isset($musicText) && $musicText !== '') ? $musicText : '';
                                        $noteMusicScroll = isset($musicShouldScroll) && $musicShouldScroll;
                                    @endphp
                                    <div class="absolute top-3 right-3 z-20 max-w-[78%] flex flex-col items-end gap-1">
                                        <div class="text-white font-bold text-xs leading-tight drop-shadow-[0_2px_4px_rgba(0,0,0,0.5)] text-right max-w-full">
                                            {{ $story['note'] }}
                                        </div>
                                        @if ($noteMusicText)
                                            <div class="story-note-marquee max-w-full">
                                                <div class="story-note-track {{ $noteMusicScroll ? 'is-scroll' : '' }}">
                                                    <span class="text-white/55 text-[10px] font-medium whitespace-nowrap">{{ $noteMusicText }}</span>
                                                    <span class="text-white/55 text-[10px] mx-2">•</span>
                                                    <span class="text-white/55 text-[10px] font-medium whitespace-nowrap">{{ $noteMusicText }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @foreach ($editorElements as $element)
                                    @php
                                        $type = $element['type'] ?? '';
                                        $content = $element['content'] ?? '';
                                        $style = is_array($element['style'] ?? null) ? $element['style'] : [];
                                        $x = isset($element['x']) ? (int) $element['x'] : 0;
                                        $y = isset($element['y']) ? (int) $element['y'] : 0;
                                        $size = isset($style['size']) ? (int) $style['size'] : 26;
                                        $color = $style['color'] ?? '#ffffff';
                                        $bg = $style['bg'] ?? 'rgba(17,24,39,0.68)';
                                        $align = $style['align'] ?? 'left';
                                        $font = $style['font'] ?? 'inherit';
                                        $effect = $style['effect'] ?? 'none';
                                        $textCase = $style['textCase'] ?? 'none';
                                        $tracking = isset($style['tracking']) ? (float) $style['tracking'] : 0;
                                        $weight = isset($style['weight']) ? (int) $style['weight'] : 700;
                                        $animation = $style['animation'] ?? 'none';
                                        $animDuration = isset($style['animDuration']) ? (int) $style['animDuration'] : 500;
                                        $filterStyle = 'none';
                                        $textShadow =
                                            $effect === 'shadow'
                                                ? '0 2px 8px rgba(0,0,0,.55)'
                                                : ($effect === 'glow'
                                                    ? '0 0 10px rgba(255,255,255,.65), 0 0 18px rgba(255,255,255,.45)'
                                                    : ($effect === 'outline'
                                                        ? '-1px -1px 0 rgba(0,0,0,.8), 1px -1px 0 rgba(0,0,0,.8), -1px 1px 0 rgba(0,0,0,.8), 1px 1px 0 rgba(0,0,0,.8)'
                                                        : ($effect === 'neon'
                                                            ? '0 0 4px rgba(255,255,255,.95), 0 0 12px rgba(56,189,248,.85), 0 0 24px rgba(6,182,212,.7)'
                                                            : ($effect === 'retro'
                                                                ? '2px 2px 0 rgba(0,0,0,.35), 4px 4px 0 rgba(0,0,0,.15)'
                                                                : ($effect === 'soft3d'
                                                                    ? '0 1px 0 rgba(255,255,255,.22), 0 2px 0 rgba(0,0,0,.2), 0 4px 12px rgba(0,0,0,.35)'
                                                                    : ($effect === 'cinema'
                                                                        ? '0 3px 16px rgba(0,0,0,.75)'
                                                                        : ($effect === 'blur'
                                                                            ? '0 0 16px rgba(255,255,255,.55), 0 0 28px rgba(59,130,246,.45)'
                                                                            : ($effect === 'metal'
                                                                                ? '0 1px 0 rgba(255,255,255,.35), 0 2px 6px rgba(0,0,0,.45)'
                                                                                : ($effect === 'sticker'
                                                                                    ? '0 4px 14px rgba(0,0,0,.45)'
                                                                                    : 'none')))))))));
                                        if ($effect === 'cinema') {
                                            $filterStyle = 'saturate(1.2)';
                                        } elseif ($effect === 'blur') {
                                            $filterStyle = 'contrast(1.05)';
                                        } elseif ($effect === 'metal') {
                                            $filterStyle = 'grayscale(0.15)';
                                        }
                                        $variant = $style['variant'] ?? 'solid';
                                        $baseClass =
                                            'absolute z-20 max-w-[78%] rounded-xl px-2.5 py-2 leading-tight font-bold border border-white/45 shadow-lg break-words';
                                        $variantClass =
                                            $variant === 'glass'
                                                ? 'bg-white/25 text-white backdrop-blur'
                                                : ($variant === 'outline'
                                                    ? 'bg-black/35 text-white border-2 border-white/80'
                                                    : 'bg-orange-500/90 text-white');
                                    @endphp
                                    @if ($type === 'text')
                                        <div class="{{ $baseClass }} {{ $animation !== 'none' ? 'story-text-anim anim-' . $animation : '' }}"
                                            style="left: {{ $x }}px; top: {{ $y }}px; font-size: {{ $size }}px; color: {{ $color }}; background: {{ $bg }}; text-align: {{ $align }}; font-family: {{ $font }}; text-transform: {{ $textCase === 'none' ? 'none' : $textCase }}; text-shadow: {{ $textShadow }}; letter-spacing: {{ $tracking }}px; font-weight: {{ $weight }}; filter: {{ $filterStyle }}; --anim-duration: {{ $animDuration }}ms; {{ $effect === 'sticker' ? 'border:2px solid rgba(255,255,255,.9);' : '' }}">
                                            {{ $content }}
                                        </div>
                                    @elseif ($type === 'tag')
                                        <div class="{{ $baseClass }} {{ $variantClass }}"
                                            style="left: {{ $x }}px; top: {{ $y }}px; font-size: {{ isset($style['size']) ? (int) $style['size'] : 18 }}px;">
                                            {{ $content }}
                                        </div>
                                    @elseif ($type === 'emoji')
                                        @php
                                            $emojiUnified = strtolower((string) ($style['unified'] ?? ''));
                                            $emojiCdn = $emojiUnified
                                                ? 'https://unpkg.com/emoji-datasource-facebook/img/facebook/64/' .
                                                    str_replace('_', '-', $emojiUnified) .
                                                    '.png'
                                                : null;
                                        @endphp
                                        <div class="absolute z-20 leading-none"
                                            style="left: {{ $x }}px; top: {{ $y }}px; font-size: {{ isset($style['size']) ? (int) $style['size'] : 34 }}px;">
                                            @if ($emojiCdn)
                                                <img src="{{ $emojiCdn }}" alt="{{ $content }}"
                                                    class="inline-block align-middle"
                                                    style="width: {{ isset($style['size']) ? (int) $style['size'] : 34 }}px; height: {{ isset($style['size']) ? (int) $style['size'] : 34 }}px;">
                                            @else
                                                <em-emoji native="{{ $content }}" set="facebook"
                                                    size="{{ isset($style['size']) ? (int) $style['size'] : 34 }}">{{ $content }}</em-emoji>
                                            @endif
                                        </div>
                                    @endif
                                @endforeach

                                @if (!empty($story['music_title']) && !empty($story['music_artist']))
                                    @php
                                        $coverUrl = $story['music_cover_url'] ?? null;
                                        $musicPosClass = match ($effectiveMusicMode) {
                                            'top-left' => 'left-3 top-3',
                                            'top-right' => 'right-3 top-3',
                                            'bottom-right' => 'right-3 bottom-3',
                                            'custom' => 'left-3 bottom-3',
                                            default => 'left-3 bottom-3',
                                        };
                                        $musicInline =
                                            $effectiveMusicMode === 'custom'
                                                ? ($musicRelX !== null && $musicRelY !== null
                                                    ? 'left: ' .
                                                        max(0, min(100, $musicRelX * 100)) .
                                                        '%; top: ' .
                                                        max(0, min(100, $musicRelY * 100)) .
                                                        '%;'
                                                    : ($musicX !== null && $musicY !== null
                                                        ? "left: {$musicX}px; top: {$musicY}px;"
                                                        : ''))
                                                : '';
                                        if ($musicScale !== 1.0) {
                                            $musicInline .= ' transform: scale(' . $musicScale . ');';
                                        }
                                    @endphp
                                    <div class="absolute z-20 text-white max-w-[88%] {{ $musicPosClass }}"
                                        style="{{ $musicInline }}">
                                        @if ($musicStyle === 'hero-cover')
                                            <div
                                                class="w-48 rounded-2xl bg-black/35 border border-white/30 backdrop-blur-md p-2 shadow-xl">
                                                <div class="relative rounded-xl overflow-hidden">
                                                    <div class="w-full aspect-square">
                                                        @if ($coverUrl)
                                                            <img src="{{ $coverUrl }}" alt="Cover"
                                                                class="w-full h-full object-cover">
                                                        @else
                                                            <div
class="w-full h-full bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center">
                                                                 <svg class="w-5 h-5 text-white/80" viewBox="0 0 24 24" fill="none"><path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19C3 17.3 4.3 16 6 16C7.7 16 9 17.3 9 19Z" stroke="currentColor" stroke-width="1.5"/><path d="M21 17C21 18.7 19.7 20 18 20C16.3 20 15 18.7 15 17C15 15.3 16.3 14 18 14C19.7 14 21 15.3 21 17Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5"/><path d="M15.7 3.8L11.7 5.1C10.4 5.5 9.8 5.7 9.4 6.3C9 6.8 9 7.5 9 8.9V12L21 8V7.5C21 5 21 3.8 20.2 3.2C19.3 2.6 18.1 3 15.7 3.8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div
                                                        class="absolute left-2 bottom-2 inline-flex items-center gap-1.5 px-2 py-1 rounded-full bg-black/55 text-white text-[11px] border border-white/40">
                                                        <span
                                                            class="w-1 h-4 rounded-full bg-white/90 animate-pulse"></span>
                                                        <span
                                                            class="w-1 h-4 rounded-full bg-white/80 animate-pulse"></span>
                                                        <span
                                                            class="w-1 h-4 rounded-full bg-white/90 animate-pulse"></span>
                                                    </div>
                                                </div>
                                                <div class="mt-2 text-center">
                                                    <div class="text-xs font-bold truncate text-white">
                                                        {{ $story['music_title'] }}</div>
                                                    <div class="text-[11px] text-white/85 truncate">
                                                        {{ $story['music_artist'] }}</div>
                                                </div>
                                            </div>
                                        @elseif ($musicStyle === 'vinyl-spin')
                                            <div
                                                class="w-56 rounded-2xl bg-black/35 border border-white/30 backdrop-blur-md p-3 shadow-xl text-center">
                                                <div
                                                    class="mx-auto relative w-28 h-28 rounded-full border-4 border-black/70 bg-black/80 flex items-center justify-center animate-spin [animation-duration:4s]">
                                                    <div
                                                        class="w-14 h-14 rounded-full overflow-hidden border border-white/50">
                                                        @if ($coverUrl)
                                                            <img src="{{ $coverUrl }}" alt="Cover disc"
                                                                class="w-full h-full object-cover">
                                                        @endif
                                                    </div>
                                                    <span class="absolute w-2 h-2 rounded-full bg-white"></span>
                                                </div>
                                                <div class="mt-3 text-xs font-bold truncate text-white">
                                                    {{ $story['music_title'] }}</div>
                                                <div class="text-[11px] text-white/85 truncate">
                                                    {{ $story['music_artist'] }}</div>
                                            </div>
                                        @else
                                            <div
                                                class="max-w-[290px] inline-flex items-center gap-2 rounded-2xl bg-black/35 border border-white/30 backdrop-blur-md p-2 shadow-xl">
                                                <div class="relative w-12 h-12 rounded-xl overflow-hidden shrink-0">
                                                    @if ($coverUrl)
                                                        <img src="{{ $coverUrl }}" alt="Cover"
                                                            class="w-full h-full object-cover">
                                                    @else
                                                        <div
class="w-full h-full bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center">
                                                             <svg class="w-5 h-5 text-white/80" viewBox="0 0 24 24" fill="none"><path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19C3 17.3 4.3 16 6 16C7.7 16 9 17.3 9 19Z" stroke="currentColor" stroke-width="1.5"/><path d="M21 17C21 18.7 19.7 20 18 20C16.3 20 15 18.7 15 17C15 15.3 16.3 14 18 14C19.7 14 21 15.3 21 17Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5"/><path d="M15.7 3.8L11.7 5.1C10.4 5.5 9.8 5.7 9.4 6.3C9 6.8 9 7.5 9 8.9V12L21 8V7.5C21 5 21 3.8 20.2 3.2C19.3 2.6 18.1 3 15.7 3.8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                                        </div>
                                                    @endif
                                                    <div
                                                        class="absolute inset-x-0 bottom-0 py-0.5 flex items-center justify-center gap-0.5 bg-black/45">
                                                        <span
                                                            class="w-0.5 h-3 rounded-full bg-white/90 animate-pulse"></span>
                                                        <span
                                                            class="w-0.5 h-3 rounded-full bg-white/80 animate-pulse"></span>
                                                        <span
                                                            class="w-0.5 h-3 rounded-full bg-white/90 animate-pulse"></span>
                                                    </div>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="text-xs font-bold truncate text-white">
                                                        {{ $story['music_title'] }}</div>
                                                    <div class="text-[11px] text-white/85 truncate">
                                                        {{ $story['music_artist'] }}</div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="story-cube-wall story-cube-wall-next cursor-pointer"
                            data-story-id="{{ $nextStory['id'] ?? 0 }}" data-action="go-next">
                            @if ($nextStory)
                                @if (!empty($nextStory['video']))
                                    <video src="{{ asset('storage/' . $nextStory['video']) }}"
                                        class="absolute inset-0 w-full h-full object-cover" autoplay muted loop
                                        playsinline preload="auto" data-cube-media></video>
                                    <img alt="Anteprima storia successiva"
                                        class="absolute inset-0 w-full h-full object-cover hidden" data-cube-preview>
                                @elseif (!empty($nextStory['image']))
                                    <img src="{{ asset('storage/' . $nextStory['image']) }}" alt="Story successiva"
                                        class="absolute inset-0 w-full h-full object-cover" data-cube-media>
                                @else
                                    <div
                                        class="absolute inset-0 w-full h-full bg-gradient-to-br from-slate-700 via-slate-900 to-black">
                                    </div>
                                @endif
                            @else
                                <div class="absolute inset-0 w-full h-full bg-black/80"></div>
                            @endif
                            <div class="story-cube-wall-shade"></div>
                        </div>
            @if (!empty($story['is_ad']) && !empty($story['link']))
                <div class="absolute left-1/2 -translate-x-1/2 z-30 ad-cta-bar-outside" style="bottom: 16px;">
                    <a href="{{ $story['link'] }}" target="_blank" rel="noopener noreferrer">
                        <span class="block px-6 py-2.5 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-medium shadow-lg hover:opacity-90 transition shadow-xl">
                            Per saperne di più <svg class="w-4 h-4 ml-2 inline" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M4 12H20M20 12L14 6M20 12L14 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </a>
                </div>
            @endif
                    </div>

                    <div class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-[98%] sm:-translate-x-[112%] z-20 hidden md:flex items-center gap-3"
                        data-side-group-prev></div>
                    <div class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-[98%] sm:translate-x-[112%] z-20 hidden md:flex items-center gap-3"
                        data-side-group-next></div>

                    <button data-action="go-prev"
                        class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 w-10 h-10 rounded-full bg-black/50 hover:bg-black/70 flex items-center justify-center text-white z-20 transition-all backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                            <path d="M15 6l-6 6 6 6" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                    <button data-action="go-next"
                        class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 w-10 h-10 rounded-full bg-black/50 hover:bg-black/70 flex items-center justify-center text-white z-20 transition-all backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4" viewBox="0 0 24 24" fill="none">
                            <path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
            @if (!empty($story['is_ad']) && !empty($story['link']))
                <div class="flex justify-center mt-3 ad-cta-bar-outside">
                    <a href="{{ $story['link'] }}" target="_blank" rel="noopener noreferrer">
                        <span class="block px-6 py-2.5 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-medium shadow-lg hover:opacity-90 transition shadow-xl">
                            Per saperne di più <svg class="w-4 h-4 ml-2 inline" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M4 12H20M20 12L14 6M20 12L14 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </a>
                </div>
            @endif
                </div>

            <!-- Bottom Bar -->
            @auth
                @if (!(isset($story['is_own_story']) && $story['is_own_story']))
                    <div
                        class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-4 pb-6 z-30">
                        @if (empty($story['is_ad']))
                        <div class="flex items-center justify-center gap-3 max-w-md mx-auto">
                            @if (!empty($story['is_template']))
                                <a href="{{ route('stories.remix', $story['id']) }}"
                                    class="flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full px-4 py-2 text-sm font-bold shadow-lg hover:from-orange-600 hover:to-pink-600 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
                                    Tocca a te
                                </a>
                            @else
                            <div class="relative flex-1">
                                <input type="text" data-reply-input placeholder="Rispondi..." maxlength="200"
                                    class="w-full bg-white/20 text-white placeholder-white/60 rounded-full px-4 py-2 pr-10 focus:outline-none focus:bg-white/30 transition-colors text-sm">
                                <button data-action="send-reply"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 text-white/70 hover:text-white">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M22 2L11 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M22 2L15 22L11 13L2 9L22 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                            </div>
                            @endif

                            <button data-action="toggle-like"
                                class="w-10 h-10 rounded-full flex items-center justify-center transition-all {{ isset($story['is_liked']) && $story['is_liked'] ? 'text-red-500 bg-red-500/20' : 'text-white bg-white/20 hover:bg-white/30' }}">
                                <svg data-like-icon class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path {{ isset($story['is_liked']) && $story['is_liked'] ? '' : 'opacity="0.5"' }} d="M12 21C12 21 3 13.5 3 8.5C3 5.4 5.4 3 8.5 3C10.2 3 11.7 3.8 12 5C12.3 3.8 13.8 3 15.5 3C18.6 3 21 5.4 21 8.5C21 13.5 12 21 12 21Z" {{ isset($story['is_liked']) && $story['is_liked'] ? 'fill="currentColor"' : 'stroke="currentColor" stroke-width="1.5"' }} stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </div>

                        <p class="text-white text-sm font-medium text-center mt-2 {{ isset($story['likes_count']) && $story['likes_count'] > 0 ? '' : 'hidden' }}"
                            data-like-count-wrap>
                            <span data-like-count>{{ $story['likes_count'] ?? 0 }}</span> {{ __('ui.likes') }}
                        </p>
                        @endif
                    </div>
                @endif
            @endauth

            <!-- Viewers Modal -->
            @auth
                @if (isset($story['is_own_story']) && $story['is_own_story'])
                    <div id="viewersModal" class="fixed inset-0 bg-black/80 z-50 hidden">
                        <div
                            class="absolute bottom-0 left-0 right-0 bg-white dark:bg-gray-800/70 rounded-t-2xl max-h-[70vh] flex flex-col">
                            <div class="p-4 border-b flex items-center justify-between">
                                <h3 class="text-lg font-semibold">{{ __('ui.viewers') }}</h3>
                                <button data-action="close-viewers" class="text-gray-500">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12Z" stroke="currentColor" stroke-width="1.5"/><path d="M16 8L8 16M8 8L16 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                </button>
                            </div>
                            <div class="overflow-y-auto max-h-[60vh] p-4 flex-1">
                                <div id="viewersContainer" class="space-y-3">
                                    <p class="text-center text-gray-500 py-4">{{ __('ui.loading') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Story Modal -->
                    <div id="deleteModal" class="fixed inset-0 bg-black/80 z-50 hidden">
                        <div class="absolute inset-0 flex items-center justify-center p-4">
                            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 max-w-sm w-full shadow-xl">
                                <div class="text-center">
                                    <div
                                        class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-red-600" viewBox="0 0 24 24" fill="none"><path d="M6 7L10.5 11.5M18 7L13.5 11.5M13.5 11.5L18 16M13.5 11.5L6 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M3 7H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8 7V5C8 4.4 8.4 4 9 4H15C15.6 4 16 4.4 16 5V7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                        {{ __('ui.delete_story') }}</h3>
                                    <p class="text-gray-500 dark:text-gray-400 mb-6">{{ __('ui.confirm_delete_story') }}
                                    </p>
                                    <div class="flex gap-3">
                                        <button data-action="close-delete"
                                            class="flex-1 px-4 py-2 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                            {{ __('ui.cancel') }}
                                        </button>
                                        <button data-action="delete-story"
                                            class="flex-1 px-4 py-2 rounded-full bg-red-600 text-white font-medium hover:bg-red-700 transition-colors">
                                            {{ __('ui.delete') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endauth
        </div>
    @endif

    <style>
        .ad-cta-bar-outside {
            animation: adCtaSlideUp 0.5s cubic-bezier(0.22, 0.61, 0.36, 1) 1.5s both;
        }

        @keyframes adCtaSlideUp {
            0% {
                opacity: 0;
                transform: translateY(8px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .story-music-line {
            display: flex;
            align-items: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 11px;
            max-width: 220px;
            margin-top: 2px;
        }

        .story-music-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            flex-shrink: 0;
        }

        .story-music-icon i {
            font-size: 9px;
        }

        .story-music-marquee {
            position: relative;
            overflow: hidden;
            max-width: 190px;
            mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent);
            -webkit-mask-image: linear-gradient(90deg, transparent, #000 10%, #000 90%, transparent);
        }

        .story-music-track {
            display: inline-flex;
            align-items: center;
            gap: var(--marquee-gap, 14px);
            white-space: nowrap;
            transform: translateX(0);
            width: max-content;
        }

        .story-music-track.is-scroll {
            animation: story-music-marquee 8s linear infinite;
        }

        .story-music-text {
            font-weight: 600;
        }

        .story-music-sep {
            opacity: 0.6;
        }

        .story-music-track:not(.is-scroll) .story-music-clone {
            display: none;
        }

        .story-music-rotator {
            position: relative;
            display: inline-grid;
            align-items: center;
            min-height: 16px;
            perspective: 700px;
            transform-style: preserve-3d;
            will-change: transform;
        }

        .story-rotator-face {
            grid-area: 1 / 1;
            backface-visibility: hidden;
            transform-style: preserve-3d;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transform-origin: center center;
        }

        .story-rotator-front {
            transform: rotateX(0deg) translateZ(1px);
        }

        .story-rotator-back {
            transform: rotateX(180deg) translateZ(1px);
        }

        .story-music-rotator.has-mention {
            animation: story-rotator-flip 8s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            transform-style: preserve-3d;
        }

        .story-mention-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.98);
            text-decoration: none;
        }

        .story-mention-link:hover {
            text-decoration: underline;
        }

        @keyframes story-music-marquee {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(calc(-50% - (var(--marquee-gap, 14px) / 2)));
            }
        }

        .story-note-marquee {
            position: relative;
            overflow: hidden;
            max-width: 100%;
            mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
        }
        .story-note-track {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            white-space: nowrap;
            transform: translateX(0);
            width: max-content;
        }
        .story-note-track.is-scroll {
            animation: story-note-marquee 10s linear infinite;
        }
        .story-note-track:not(.is-scroll) .story-note-track .mx-2 + span {
            display: none;
        }
        @keyframes story-note-marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-50% - 7px)); }
        }

        @keyframes story-rotator-flip {
            0%,
            30% {
                transform: rotateX(0deg);
            }
            40%,
            50% {
                transform: rotateX(90deg);
            }
            60%,
            85% {
                transform: rotateX(180deg);
            }
            92%,
            100% {
                transform: rotateX(360deg);
            }
        }

        .story-3d-stage {
            perspective: 1700px;
        }

        .story-cube-scene {
            perspective: 300vw;
            perspective-origin: center center;
            overflow: visible;
            will-change: transform, opacity;
        }

        .story-cube-scene.story-group-shift-forward {
            animation: storyGroupShiftForward 320ms cubic-bezier(0.25, 0.8, 0.25, 1) both;
        }

        .story-cube-scene.story-group-shift-back {
            animation: storyGroupShiftBack 320ms cubic-bezier(0.25, 0.8, 0.25, 1) both;
        }

        .story-cube-stack {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            --cube-depth: 180px;
            --cube-rot: 0;
            transform: translateZ(calc(var(--cube-depth) * -1)) rotateY(calc(var(--cube-rot) * 90deg));
        }

        .story-cube-stack.story-cube-turning {
            transition: transform 280ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        .story-cube-stack.story-cube-enter-forward {
            animation: storyCubeStackEnterForward 520ms cubic-bezier(0.22, 0.61, 0.36, 1) both;
        }

        .story-cube-stack.story-cube-enter-back {
            animation: storyCubeStackEnterBack 520ms cubic-bezier(0.22, 0.61, 0.36, 1) both;
        }

        .story-cube-wall {
            position: absolute;
            inset: 0;
            border-radius: 1.2rem;
            overflow: hidden;
            backface-visibility: hidden;
            background: #05070d;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.12);
        }

        .story-cube-wall-current {
            transform: rotateY(0deg) translateZ(var(--cube-depth));
            z-index: 3;
        }

        .story-cube-wall-next {
            transform: rotateY(90deg) translateZ(var(--cube-depth));
            z-index: 2;
        }

        .story-cube-wall-prev {
            transform: rotateY(-90deg) translateZ(var(--cube-depth));
            z-index: 2;
        }

        .story-cube-wall-shade {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(2, 6, 23, 0.34), rgba(255, 255, 255, 0.12));
            mix-blend-mode: multiply;
            pointer-events: none;
        }

        .story-cube-wall-next .story-cube-wall-shade {
            background: linear-gradient(90deg, rgba(2, 6, 23, 0.48), rgba(2, 6, 23, 0.14));
        }

        .story-cube-wall-prev .story-cube-wall-shade {
            background: linear-gradient(270deg, rgba(2, 6, 23, 0.48), rgba(2, 6, 23, 0.14));
        }

        .story-3d-card {
            backface-visibility: hidden;
            will-change: transform, opacity, filter;
        }

        .music-sticker {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 16px;
            background: rgba(2, 6, 23, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .music-cover {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(140deg, rgba(249, 115, 22, 0.7), rgba(236, 72, 153, 0.7));
            flex-shrink: 0;
        }

        .music-cover.has-cover {
            background: transparent;
        }

        .music-cover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .music-main {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .music-meta {
            min-width: 0;
        }

        .music-wave {
            display: flex;
            align-items: flex-end;
            gap: 3px;
            height: 16px;
        }

        .music-wave span {
            width: 3px;
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.85);
            transform-origin: bottom;
            animation: waveMove 1.2s ease-in-out infinite;
        }

        .music-wave span:nth-child(2) {
            animation-delay: 0.1s;
            height: 12px;
        }

        .music-wave span:nth-child(3) {
            animation-delay: 0.2s;
            height: 6px;
        }

        .music-wave span:nth-child(4) {
            animation-delay: 0.3s;
            height: 14px;
        }

        .music-wave span:nth-child(5) {
            animation-delay: 0.4s;
            height: 10px;
        }

        .music-wave span:nth-child(6) {
            animation-delay: 0.5s;
            height: 13px;
        }

        .music-wave span:nth-child(7) {
            animation-delay: 0.6s;
            height: 7px;
        }

        .music-wave span:nth-child(8) {
            animation-delay: 0.7s;
            height: 15px;
        }

        .music-wave span:nth-child(9) {
            animation-delay: 0.8s;
            height: 9px;
        }

        .music-wave span:nth-child(10) {
            animation-delay: 0.9s;
            height: 12px;
        }

        .music-wave span:nth-child(11) {
            animation-delay: 1s;
            height: 8px;
        }

        .music-wave span:nth-child(12) {
            animation-delay: 1.1s;
            height: 14px;
        }

        .music-disc-wrap {
            display: none;
        }

        .music-style-mini {
            align-items: center;
        }

        .music-style-mini .music-meta {
            max-width: 130px;
        }

        .music-style-card {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
            width: 230px;
            padding: 12px;
            border-radius: 20px;
        }

        .music-style-card .music-cover {
            width: 100%;
            height: 128px;
            border-radius: 16px;
        }

        .music-style-card .music-main {
            flex-direction: row;
            align-items: center;
            gap: 10px;
            position: relative;
            padding-left: 32px;
        }

        .music-style-card .music-wave {
            position: absolute;
            left: 12px;
            top: -38px;
            flex-direction: row;
            width: auto;
            height: 16px;
            background: transparent;
        }

        .music-style-card .music-wave span {
            width: 3px;
        }

        .music-style-disc {
            flex-direction: column;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 24px;
        }

        .music-style-disc .music-cover,
        .music-style-disc .music-wave {
            display: none;
        }

        .music-style-disc .music-disc-wrap {
            display: block;
        }

        .music-style-disc .music-main {
            order: 2;
            align-items: center;
            text-align: center;
        }

        .music-style-disc .music-disc-wrap {
            order: 1;
        }

        .music-disc {
            width: 150px;
            height: 150px;
            border-radius: 999px;
            background: radial-gradient(circle, #e2e8f0 0%, #e2e8f0 12%, #0f172a 14%, #0f172a 42%, #e2e8f0 44%, #e2e8f0 52%, #0f172a 54%, #0f172a 78%, #e2e8f0 80%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: spinDisc 3.6s linear infinite;
            box-shadow: inset 0 0 18px rgba(0, 0, 0, 0.45);
        }

        .music-disc-img {
            width: 64px;
            height: 64px;
            border-radius: 999px;
            object-fit: cover;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.4);
        }

        @keyframes waveMove {

            0%,
            100% {
                transform: scaleY(0.6);
            }

            50% {
                transform: scaleY(1.3);
            }
        }

        @keyframes storyCubeStackEnterForward {
            0% {
                opacity: 1;
                transform: translateX(16%) scale(0.94);
                filter: brightness(0.76);
            }

            100% {
                opacity: 1;
                transform: translateX(0) scale(1);
                filter: brightness(1);
            }
        }

        @keyframes storyCubeStackEnterBack {
            0% {
                opacity: 1;
                transform: translateX(-16%) scale(0.94);
                filter: brightness(0.76);
            }

            100% {
                opacity: 1;
                transform: translateX(0) scale(1);
                filter: brightness(1);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .story-cube-stack.story-cube-turning,
            .story-cube-stack.story-cube-enter-forward,
            .story-cube-stack.story-cube-enter-back {
                animation-duration: 120ms !important;
                transition-duration: 120ms !important;
            }
        }

        @keyframes spinDisc {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .story-text-anim {
            animation-duration: var(--anim-duration, 500ms) !important;
            animation-fill-mode: both !important;
            animation-timing-function: cubic-bezier(0.16, 1, 0.3, 1);
        }
        .anim-fadeIn { animation-name: storyFadeIn; }
        .anim-slideUp { animation-name: storySlideUp; }
        .anim-scaleIn { animation-name: storyScaleIn; }
        .anim-bounce { animation-name: storyBounce; }
        .anim-typewriter { overflow: hidden; white-space: nowrap; animation-name: storyTypewriter; animation-timing-function: steps(30); }

        @keyframes storyFadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes storySlideUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes storyScaleIn { from { opacity: 0; transform: scale(0.5); } to { opacity: 1; transform: scale(1); } }
        @keyframes storyBounce { 0% { opacity: 0; transform: scale(0.3); } 50% { transform: scale(1.08); } 70% { transform: scale(0.95); } 100% { opacity: 1; transform: scale(1); } }
        @keyframes storyTypewriter { from { width: 0; } to { width: 100%; } }
    </style>
</div>
