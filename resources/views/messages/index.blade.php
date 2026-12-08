<x-layout title="{{ __('ui.messages') }}">
    <div
        class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-3xl overflow-hidden shadow-2xl border border-gray-200/50 dark:border-gray-800/50">

        <!-- Header -->
        <header
            class="flex items-center justify-between p-5 border-b border-gray-200/50 dark:border-gray-800/50 bg-white/50 dark:bg-gray-900/50 backdrop-blur-md">
            <div class="flex items-center gap-3">
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ __('ui.messages') }}</h1>
                <livewire:conversations-badge />
            </div>
            <button type="button" id="open-following-chat-modal"
                class="text-gray-500 hover:text-orange-500 hover:bg-orange-50 dark:text-white dark:hover:bg-orange-500/10 p-3 rounded-full transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                    <path opacity="0.5"
                        d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                        stroke="currentColor" stroke-width="1.5" />
                    <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor" stroke-width="1.5"
                        stroke-linecap="round" />
                </svg>
            </button>
        </header>

        <!-- Notes (Instagram style) -->
        @php
            $noteStory = $noteStory ?? null;
            $currentUser = auth()->user();
            $addName = $currentUser?->username ?? ($currentUser?->name ?? 'Tu');
            $addAvatar =
                $currentUser && $currentUser->avatar
                    ? asset('storage/' . $currentUser->avatar)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($addName);
            $showAddNoteOnly = !$noteStory;
        @endphp

        <div class="p-4 pt-8 border-b border-gray-200/50 dark:border-gray-800/50 bg-white/60 dark:bg-gray-900/60">
            <div class="flex items-center justify-between gap-4 mb-3">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('ui.notes') }}</span>
                    <span
                        class="text-[10px] uppercase tracking-wider text-gray-400">{{ App\Models\Setting::get('site_name') }}</span>
                </div>
            </div>

            <div class="flex gap-5 pb-3 scrollbar-hide">
                @if ($showAddNoteOnly)
                    <x-note-bubble :avatar="$addAvatar" :username="$addName" mode="create" />
                @else
                    @php
                        $user = $noteStory->user;
                        $username = $user->username ?? ($user->name ?? 'User');
                        $avatar = $user->avatar
                            ? asset('storage/' . $user->avatar)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($username);
                        $musicTitle = $noteStory->music_title ?? '';
                        $musicArtist = $noteStory->music_artist ?? '';
                        $gifUrl = $noteStory->gif_url ?? '';
                        $noteBackground = $noteStory->note_background ?? '';
                        $noteEmoji = $noteStory->note_emoji ?? '';
                        $noteBubbleStyle = '';
                        $noteBubbleClass = '';
                        if (!empty($noteBackground)) {
                            $noteBubbleStyle = 'background: ' . $noteBackground . ';';
                            if (\Illuminate\Support\Str::startsWith($noteBackground, 'linear-gradient')) {
                                $noteBubbleStyle .= ' color: #ffffff; border-color: rgba(255,255,255,0.6);';
                                $noteBubbleStyle .= ' --note-bubble-dot: rgba(255,255,255,0.85);';
                            } else {
                                $hex = ltrim($noteBackground, '#');
                                if (preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
                                    $r = hexdec(substr($hex, 0, 2));
                                    $g = hexdec(substr($hex, 2, 2));
                                    $b = hexdec(substr($hex, 4, 2));
                                    $luminance = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;
                                    $noteBubbleStyle .=
                                        $luminance > 0.6
                                            ? ' color: #111827; border-color: rgba(15,23,42,0.12);'
                                            : ' color: #ffffff; border-color: rgba(255,255,255,0.5);';
                                }
                                $noteBubbleStyle .= ' --note-bubble-dot: ' . $noteBackground . ';';
                            }
                        }
                        if (!empty($noteEmoji)) {
                            $noteBubbleClass = 'pt-6';
                        }
                    @endphp
                    <x-note-bubble :avatar="$avatar" :username="$username" :note="$noteStory->note" :gif-url="$gifUrl" :music-title="$musicTitle"
                        :music-artist="$musicArtist" :audio-url="$noteStory->music_preview_url" :start-ms="$noteStory->music_start_ms" :expires-at="$noteStory->expires_at" :bubble-style="$noteBubbleStyle"
                        :emoji="$noteEmoji" :bubble-extra-class="$noteBubbleClass" mode="view" />
                @endif

            </div>
        </div>

        <!-- Search -->
        <div class="p-4 border-b border-gray-200/50 dark:border-gray-800/50">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-4 h-4" viewBox="0 0 24 24" fill="none">
                    <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.5" />
                    <path d="M16 16L20 20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                <input type="text" placeholder="{{ __('ui.search_messages') }}..."
                    class="w-full pl-12 pr-4 py-3 bg-gray-100/80 dark:bg-gray-800/80 backdrop-blur-sm border-0 rounded-xl text-sm text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500/50 transition-all duration-300">
            </div>
        </div>

        <!-- Conversations List with Livewire -->
        <livewire:conversations />
    </div>

    <div id="following-chat-modal" class="fixed inset-0 z-[90] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60" data-close-following-chat-modal></div>
        <div
            class="relative z-10 w-full max-w-lg rounded-3xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-2xl overflow-hidden">
            <div
                class="flex items-center justify-between p-4 border-b border-gray-200/70 dark:border-gray-800/70 bg-white/90 dark:bg-gray-900/90">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('ui.new_message') }}</h3>
                <button type="button" data-close-following-chat-modal
                    class="w-9 h-9 rounded-full border border-gray-200 dark:border-gray-700 text-gray-500 hover:text-orange-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                        <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="1.5" />
                        <path d="M14.5 9.50002L9.5 14.5M9.49998 9.5L14.5 14.5" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="p-4 border-b border-gray-200/70 dark:border-gray-800/70">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-4 h-4" viewBox="0 0 24 24" fill="none">
                        <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.5" />
                        <path d="M16 16L20 20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <input type="text" id="following-chat-search" placeholder="{{ __('ui.search_following') }}"
                        class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500/50">
                </div>
            </div>

            <div id="following-chat-list" class="max-h-[60vh] overflow-y-auto p-2">
                @forelse ($followingUsers as $followed)
                    <a href="{{ route('messages.show', $followed->id) }}"
                        class="following-chat-item flex items-center gap-3 p-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition"
                        data-following-search="{{ strtolower(trim(($followed->username ?? '') . ' ' . ($followed->name ?? ''))) }}">
                        <img src="{{ $followed->avatar_url }}" alt="{{ $followed->profile->username }}"
                            class="w-14 h-14 rounded-full object-cover ring-2 ring-gray-200 dark:ring-gray-700 {{ $followed['unread_count'] > 0 ? 'ring-orange-400' : '' }}">
                        <div class="min-w-0">
                            <div class="text-sm font-semibold text-gray-900 dark:text-white truncate inline-flex items-center gap-1">
                                {{ $followed->username ?: $followed->name }}
                                <x-verified-badge :user="$followed" size="xs" />
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $followed->name }}
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-5 text-center text-sm text-gray-500 dark:text-gray-400">
                        {{ __('ui.not_following_yet') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div id="notes-mini-player"
        class="fixed bottom-5 left-1/2 -translate-x-1/2 z-50 hidden w-[92%] max-w-md bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl border border-gray-200/70 dark:border-gray-800/70 rounded-2xl shadow-2xl px-4 py-3">
        <div class="flex items-center gap-3">
            <button type="button" id="notes-mini-toggle"
                class="w-11 h-11 rounded-full bg-gray-900 text-white flex items-center justify-center hover:scale-105 transition-transform">
                <svg id="notesMiniToggleIcon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                    <path d="M9 7.5V16.5L16 12L9 7.5Z" fill="currentColor" />
                </svg>
            </button>
            <div class="flex-1 min-w-0">
                <div id="notes-mini-title" class="text-sm font-semibold text-gray-900 dark:text-white truncate">
                    {{ __('ui.playback') }}</div>
                <div id="notes-mini-artist" class="text-xs text-gray-500 dark:text-gray-400 truncate"></div>
                <div id="notes-mini-user" class="text-[10px] text-gray-400 truncate"></div>
            </div>
            <button type="button" id="notes-mini-close"
                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                    <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </button>
        </div>
        <audio id="notes-mini-audio"></audio>
    </div>

    <div id="note-create-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60" data-close-note-modal></div>
        <div
            class="relative z-10 w-full max-w-lg max-h-[85vh] overflow-y-auto rounded-3xl bg-white dark:bg-gray-900 p-6 shadow-2xl border border-gray-200/70 dark:border-gray-800/70">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.new_note') }}</h3>
                <button type="button" data-close-note-modal
                    class="w-9 h-9 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-600 dark:text-slate-200 flex items-center justify-center hover:text-orange-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                        <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <form action="{{ route('notes.store') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="redirect_to" value="{{ url()->current() }}">
                <input type="hidden" name="note_background" id="noteModalBackground" value="">
                <input type="hidden" name="note_emoji" id="noteModalEmojiInput" value="">
                <input type="hidden" name="gif_url" id="noteModalGifUrl" value="{{ old('gif_url') }}">

                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-3">
                    <div class="p-4 rounded-2xl space-y-2 bg-white/90 dark:bg-slate-900/70 shadow-sm">
                        <div
                            class="rounded-2xl bg-white dark:bg-gray-900 p-4 shadow-sm border border-gray-100/70 dark:border-gray-800/70 relative">
                            <x-note-bubble :avatar="$addAvatar" :username="$addName" mode="create" :clickable="false"
                                :editable="true" input-id="noteModalText" input-name="note" :input-rows="3"
                                layout="modal" bubble-id="noteModalBubble" emoji-id="noteModalEmojiDisplay"
                                emoji-extra-class="-rotate-6 cursor-pointer pointer-events-auto">
                                <button type="button" id="noteEmojiButton"
                                    class="absolute -left-2 -top-2 z-10 w-5 h-5 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-700 dark:text-slate-200 shadow-md hover:text-orange-500 transition"
                                    aria-label="{{ __('ui.open_emoji_picker') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
                                        <circle cx="9" cy="10" r="1" fill="currentColor" />
                                        <circle cx="15" cy="10" r="1" fill="currentColor" />
                                        <path d="M8.5 14C9.3 15.2 10.5 16 12 16C13.5 16 14.7 15.2 15.5 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                    </svg>
                                </button>
                                <button type="button" id="noteMusicOpen"
                                    class="absolute -left-2 -bottom-2 z-10 w-5 h-5 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-700 dark:text-slate-200 shadow-md hover:text-orange-500 transition"
                                    aria-label="{{ __('ui.open_note_music') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                                        <path d="M9 18V6.5L19 5V16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <circle cx="7" cy="18" r="2" stroke="currentColor" stroke-width="1.5" />
                                        <circle cx="17" cy="16.5" r="2" stroke="currentColor" stroke-width="1.5" />
                                    </svg>
                                </button>
                                <div class="absolute -right-2 -bottom-2 z-10 flex items-center gap-1">
                                    <button type="button" id="noteGifOpen"
                                        class="w-5 h-5 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-700 dark:text-slate-200 shadow-md hover:text-orange-500 transition flex items-center justify-center font-black text-[9px]"
                                        aria-label="{{ __('ui.open_gif_picker') }}">
                                        GIF
                                    </button>
                                    <button type="button" id="noteBackgroundButton"
                                        class="w-5 h-5 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-700 dark:text-slate-200 shadow-md hover:text-orange-500 transition flex items-center justify-center"
                                        aria-label="{{ __('ui.open_note_backgrounds') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                                            <path d="M12 3C7.03 3 3 6.81 3 11.5C3 14.54 5.42 17 8.4 17H10.1C10.87 17 11.5 17.63 11.5 18.4C11.5 19.84 12.66 21 14.1 21C18.46 21 21 17.66 21 13.5C21 7.7 16.52 3 12 3Z" stroke="currentColor" stroke-width="1.5" />
                                            <circle cx="7.5" cy="10" r="1" fill="currentColor" />
                                            <circle cx="11" cy="7.5" r="1" fill="currentColor" />
                                            <circle cx="15.5" cy="8.5" r="1" fill="currentColor" />
                                        </svg>
                                    </button>
                                </div>
                            </x-note-bubble>
                            <div id="noteModalMusicSticker"
                                class="hidden mt-3 rounded-[24px] border border-white/15 bg-slate-950/90 px-4 py-3 text-white shadow-[0_18px_45px_rgba(15,23,42,0.24)]">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-8 min-w-8 items-end gap-[2px] text-orange-300" aria-hidden="true">
                                        <span class="w-[3px] rounded-full bg-current" style="height:10px;animation:note-wave 1s ease-in-out infinite;animation-delay:0s"></span>
                                        <span class="w-[3px] rounded-full bg-current" style="height:16px;animation:note-wave 1s ease-in-out 0.12s infinite"></span>
                                        <span class="w-[3px] rounded-full bg-current" style="height:22px;animation:note-wave 1s ease-in-out 0.24s infinite"></span>
                                        <span class="w-[3px] rounded-full bg-current" style="height:14px;animation:note-wave 1s ease-in-out 0.36s infinite"></span>
                                        <span class="w-[3px] rounded-full bg-current" style="height:20px;animation:note-wave 1s ease-in-out 0.48s infinite"></span>
                                        <span class="w-[3px] rounded-full bg-current" style="height:12px;animation:note-wave 1s ease-in-out 0.60s infinite"></span>
                                        <span class="w-[3px] rounded-full bg-current" style="height:18px;animation:note-wave 1s ease-in-out 0.72s infinite"></span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div id="noteModalMusicTitle" class="truncate text-sm font-bold leading-tight"></div>
                                        <div id="noteModalMusicArtist" class="truncate text-xs text-white/70"></div>
                                    </div>
                                </div>
                            </div>
                            <div id="noteModalGifPreviewWrap"
                                class="hidden mt-3 rounded-2xl overflow-hidden border border-slate-200/70 dark:border-slate-700/70 bg-slate-100/70 dark:bg-slate-800/60">
                                <img id="noteModalGifPreview" src="" alt="GIF selezionata"
                                    class="w-full h-40 object-cover">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-gray-500 px-1">
                        <span class="dark:text-white">{{ __('ui.note_text_and_emoji_status') }}</span>
                        <span id="noteModalCounter" class="dark:text-white">0/160</span>
                    </div>
                </div>

                <input type="hidden" name="music_title" id="noteModalMusicTitleInput">
                <input type="hidden" name="music_artist" id="noteModalMusicArtistInput">
                <input type="hidden" name="music_recording_id" id="noteModalMusicRecordingId">
                <input type="hidden" name="music_artist_id" id="noteModalMusicArtistId">
                <input type="hidden" name="music_preview_url" id="noteModalMusicPreviewUrl">
                <input type="hidden" name="music_start_ms" id="noteModalMusicStartMs">

                <div class="flex gap-4">
                    <button type="button" data-close-note-modal
                        class="flex-1 py-3 px-6 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-full font-medium text-center hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                        {{ __('ui.cancel') }}
                    </button>
                    <button type="submit"
                        class="flex-1 py-3 px-6 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                        {{ __('ui.publish') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="note-music-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4"
        aria-hidden="true">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-close-note-music></div>
        <div
            class="relative z-10 w-full max-w-xl max-h-[85vh] overflow-hidden rounded-3xl bg-white/95 dark:bg-slate-900/95 border border-slate-200/70 dark:border-slate-700/60 shadow-2xl flex flex-col">
            <div
                class="flex items-start justify-between gap-4 px-5 py-4 border-b border-slate-200/60 dark:border-slate-700/60">
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Musica per la nota</h4>
                    <p class="text-xs text-gray-500">Cerca un brano e scegli il punto esatto.</p>
                </div>
                <button type="button" data-close-note-music
                    class="w-9 h-9 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-600 dark:text-slate-200 flex items-center justify-center hover:text-orange-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                        <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
            <div class="px-5 pb-5 pt-4 overflow-y-auto space-y-4">
                <div class="flex gap-2">
                    <div class="flex-1">
                        <input type="text" id="noteModalMusicSearch" autocomplete="off"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900/60 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            placeholder="Cerca canzone o artista su MusicBrainz">
                    </div>
                    <button type="button" id="noteModalMusicSearchBtn"
                        class="px-4 py-3 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800">
                        Cerca
                    </button>
                </div>

                <div id="noteModalMusicSelected"
                    class="hidden flex items-center justify-between gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    <div class="flex items-center gap-2 truncate">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
                            <path d="M8 12.5L10.5 15L16 9.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span id="noteModalMusicSelectedLabel" class="truncate"></span>
                    </div>
                    <button type="button" id="noteModalMusicClear" class="text-green-700 hover:text-green-900">
                        Rimuovi
                    </button>
                </div>

                <div id="noteModalMusicResults" class="space-y-2"></div>

                <div id="noteModalMusicPreviewControls" class="hidden space-y-4">
                    <div
                        class="rounded-[28px] border border-slate-200/70 bg-[linear-gradient(135deg,_rgba(249,115,22,0.12),_rgba(236,72,153,0.14),_rgba(15,23,42,0.04))] p-4 shadow-sm dark:border-slate-700/60 dark:bg-[linear-gradient(135deg,_rgba(249,115,22,0.18),_rgba(236,72,153,0.14),_rgba(15,23,42,0.22))]">
                        <div class="flex items-start gap-3">
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-lg dark:bg-white dark:text-slate-900">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                                    <path d="M9 18V6.5L19 5V16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <circle cx="7" cy="18" r="2" stroke="currentColor" stroke-width="1.5" />
                                    <circle cx="17" cy="16.5" r="2" stroke="currentColor" stroke-width="1.5" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500">
                                    Preview attiva
                                </div>
                                <div id="noteModalMusicPreviewLabel"
                                    class="mt-1 truncate text-sm font-bold text-slate-900 dark:text-white">
                                    {{ __('ui.auto_playback') }}
                                </div>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                    <span id="noteModalMusicPreviewTime">00:00</span>
                                    <span class="opacity-40">/</span>
                                    <span id="noteModalMusicPreviewTotal">00:30</span>
                                    <span
                                        class="ml-auto rounded-full bg-white/70 px-2 py-0.5 text-[10px] font-semibold text-slate-700 dark:bg-slate-900/60 dark:text-slate-200">
                                        Wave mode
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <div id="noteModalWaveformWrap"
                            class="relative overflow-hidden rounded-[28px] border border-white/10 bg-slate-950 px-4 py-5 shadow-[0_18px_45px_rgba(15,23,42,0.28)]">
                            <div
                                class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(249,115,22,0.28),_transparent_32%),radial-gradient(circle_at_bottom_right,_rgba(236,72,153,0.24),_transparent_36%)]">
                            </div>
                            <div id="noteModalWaveform"
                                class="relative flex h-14 items-end gap-[3px] text-orange-300/80" aria-hidden="true">
                            </div>
                            <div id="noteModalSelection" class="absolute top-2 bottom-2 pointer-events-none"
                                aria-hidden="true">
                                <div
                                    class="h-full w-full rounded-[22px] bg-gradient-to-r from-amber-500 via-pink-500 to-fuchsia-500 p-[2px] shadow-lg shadow-orange-500/20">
                                    <div class="h-full w-full rounded-[20px] bg-slate-950/90 backdrop-blur-sm"></div>
                                </div>
                            </div>
                            <input type="range" id="noteModalMusicStartSlider" min="0" max="30"
                                step="0.1" value="0"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-xs text-gray-500">Scorri la wave per scegliere il punto esatto del brano.</p>
                        <button type="button" id="noteModalMusicApply"
                            class="shrink-0 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 px-4 py-2 text-xs font-semibold text-white shadow hover:from-orange-600 hover:to-pink-600 transition">
                            Usa questo punto
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="note-gif-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4"
        aria-hidden="true">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-close-note-gif></div>
        <div
            class="relative z-10 w-full max-w-xl max-h-[85vh] overflow-hidden rounded-3xl bg-white/95 dark:bg-slate-900/95 border border-slate-200/70 dark:border-slate-700/60 shadow-2xl flex flex-col">
            <div
                class="flex items-start justify-between gap-4 px-5 py-4 border-b border-slate-200/60 dark:border-slate-700/60">
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">GIF per la nota</h4>
                    <p class="text-xs text-gray-500">Cerca o scegli dalle GIF in tendenza.</p>
                </div>
                <button type="button" data-close-note-gif
                    class="w-9 h-9 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-600 dark:text-slate-200 flex items-center justify-center hover:text-orange-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                        <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
            <div class="px-5 pt-4 pb-5 space-y-4 overflow-y-auto">
                <div class="flex gap-2">
                    <input type="text" id="noteGifSearchInput" autocomplete="off"
                        placeholder="Cerca GIF..."
                        class="flex-1 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900/60 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <button type="button" id="noteGifSearchBtn"
                        class="px-4 py-3 rounded-xl bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800">Cerca</button>
                </div>
                <div id="noteGifSelected" class="hidden rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                    GIF selezionata. Puoi usare insieme anche testo, sfondo ed eventuale canzone.
                    <button type="button" id="noteGifClear" class="ml-2 underline font-semibold">Rimuovi</button>
                </div>
                <div id="noteGifResults" class="grid grid-cols-2 sm:grid-cols-3 gap-2"></div>
            </div>
        </div>
    </div>

    <div id="note-emoji-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4"
        aria-hidden="true">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-close-note-emoji></div>
        <div
            class="relative z-10 w-full max-w-xl max-h-[85vh] overflow-hidden rounded-3xl bg-white/95 dark:bg-slate-900/95 border border-slate-200/70 dark:border-slate-700/60 shadow-2xl flex flex-col">
            <div
                class="flex items-start justify-between gap-4 px-5 py-4 border-b border-slate-200/60 dark:border-slate-700/60">
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Emoji</h4>
                    <p class="text-xs text-gray-500">Scegli un'emoji in stile Facebook.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="noteEmojiClear"
                        class="text-xs font-semibold text-slate-500 hover:text-orange-500 transition">Rimuovi</button>
                    <button type="button" data-close-note-emoji
                        class="w-9 h-9 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-600 dark:text-slate-200 flex items-center justify-center hover:text-orange-500 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                            <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="px-5 pb-5 pt-4 overflow-y-auto">
                <div id="noteEmojiPickerMount" class="w-full"></div>
            </div>
        </div>
    </div>

    <div id="note-bg-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4" aria-hidden="true">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-close-note-bg></div>
        <div
            class="relative z-10 w-full max-w-xl max-h-[85vh] overflow-hidden rounded-3xl bg-white/95 dark:bg-slate-900/95 border border-slate-200/70 dark:border-slate-700/60 shadow-2xl flex flex-col">
            <div
                class="flex items-start justify-between gap-4 px-5 py-4 border-b border-slate-200/60 dark:border-slate-700/60">
                <div>
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-white">Sfondo nota</h4>
                    <p class="text-xs text-gray-500">Colori pieni, gradient o personalizzato.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="noteModalBgReset"
                        class="text-xs font-semibold text-slate-500 hover:text-orange-500 transition">Reset</button>
                    <button type="button" id="noteModalBgApply"
                        class="inline-flex items-center px-3 py-1.5 rounded-full bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">Applica</button>
                    <button type="button" data-close-note-bg
                        class="w-9 h-9 rounded-full border border-slate-200/60 dark:border-slate-700/60 bg-white/90 dark:bg-slate-900/80 text-slate-600 dark:text-slate-200 flex items-center justify-center hover:text-orange-500 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                            <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="px-5 pb-6 pt-4 overflow-y-auto space-y-5">
                <div class="flex items-center justify-center">
                    <div id="noteBgPreviewBubble"
                        class="relative flex flex-col items-center rounded-[20px] px-5 py-4 text-sm font-semibold leading-tight shadow-md border border-slate-200/60 bg-white text-slate-900 dark:bg-slate-900 dark:text-white dark:border-slate-700/60">
                        <span id="noteBgPreviewEmoji" data-note-emoji-display
                            class="absolute left-2 top-2 w-8 h-8 flex items-center justify-center text-lg leading-none cursor-pointer"></span>
                        <span class="line-clamp-2">Anteprima nota</span>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Colori</div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-note-bg="#ffffff"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-white"></button>
                        <button type="button" data-note-bg="#fde68a"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[#fde68a]"></button>
                        <button type="button" data-note-bg="#fecaca"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[#fecaca]"></button>
                        <button type="button" data-note-bg="#bfdbfe"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[#bfdbfe]"></button>
                        <button type="button" data-note-bg="#bbf7d0"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[#bbf7d0]"></button>
                        <button type="button" data-note-bg="#fbcfe8"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[#fbcfe8]"></button>
                        <button type="button" data-note-bg="#fef3c7"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[#fef3c7]"></button>
                        <button type="button" data-note-bg="#e9d5ff"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[#e9d5ff]"></button>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Gradient</div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-note-bg="linear-gradient(135deg, #f97316, #ec4899)"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[linear-gradient(135deg,_#f97316,_#ec4899)]"></button>
                        <button type="button" data-note-bg="linear-gradient(135deg, #0ea5e9, #38bdf8)"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[linear-gradient(135deg,_#0ea5e9,_#38bdf8)]"></button>
                        <button type="button" data-note-bg="linear-gradient(135deg, #22c55e, #84cc16)"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[linear-gradient(135deg,_#22c55e,_#84cc16)]"></button>
                        <button type="button" data-note-bg="linear-gradient(135deg, #6366f1, #a855f7)"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[linear-gradient(135deg,_#6366f1,_#a855f7)]"></button>
                        <button type="button" data-note-bg="linear-gradient(135deg, #f43f5e, #fb7185)"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[linear-gradient(135deg,_#f43f5e,_#fb7185)]"></button>
                        <button type="button" data-note-bg="linear-gradient(135deg, #0f172a, #475569)"
                            class="h-9 w-9 rounded-full border border-white/70 ring-1 ring-slate-200/60 shadow-sm transition hover:scale-105 bg-[linear-gradient(135deg,_#0f172a,_#475569)]"></button>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Personalizzato</div>
                    <input type="color" id="noteModalCustomBackground" value="#ffffff"
                        class="h-10 w-20 rounded-full border border-slate-200 shadow-inner bg-white px-1">
                </div>
            </div>
        </div>
    </div>

    <div id="note-view-modal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/60" data-close-note-view></div>
        <div
            class="absolute left-1/2 top-1/2 w-[92%] max-w-sm -translate-x-1/2 -translate-y-1/2 overflow-hidden rounded-[32px] border border-gray-200/70 bg-white p-5 shadow-2xl dark:border-gray-800/70 dark:bg-gray-900">
            <div
                class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(249,115,22,0.14),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(236,72,153,0.12),_transparent_35%)] dark:bg-[radial-gradient(circle_at_top_left,_rgba(249,115,22,0.18),_transparent_30%),radial-gradient(circle_at_bottom_right,_rgba(236,72,153,0.14),_transparent_35%)]">
            </div>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Nota</h3>
                </div>
                <button type="button" data-close-note-view class="text-gray-500 hover:text-gray-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                        <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </button>
            </div>

            <div class="flex justify-center mb-5">
                <x-note-bubble :avatar="$avatar ?? ($addAvatar ?? '')" :username="$username ?? ($addName ?? 'User')" :note="$noteStory?->note ?? ''" :gif-url="$noteStory?->gif_url" :music-title="$noteStory?->music_title ?? ''"
                    :music-artist="$noteStory?->music_artist ?? ''" :audio-url="$noteStory?->music_preview_url" :start-ms="$noteStory?->music_start_ms" :expires-at="$noteStory?->expires_at" mode="view"
                    :clickable="false" :bubble-style="$noteBubbleStyle ?? ''" :emoji="$noteEmoji ?? ''" :bubble-extra-class="$noteBubbleClass ?? ''" layout="modal"
                    text-id="noteViewText" />
            </div>
            <audio id="noteViewAudio"></audio>
            <div class="flex gap-3">
                <button type="button" data-open-note-modal data-close-note-view
                    class="flex-1 py-2.5 px-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition">
                    Rilascia nuova nota
                </button>
                <form action="{{ $noteStory ? route('notes.destroy', $noteStory->id) : '#' }}" method="POST"
                    class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="w-full py-2.5 px-4 border border-red-200 dark:border-red-500/40 text-red-600 dark:text-red-400 bg-white dark:bg-gray-900 rounded-full text-sm font-semibold hover:bg-red-50 dark:hover:bg-red-500/10 transition">
                        {{ __('ui.delete') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const viewModal = document.getElementById('note-view-modal');
            const viewOpeners = document.querySelectorAll('[data-open-note-view]');
            const viewClosers = document.querySelectorAll('[data-close-note-view]');
            const viewText = document.getElementById('noteViewText');
            const viewAudio = document.getElementById('noteViewAudio');
            const viewWaveWrap = viewModal ? viewModal.querySelector('[data-note-wave-wrap]') : null;
            const viewWaveBars = viewModal ? Array.from(viewModal.querySelectorAll('[data-note-wave-bar]')) : [];
            let audioCtx = null;
            let analyser = null;
            let dataArray = null;
            let rafId = null;
            const baseWaveHeights = [5, 9, 6, 11, 7, 10, 6];

            const openView = (text) => {
                if (!viewModal) return;
                if (viewText) viewText.textContent = text || '';
                viewModal.classList.remove('hidden');
            };

            const closeView = () => {
                if (!viewModal) return;
                viewModal.classList.add('hidden');
                if (viewAudio) {
                    viewAudio.pause();
                    viewAudio.currentTime = 0;
                }
                currentViewBtn = null;
                if (rafId) {
                    cancelAnimationFrame(rafId);
                    rafId = null;
                }
                updateViewAudioState(false);
            };

            const updateViewAudioState = (isPlaying) => {
                if (viewWaveWrap) {
                    viewWaveWrap.classList.toggle('opacity-60', !isPlaying);
                }
                if (!isPlaying && viewWaveBars.length) {
                    viewWaveBars.forEach((bar, index) => {
                        bar.style.height = `${baseWaveHeights[index] || 6}px`;
                    });
                }
            };

            const setupAnalyser = () => {
                if (!viewAudio || analyser) return;
                try {
                    audioCtx = new(window.AudioContext || window.webkitAudioContext)();
                    const source = audioCtx.createMediaElementSource(viewAudio);
                    analyser = audioCtx.createAnalyser();
                    analyser.fftSize = 64;
                    dataArray = new Uint8Array(analyser.frequencyBinCount);
                    source.connect(analyser);
                    analyser.connect(audioCtx.destination);
                } catch (error) {
                    analyser = null;
                }
            };

            const renderWave = () => {
                if (!analyser || !dataArray || !viewWaveBars.length) return;
                analyser.getByteFrequencyData(dataArray);
                viewWaveBars.forEach((bar, index) => {
                    const bucket = dataArray[Math.min(dataArray.length - 1, index * 3)] || 0;
                    const boost = Math.round((bucket / 255) * 8);
                    const nextHeight = Math.max(4, Math.min(14, (baseWaveHeights[index] || 6) + boost));
                    bar.style.height = `${nextHeight}px`;
                });
                rafId = requestAnimationFrame(renderWave);
            };

            const refreshPreview = async (title, artist) => {
                try {
                    const response = await fetch(
                        `{{ route('stories.music.preview') }}?title=${encodeURIComponent(title || '')}&artist=${encodeURIComponent(artist || '')}`
                    );
                    const data = await response.json();
                    return data.preview_url || '';
                } catch (error) {
                    return '';
                }
            };

            let currentViewBtn = null;

            viewOpeners.forEach((btn) => {
                btn.addEventListener('click', (event) => {
                    event.preventDefault();
                    currentViewBtn = btn;
                    const text = btn.getAttribute('data-note-text') || '';
                    const src = btn.getAttribute('data-note-audio-src') || '';
                    const startMs = parseInt(btn.getAttribute('data-note-start-ms') || '0', 10);
                    const title = btn.getAttribute('data-note-title') || '';
                    const artist = btn.getAttribute('data-note-artist') || '';
                    openView(text);

                    if (viewAudio && (src || title)) {
                        const playAudio = (url) => {
                            viewAudio.crossOrigin = 'anonymous';
                            viewAudio.src = url || '';
                            viewAudio.currentTime = Math.max(0, startMs / 1000);
                            setupAnalyser();
                            viewAudio.play()
                                .then(() => {
                                    updateViewAudioState(true);
                                    if (audioCtx && audioCtx.state === 'suspended') {
                                        audioCtx.resume();
                                    }
                                    if (analyser) {
                                        cancelAnimationFrame(rafId);
                                        renderWave();
                                    }
                                })
                                .catch(() => updateViewAudioState(false));
                        };

                        if (src) {
                            playAudio(src);
                        } else {
                            refreshPreview(title, artist).then((freshUrl) => {
                                if (!freshUrl) {
                                    updateViewAudioState(false);
                                    return;
                                }
                                btn.setAttribute('data-note-audio-src', freshUrl);
                                playAudio(freshUrl);
                            });
                        }
                    } else {
                        updateViewAudioState(false);
                    }
                });
            });

            viewClosers.forEach((btn) => btn.addEventListener('click', closeView));

            if (viewAudio) {
                viewAudio.addEventListener('ended', () => updateViewAudioState(false));
                viewAudio.addEventListener('error', async () => {
                    const activeBtn = currentViewBtn;
                    if (!activeBtn) {
                        updateViewAudioState(false);
                        return;
                    }
                    const title = activeBtn.getAttribute('data-note-title') || '';
                    const artist = activeBtn.getAttribute('data-note-artist') || '';
                    const startMs = parseInt(activeBtn.getAttribute('data-note-start-ms') || '0', 10);
                    const freshUrl = await refreshPreview(title, artist);
                    if (!freshUrl) {
                        updateViewAudioState(false);
                        return;
                    }
                    viewAudio.src = freshUrl;
                    viewAudio.currentTime = Math.max(0, startMs / 1000);
                    viewAudio.play()
                        .then(() => updateViewAudioState(true))
                        .catch(() => updateViewAudioState(false));
                });
            }

            const noteButtons = document.querySelectorAll('[data-note-audio-src]');
            if (!noteButtons.length) return;

            const miniPlayer = document.getElementById('notes-mini-player');
            const miniAudio = document.getElementById('notes-mini-audio');
            const miniToggle = document.getElementById('notes-mini-toggle');
            const miniClose = document.getElementById('notes-mini-close');
            const miniTitle = document.getElementById('notes-mini-title');
            const miniArtist = document.getElementById('notes-mini-artist');
            const miniUser = document.getElementById('notes-mini-user');

            const resetActiveBubbles = () => {
                document.querySelectorAll('[data-note-audio-src]').forEach((btn) => {
                    btn.classList.remove('ring-2', 'ring-orange-400', 'bg-orange-50');
                });
            };

            const updateMiniState = (isPlaying) => {
                if (!miniPlayer || !miniToggle) return;
                miniToggle.innerHTML = isPlaying ?
                    `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M9.5 8V16M14.5 8V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" /></svg>` :
                    `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M9 7.5V16.5L16 12L9 7.5Z" fill="currentColor" /></svg>`;
            };

            const stopMini = () => {
                if (!miniAudio) return;
                miniAudio.pause();
                miniAudio.currentTime = 0;
                updateMiniState(false);
                resetActiveBubbles();
            };

            noteButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (btn.hasAttribute('data-open-note-view')) return;
                    const hasAudio = btn.getAttribute('data-note-has-audio') === '1';
                    if (!hasAudio) return;

                    const src = btn.getAttribute('data-note-audio-src');
                    if (!src || !miniAudio) return;

                    const title = btn.getAttribute('data-note-title') || 'Brano';
                    const artist = btn.getAttribute('data-note-artist') || '';
                    const username = btn.getAttribute('data-note-username') || '';

                    const currentSrc = miniAudio.getAttribute('src') || '';
                    if (currentSrc === src && !miniAudio.paused) {
                        miniAudio.pause();
                        updateMiniState(false);
                        btn.classList.remove('ring-2', 'ring-orange-400', 'bg-orange-50');
                        return;
                    }

                    resetActiveBubbles();
                    btn.classList.add('ring-2', 'ring-orange-400', 'bg-orange-50');

                    miniAudio.src = src;
                    miniAudio.play();
                    updateMiniState(true);

                    if (miniTitle) miniTitle.textContent = title || 'Brano';
                    if (miniArtist) miniArtist.textContent = artist;
                    if (miniUser) miniUser.textContent = username ? `Nota di ${username}` : '';
                    if (miniPlayer) miniPlayer.classList.remove('hidden');
                });
            });

            if (miniToggle && miniAudio) {
                miniToggle.addEventListener('click', () => {
                    if (miniAudio.paused) {
                        miniAudio.play();
                        updateMiniState(true);
                    } else {
                        miniAudio.pause();
                        updateMiniState(false);
                    }
                });
            }

            if (miniClose) {
                miniClose.addEventListener('click', () => {
                    stopMini();
                    if (miniPlayer) miniPlayer.classList.add('hidden');
                });
            }

            if (miniAudio) {
                miniAudio.addEventListener('ended', () => {
                    updateMiniState(false);
                    resetActiveBubbles();
                });
            }
        })();

        (function() {
            const modal = document.getElementById('note-create-modal');
            const openButtons = document.querySelectorAll('[data-open-note-modal]');
            const closeButtons = document.querySelectorAll('[data-close-note-modal]');

            const noteInput = document.getElementById('noteModalText');
            const noteCounter = document.getElementById('noteModalCounter');
            const noteBubble = document.getElementById('noteModalBubble');
            const musicSticker = document.getElementById('noteModalMusicSticker');
            const musicStickerTitle = document.getElementById('noteModalMusicTitle');
            const musicStickerArtist = document.getElementById('noteModalMusicArtist');
            const noteBackgroundInput = document.getElementById('noteModalBackground');
            const noteCustomBackground = document.getElementById('noteModalCustomBackground');
            const noteBackgroundReset = document.getElementById('noteModalBgReset');
            const noteBackgroundApply = document.getElementById('noteModalBgApply');
            const noteBackgroundSwatches = Array.from(document.querySelectorAll('[data-note-bg]'));
            const emojiButton = document.getElementById('noteEmojiButton');
            const backgroundButton = document.getElementById('noteBackgroundButton');
            const emojiModal = document.getElementById('note-emoji-modal');
            const backgroundModal = document.getElementById('note-bg-modal');
            const musicModal = document.getElementById('note-music-modal');
            const gifModal = document.getElementById('note-gif-modal');
            const musicOpen = document.getElementById('noteMusicOpen');
            const gifOpen = document.getElementById('noteGifOpen');
            const gifUrlInput = document.getElementById('noteModalGifUrl');
            const emojiDisplay = document.getElementById('noteModalEmojiDisplay');
            const emojiInput = document.getElementById('noteModalEmojiInput');
            const emojiPickerMount = document.getElementById('noteEmojiPickerMount');
            const emojiClear = document.getElementById('noteEmojiClear');
            const bgPreviewBubble = document.getElementById('noteBgPreviewBubble');
            const bgPreviewEmoji = document.getElementById('noteBgPreviewEmoji');
            let noteEmojiPickerInstance = null;
            let pendingBackground = '';

            const musicSearchInput = document.getElementById('noteModalMusicSearch');
            const musicSearchBtn = document.getElementById('noteModalMusicSearchBtn');
            const musicResults = document.getElementById('noteModalMusicResults');
            const musicSelected = document.getElementById('noteModalMusicSelected');
            const musicSelectedLabel = document.getElementById('noteModalMusicSelectedLabel');
            const musicClear = document.getElementById('noteModalMusicClear');
            const musicTitle = document.getElementById('noteModalMusicTitleInput');
            const musicArtist = document.getElementById('noteModalMusicArtistInput');
            const musicRecordingId = document.getElementById('noteModalMusicRecordingId');
            const musicArtistId = document.getElementById('noteModalMusicArtistId');
            const musicPreviewUrl = document.getElementById('noteModalMusicPreviewUrl');
            const musicStartMs = document.getElementById('noteModalMusicStartMs');
            const musicPreviewControls = document.getElementById('noteModalMusicPreviewControls');
            const musicPreviewLabel = document.getElementById('noteModalMusicPreviewLabel');
            const musicPreviewTime = document.getElementById('noteModalMusicPreviewTime');
            const musicPreviewTotal = document.getElementById('noteModalMusicPreviewTotal');
            const musicStartSlider = document.getElementById('noteModalMusicStartSlider');
            const musicApply = document.getElementById('noteModalMusicApply');
            const waveformWrap = document.getElementById('noteModalWaveformWrap');
            const waveformEl = document.getElementById('noteModalWaveform');
            const selectionEl = document.getElementById('noteModalSelection');
            const gifSearchInput = document.getElementById('noteGifSearchInput');
            const gifSearchBtn = document.getElementById('noteGifSearchBtn');
            const gifResults = document.getElementById('noteGifResults');
            const gifSelected = document.getElementById('noteGifSelected');
            const gifClear = document.getElementById('noteGifClear');
            const gifPreviewWrap = document.getElementById('noteModalGifPreviewWrap');
            const gifPreviewImage = document.getElementById('noteModalGifPreview');
            let gifSearchTimeout = null;
            let hasLoadedTrendingGif = false;
            let waveformCtx = null;

            let searchTimeout = null;
            let previewAudio = new Audio();
            let previewDuration = 30;
            const isVisible = (target) => !!target && !target.classList.contains('hidden');
            const isMusicPreviewActive = () => isVisible(modal) && isVisible(musicModal);
            const stopPreviewAudio = (resetTime = false) => {
                previewAudio.pause();
                if (resetTime) {
                    previewAudio.currentTime = 0;
                }
            };

            const showModal = (target) => {
                if (!target) return;
                target.classList.remove('hidden');
                target.classList.add('flex');
                target.setAttribute('aria-hidden', 'false');
                if (target === musicModal && previewAudio.src) {
                    playPreviewFromSelection();
                }
            };

            const hideModal = (target) => {
                if (!target) return;
                target.classList.add('hidden');
                target.classList.remove('flex');
                target.setAttribute('aria-hidden', 'true');
                if (target === musicModal) {
                    stopPreviewAudio(false);
                }
            };

            const openModal = () => {
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                hideModal(emojiModal);
                hideModal(backgroundModal);
                hideModal(musicModal);
                hideModal(gifModal);
            };

            const closeModal = () => {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                stopPreviewAudio(true);
                hideModal(emojiModal);
                hideModal(backgroundModal);
                hideModal(musicModal);
                hideModal(gifModal);
            };

            openButtons.forEach((btn) => btn.addEventListener('click', openModal));
            closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));

            function formatTime(seconds) {
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
            }

            function updatePreviewTime() {
                musicPreviewTime.textContent = formatTime(previewAudio.currentTime || 0);
            }

            function playPreviewFromSelection() {
                if (!previewAudio.src || !musicStartSlider || !isMusicPreviewActive()) return;
                previewAudio.currentTime = parseFloat(musicStartSlider.value || 0);
                previewAudio.play().catch(() => {});
            }

            function updateRangeFill() {
                if (!musicStartSlider) return;
                const min = parseFloat(musicStartSlider.min || 0);
                const max = parseFloat(musicStartSlider.max || 1);
                const val = parseFloat(musicStartSlider.value || 0);
                const percent = ((val - min) / (max - min)) * 100;
                if (waveformWrap && selectionEl) {
                    const wrapWidth = waveformWrap.clientWidth || 1;
                    const clipSeconds = 30;
                    const clipWidth = Math.min(
                        wrapWidth,
                        (clipSeconds / Math.max(1, previewDuration)) * wrapWidth
                    );
                    selectionEl.style.width = `${clipWidth}px`;
                    const maxLeft = Math.max(0, wrapWidth - clipWidth);
                    const leftPx = (percent / 100) * maxLeft;
                    selectionEl.style.left = `${leftPx}px`;
                }
            }

            function updateNoteBubble() {
                const value = noteInput.value.trim();
                noteCounter.textContent = `${value.length}/160`;
            }

            const renderEmojiElement = (el, emojiChar, unifiedHint = '') => {
                if (!el) return;
                el.dataset.emoji = emojiChar || '';
                el.innerHTML = '';
                if (!emojiChar) return;
                if (window.facebookEmoji?.toHtml) {
                    el.innerHTML = window.facebookEmoji.toHtml(emojiChar);
                    return;
                }
                let unified = unifiedHint || '';
                if (window.EmojiMart && typeof window.EmojiMart.getEmojiDataFromNative === 'function') {
                    const data = window.EmojiMart.getEmojiDataFromNative(emojiChar);
                    const skin = data?.skins?.[0];
                    unified = unified || skin?.unified || data?.unified || '';
                }
                if (!unified) {
                    const codepoints = Array.from(emojiChar).map((ch) =>
                        ch.codePointAt(0).toString(16)
                    );
                    unified = codepoints.join('-');
                }
                if (unified) {
                    const src =
                        `https://cdn.jsdelivr.net/npm/emoji-datasource-facebook/img/facebook/64/${unified.toLowerCase()}.png`;
                    const img = document.createElement('img');
                    img.src = src;
                    img.alt = emojiChar;
                    img.className = 'w-full h-full object-contain';
                    el.appendChild(img);
                    return;
                }
                el.textContent = emojiChar;
            };

            const setEmoji = (emoji, unified = '') => {
                const value = emoji || '';
                if (emojiDisplay) {
                    renderEmojiElement(emojiDisplay, value, unified);
                    emojiDisplay.style.display = value ? 'flex' : 'none';
                }
                if (bgPreviewEmoji) {
                    renderEmojiElement(bgPreviewEmoji, value, unified);
                    bgPreviewEmoji.style.display = value ? 'flex' : 'none';
                }
                if (emojiInput) emojiInput.value = value;
                if (noteBubble) noteBubble.classList.toggle('pt-8', !!value);
                if (bgPreviewBubble) bgPreviewBubble.classList.toggle('pt-8', !!value);
                if (emojiButton) emojiButton.style.display = value ? 'none' : 'flex';
            };
            const initNoteEmojiPicker = () => {
                if (!emojiPickerMount || noteEmojiPickerInstance) return;
                const pickerOptions = {
                    onEmojiSelect: (emoji) => {
                        const skin = emoji?.skins?.[0];
                        const emojiChar = skin?.native || emoji?.native || emoji;
                        const emojiUnified = skin?.unified || emoji?.unified || '';
                        if (emojiChar) setEmoji(emojiChar, emojiUnified);
                        hideModal(emojiModal);
                    },
                    theme: 'auto',
                    set: 'facebook',
                    previewPosition: 'none',
                    skinTonePosition: 'none',
                };

                if (window.EmojiMartPicker) {
                    noteEmojiPickerInstance = new window.EmojiMartPicker.Picker(pickerOptions);
                    emojiPickerMount.appendChild(noteEmojiPickerInstance);
                } else if (window.EmojiMart && window.EmojiMart.Picker) {
                    noteEmojiPickerInstance = new window.EmojiMart.Picker(pickerOptions);
                    emojiPickerMount.appendChild(noteEmojiPickerInstance);
                } else {
                    console.error('EmojiMart library not loaded');
                }
            };

            const setBubbleForeground = (el, background) => {
                if (!el) return;
                if (!background) {
                    el.style.color = '';
                    el.style.borderColor = '';
                    el.style.removeProperty('--note-bubble-dot');
                    return;
                }
                const isGradient = background.startsWith('linear-gradient');
                if (isGradient) {
                    el.style.color = '#ffffff';
                    el.style.borderColor = 'rgba(255,255,255,0.6)';
                    el.style.setProperty('--note-bubble-dot', 'rgba(255,255,255,0.85)');
                    return;
                }

                const hex = background.replace('#', '');
                if (hex.length === 6) {
                    const r = parseInt(hex.substring(0, 2), 16);
                    const g = parseInt(hex.substring(2, 4), 16);
                    const b = parseInt(hex.substring(4, 6), 16);
                    const luminance = (0.2126 * r + 0.7152 * g + 0.0722 * b) / 255;
                    el.style.color = luminance > 0.6 ? '#111827' : '#ffffff';
                    el.style.borderColor = luminance > 0.6 ?
                        'rgba(15, 23, 42, 0.12)' :
                        'rgba(255,255,255,0.5)';
                    el.style.setProperty('--note-bubble-dot', background);
                }
            };

            const applyNoteBackground = (background) => {
                if (!noteBubble) return;
                noteBubble.style.background = background;
                if (noteBackgroundInput) noteBackgroundInput.value = background;
                setBubbleForeground(noteBubble, background);
                if (bgPreviewBubble) {
                    bgPreviewBubble.style.background = background;
                    setBubbleForeground(bgPreviewBubble, background);
                }
                const activeClasses = [
                    'ring-2',
                    'ring-orange-500',
                    'ring-offset-2',
                    'ring-offset-white',
                    'dark:ring-offset-slate-900',
                    'shadow-md',
                    'scale-105',
                ];
                noteBackgroundSwatches.forEach((btn) => btn.classList.remove(...activeClasses));
                noteBackgroundSwatches.forEach((btn) => {
                    if (btn.getAttribute('data-note-bg') === background) {
                        btn.classList.add(...activeClasses);
                    }
                });
            };

            const previewNoteBackground = (background) => {
                pendingBackground = background || '';
                if (bgPreviewBubble) {
                    bgPreviewBubble.style.background = background || '';
                    setBubbleForeground(bgPreviewBubble, background || '');
                }
                const activeClasses = [
                    'ring-2',
                    'ring-orange-500',
                    'ring-offset-2',
                    'ring-offset-white',
                    'dark:ring-offset-slate-900',
                    'shadow-md',
                    'scale-105',
                ];
                noteBackgroundSwatches.forEach((btn) => btn.classList.remove(...activeClasses));
                noteBackgroundSwatches.forEach((btn) => {
                    if (btn.getAttribute('data-note-bg') === background) {
                        btn.classList.add(...activeClasses);
                    }
                });
            };

            noteBackgroundSwatches.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const bg = btn.getAttribute('data-note-bg');
                    if (!bg) return;
                    previewNoteBackground(bg);
                    if (noteCustomBackground) noteCustomBackground.value = '#ffffff';
                });
            });

            if (noteCustomBackground) {
                noteCustomBackground.addEventListener('input', () => {
                    previewNoteBackground(noteCustomBackground.value);
                });
            }

            if (noteBackgroundReset) {
                noteBackgroundReset.addEventListener('click', () => {
                    pendingBackground = '';
                    if (noteBubble) {
                        noteBubble.style.background = '';
                        noteBubble.style.color = '';
                        noteBubble.style.borderColor = '';
                        noteBubble.style.removeProperty('--note-bubble-dot');
                    }
                    if (noteBackgroundInput) noteBackgroundInput.value = '';
                    noteBackgroundSwatches.forEach((btn) =>
                        btn.classList.remove(
                            'ring-2',
                            'ring-orange-500',
                            'ring-offset-2',
                            'ring-offset-white',
                            'dark:ring-offset-slate-900',
                            'shadow-md',
                            'scale-105'
                        )
                    );
                    if (bgPreviewBubble) {
                        bgPreviewBubble.style.background = '';
                        setBubbleForeground(bgPreviewBubble, '');
                        bgPreviewBubble.style.borderColor = 'rgba(148, 163, 184, 0.35)';
                    }
                });
            }
            if (noteBackgroundApply) {
                noteBackgroundApply.addEventListener('click', () => {
                    applyNoteBackground(pendingBackground);
                    hideModal(backgroundModal);
                });
            }

            if (emojiButton) {
                emojiButton.addEventListener('click', () => {
                    initNoteEmojiPicker();
                    hideModal(backgroundModal);
                    hideModal(musicModal);
                    showModal(emojiModal);
                });
            }

            if (emojiDisplay) {
                emojiDisplay.style.cursor = 'pointer';
                emojiDisplay.style.pointerEvents = 'auto';
                emojiDisplay.addEventListener('click', (e) => {
                    e.stopPropagation();
                    initNoteEmojiPicker();
                    hideModal(backgroundModal);
                    hideModal(musicModal);
                    showModal(emojiModal);
                });
            }

            if (backgroundButton) {
                backgroundButton.addEventListener('click', () => {
                    hideModal(emojiModal);
                    hideModal(musicModal);
                    showModal(backgroundModal);
                    if (noteBackgroundInput?.value) {
                        previewNoteBackground(noteBackgroundInput.value);
                    } else {
                        previewNoteBackground('');
                    }
                });
            }
            if (bgPreviewEmoji) {
                bgPreviewEmoji.addEventListener('click', () => {
                    hideModal(backgroundModal);
                    initNoteEmojiPicker();
                    showModal(emojiModal);
                });
            }

            if (musicOpen) {
                musicOpen.addEventListener('click', () => {
                    hideModal(emojiModal);
                    hideModal(backgroundModal);
                    hideModal(gifModal);
                    showModal(musicModal);
                });
            }
            if (gifOpen) {
                gifOpen.addEventListener('click', () => {
                    hideModal(emojiModal);
                    hideModal(backgroundModal);
                    hideModal(musicModal);
                    showModal(gifModal);
                    if (!hasLoadedTrendingGif) {
                        loadGifs('');
                        hasLoadedTrendingGif = true;
                    }
                });
            }

            document.querySelectorAll('[data-close-note-emoji]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    hideModal(emojiModal);
                });
            });

            document.querySelectorAll('[data-close-note-bg]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    hideModal(backgroundModal);
                });
            });

            document.querySelectorAll('[data-close-note-music]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    hideModal(musicModal);
                });
            });
            document.querySelectorAll('[data-close-note-gif]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    hideModal(gifModal);
                });
            });

            if (emojiClear) {
                emojiClear.addEventListener('click', () => {
                    setEmoji('');
                    hideModal(emojiModal);
                });
            }


            function setPreviewSource(url, duration) {
                if (!url) {
                    musicPreviewControls.classList.add('hidden');
                    musicPreviewUrl.value = '';
                    previewAudio.pause();
                    previewAudio.src = '';
                    if (musicPreviewLabel) musicPreviewLabel.textContent = @json(__('ui.auto_playback'));
                    if (waveformEl) waveformEl.innerHTML = '';
                    return;
                }

                previewDuration = duration || 30;
                musicPreviewTotal.textContent = formatTime(previewDuration);
                musicStartSlider.max = previewDuration;
                updateRangeFill();
                previewAudio.src = url;
                musicPreviewUrl.value = url;
                musicPreviewControls.classList.remove('hidden');
                if (musicPreviewLabel) {
                    const title = musicTitle?.value || @json(__('ui.auto_playback'));
                    const artist = musicArtist?.value ? ` · ${musicArtist.value}` : '';
                    musicPreviewLabel.textContent = `${title}${artist}`;
                }
                updatePreviewTime();
                renderWaveform(url);
                if (isMusicPreviewActive()) {
                    playPreviewFromSelection();
                } else {
                    stopPreviewAudio(true);
                }
            }

            async function renderWaveform(url) {
                if (!waveformEl || !waveformWrap) return;
                waveformEl.innerHTML = '';
                const wrapWidth = waveformWrap.clientWidth || 320;
                const bars = Math.max(36, Math.floor(wrapWidth / 6));
                try {
                    const response = await fetch(url);
                    const arrayBuffer = await response.arrayBuffer();
                    if (!waveformCtx) {
                        waveformCtx = new(window.AudioContext || window.webkitAudioContext)();
                    }
                    const audioBuffer = await waveformCtx.decodeAudioData(arrayBuffer.slice(0));
                    const channelData = audioBuffer.getChannelData(0);
                    const samplesPerBar = Math.floor(channelData.length / bars);
                    for (let i = 0; i < bars; i += 1) {
                        let max = 0;
                        const start = i * samplesPerBar;
                        const end = start + samplesPerBar;
                        for (let j = start; j < end; j += 1) {
                            const value = Math.abs(channelData[j] || 0);
                            if (value > max) max = value;
                        }
                        const height = Math.max(6, Math.round(max * 40));
                        const bar = document.createElement('span');
                        bar.className = 'w-[3px] rounded-full bg-current';
                        bar.style.height = `${height}px`;
                        waveformEl.appendChild(bar);
                    }
                } catch (error) {
                    for (let i = 0; i < bars; i += 1) {
                        const height = 6 + Math.round(Math.abs(Math.sin(i * 0.6)) * 26 + Math.random() * 6);
                        const bar = document.createElement('span');
                        bar.className = 'w-[3px] rounded-full bg-current';
                        bar.style.height = `${height}px`;
                        waveformEl.appendChild(bar);
                    }
                }
            }

            async function setSelectedMusic(item) {
                if (musicTitle) musicTitle.value = item.title;
                if (musicArtist) musicArtist.value = item.artist;
                if (musicRecordingId) musicRecordingId.value = item.id;
                if (musicArtistId) musicArtistId.value = item.artist_id || '';
                if (musicStartMs) musicStartMs.value = '0';
                if (musicStartSlider) musicStartSlider.value = '0';

                if (musicSelectedLabel) musicSelectedLabel.textContent = `${item.title} - ${item.artist}`;
                if (musicSelected) musicSelected.classList.remove('hidden');

                if (musicStickerTitle) musicStickerTitle.textContent = item.title;
                if (musicStickerArtist) musicStickerArtist.textContent = item.artist;
                if (musicSticker) musicSticker.classList.remove('hidden');

                try {
                    const response = await fetch(
                        `{{ route('stories.music.preview') }}?title=${encodeURIComponent(item.title)}&artist=${encodeURIComponent(item.artist)}`
                    );
                    const data = await response.json();
                    setPreviewSource(data.preview_url, data.duration);
                } catch (error) {
                    setPreviewSource(null);
                }
                if (musicModal) showModal(musicModal);
            }


            function clearSelectedMusic() {
                if (musicTitle) musicTitle.value = '';
                if (musicArtist) musicArtist.value = '';
                if (musicRecordingId) musicRecordingId.value = '';
                if (musicArtistId) musicArtistId.value = '';
                if (musicPreviewUrl) musicPreviewUrl.value = '';
                if (musicStartMs) musicStartMs.value = '0';
                if (musicSelectedLabel) musicSelectedLabel.textContent = '';
                if (musicSelected) musicSelected.classList.add('hidden');
                if (musicStickerTitle) musicStickerTitle.textContent = '';
                if (musicStickerArtist) musicStickerArtist.textContent = '';
                if (musicSticker) musicSticker.classList.add('hidden');
                setPreviewSource(null);
            }

            function setSelectedGif(url) {
                if (!gifUrlInput || !gifSelected) return;
                gifUrlInput.value = url || '';
                if (gifOpen) {
                    gifOpen.classList.toggle('ring-2', !!url);
                    gifOpen.classList.toggle('ring-emerald-500', !!url);
                    gifOpen.classList.toggle('text-emerald-600', !!url);
                }
                gifSelected.classList.toggle('hidden', !url);
                if (gifPreviewWrap && gifPreviewImage) {
                    if (url) {
                        gifPreviewImage.src = url;
                        gifPreviewWrap.classList.remove('hidden');
                    } else {
                        gifPreviewImage.src = '';
                        gifPreviewWrap.classList.add('hidden');
                    }
                }
            }

            async function loadGifs(query) {
                if (!gifResults) return;
                const endpoint = query && query.trim().length ?
                    `{{ route('gif.search') }}?q=${encodeURIComponent(query.trim())}&limit=18` :
                    `{{ route('gif.trending') }}?limit=18`;
                gifResults.innerHTML = `<div class="col-span-full text-sm text-gray-500">${@json(__('ui.loading_gif'))}</div>`;

                try {
                    const response = await fetch(endpoint);
                    const payload = await response.json();
                    const items = Array.isArray(payload?.data) ? payload.data : [];
                    if (!items.length) {
                        gifResults.innerHTML = `<div class="col-span-full text-sm text-gray-500">${@json(__('ui.no_gif_found'))}</div>`;
                        return;
                    }

                    gifResults.innerHTML = '';
                    items.forEach((gif) => {
                        const previewUrl = gif?.images?.fixed_width?.url || gif?.images?.downsized?.url || gif?.images?.original?.url;
                        if (!previewUrl) return;
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className =
                            'overflow-hidden rounded-xl border border-slate-200/70 dark:border-slate-700/70 hover:border-orange-400 transition';
                        button.innerHTML = `<img src="${previewUrl}" alt="GIF" class="w-full h-24 object-cover" loading="lazy">`;
                        button.addEventListener('click', () => {
                            setSelectedGif(previewUrl);
                            hideModal(gifModal);
                        });
                        gifResults.appendChild(button);
                    });
                } catch (error) {
                    gifResults.innerHTML = `<div class="col-span-full text-sm text-red-500">${@json(__('ui.gif_load_error'))}</div>`;
                }
            }


            function renderResults(items) {
                musicResults.innerHTML = '';
                if (!items.length) {
                    musicResults.innerHTML = `<div class="text-sm text-gray-500">${@json(__('ui.no_results'))}</div>`;
                    return;
                }

                items.forEach((item) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className =
                        'w-full text-left rounded-xl border border-gray-200 dark:border-gray-700 px-4 py-3 hover:border-orange-400 hover:bg-orange-50 dark:hover:bg-gray-800 transition';
                    const release = item.release ? ` - ${item.release}` : '';
                    button.innerHTML = `
                        <div class="text-sm font-semibold text-gray-900 dark:text-white truncate">${item.title}</div>
                        <div class="text-xs text-gray-500 truncate">${item.artist}${release}</div>
                    `;
                    button.addEventListener('click', () => {
                        setSelectedMusic(item);
                        musicResults.innerHTML = '';
                    });
                    musicResults.appendChild(button);
                });
            }

            async function searchMusic() {
                const query = musicSearchInput.value.trim();
                if (query.length < 2) {
                    musicResults.innerHTML = '';
                    return;
                }

                musicResults.innerHTML = `<div class="text-sm text-gray-500">${@json(__('ui.search_in_progress'))}</div>`;

                try {
                    const response = await fetch(
                        `{{ route('stories.music.recordings') }}?q=${encodeURIComponent(query)}`);
                    const data = await response.json();
                    renderResults(data.results || []);
                } catch (error) {
                    musicResults.innerHTML =
                        `<div class="text-sm text-red-500">${@json(__('ui.search_error_retry'))}</div>`;
                }
            }

            if (musicSearchBtn) {
                musicSearchBtn.addEventListener('click', searchMusic);
            }

            if (musicSearchInput) {
                musicSearchInput.addEventListener('input', () => {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(searchMusic, 350);
                });

                musicSearchInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        searchMusic();
                    }
                });
            }

            if (musicStartSlider) {
                musicStartSlider.addEventListener('input', () => {
                    const seconds = parseFloat(musicStartSlider.value || 0);
                    const ms = Math.min(30000, Math.round(seconds * 1000));
                    musicStartMs.value = ms.toString();
                    if (!previewAudio.paused && isMusicPreviewActive()) {
                        previewAudio.currentTime = seconds;
                    } else if (previewAudio.src && isMusicPreviewActive()) {
                        playPreviewFromSelection();
                    }
                    updatePreviewTime();
                    updateRangeFill();
                });
            }

            previewAudio.addEventListener('timeupdate', updatePreviewTime);
            previewAudio.addEventListener('ended', () => {
                if (previewAudio.src && isMusicPreviewActive()) {
                    window.setTimeout(() => {
                        playPreviewFromSelection();
                    }, 250);
                }
            });

            if (musicClear) {
                musicClear.addEventListener('click', clearSelectedMusic);
            }
            if (musicApply) {
                musicApply.addEventListener('click', () => {
                    if (musicModal) hideModal(musicModal);
                });
            }
            if (gifSearchBtn) {
                gifSearchBtn.addEventListener('click', () => loadGifs(gifSearchInput?.value || ''));
            }
            if (gifSearchInput) {
                gifSearchInput.addEventListener('input', () => {
                    clearTimeout(gifSearchTimeout);
                    gifSearchTimeout = setTimeout(() => loadGifs(gifSearchInput.value || ''), 300);
                });
                gifSearchInput.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        loadGifs(gifSearchInput.value || '');
                    }
                });
            }
            if (gifClear) {
                gifClear.addEventListener('click', () => setSelectedGif(''));
            }

            if (noteInput) {
                noteInput.addEventListener('input', updateNoteBubble);
                updateNoteBubble();
            }
            if (emojiInput) {
                setEmoji(emojiInput.value || '');
            }
            hideModal(emojiModal);
            hideModal(backgroundModal);
            hideModal(musicModal);
            hideModal(gifModal);
            document.querySelectorAll('[data-note-emoji-display]').forEach((el) => {
                const value = (el.dataset.emoji || el.textContent || '').trim();
                if (value) {
                    renderEmojiElement(el, value);
                    el.style.display = 'flex';
                }
            });
            if (bgPreviewBubble && noteBackgroundInput?.value) {
                previewNoteBackground(noteBackgroundInput.value);
            }
            if (gifUrlInput?.value) {
                setSelectedGif(gifUrlInput.value);
            }
            updateRangeFill();
            window.addEventListener('resize', () => {
                updateRangeFill();
                if (musicPreviewUrl?.value) {
                    renderWaveform(musicPreviewUrl.value);
                }
            });

            @if ($errors->any())
                openModal();
            @endif
        })();

        (() => {
            const modal = document.getElementById('following-chat-modal');
            const openBtn = document.getElementById('open-following-chat-modal');
            const searchInput = document.getElementById('following-chat-search');
            const items = Array.from(document.querySelectorAll('.following-chat-item'));

            if (!modal || !openBtn) return;

            const openModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                window.setTimeout(() => searchInput?.focus(), 40);
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            const filterItems = () => {
                const query = (searchInput?.value || '').toLowerCase().trim();
                items.forEach((item) => {
                    const haystack = item.dataset.followingSearch || '';
                    item.classList.toggle('hidden', query.length > 0 && !haystack.includes(query));
                });
            };

            openBtn.addEventListener('click', openModal);

            modal.querySelectorAll('[data-close-following-chat-modal]').forEach((el) => {
                el.addEventListener('click', closeModal);
            });

            searchInput?.addEventListener('input', filterItems);

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
        })();
    </script>
</x-layout>

