<x-layout title="{{ __('ui.reels') }} {{ __('ui.by') }} {{ $reel->user->username }}">
    @php
        $thumbnailUrl = $reel->video_thumbnail
            ? asset('storage/' . $reel->video_thumbnail)
            : (str_starts_with($reel->image_path, 'videos/')
                ? asset('storage/' . str_replace(['videos/', '.mp4', '.mov', '.webm', '.m4v'], ['thumbnails/', '.jpg', '.jpg', '.jpg', '.jpg'], $reel->image_path))
                : null);
        $ambientHue = (intval($reel->id) * 137.508) % 360;
        $ambientHue2 = ($ambientHue + 50) % 360;
    @endphp
    <div class="flex flex-col lg:flex-row gap-6">
        {{-- Video Player (sinistra) --}}
        <div class="flex-1">
            <div class="relative bg-black rounded-2xl overflow-hidden aspect-[9/16] lg:aspect-[3/4] max-h-[80vh]"
                style="--ambient-primary: hsla({{ $ambientHue }}, 72%, 52%, 0.42); --ambient-secondary: hsla({{ $ambientHue2 }}, 65%, 40%, 0.25);"
                data-reel-slide>
                <div class="pointer-events-none absolute -inset-[16%] z-0 rounded-[40px] blur-[56px] opacity-95 scale-[1.03]"
                    style="background: radial-gradient(circle at 50% 35%, var(--ambient-primary) 0%, var(--ambient-secondary) 45%, transparent 74%), radial-gradient(circle at 50% 85%, var(--ambient-secondary) 0%, transparent 70%)">
                </div>
                <video id="reel-video" src="{{ asset('storage/' . $reel->image_path) }}"
                    class="w-full h-full object-contain relative z-[1]" controls loop playsinline
                    poster="{{ $thumbnailUrl }}" data-thumbnail="{{ $thumbnailUrl }}">
                </video>

                {{-- Overlay controls (come Instagram) --}}
                <div class="absolute inset-0 pointer-events-none z-[2]">
                    {{-- Top info autore --}}
                    <div
                        class="absolute top-0 left-0 right-0 p-4 bg-gradient-to-b from-black/60 to-transparent flex items-center gap-3 pointer-events-auto">
                        <img src="{{ $reel->user->avatar ? asset('storage/' . $reel->user->avatar) : asset('storage/images/def-avatar.png') }}"
                            class="w-8 h-8 rounded-full object-cover border-2 border-white">
                        <a href="{{ route('profile.show', $reel->user->username) }}"
                            class="text-white font-semibold text-sm hover:underline inline-flex items-center gap-1">
                            {{ $reel->user->username }}
                            <x-verified-badge :user="$reel->user" size="xs" />
                        </a>
                        @if ($reel->user->isFollowing(auth()->user()))
                            <span class="text-white/60 text-sm">{{ __('ui.following_user') }}</span>
                        @endif
                    </div>

                    {{-- Right side actions (like, comment, share, save) --}}
                    <div class="absolute right-2 bottom-20 flex flex-col items-center gap-4 pointer-events-auto">
                        {{-- Like --}}
                        <button class="flex flex-col items-center gap-1 group like-btn"
                            data-reel-id="{{ $reel->id }}">
                            <div
                                class="w-10 h-10 rounded-full bg-black/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i
                                    class="{{ $reel->isLikedBy(auth()->user()) ? 'fas fa-heart text-red-500' : 'far fa-heart text-white' }} text-2xl"></i>
                            </div>
                            <span class="text-white text-xs">{{ $reel->likes->count() }}</span>
                        </button>

                        {{-- Commenti --}}
                        <a href="#comments" class="flex flex-col items-center gap-1">
                            <div
                                class="w-10 h-10 rounded-full bg-black/20 flex items-center justify-center hover:scale-110 transition-transform">
                                <i class="far fa-comment text-white text-2xl"></i>
                            </div>
                            <span class="text-white text-xs">{{ $reel->comments->count() }}</span>
                        </a>

                        {{-- Salva --}}
                        <button class="flex flex-col items-center gap-1 group save-btn"
                            data-reel-id="{{ $reel->id }}">
                            <div
                                class="w-10 h-10 rounded-full bg-black/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                                <i
                                    class="{{ $reel->isSavedBy(auth()->user()) ? 'fas fa-bookmark text-yellow-400' : 'far fa-bookmark text-white' }} text-2xl"></i>
                            </div>
                        </button>

                        {{-- Altro (share/report) --}}
                        <div class="relative group">
                            <button
                                class="w-10 h-10 rounded-full bg-black/20 flex items-center justify-center hover:scale-110 transition-transform">
                                <i class="fas fa-ellipsis-h text-white text-2xl"></i>
                            </button>
                            <div
                                class="absolute right-full mr-2 bottom-0 w-48 bg-black/90 rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                                <button
                                    class="w-full px-4 py-2 text-left text-white hover:bg-white/10 rounded-t-lg flex items-center gap-2"
                                    onclick="shareReel({{ $reel->id }})">
                                    <i class="fas fa-share"></i> {{ __('ui.share') }}
                                </button>
                                <button
                                    class="w-full px-4 py-2 text-left text-white hover:bg-white/10 flex items-center gap-2"
                                    onclick="reportReel({{ $reel->id }})">
                                    <i class="fas fa-flag"></i> {{ __('ui.report') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Bottom info (caption, suono) --}}
                    <div
                        class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/60 to-transparent pointer-events-auto">
                        @if ($reel->caption)
                            <p class="text-white text-sm mb-3">
                                <a href="{{ route('profile.show', $reel->user->username) }}"
                                    class="font-semibold hover:underline inline-flex items-center gap-1">
                                    {{ $reel->user->username }}
                                    <x-verified-badge :user="$reel->user" size="xs" />
                                </a>
                                {{ $reel->caption }}
                            </p>
                        @endif

                        {{-- Suono --}}
                        <div class="flex items-center gap-2 text-white/80 text-sm">
                            <i class="fas fa-music"></i>
                            <span class="truncate inline-flex items-center gap-1">
                                {{ $reel->user->username }} - {{ __('ui.sound_original') }}
                                <x-verified-badge :user="$reel->user" size="xs" />
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar (destra) - Commenti --}}
        <div class="w-full lg:w-80">
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-lg overflow-hidden">
                {{-- Header autore --}}
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <img src="{{ $reel->user->avatar ? asset('storage/' . $reel->user->avatar) : asset('storage/images/def-avatar.png') }}"
                            class="w-10 h-10 rounded-full object-cover">
                        <div class="flex-1">
                            <a href="{{ route('profile.show', $reel->user->username) }}"
                                class="font-semibold text-gray-900 dark:text-white hover:underline inline-flex items-center gap-1">
                                {{ $reel->user->username }}
                                <x-verified-badge :user="$reel->user" size="xs" />
                            </a>
                            <p class="text-xs text-gray-500">{{ $reel->created_at->diffForHumans() }}</p>
                        </div>
                        @if (auth()->id() !== $reel->user_id)
                            @if ($reel->user->isFollowing(auth()->user()))
                                <button class="text-gray-400 text-sm" disabled>{{ __('ui.following_user') }}</button>
                            @else
                                <button class="text-orange-500 text-sm font-medium follow-btn"
                                    data-user-id="{{ $reel->user->id }}">{{ __('ui.follow') }}</button>
                            @endif
                        @endif
                    </div>
                </div>

                {{-- Commenti --}}
                <div id="comments" class="p-4 max-h-96 overflow-y-auto">
                    @forelse($reel->comments()->with('user')->latest()->limit(20)->get() as $comment)
                        <div class="flex gap-2 mb-4">
                            <img src="{{ $comment->user->avatar ? asset('storage/' . $comment->user->avatar) : asset('storage/images/def-avatar.png') }}"
                                class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                            <div class="flex-1">
                                <p class="text-sm">
                                    <a href="{{ route('profile.show', $comment->user->username) }}"
                                        class="font-semibold text-gray-900 dark:text-white hover:underline inline-flex items-center gap-1">
                                        {{ $comment->user->username }}
                                        <x-verified-badge :user="$comment->user" size="xs" />
                                    </a>
                                    <span class="text-gray-700 dark:text-gray-300">{{ $comment->content }}</span>
                                </p>
                                <div class="flex items-center gap-3 mt-1 text-xs text-gray-500">
                                    <span>{{ $comment->created_at->diffForHumans() }}</span>
                                    <button class="font-medium">{{ __('ui.reply') }}</button>
                                    @if (auth()->id() === $comment->user_id || auth()->id() === $reel->user_id)
                                        <button class="text-red-500"
                                            onclick="if(confirm('{{ __('ui.delete_comment_confirm') }}')) { fetch('{{ route('reels.comments.destroy', ['post' => $reel->id, 'comment' => $comment->id]) }}', { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }}).then(() => location.reload()); }">{{ __('ui.delete') }}</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 py-4">{{ __('ui.no_comments_yet') }}</p>
                    @endforelse
                </div>

                {{-- Form commento --}}
                <form action="{{ route('comments.store', $reel->id) }}" method="POST"
                    class="p-4 border-t border-gray-200 dark:border-gray-700">
                    @csrf
                    <input type="hidden" name="post_id" value="{{ $reel->id }}">
                    <div class="flex items-center gap-2">
                        <input type="text" name="content" placeholder="{{ __('ui.add_comment') }}"
                            class="flex-1 px-4 py-2 rounded-full border border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <button type="submit" class="text-orange-500 font-medium text-sm">{{ __('ui.publish') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('reel-video');
        const slide = video?.closest('[data-reel-slide]');
        if (!video || !slide) return;

        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        canvas.width = 22;
        canvas.height = 22;

        const setAmbient = (r, g, b) => {
            const bright = (v) => Math.min(255, Math.round(v * 1.2) + 26);
            const deep = (v) => Math.max(0, Math.round(v * 0.85));
            slide.style.setProperty('--ambient-primary', `rgba(${bright(r)}, ${bright(g)}, ${bright(b)}, .50)`);
            slide.style.setProperty('--ambient-secondary', `rgba(${deep(r)}, ${deep(g)}, ${deep(b)}, .34)`);
        };

        const sampleAmbient = () => {
            if (video.readyState < 2 || !video.videoWidth || !video.videoHeight) return;
            try {
                ctx.drawImage(video, 0, 0, 22, 22);
                const pixels = ctx.getImageData(0, 0, 22, 22).data;
                let r = 0, g = 0, b = 0, count = 0;
                for (let i = 0; i < pixels.length; i += 4) {
                    if (pixels[i + 3] < 32) continue;
                    const lum = (pixels[i] + pixels[i + 1] + pixels[i + 2]) / 3;
                    if (lum < 16) continue;
                    r += pixels[i]; g += pixels[i + 1]; b += pixels[i + 2]; count++;
                }
                if (count) setAmbient(Math.round(r / count), Math.round(g / count), Math.round(b / count));
            } catch {}
        };

        // Sample from thumbnail first
        const thumbSrc = video.getAttribute('data-thumbnail');
        if (thumbSrc) {
            const img = new Image();
            img.onload = () => {
                try {
                    ctx.drawImage(img, 0, 0, 22, 22);
                    const px = ctx.getImageData(0, 0, 22, 22).data;
                    let r = 0, g = 0, b = 0, count = 0;
                    for (let i = 0; i < px.length; i += 4) {
                        const lum = (px[i] + px[i + 1] + px[i + 2]) / 3;
                        if (px[i + 3] < 32 || lum < 16) continue;
                        r += px[i]; g += px[i + 1]; b += px[i + 2]; count++;
                    }
                    if (count) setAmbient(Math.round(r / count), Math.round(g / count), Math.round(b / count));
                } catch {}
            };
            img.src = thumbSrc;
        }

        video.addEventListener('loadeddata', sampleAmbient);
        video.addEventListener('timeupdate', () => {
            const now = Date.now();
            const last = Number(video.dataset.ambientTick || 0);
            if (now - last < 1300) return;
            video.dataset.ambientTick = String(now);
            sampleAmbient();
        });
    });
    </script>
</x-layout>
