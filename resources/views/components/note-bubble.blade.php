@props([
    'avatar' => '',
    'username' => 'User',
    'note' => '',
    'gifUrl' => null,
    'musicTitle' => '',
    'musicArtist' => '',
    'audioUrl' => null,
    'startMs' => 0,
    'expiresAt' => null,
    'mode' => 'view',
    'clickable' => true,
    'editable' => false,
    'inputId' => null,
    'inputName' => 'note',
    'inputRows' => 3,
    'layout' => 'story',
    'textId' => null,
    'bubbleId' => null,
    'bubbleStyle' => null,
    'emojiId' => null,
    'emoji' => '',
    'bubbleExtraClass' => '',
    'emojiExtraClass' => '',
    'showMusicButton' => false,
    'draggable' => false,
])

@php
    $hasAudio = !empty($audioUrl);
    $hasGif = !empty($gifUrl);
    $hasRichMedia = $hasGif || $hasAudio;
    $isCreate = $mode === 'create';
    $displayNote = $note ?: (($hasGif || $hasAudio) ? '' : __('ui.add_note'));
@endphp

@php
    $isModal = $layout === 'modal';
    $containerClass = $isModal ? 'w-full' : ($hasRichMedia ? 'flex-shrink-0 w-28' : 'flex-shrink-0 w-24');
    $stackClass = $isModal ? 'relative flex flex-col items-center' : 'relative flex flex-col items-center mt-2';
    $bubbleClass = $isModal
        ? ($hasRichMedia
            ? 'flex flex-col items-center absolute top-4 mb-2 w-full max-w-[18rem] text-center bg-white text-gray-900 border-2 border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-700 rounded-[20px] px-3 py-3 text-base font-semibold leading-tight shadow-md'
            : 'flex flex-col items-center absolute top-4 mb-2 w-32 text-center max-w-[180px] bg-white text-gray-900 border-2 border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-700 rounded-[20px] px-3 py-2 text-lg font-semibold leading-tight shadow-md')
        : ($hasRichMedia
            ? 'flex flex-col items-center absolute left-1/2 -translate-x-1/2 top-4 mb-2 w-28 text-center max-w-[7rem] bg-white text-gray-900 border-2 border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-700 rounded-[20px] px-2 py-2 text-[0.62rem] font-semibold leading-tight shadow-md'
            : 'flex flex-col items-center absolute left-1/2 -translate-x-1/2 top-4 mb-2 w-24 text-center max-w-[180px] bg-white text-gray-900 border-2 border-gray-300 dark:bg-gray-800 dark:text-white dark:border-gray-700 rounded-[20px] px-3 py-2 text-[0.6rem] font-semibold leading-tight shadow-md');
    $textClampClass = $isModal ? '' : 'line-clamp-2';
    $bubbleClass = trim($bubbleClass . ' ' . ($bubbleExtraClass ?? ''));
    $emojiSizeClass = $isModal ? 'w-9 h-9' : 'w-7 h-7';
    $emojiPositionClass = $isModal ? '-left-3 -top-2 -rotate-12' : '-left-2 -top-2 -rotate-12';
    $emojiPointerClass = $draggable ? 'pointer-events-auto cursor-grab' : ($isCreate ? 'pointer-events-auto cursor-pointer' : 'pointer-events-none');
    $expiresLabel = null;
    if ($expiresAt) {
        $expires = \Carbon\Carbon::parse($expiresAt);
        if ($expires->isFuture()) {
            $expiresLabel = $expires->diffForHumans(null, true);
        } else {
            $expiresLabel = '0m';
        }
    }
@endphp

