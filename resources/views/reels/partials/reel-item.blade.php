@php
    $avatar = $reel->user->avatar
        ? asset('storage/' . $reel->user->avatar)
        : asset('storage/images/def-avatar.png');
    $isLiked = auth()->check() ? $reel->isLikedBy(auth()->user()) : false;
    $isSaved = auth()->check() ? $reel->isSavedBy(auth()->user()) : false;
    $isOwnReel = $reel->user_id === auth()->id();
    $isFollowingAuthor = !$isOwnReel && $reel->user->isFollowing(auth()->user());
    $soundTitle = $reel->music_title ?: __('ui.sound_original');
    $soundArtist = $reel->music_artist ?: $reel->user->username;
    $soundCover = $reel->music_cover_url ?: $avatar;
    $reelComments = $reel->comments
        ->sortByDesc('created_at')
        ->take(20)
        ->map(
            fn($comment) => [
                'id' => $comment->id,
                'content' => $comment->content,
                'created_at' => optional($comment->created_at)->diffForHumans(),
                'username' => $comment->user->username ?? ($comment->user->name ?? 'User'),
                'avatar' => !empty($comment->user->avatar)
                    ? asset('storage/' . $comment->user->avatar)
                    : asset('storage/images/def-avatar.png'),
            ],
        )
        ->values();
    $thumbnailUrl = $reel->video_thumbnail ? asset('storage/' . $reel->video_thumbnail) : '';
    $ambientHue = (intval($reel->id) * 137.508) % 360;
    $ambientHue2 = ($ambientHue + 50) % 360;
@endphp

