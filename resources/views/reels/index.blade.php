<x-layout title="Reels">
    <div class="px-2 md:px-0">
        <div class="mb-4 sticky top-3 z-20 flex items-center justify-between gap-3">
            <div
                class="inline-flex items-center gap-1 rounded-full border border-white/15 bg-slate-900/70 p-1 backdrop-blur-md">
                <a href="{{ route('reels.index', ['filter' => 'for-you']) }}"
                    class="rounded-full px-4 py-2 text-xs font-bold transition {{ $filter === 'for-you' ? 'bg-white text-slate-900 shadow-lg' : 'text-slate-300 hover:text-white' }}">
                    {{ __('ui.for_you') }}
                </a>
                <a href="{{ route('reels.index', ['filter' => 'following']) }}"
                    class="rounded-full px-4 py-2 text-xs font-bold transition {{ $filter === 'following' ? 'bg-white text-slate-900 shadow-lg' : 'text-slate-300 hover:text-white' }}">
                    {{ __('ui.following') }}
                </a>
            </div>

            <a href="{{ route('reels.create') }}"
                class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 px-4 py-2 text-xs font-bold text-white shadow-lg shadow-pink-500/30">
                <i class="fas fa-plus"></i>
                <span>{{ __('ui.new_reel') }}</span>
            </a>
        </div>

        @if ($reels->isEmpty())
            <div class="rounded-3xl border border-white/15 bg-slate-900/60 p-8 text-center text-slate-200">
                <div class="mx-auto mb-3 grid h-14 w-14 place-items-center rounded-2xl bg-white/10">
                    <i class="fas fa-film text-xl"></i>
                </div>
                <h2 class="text-xl font-bold">{{ __('ui.no_reels_available') }}</h2>
                <p class="mt-1 text-sm text-slate-300">{{ __('ui.publish_first_reel_desc') }}</p>
                <a href="{{ route('reels.create') }}"
                    class="mt-4 inline-flex rounded-full bg-gradient-to-r from-orange-500 to-pink-500 px-4 py-2 text-sm font-semibold text-white">{{ __('ui.create_reel') }}</a>
            </div>
        @else
            <div id="reelsFeed" class="h-[calc(100vh-220px)] min-h-[540px] overflow-y-auto p-2 snap-y snap-mandatory"
                data-reels-feed>
                @foreach ($reels as $index => $reel)
                    @include('reels.partials.reel-item', ['reel' => $reel, 'reelIndex' => $index])
                @endforeach
                <div data-infinite-scroll-sentinel class="h-4"></div>
            </div>

        @endif

        <div id="reelCommentsDrawer" class="fixed inset-0 z-[120] hidden justify-end" aria-hidden="true" inert
            hidden>
            <div class="absolute inset-0 bg-slate-950/60 backdrop-blur-[2px]" data-action="close-comments"></div>
            <aside
                class="relative h-full w-[min(94vw,420px)] border-l border-slate-200/50 bg-white text-slate-900 shadow-[-18px_0_45px_rgba(2,6,23,0.18)] dark:border-slate-600/40 dark:bg-slate-900 dark:text-slate-200 flex flex-col"
                role="dialog" aria-modal="true" aria-labelledby="drawerAuthorName">
                <header class="flex items-center justify-between gap-2 border-b border-slate-300/40 p-3.5">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <img src="{{ asset('storage/images/def-avatar.png') }}" alt="Autore"
                            id="drawerAuthorAvatar" class="h-[34px] w-[34px] rounded-full object-cover">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white truncate"
                                id="drawerAuthorName">{{ __('ui.comments') }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('ui.reel_discussion') }}</p>
                        </div>
                    </div>
                    <button type="button" class="h-[34px] w-[34px] rounded-full bg-slate-300/30 dark:bg-slate-600/30"
                        data-action="close-comments" aria-label="{{ __('ui.close_comments') }}">
                        <i class="fas fa-times"></i>
                    </button>
                </header>

                <div class="flex-1 overflow-y-auto p-3.5 space-y-3" id="drawerCommentsList"></div>

                <form id="drawerCommentForm" method="POST"
                    class="flex items-center gap-2 border-t border-slate-300/40 p-3">
                    @csrf
                    <input type="text" name="content" id="drawerCommentInput" maxlength="500"
                        data-facebook-emoji-input
                        data-facebook-emoji-placeholder="{{ __('ui.add_comment') }}"
                        class="flex-1 rounded-full border border-slate-300/60 bg-slate-50 px-3 py-2 text-sm outline-none dark:border-slate-600 dark:bg-slate-800"
                        placeholder="{{ __('ui.add_comment') }}" required>
                    <button type="submit"
                        class="rounded-full bg-gradient-to-r from-orange-500 to-pink-500 px-3 py-2 text-xs font-bold text-white">{{ __('ui.send') }}</button>
                </form>
            </aside>
        </div>
    </div>

    <script>
        (function() {
            const feed = document.querySelector('[data-reels-feed]');
            if (!feed) return;

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const commentsDrawer = document.getElementById('reelCommentsDrawer');
            const commentsList = document.getElementById('drawerCommentsList');
            const commentForm = document.getElementById('drawerCommentForm');
            const commentInput = document.getElementById('drawerCommentInput');
            const drawerAuthorName = document.getElementById('drawerAuthorName');
            const drawerAuthorAvatar = document.getElementById('drawerAuthorAvatar');
            let activeCommentSlide = null;
            let activeIndex = 0;
            let lastDrawerTrigger = null;
            const ambientCanvas = document.createElement('canvas');
            const ambientCtx = ambientCanvas.getContext('2d', {
                willReadFrequently: true
            });
            ambientCanvas.width = 22;
            ambientCanvas.height = 22;

            const getSlides = () => Array.from(feed.querySelectorAll('[data-reel-slide]'));
            const getVideos = () => Array.from(feed.querySelectorAll('[data-reel-video]'));

            const setAmbient = (slide, r, g, b) => {
                if (!slide) return;
                const bright = (v) => Math.min(255, Math.round(v * 1.2) + 26);
                const deep = (v) => Math.max(0, Math.round(v * 0.85));
                slide.style.setProperty('--ambient-primary', `rgba(${bright(r)}, ${bright(g)}, ${bright(b)}, .50)`);
                slide.style.setProperty('--ambient-secondary', `rgba(${deep(r)}, ${deep(g)}, ${deep(b)}, .34)`);
            };

            const sampleAmbient = (video) => {
                if (!video || !ambientCtx) return;
                if (video.readyState < 2 || !video.videoWidth || !video.videoHeight) return;
                const slide = video.closest('[data-reel-slide]');
                if (!slide) return;

                try {
                    ambientCtx.drawImage(video, 0, 0, ambientCanvas.width, ambientCanvas.height);
                    const pixels = ambientCtx.getImageData(0, 0, ambientCanvas.width, ambientCanvas.height).data;
                    let r = 0;
                    let g = 0;
                    let b = 0;
                    let count = 0;
                    for (let i = 0; i < pixels.length; i += 4) {
                        const pr = pixels[i];
                        const pg = pixels[i + 1];
                        const pb = pixels[i + 2];
                        const alpha = pixels[i + 3];
                        if (alpha < 32) continue;
                        const lum = (pr + pg + pb) / 3;
                        if (lum < 16) continue;
                        r += pr;
                        g += pg;
                        b += pb;
                        count++;
                    }
                    if (!count) return;
                    setAmbient(slide, Math.round(r / count), Math.round(g / count), Math.round(b / count));
                } catch {}
            };

            const parseComments = (slide) => {
                const jsonEl = slide?.querySelector('[data-reel-comments-json]');
                if (!jsonEl) return [];
                try {
                    const data = JSON.parse(jsonEl.textContent || '[]');
                    return Array.isArray(data) ? data : [];
                } catch {
                    return [];
                }
            };

            const escapeHtml = (value) => String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');

            const renderComments = (comments) => {
                if (!commentsList) return;
                if (!comments.length) {
                    commentsList.innerHTML =
                        '<p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ui.no_comments_yet') }}</p>';
                    return;
                }
                commentsList.innerHTML = comments.map((comment) => `
                    <article class="flex items-start gap-2.5">
                        <img src="${escapeHtml(comment.avatar || '')}" alt="${escapeHtml(comment.username || 'User')}" class="h-[30px] w-[30px] rounded-full object-cover shrink-0">
                        <div class="min-w-0">
                            <p class="text-sm leading-[1.35]"><strong>${escapeHtml(comment.username || 'User')}</strong> ${window.facebookEmoji?.toHtml ? window.facebookEmoji.toHtml(comment.content || '') : escapeHtml(comment.content || '')}</p>
                            <small class="mt-0.5 inline-block text-[11px] text-slate-500 dark:text-slate-400">${escapeHtml(comment.created_at || '')}</small>
                        </div>
                    </article>
                `).join('');
            };

            const openCommentsDrawer = (slide, triggerEl = null) => {
                if (!commentsDrawer || !slide) return;
                activeCommentSlide = slide;
                lastDrawerTrigger = triggerEl || document.activeElement || null;
                const author = slide.dataset.author || '{{ __('ui.comments') }}';
                const avatar = slide.dataset.authorAvatar || '{{ asset('storage/images/def-avatar.png') }}';
                drawerAuthorName.textContent = author;
                drawerAuthorAvatar.src = avatar;
                commentForm.action = slide.dataset.commentStoreUrl || '';
                renderComments(parseComments(slide));
                commentsDrawer.hidden = false;
                commentsDrawer.classList.remove('hidden');
                commentsDrawer.setAttribute('aria-hidden', 'false');
                commentsDrawer.removeAttribute('inert');
                setTimeout(() => commentInput?.focus(), 0);
            };

            const closeCommentsDrawer = () => {
                if (!commentsDrawer) return;

                const activeEl = document.activeElement;
                if (activeEl && commentsDrawer.contains(activeEl) && typeof activeEl.blur === 'function') {
                    activeEl.blur();
                }
                if (lastDrawerTrigger && document.contains(lastDrawerTrigger) && typeof lastDrawerTrigger.focus ===
                    'function') {
                    lastDrawerTrigger.focus();
                } else if (feed && typeof feed.focus === 'function') {
                    feed.setAttribute('tabindex', '-1');
                    feed.focus();
                }

                commentsDrawer.classList.add('hidden');
                commentsDrawer.setAttribute('aria-hidden', 'true');
                commentsDrawer.setAttribute('inert', '');
                commentsDrawer.hidden = true;
                activeCommentSlide = null;
                lastDrawerTrigger = null;
            };

            const toggleLike = async (btn) => {
                const url = btn?.dataset.likeUrl;
                if (!url || !csrf) return;
                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                            Accept: 'application/json',
                        },
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    const icon = btn.querySelector('i');
                    const countEl = btn.querySelector('span');
                    if (icon) {
                        icon.classList.remove('far', 'fas', 'text-red-500');
                        if (data.liked) {
                            icon.classList.add('fas', 'fa-heart', 'text-red-500');
                        } else {
                            icon.classList.add('far', 'fa-heart');
                        }
                    }
                    if (countEl && typeof data.count !== 'undefined') {
                        countEl.textContent = String(data.count);
                    }
                } catch {}
            };

            const toggleSave = async (btn) => {
                const url = btn?.dataset.saveUrl;
                if (!url || !csrf) return;
                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                            Accept: 'application/json',
                        },
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.remove('far', 'fas', 'text-amber-400');
                        if (data.saved) {
                            icon.classList.add('fas', 'fa-bookmark', 'text-amber-400');
                        } else {
                            icon.classList.add('far', 'fa-bookmark');
                        }
                    }
                } catch {}
            };

            const pauseAll = () => {
                getVideos().forEach((video) => {
                    video.pause();
                    const toggle = video.closest('[data-reel-shell]')?.querySelector(
                        '[data-action="toggle-play"]');
                    if (toggle) toggle.classList.remove('hidden');
                    const icon = toggle?.querySelector('i');
                    if (icon) icon.className = 'fas fa-play';
                });
            };

            const playIndex = (index) => {
                const slides = getSlides();
                if (index < 0 || index >= slides.length) return;
                activeIndex = index;
                pauseAll();
                const video = slides[index].querySelector('[data-reel-video]');
                const toggle = slides[index].querySelector('[data-action="toggle-play"]');
                if (!video) return;
                video.muted = true;
                const playPromise = video.play();
                if (playPromise && playPromise.catch) playPromise.catch(() => {});
                if (toggle) toggle.classList.add('hidden');
                const icon = toggle?.querySelector('i');
                if (icon) icon.className = 'fas fa-pause';
                sampleAmbient(video);
                setTimeout(() => sampleAmbient(video), 180);
                updateArrows();
            };

            const goToIndex = (index) => {
                const slides = getSlides();
                if (index < 0 || index >= slides.length) return;
                slides[index].scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                playIndex(index);
            };

            const updateArrows = () => {
                const slides = getSlides();
                slides.forEach((slide, i) => {
                    const prev = slide.querySelector('[data-action="prev-reel"]');
                    const next = slide.querySelector('[data-action="next-reel"]');
                    if (prev) prev.classList.toggle('hidden', i <= 0);
                    if (next) next.classList.toggle('hidden', i >= slides.length - 1);
                });
            };

            const observer = new IntersectionObserver((entries) => {
                let best = null;
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    if (!best || entry.intersectionRatio > best.intersectionRatio) best = entry;
                });
                if (!best) return;
                const idx = Number(best.target.dataset.reelIndex || 0);
                playIndex(idx);
            }, {
                root: feed,
                threshold: [0.55, 0.7, 0.9]
            });

            const initSlide = (slide, index) => {
                observer.observe(slide);

                const prevBtn = slide.querySelector('[data-action="prev-reel"]');
                const nextBtn = slide.querySelector('[data-action="next-reel"]');
                const toggle = slide.querySelector('[data-action="toggle-play"]');
                const video = slide.querySelector('[data-reel-video]');

                prevBtn?.addEventListener('click', () => goToIndex(index - 1));
                nextBtn?.addEventListener('click', () => goToIndex(index + 1));

                // Extract ambient color from thumbnail poster before video loads
                const thumbUrl = slide.dataset.thumbnail;
                if (thumbUrl) {
                    const img = new Image();
                    img.onload = () => {
                        if (!ambientCtx) return;
                        try {
                            ambientCtx.drawImage(img, 0, 0, ambientCanvas.width, ambientCanvas.height);
                            const px = ambientCtx.getImageData(0, 0, ambientCanvas.width, ambientCanvas.height).data;
                            let r = 0, g = 0, b = 0, count = 0;
                            for (let i = 0; i < px.length; i += 4) {
                                const lum = (px[i] + px[i + 1] + px[i + 2]) / 3;
                                if (px[i + 3] < 32 || lum < 16) continue;
                                r += px[i]; g += px[i + 1]; b += px[i + 2]; count++;
                            }
                            if (count) setAmbient(slide, Math.round(r / count), Math.round(g / count), Math.round(b / count));
                        } catch {}
                    };
                    img.src = thumbUrl;
                }

                video?.addEventListener('loadeddata', () => sampleAmbient(video));
                video?.addEventListener('timeupdate', () => {
                    const now = Date.now();
                    const last = Number(video.dataset.ambientTick || 0);
                    if (now - last < 1300) return;
                    video.dataset.ambientTick = String(now);
                    sampleAmbient(video);
                });

                toggle?.addEventListener('click', () => {
                    if (!video) return;
                    if (video.paused) {
                        const p = video.play();
                        if (p && p.catch) p.catch(() => {});
                        toggle.classList.add('hidden');
                        const icon = toggle.querySelector('i');
                        if (icon) icon.className = 'fas fa-pause';
                    } else {
                        video.pause();
                        toggle.classList.remove('hidden');
                        const icon = toggle.querySelector('i');
                        if (icon) icon.className = 'fas fa-play';
                    }
                });
            };

            getSlides().forEach((slide, index) => initSlide(slide, index));

            feed.addEventListener('click', (event) => {
                const likeBtn = event.target.closest('[data-action="toggle-like"]');
                if (likeBtn) {
                    event.preventDefault();
                    toggleLike(likeBtn);
                    return;
                }

                const saveBtn = event.target.closest('[data-action="toggle-save"]');
                if (saveBtn) {
                    event.preventDefault();
                    toggleSave(saveBtn);
                    return;
                }

                const openCommentsBtn = event.target.closest('[data-action="open-comments"]');
                if (openCommentsBtn) {
                    event.preventDefault();
                    const slide = openCommentsBtn.closest('[data-reel-slide]');
                    openCommentsDrawer(slide, openCommentsBtn);
                }
            });

            commentsDrawer?.addEventListener('click', (event) => {
                const closeBtn = event.target.closest('[data-action="close-comments"]');
                if (closeBtn) closeCommentsDrawer();
            });

            commentForm?.addEventListener('submit', (event) => {
                event.preventDefault();
                if (!activeCommentSlide || !commentInput?.value.trim()) return;
                const content = commentInput.value.trim();
                const url = commentForm.action || activeCommentSlide.dataset.commentStoreUrl || '';
                if (!url || !csrf) return;

                const submitBtn = commentForm.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.disabled = true;
                commentInput.setAttribute('readonly', 'readonly');

                fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'X-Requested-With': 'XMLHttpRequest',
                            Accept: 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            content
                        }),
                    })
                    .then((res) => {
                        if (!res.ok) return Promise.reject(res);
                        return res.json();
                    })
                    .then((data) => {
                        const comment = data?.comment;
                        if (!comment) return;

                        const jsonEl = activeCommentSlide.querySelector('[data-reel-comments-json]');
                        const current = parseComments(activeCommentSlide);
                        current.unshift(comment);
                        if (jsonEl) jsonEl.textContent = JSON.stringify(current.slice(0, 20));
                        renderComments(current.slice(0, 20));

                        const commentCount = Number(data?.comments_count ?? current.length);
                        const countEl = activeCommentSlide.querySelector(
                            '[data-action="open-comments"] span');
                        if (countEl) countEl.textContent = String(commentCount);

                        commentInput.value = '';
                    })
                    .catch(async (errorRes) => {
                        if (errorRes?.json) {
                            try {
                                const err = await errorRes.json();
                                alert(err?.message || '{{ __('ui.error_sending_comment') }}');
                                return;
                            } catch {}
                        }
                        alert('{{ __('ui.error_sending_comment') }}');
                    })
                    .finally(() => {
                        if (submitBtn) submitBtn.disabled = false;
                        commentInput.removeAttribute('readonly');
                        commentInput.focus();
                    });
            });

            document.addEventListener('keydown', (event) => {
                const slides = getSlides();
                if (!slides.length) return;
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    goToIndex(Math.min(slides.length - 1, activeIndex + 1));
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    goToIndex(Math.max(0, activeIndex - 1));
                } else if (event.key === 'Escape') {
                    closeCommentsDrawer();
                }
            });

            // Infinite scroll
            const sentinel = document.querySelector('[data-infinite-scroll-sentinel]');
            if (sentinel) {
                const filter = new URLSearchParams(window.location.search).get('filter') || 'for-you';
                let loadingMore = false;
                let currentPage = 1;
                let hasMore = true;

                const loadMoreObserver = new IntersectionObserver(async (entries) => {
                    if (!entries[0]?.isIntersecting || loadingMore || !hasMore) return;
                    loadingMore = true;
                    currentPage++;

                    try {
                        const res = await fetch(
                            `/api/reels/load-more?page=${currentPage}&filter=${filter}`, {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    Accept: 'application/json',
                                },
                            }
                        );
                        if (!res.ok) { loadingMore = false; return; }
                        const data = await res.json();
                        if (!data.html) { hasMore = false; loadingMore = false; return; }

                        const temp = document.createElement('div');
                        temp.innerHTML = data.html;
                        const newSlides = Array.from(temp.querySelectorAll('[data-reel-slide]'));

                        let baseIndex = getSlides().length;
                        newSlides.forEach((slide) => {
                            slide.dataset.reelIndex = String(baseIndex);
                            feed.insertBefore(slide, sentinel);
                            initSlide(slide, baseIndex);
                            baseIndex++;
                        });

                        updateArrows();
                        hasMore = data.has_more ?? false;
                    } catch {}
                    loadingMore = false;
                }, { root: feed, rootMargin: '400px' });

                loadMoreObserver.observe(sentinel);
            }

            updateArrows();
            playIndex(0);
        })();

        function shareReel(id) {
            const url = '{{ route('reels.show', ['post' => '__REEL__']) }}'.replace('__REEL__', id);
            if (navigator.share) {
                navigator.share({
                    title: 'Reel',
                    url
                }).catch(() => {});
                return;
            }
            navigator.clipboard?.writeText(url).then(() => {
                alert('Link copiato negli appunti');
            }).catch(() => {
                alert('{{ __('ui.copy_link_failed') }}');
            });
        }
    </script>
</x-layout>