<style>
@keyframes note-marquee-scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(calc(-50% - 6px)); }
}
</style>
<div class="{{ $containerClass }}">
    <div class="{{ $stackClass }}">
        @if ($clickable)
            <button type="button" @if ($bubbleId) id="{{ $bubbleId }}" @endif
                @if ($isCreate) data-open-note-modal
                @else
                    data-open-note-view
                    data-note-audio-src="{{ $audioUrl }}"
                    data-note-start-ms="{{ (int) $startMs }}"
                    data-note-has-audio="{{ $hasAudio ? '1' : '0' }}"
                    data-note-title="{{ $musicTitle }}"
                    data-note-artist="{{ $musicArtist }}"
                    data-note-username="{{ $username }}"
                    data-note-text="{{ $note }}" @endif
                class="{{ $bubbleClass }} cursor-pointer transition-all duration-200 hover:shadow-lg {{ $isModal ? '' : 'flex flex-col items-center' }} relative"
                @if ($bubbleStyle) style="{{ $bubbleStyle }}" @endif>
            @else
                <div @if ($bubbleId) id="{{ $bubbleId }}" @endif
                    class="{{ $bubbleClass }} {{ $isModal ? '' : 'flex flex-col items-center' }} relative"
                    @if ($bubbleStyle) style="{{ $bubbleStyle }}" @endif>
        @endif

        @if ($isCreate && $showMusicButton)
            <button type="button" data-open-note-music
                class="absolute right-2 -bottom-2 w-8 h-8 rounded-full bg-slate-900 text-white shadow-lg flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                    <path d="M9 18V6.5L19 5V16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="7" cy="18" r="2" stroke="currentColor" stroke-width="1.5" />
                    <circle cx="17" cy="16.5" r="2" stroke="currentColor" stroke-width="1.5" />
                </svg>
            </button>
        @endif

        <div class="w-full break-words">
            @if ($hasGif)
                <div class="mb-3">
                    <img src="{{ $gifUrl }}" alt="GIF nota"
                        class="w-full {{ $isModal ? 'h-32' : 'h-14' }} rounded-xl object-cover border border-white/20 shadow-sm">
                </div>
            @endif
            @if ($emojiId || $emoji)
                <span @if ($emojiId) id="{{ $emojiId }}" @endif
                    data-emoji="{{ $emoji }}" data-note-emoji-display data-facebook-emoji-render
                    data-facebook-emoji-text="{{ $emoji }}"
                    @if ($draggable) data-note-draggable="emoji" @endif
                    class="absolute {{ $emojiPositionClass }} {{ $emojiSizeClass }} flex items-center justify-center text-lg leading-none select-none {{ $emojiPointerClass }} {{ $emojiExtraClass }}">{{ $emoji }}</span>
            @endif
            @if ($editable)
                <div @if ($draggable) data-note-draggable="text" @endif class="w-full relative">
                    <textarea id="{{ $inputId }}" name="{{ $inputName }}" rows="{{ $inputRows }}" maxlength="160"
                        data-facebook-emoji-input data-facebook-emoji-placeholder="{{ __('ui.write_short_note') }}"
                        class="w-full bg-transparent text-center resize-none outline-none text-sm text-gray-900 dark:text-white placeholder-gray-400"
                        placeholder="{{ __('ui.write_short_note') }}">{{ $note }}</textarea>
                    @if ($draggable)
                        <button type="button" data-note-drag-handle="text"
                            class="absolute -right-2 -top-2 w-6 h-6 rounded-full bg-white text-slate-600 shadow-md border border-slate-200/70 flex items-center justify-center dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none">
                                <path d="M12 3L9.5 5.5M12 3L14.5 5.5M12 3V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M12 21L9.5 18.5M12 21L14.5 18.5M12 21V16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M3 12L5.5 9.5M3 12L5.5 14.5M3 12H8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M21 12L18.5 9.5M21 12L18.5 14.5M21 12H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                        </button>
                    @endif
                </div>
            @else
                @if ($displayNote !== '')
                    <div class="mb-2">
                        @if ($textId)
                            <span id="{{ $textId }}" data-facebook-emoji-render
                                data-facebook-emoji-text="{{ $displayNote }}"
                                class="block {{ $isModal ? 'text-base font-semibold' : 'text-[0.62rem] font-semibold' }}">{{ $displayNote }}</span>
                        @else
                            <span data-facebook-emoji-render
                                data-facebook-emoji-text="{{ $displayNote }}"
                                class="block {{ $isModal ? 'text-base font-semibold' : 'text-[0.62rem] font-semibold' }}">{{ $displayNote }}</span>
                        @endif
                    </div>
                @endif
                @php
                    $hasMusicTitle = !empty($musicTitle);
                    $musicText = $hasMusicTitle ? trim($musicTitle . ($musicArtist ? ' • ' . $musicArtist : '')) : '';
                    $musicScroll = $hasMusicTitle && mb_strlen($musicText) > 20;
                @endphp
                @if ($hasMusicTitle || $hasAudio)
                    <div class="mb-1 flex items-center gap-1.5 max-w-full overflow-hidden">
                        @if ($hasAudio)
                            <span data-note-wave-wrap class="flex-shrink-0 {{ $isModal ? 'min-w-[22px]' : 'min-w-[18px]' }} flex items-center justify-center">
                                <span class="{{ $isModal ? 'h-3.5 w-[22px]' : 'h-3 w-[18px]' }} flex items-end justify-between gap-[1.5px] text-current">
                                    @for ($i = 0; $i < 7; $i++)
                                        @php
                                            $baseHeights = [3, 6, 4, 8, 5, 7, 4];
                                            $h = $baseHeights[$i];
                                        @endphp
                                        <span data-note-wave-bar class="block w-[1.5px] rounded-full bg-current animate-pulse"
                                            style="height: {{ $h }}px; animation-duration: {{ 850 + $i * 80 }}ms;"></span>
                                    @endfor
                                </span>
                            </span>
                        @endif
                        @if ($hasMusicTitle)
                            <div class="min-w-0 flex-1 overflow-hidden" style="mask-image:linear-gradient(90deg,transparent,#000 8%,#000 92%,transparent)">
                                <div style="display:inline-flex;align-items:center;gap:12px;white-space:nowrap;width:max-content;transform:translateX(0);{{ $musicScroll ? 'animation:note-marquee-scroll 10s linear infinite' : '' }}">
                                    <span class="{{ $isModal ? 'text-xs' : 'text-[0.54rem]'}}" style="opacity:0.55;font-weight:500;white-space:nowrap">{{ $musicText }}</span>
                                    <span style="opacity:0.55;{{ !$musicScroll ? 'display:none' : '' }}">•</span>
                                    <span class="{{ $isModal ? 'text-xs' : 'text-[0.54rem]'}}" style="opacity:0.55;font-weight:500;white-space:nowrap;{{ !$musicScroll ? 'display:none' : '' }}">{{ $musicText }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            @endif
            {{ $slot }}
        </div>

        <div class="relative {{ $isModal ? '-left-12 top-2' : '-left-8 top-2' }} ">
            <span class="absolute -bottom-1 rounded-full z-0 w-2 h-2 shadow-md"
                style="background: var(--note-bubble-dot, #0f172a)"></span>
            <span class="absolute -bottom-2.5 left-1 -right-8 rounded-full z-1 w-1 h-1 shadow-md"
                style="background: var(--note-bubble-dot, #0f172a)"></span>
        </div>
        @if ($clickable)
            </button>
        @else
    </div>
    @endif
</div>

<img src="{{ $avatar }}" alt="{{ $username }}"
    class="{{ $isModal ? 'w-24 h-24' : 'w-22 h-22' }} mx-auto rounded-full object-cover border-2 border-gray-200 dark:border-gray-700">
<div class="flex items-center justify-center space-x-2 mt-2 text-xs font-semibold text-gray-800 dark:text-gray-200 truncate w-full text-center">
    {{ $username }}

    <span class="mx-2">-</span>

    @if ($isModal && !$isCreate && $expiresLabel)
        <div class="inline-flex items-center space-x-1 text-[10px] font-semibold">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
                <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>
            <span>{{ __('ui.note_expires_in') }} {{ $expiresLabel }}</span>
        </div>
    @endif
</div>

</div>