<section
    class="min-h-[calc(100vh-240px)] snap-start snap-always flex items-center justify-center py-3 rounded-lg overflow-hidden"
    data-reel-slide data-reel-index="{{ $reelIndex }}" data-reel-id="{{ $reel->id }}"
    data-author="{{ $reel->user->username }}" data-author-avatar="{{ $avatar }}"
    data-comment-store-url="{{ route('comments.store', ['post' => $reel->id]) }}"
    @if ($thumbnailUrl) data-thumbnail="{{ $thumbnailUrl }}" @endif>
    <div class="w-full max-w-[860px] flex items-center justify-center gap-5">
        <div class="w-full max-w-[440px]">
            <div class="relative"
                style="--ambient-primary: hsla({{ $ambientHue }}, 72%, 52%, 0.42); --ambient-secondary: hsla({{ $ambientHue2 }}, 65%, 40%, 0.25);">
                <div class="pointer-events-none absolute -inset-[16%] z-0 rounded-[40px] blur-[56px] opacity-95 scale-[1.03] transition-all duration-300 bg-[radial-gradient(circle_at_50%_35%,var(--ambient-primary)_0%,var(--ambient-secondary)_45%,transparent_74%),radial-gradient(circle_at_50%_85%,var(--ambient-secondary)_0%,transparent_70%)]"
                    data-reel-ambient aria-hidden="true"></div>
                <article data-reel-shell
                    class="relative z-[1] overflow-hidden rounded-[28px] border border-white/20 bg-black shadow-[0_35px_100px_rgba(0,0,0,0.55)] aspect-[9/16]">
                    <video src="{{ asset('storage/' . $reel->image_path) }}"
                        class="h-full w-full object-cover" data-reel-video loop playsinline
                        preload="metadata" muted @if ($thumbnailUrl) poster="{{ $thumbnailUrl }}" @endif></video>

                    <button type="button"
                        class="absolute inset-0 z-[7] hidden items-center justify-center bg-transparent text-white text-4xl"
                        data-action="toggle-play" aria-label="Play o pausa">
                        <i class="fas fa-play"></i>
                    </button>

                    <div
                        class="absolute inset-x-0 bottom-0 z-[8] bg-gradient-to-b from-black/65 to-transparent p-3 pb-5">
                        <div class="flex items-center gap-2.5 text-white">
                            <img src="{{ $avatar }}" alt="{{ $reel->user->username }}"
                                class="h-[34px] w-[34px] rounded-full border border-white/60 object-cover">
                            <div class="min-w-0 flex flex-col">
                                <a href="{{ route('profile.show', $reel->user->username) }}"
                                    class="text-[0.92rem] font-bold truncate inline-flex items-center gap-1">
                                    {{ $reel->user->username }}
                                    <x-verified-badge :user="$reel->user" size="xs" />
                                </a>
                                <span
                                    class="text-xs text-white/80">{{ $reel->created_at->diffForHumans() }}</span>
                            </div>

                            @if (!$isOwnReel)
                                @if ($isFollowingAuthor)
                                    <span
                                        class="inline-flex items-center justify-center rounded-full border border-white/30 bg-white/15 px-3 py-1 text-[0.72rem] font-bold text-white/90">{{ __('ui.following_user') }}</span>
                                @else
                                    <button type="button"
                                        class="inline-flex items-center justify-center rounded-full border border-white/40 bg-slate-900/50 px-3 py-1 text-[0.72rem] font-bold text-white">{{ __('ui.follow') }}</button>
                                @endif
                            @endif
                        </div>

                        <div class="mt-2.5 px-1 text-white">
                            <div class="mt-2 flex items-center gap-2">
                                <div class="inline-flex h-[14px] items-end gap-[2px]"
                                    aria-hidden="true">
                                    <span
                                        class="h-[7px] w-[3px] animate-pulse rounded-full bg-white/90"></span>
                                    <span
                                        class="h-[12px] w-[3px] animate-pulse rounded-full bg-white/90"></span>
                                    <span
                                        class="h-[9px] w-[3px] animate-pulse rounded-full bg-white/90"></span>
                                    <span
                                        class="h-[13px] w-[3px] animate-pulse rounded-full bg-white/90"></span>
                                    <span
                                        class="h-[8px] w-[3px] animate-pulse rounded-full bg-white/90"></span>
                                </div>
                                <div
                                    class="flex-1 truncate whitespace-nowrap rounded-full border border-white/35 bg-slate-900/45 px-2.5 py-1.5 text-xs">
                                    <span>{{ $soundTitle }} - {{ $soundArtist }} •
                                        {{ $soundTitle }} -
                                        {{ $soundArtist }}</span>
                                </div>
                            </div>

                            @if ($reel->caption)
                                <p class="mt-2 text-sm leading-[1.42] line-clamp-3">
                                    {{ $reel->caption }}
                                </p>
                            @endif
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <aside class="flex w-[76px] shrink-0 flex-col items-center gap-4">
            <div class="flex flex-col gap-2">
                <button type="button"
                    class="h-9 w-9 rounded-full bg-white/15 text-white transition hover:bg-white/25 {{ $reelIndex === 0 ? 'hidden' : '' }}"
                    data-action="prev-reel" aria-label="{{ __('ui.previous_reel') }}">
                    <i class="fas fa-chevron-up"></i>
                </button>
                <button type="button"
                    class="h-9 w-9 rounded-full bg-white/15 text-white transition hover:bg-white/25"
                    data-action="next-reel" aria-label="{{ __('ui.next_reel') }}">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>

            <div class="flex flex-col items-center gap-3.5">
                <button type="button"
                    class="like-btn flex flex-col items-center gap-1 text-white transition hover:scale-105"
                    data-action="toggle-like" data-reel-id="{{ $reel->id }}"
                    data-like-url="{{ route('likes.toggle', ['post' => $reel->id]) }}">
                    <i class="{{ $isLiked ? 'fas fa-heart text-red-500' : 'far fa-heart' }}"></i>
                    <span class="text-xs font-bold">{{ $reel->likes->count() }}</span>
                </button>
                <button type="button"
                    class="flex flex-col items-center gap-1 text-white transition hover:scale-105"
                    data-action="open-comments">
                    <i class="far fa-comment"></i>
                    <span class="text-xs font-bold">{{ $reel->comments->count() }}</span>
                </button>
                <button type="button"
                    class="flex flex-col items-center gap-1 text-white transition hover:scale-105"
                    onclick="shareReel({{ $reel->id }})">
                    <i class="fas fa-paper-plane"></i>
                    <span class="text-xs font-bold">{{ __('ui.send') }}</span>
                </button>
                <button type="button"
                    class="save-btn flex flex-col items-center gap-1 text-white transition hover:scale-105"
                    data-action="toggle-save" data-reel-id="{{ $reel->id }}"
                    data-save-url="{{ route('bookmarks.toggle', ['post' => $reel->id]) }}">
                    <i
                        class="{{ $isSaved ? 'fas fa-bookmark text-amber-400' : 'far fa-bookmark' }}"></i>
                    <span class="text-xs font-bold">{{ __('ui.save') }}</span>
                </button>
                <div
                    class="h-9 w-9 overflow-hidden rounded-full border-2 border-white/80 shadow-lg">
                    <img src="{{ $soundCover }}" alt="{{ $soundTitle }}"
                        class="h-full w-full object-cover">
                </div>
            </div>
        </aside>
    </div>
    <script type="application/json" data-reel-comments-json>@json($reelComments)</script>
</section>
