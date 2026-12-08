@props(['stories' => []])

@php
    $stories = $stories instanceof \Illuminate\Support\Collection ? $stories : collect($stories);
    $hasStories = $stories->isNotEmpty();
    $userStories = $hasStories ? $stories : collect();
    $notesData = [];
    $notesByUser = collect();
    if ($userStories->isNotEmpty()) {
        $userIds = $userStories->keys()->toArray();
        $notesByUser = \App\Models\Note::whereIn('user_id', $userIds)
            ->where('expires_at', '>', now())
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('user_id')
            ->map(fn($group) => $group->first());
    }
@endphp

<div class="mb-3 flex items-center justify-between gap-3 flex-wrap">
    <div>
        <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.stories') }}</h2>
        <p class="text-xs text-gray-500 dark:text-gray-400">
            {{ $hasStories ? __('ui.watch_stories') : __('ui.create_story') }}
        </p>
    </div>
    <div class="flex items-center gap-3 flex-wrap">
        @if ($hasStories)
            <button type="button" onclick="watchAllStories()"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-700 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M20.4086 9.35258C22.5305 10.5065 22.5305 13.4935 20.4086 14.6474L7.59662 21.6145C5.53435 22.736 3 21.2763 3 18.9671L3 5.0329C3 2.72368 5.53435 1.26402 7.59661 2.38548L20.4086 9.35258Z"
                        stroke="currentColor" stroke-width="1.5" />
                </svg>
                {{ __('ui.watch_all') }}
            </button>
        @endif
        <a href="{{ route('stories.create') }}"
            class="inline-flex items-center gap-1.5 text-xs font-semibold text-orange-600 hover:text-orange-700 dark:text-orange-400 dark:hover:text-orange-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5">
                </circle>
                <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor"
                    stroke-width="1.5" stroke-linecap="round"></path>
            </svg>
            {{ __('ui.create_story') }}
        </a>
    </div>
</div>

@if ($hasStories)
    <div class="mb-8">
        <div class="stories-carousel-shell relative w-full max-w-full min-w-0 overflow-x-hidden [contain:inline-size] rounded-2xl border border-gray-200/70 dark:border-gray-800 bg-white/60 dark:bg-gray-900/40 px-3 pt-4"
            data-stories-carousel>
            <button type="button"
                class="hidden absolute left-0 top-1/2 -translate-y-1/2 z-10 h-9 w-9 items-center justify-center rounded-full border border-gray-200 dark:border-gray-700 bg-white/90 dark:bg-gray-900/90 text-gray-700 dark:text-gray-200 shadow-sm transition hover:scale-105"
                data-stories-prev aria-label="{{ __('ui.back') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-1" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true">
                    <path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
            <div class="stories-strip w-full max-w-full min-w-0 overflow-x-auto pb-4 px-1 scrollbar-hide scroll-smooth grid grid-flow-col auto-cols-[5.5rem] gap-4 snap-x snap-mandatory [overscroll-behavior-x:contain]"
                data-stories-strip>
                <button onclick="openYourStories()"
                    class="story-item w-[5.5rem] flex flex-col items-center gap-2 cursor-pointer group snap-start">
                    <div
                        class="story-avatar-box w-20 h-20 rounded-full bg-gray-100/50 dark:bg-gray-800/70 border-2 border-dashed border-gray-300 dark:border-gray-600 flex items-center justify-center group-hover:border-orange-500 transition-colors relative overflow-hidden">
                        @if (auth()->user() && auth()->user()->profile && auth()->user()->profile->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->profile->avatar) }}" alt="Your story"
                                class="absolute inset-0 w-full h-full rounded-full object-cover -z-10 opacity-50">
                        @endif
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="text-gray-400 group-hover:text-orange-500 text-xl w-5" viewBox="0 0 24 24"
                            fill="none">
                            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="1.5"></circle>
                            <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </div>
                    <span
                        class="story-label max-w-[5rem] text-xs font-medium text-gray-700 dark:text-gray-300 truncate">{{ __('ui.your_story') }}</span>
                </button>

                @foreach ($userStories as $userId => $userStoryCollection)
                    @php
                        $firstStory = $userStoryCollection->first();
                        $user = $firstStory->user;

                        $activeStories = $userStoryCollection->filter(function ($story) {
                            if ($story->is_archived ?? false) {
                                return false;
                            }
                            return $story->created_at && $story->created_at->gt(now()->subDay());
                        });

                        $hasActiveStories = $activeStories->isNotEmpty();

                        $hasUnseen = $activeStories->contains(fn($story) => !$story->is_viewed);
                        $isViewed = !$hasUnseen;

                        $orderedActiveStories = $activeStories->sortBy('created_at')->values();
                        $storyIds = $orderedActiveStories->pluck('id')->toArray();
                        $previewStory = $orderedActiveStories->first();
                        $previewType = !empty($previewStory?->video) ? 'video' : 'image';
                        $previewSrc = !empty($previewStory?->video)
                            ? asset('storage/' . $previewStory->video)
                            : (!empty($previewStory?->image)
                                ? asset('storage/' . $previewStory->image)
                                : asset('storage/' . $user->avatar));

                        $noteStory = $notesByUser->get($user->id);
                        if ($noteStory) {
                            $notesData[] = [
                                'id' => $noteStory->id,
                                'user_id' => $user->id,
                                'username' => $user->username ?? ($user->name ?? 'User'),
                                'avatar' => $user->avatar
                                    ? asset('storage/' . $user->avatar)
                                    : 'https://ui-avatars.com/api/?name=User&background=random',
                                'note' => $noteStory->note,
                                'note_background' => $noteStory->note_background,
                                'note_emoji' => $noteStory->note_emoji,
                                'gif_url' => $noteStory->gif_url,
                                'music_title' => $noteStory->music_title,
                                'music_artist' => $noteStory->music_artist,
                                'music_preview_url' => $noteStory->music_preview_url,
                                'expires_at' => optional($noteStory->expires_at)->toIso8601String(),
                                'visibility' => 'Tutti',
                                'is_own' => auth()->id() === $noteStory->user_id,
                                'delete_url' => route('notes.destroy', $noteStory->id),
                            ];
                        }
                    @endphp
                    @if ($hasActiveStories)
                        <button onclick="openUserStories({{ json_encode($storyIds) }})"
                            class="story-item story-btn relative w-[5.5rem] flex flex-col items-center gap-2 cursor-pointer snap-start"
                            data-user-id="{{ $userId }}" data-story-ids="{{ implode(',', $storyIds) }}"
                            data-preview-type="{{ $previewType }}" data-preview-src="{{ $previewSrc }}"
                            data-story-label="{{ $user->username ?? ($user->name ?? '') }}"
                            data-username="{{ $user->username ?? ($user->name ?? '') }}">

                            <div class="story-avatar-box story-ring {{ $isViewed ? 'viewed' : 'unseen' }} w-20 h-20 p-1 flex items-center justify-center"
                                data-story-ids="{{ implode(',', $storyIds) }}">

                                @if ($user && $user)
                                    <img src="{{ asset('storage/' . $user->avatar) }}"
                                        alt="{{ $user->username ?? 'User' }}"
                                        class="w-full h-full rounded-full object-cover">
                                @else
                                    <img src="https://ui-avatars.com/api/?name=User&background=random"
                                        class="w-full h-full rounded-full object-cover">
                                @endif

                            </div>

                            <span
                                class="story-label max-w-[5rem] text-xs font-medium text-gray-700 dark:text-gray-300 truncate inline-flex items-center gap-1">
                                {{ $user->username ?? ($user->name ?? 'User') }}
                                <x-verified-badge :user="$user" size="xs" />
                            </span>

                            {{-- @if ($noteStory)
                            <span role="button" tabindex="0" onclick="event.stopPropagation(); openNotesModal();"
                                onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openNotesModal(); }"
                                class="absolute -top-10 mt-4 left-1/2 -translate-x-1/2 max-w-[140px] bg-white text-gray-900 border-2 border-gray-900 dark:bg-gray-800 dark:text-white dark:border-gray-700 rounded-[20px] px-2.5 py-1.5 text-[0.6rem] font-semibold leading-tight shadow-md text-left">
                                <span
                                    class="block rounded-2xl bg-gray-100/70 dark:bg-gray-900/60 px-2 py-1 line-clamp-2">
                                    {{ $noteStory->note }}
                                </span>
                                <span class="absolute -bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-gray-900 dark:bg-gray-200"></span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-900 dark:bg-gray-200"></span>
                                    <span class="w-1 h-1 rounded-full bg-gray-900 dark:bg-gray-200"></span>
                                </span>
                            </span>
                        @endif --}}
                        </button>
                    @else
                        <a href="{{ route('profile.show', $user->username ?? $user->id) }}"
                            class="story-item w-[5.5rem] flex flex-col items-center gap-2 cursor-pointer snap-start">
                            <div
                                class="story-avatar-box w-20 h-20 rounded-full overflow-hidden border-2 border-gray-200 dark:border-gray-700">
                                @if ($user && $user)
                                    <img src="{{ asset('storage/' . $user->avatar) ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                                        alt="{{ $user->username ?? 'User' }}" class="w-full h-full object-cover">
                                @else
                                    <img src="https://ui-avatars.com/api/?name=User&background=random" alt="User"
                                        class="w-full h-full object-cover">
                                @endif
                            </div>
                            <span
                                class="story-label max-w-[5rem] text-xs font-medium text-gray-700 dark:text-gray-300 truncate inline-flex items-center gap-1">
                                {{ $user->username ?? ($user->name ?? 'User') }}
                                <x-verified-badge :user="$user" size="xs" />
                            </span>
                        </a>
                    @endif
                @endforeach


            </div>
            <button type="button"
                class="hidden absolute right-0 top-1/2 -translate-y-1/2 z-10 h-9 w-9 items-center justify-center rounded-full border border-gray-200 dark:border-gray-700 bg-white/90 dark:bg-gray-900/90 text-gray-700 dark:text-gray-200 shadow-sm transition hover:scale-105"
                data-stories-next aria-label="{{ __('ui.next') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 ml-1" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true">
                    <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
@else
    <div class="mb-8">
        <div class="stories-carousel-shell relative w-full max-w-full min-w-0 overflow-x-hidden [contain:inline-size] rounded-2xl border border-gray-200/70 dark:border-gray-800 bg-white/60 dark:bg-gray-900/40 px-3 pt-4"
            data-stories-carousel>
            <button type="button"
                class="hidden absolute left-0 top-1/2 -translate-y-1/2 z-10 h-9 w-9 items-center justify-center rounded-full border border-gray-200 dark:border-gray-700 bg-white/90 dark:bg-gray-900/90 text-gray-700 dark:text-gray-200 shadow-sm transition hover:scale-105"
                data-stories-prev aria-label="{{ __('ui.back') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true">
                    <path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
            <div class="stories-strip w-full max-w-full min-w-0 overflow-x-auto pb-4 px-1 scrollbar-hide scroll-smooth grid grid-flow-col auto-cols-[5.5rem] gap-4 snap-x snap-mandatory [overscroll-behavior-x:contain]"
                data-stories-strip>
                <a href="{{ route('stories.create') }}"
                    class="story-item w-[5.5rem] flex flex-col items-center gap-2 cursor-pointer group snap-start">
                    <div
                        class="story-avatar-box w-20 h-20 rounded-full bg-gray-100/50 dark:bg-gray-800/70 border-2 border-dashed border-gray-300 dark:border-gray-600 flex items-center justify-center group-hover:border-orange-500 transition-colors relative overflow-hidden">
                        @if (auth()->user() && auth()->user()->profile && auth()->user()->profile->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->profile->avatar) }}" alt="Your story"
                                class="absolute inset-0 w-full h-full rounded-full object-cover -z-10 opacity-50">
                        @endif
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="text-gray-400 group-hover:text-orange-500 text-xl w-5" viewBox="0 0 24 24"
                            fill="none">
                            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="1.5"></circle>
                            <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                    </div>
                    <span
                        class="story-label max-w-[5rem] text-xs font-medium text-gray-700 dark:text-gray-300 truncate">{{ __('ui.create_story') }}</span>
                </a>
            </div>
            <p class="px-1 pb-4 text-xs text-gray-500 dark:text-gray-400">
                {{ __('ui.no_recent_stories') }}
            </p>
            <button type="button"
                class="hidden absolute right-0 top-1/2 -translate-y-1/2 z-10 h-9 w-9 items-center justify-center rounded-full border border-gray-200 dark:border-gray-700 bg-white/90 dark:bg-gray-900/90 text-gray-700 dark:text-gray-200 shadow-sm transition hover:scale-105"
                data-stories-next aria-label="{{ __('ui.next') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    aria-hidden="true">
                    <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
@endif

<div id="stories-notes-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/60" onclick="closeNotesModal()"></div>
    <div class="absolute bottom-0 left-0 right-0 max-h-[80vh] bg-white dark:bg-gray-900 rounded-t-2xl p-4">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.friend_notes') }}</h3>
            <button type="button" onclick="closeNotesModal()" class="text-gray-500 hover:text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                    <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </button>
        </div>
        <div id="stories-notes-list" class="space-y-4 overflow-y-auto max-h-[68vh] pr-1"></div>
    </div>
</div>

<script>
    if (typeof window.openUserStories !== 'function') {
        window.openUserStories = function(storyIds) {
            if (!storyIds || storyIds.length === 0 || typeof Livewire === 'undefined') return;
            Livewire.dispatch('openStories', {
                storyIds: storyIds
            });
            setTimeout(() => window.dispatchEvent(new CustomEvent('story-opened')), 100);
        }
    }

    function openYourStories() {
        window.location.href = '{{ route('stories.create') }}';
    }

    function watchAllStories() {
        const buttons = Array.from(document.querySelectorAll('.story-btn[data-story-ids]'));
        if (!buttons.length) return;

        const firstIds = (buttons[0].dataset.storyIds || '')
            .split(',')
            .map((id) => Number(id.trim()))
            .filter((id) => Number.isFinite(id) && id > 0);

        if (!firstIds.length) return;
        openUserStories(firstIds);
    }

    const storiesNotesData = @json($notesData);
    const storiesNotesCsrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const storiesI18n = {
        noNotes: @json(__('ui.no_notes_available')),
        visibleTo: @json(__('ui.visible_to')),
        everyone: @json(__('ui.all')),
        expiresIn: @json(__('ui.expires_in')),
        seeMore: @json(__('ui.see_more')),
        seeLess: @json(__('ui.see_less')),
        song: @json(__('ui.song')),
        removeNote: @json(__('ui.remove_note')),
        confirmRemove: @json(__('ui.confirm_remove_note')),
        removeError: @json(__('ui.error_removing_note')) + '. ' + @json(__('ui.try_again')),
    };
    const playIconSvg =
        '<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><path d="M9 7.5V16.5L16 12L9 7.5Z" fill="currentColor"/></svg>';
    const pauseIconSvg =
        '<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><path d="M9.5 8V16M14.5 8V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
    const setAudioToggleIcon = (btn, isPlaying) => {
        if (!btn) return;
        btn.dataset.playing = isPlaying ? '1' : '0';
        btn.innerHTML = isPlaying ? pauseIconSvg : playIconSvg;
    };

    function initStoriesCarousel() {
        document.querySelectorAll('[data-stories-carousel]').forEach((carousel) => {
            if (carousel.dataset.carouselReady === '1') return;
            carousel.dataset.carouselReady = '1';

            const strip = carousel.querySelector('[data-stories-strip]');
            const prevBtn = carousel.querySelector('[data-stories-prev]');
            const nextBtn = carousel.querySelector('[data-stories-next]');
            if (!strip) return;

            const setVisible = (btn, visible) => {
                if (!btn) return;
                btn.classList.toggle('hidden', !visible);
            };

            const updateButtons = () => {
                const overflow = strip.scrollWidth - strip.clientWidth;
                const canScroll = overflow > 6;
                if (!canScroll) {
                    setVisible(prevBtn, false);
                    setVisible(nextBtn, false);
                    return;
                }
                setVisible(prevBtn, strip.scrollLeft > 4);
                setVisible(nextBtn, strip.scrollLeft < overflow - 4);
            };

            const move = (direction) => {
                const amount = Math.max(220, Math.floor(strip.clientWidth * 0.75));
                strip.scrollBy({
                    left: direction * amount,
                    behavior: 'smooth'
                });
            };

            prevBtn?.addEventListener('click', () => move(-1));
            nextBtn?.addEventListener('click', () => move(1));

            carousel.addEventListener('wheel', (event) => {
                event.preventDefault();
                move(event.deltaY > 0 ? 1 : -1);
            }, { passive: false });

            let dragState = null;
            const onDragStart = (event) => {
                const pos = event.touches ? event.touches[0] : event;
                dragState = { startX: pos.clientX, startY: pos.clientY, scrollLeft: strip.scrollLeft };
                if (event.type === 'mousedown') {
                    document.addEventListener('mousemove', onDragMove);
                    document.addEventListener('mouseup', onDragEnd);
                }
            };
            const onDragMove = (event) => {
                if (!dragState) return;
                const pos = event.touches ? event.touches[0] : event;
                const dx = pos.clientX - dragState.startX;
                const dy = pos.clientY - dragState.startY;
                if (!dragState.dragging && Math.abs(dx) > 5 && Math.abs(dx) > Math.abs(dy)) {
                    dragState.dragging = true;
                }
                if (dragState.dragging) {
                    event.preventDefault();
                    strip.style.scrollSnapType = 'none';
                    strip.scrollLeft = dragState.scrollLeft - dx;
                }
            };
            const onDragEnd = (event) => {
                if (dragState && dragState.dragging) {
                    strip.style.scrollSnapType = '';
                }
                if (event && event.type === 'mouseup') {
                    document.removeEventListener('mousemove', onDragMove);
                    document.removeEventListener('mouseup', onDragEnd);
                }
                dragState = null;
            };
            strip.addEventListener('mousedown', onDragStart);
            strip.addEventListener('touchstart', onDragStart, { passive: true });
            strip.addEventListener('touchmove', onDragMove, { passive: false });
            strip.addEventListener('touchend', onDragEnd);
            strip.addEventListener('touchcancel', onDragEnd);

            strip.addEventListener('scroll', updateButtons, {
                passive: true
            });
            window.addEventListener('resize', updateButtons);
            updateButtons();
        });
    }

    initStoriesCarousel();

    function openNotesModal() {
        const modal = document.getElementById('stories-notes-modal');
        const list = document.getElementById('stories-notes-list');
        if (!modal || !list) return;

        list.innerHTML = '';
        if (!storiesNotesData.length) {
            list.innerHTML = `<p class="text-sm text-gray-500">${storiesI18n.noNotes}</p>`;
        } else {
            storiesNotesData.forEach((item, index) => {
                const noteId = `note-${item.id}-${index}`;
                const audioId = `note-audio-${item.id}-${index}`;
                const noteText = (item.note || '').trim();
                const hasText = noteText.length > 0;
                const isLong = noteText.length > 120;
                const shortText = isLong ? noteText.slice(0, 120) + '...' : noteText;

                const container = document.createElement('div');
                container.className =
                    'rounded-3xl border border-gray-200/80 dark:border-gray-700/80 p-4 bg-white/95 dark:bg-gray-900/85 shadow-sm';

                const expiresAt = item.expires_at ? new Date(item.expires_at) : null;
                const timeLeft = expiresAt ? Math.max(0, expiresAt.getTime() - Date.now()) : null;
                const hoursLeft = timeLeft !== null ? Math.floor(timeLeft / (1000 * 60 * 60)) : null;
                const minsLeft = timeLeft !== null ? Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60)) :
                    null;
                const expiresLabel = timeLeft === null ? '—' : `${hoursLeft}h ${minsLeft}m`;

                const bubbleStyle = item.note_background ? `background:${item.note_background};` : '';
                container.innerHTML = `
                    <div class="flex items-center gap-3 mb-3">
                        <img src="${item.avatar}" class="w-10 h-10 rounded-full object-cover border border-gray-200" alt="${item.username}">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white truncate">${item.username}</div>
                            <div class="text-[11px] text-gray-500 dark:text-gray-400">${storiesI18n.visibleTo}: ${item.visibility || storiesI18n.everyone}</div>
                        </div>
                        <div class="ml-auto text-[11px] text-gray-500 dark:text-gray-400">${storiesI18n.expiresIn} ${expiresLabel}</div>
                    </div>
                    ${item.gif_url ? `<div class="mb-3"><img src="${item.gif_url}" alt="GIF nota" class="w-full h-40 object-cover rounded-2xl border border-gray-200/70 dark:border-gray-700/70"></div>` : ''}
                    ${hasText ? `
                        <div class="relative mb-2">
                            ${item.note_emoji ? `<span class="absolute left-2 top-2 flex h-8 w-8 -rotate-12 items-center justify-center rounded-full bg-white/90 text-lg shadow-md dark:bg-gray-900/90">${item.note_emoji}</span>` : ''}
                            <div class="rounded-2xl px-3 py-3 text-sm text-gray-800 dark:text-gray-200 whitespace-pre-wrap ${item.note_emoji ? 'pl-12' : ''}" style="${bubbleStyle}" id="${noteId}" data-facebook-emoji-render>${shortText}</div>
                        </div>
                    ` : `
                        ${item.note_emoji ? `<div class="mb-2"><span class="inline-flex h-8 w-8 -rotate-12 items-center justify-center rounded-full bg-white/90 text-lg shadow-md dark:bg-gray-900/90">${item.note_emoji}</span></div>` : ''}
                    `}
                    ${hasText && isLong ? `<button type="button" class="text-xs text-orange-600 mt-1" data-note-toggle="${noteId}" data-full="${encodeURIComponent(noteText)}">${storiesI18n.seeMore}</button>` : ''}
                    ${item.music_preview_url ? `
                        <div class="mt-4 flex items-center gap-3 rounded-2xl border border-gray-200/70 dark:border-gray-700/70 bg-gray-50 dark:bg-gray-800/60 px-3 py-2.5">
                            <button type="button" class="w-9 h-9 rounded-full bg-gray-900 text-white flex items-center justify-center" data-audio-toggle="${audioId}" data-playing="0">
                                ${playIconSvg}
                            </button>
                            <div class="text-xs text-gray-600 dark:text-gray-300 min-w-0">
                                <div class="font-semibold truncate">${item.music_title || storiesI18n.song}</div>
                                <div class="truncate">${item.music_artist || ''}</div>
                            </div>
                            <audio id="${audioId}" src="${item.music_preview_url}"></audio>
                        </div>
                    ` : ''}
                    ${item.is_own ? `
                        <button type="button" class="mt-4 text-xs font-semibold text-red-600 hover:text-red-700" data-note-delete="${item.delete_url}">${storiesI18n.removeNote}</button>
                    ` : ''}
                `;

                list.appendChild(container);
                const noteTarget = container.querySelector(`#${noteId}`);
                if (noteTarget) {
                    noteTarget.dataset.facebookEmojiText = shortText;
                    if (typeof window.renderFacebookEmoji === 'function') {
                        window.renderFacebookEmoji(noteTarget, shortText);
                    }
                }
            });
        }

        modal.classList.remove('hidden');
    }

    function closeNotesModal() {
        const modal = document.getElementById('stories-notes-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        document.querySelectorAll('#stories-notes-list audio').forEach((audio) => {
            audio.pause();
            audio.currentTime = 0;
        });
        document.querySelectorAll('[data-audio-toggle]').forEach((btn) => {
            setAudioToggleIcon(btn, false);
        });
    }

    document.addEventListener('click', function(event) {
        const toggle = event.target.closest('[data-note-toggle]');
        if (toggle) {
            const targetId = toggle.getAttribute('data-note-toggle');
            const fullText = decodeURIComponent(toggle.getAttribute('data-full') || '');
            const target = document.getElementById(targetId);
            if (!target) return;

            if (toggle.textContent === storiesI18n.seeMore) {
                target.dataset.facebookEmojiText = fullText;
                if (typeof window.renderFacebookEmoji === 'function') {
                    window.renderFacebookEmoji(target, fullText);
                } else {
                    target.textContent = fullText;
                }
                toggle.textContent = storiesI18n.seeLess;
            } else {
                const shortText = fullText.slice(0, 120) + '...';
                target.dataset.facebookEmojiText = shortText;
                if (typeof window.renderFacebookEmoji === 'function') {
                    window.renderFacebookEmoji(target, shortText);
                } else {
                    target.textContent = shortText;
                }
                toggle.textContent = storiesI18n.seeMore;
            }
        }

        const audioToggle = event.target.closest('[data-audio-toggle]');
        if (audioToggle) {
            const audioId = audioToggle.getAttribute('data-audio-toggle');
            const audio = document.getElementById(audioId);
            if (!audio) return;

            document.querySelectorAll('#stories-notes-list audio').forEach((other) => {
                if (other.id !== audioId) {
                    other.pause();
                    other.currentTime = 0;
                }
            });
            document.querySelectorAll('[data-audio-toggle]').forEach((btn) => {
                setAudioToggleIcon(btn, false);
            });

            if (audio.paused) {
                audio.play();
                setAudioToggleIcon(audioToggle, true);
            } else {
                audio.pause();
                setAudioToggleIcon(audioToggle, false);
            }
        }

        const deleteToggle = event.target.closest('[data-note-delete]');
        if (deleteToggle) {
            const deleteUrl = deleteToggle.getAttribute('data-note-delete');
            if (!deleteUrl || !storiesNotesCsrf) return;
            if (!confirm(storiesI18n.confirmRemove)) return;

            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': storiesNotesCsrf,
                    'X-Requested-With': 'XMLHttpRequest',
                }
            }).then((response) => {
                if (response.ok) {
                    const card = deleteToggle.closest('.rounded-2xl');
                    if (card) card.remove();
                    const list = document.getElementById('stories-notes-list');
                    if (list && !list.children.length) {
                        list.innerHTML = `<p class="text-sm text-gray-500">${storiesI18n.noNotes}</p>`;
                    }
                } else {
                    alert(storiesI18n.removeError);
                }
            }).catch(() => {
                alert(storiesI18n.removeError);
            });
        }
    });

    document.addEventListener('livewire:updated', function() {
        initStoriesCarousel();
        setTimeout(() => {
            window.dispatchEvent(new CustomEvent('story-opened'));
        }, 100);
    });
</script>
