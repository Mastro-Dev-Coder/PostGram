const globalMediaReady = Object.create(null);
const globalMediaPreview = Object.create(null);
const globalMediaSrc = Object.create(null);

const storyIcons = {
  play: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M7 5.5v13l11-6.5L7 5.5Z" fill="currentColor"/></svg>',
  pause: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M7 5h4v14H7V5Zm6 0h4v14h-4V5Z" fill="currentColor"/></svg>',
  volumeOn: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M4 9v6h4l5 4V5L8 9H4Z" fill="currentColor"/><path d="M16 9a4 4 0 0 1 0 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M18.5 7.5a7 7 0 0 1 0 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.6"/></svg>',
  volumeOff: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M4 9v6h4l5 4V5L8 9H4Z" fill="currentColor"/><path d="M16 9l4 4m0-4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>'
};

function setStoryIcon(el, svg) {
  if (!el) return;
  el.innerHTML = svg;
}

function esc(text) {
  return String(text ?? '').replace(/[&<>\"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
}

function timeAgo(dateStr) {
  const d = new Date(dateStr);
  if (Number.isNaN(d.getTime())) return '';
  const diff = Math.floor((Date.now() - d.getTime()) / 1000);
  if (diff < 60) return 'adesso';
  if (diff < 3600) return `${Math.floor(diff / 60)}m fa`;
  if (diff < 86400) return `${Math.floor(diff / 3600)}h fa`;
  return `${Math.floor(diff / 86400)}g fa`;
}

class StoryViewerController {
  constructor(root) {
    this.root = root;
    this.viewerId = root.dataset.viewerId || '';
    this.baseDuration = Number(root.dataset.duration || 15000);
    this.duration = this.baseDuration;
    this.currentIndex = Number(root.dataset.currentIndex || 0);
    this.totalStories = Number(root.dataset.totalStories || 0);
    this.storyId = Number(root.dataset.storyId || 0);
    this.audioId = root.dataset.audioId || '';
    this.deleteUrl = root.dataset.deleteUrl || '';
    this.likeUrlTemplate = root.dataset.likeUrlTemplate || '';
    this.replyUrlTemplate = root.dataset.replyUrlTemplate || '';
    this.viewUrlTemplate = root.dataset.viewUrlTemplate || '';
    this.csrf = root.dataset.csrf || '';

    this.started = false;
    this.paused = false;
    this.transitioning = false;
    this.startTime = null;
    this.animationId = null;
    this.audioEnabled = true;
    this.audioBlocked = false;
    this.cubeAnimMs = 520;
    this.cubeLeaveMs = 280;
    this.groupAnimMs = 320;
    this.viewedSent = new Set();
    this.queueMeta = this.getQueueMeta();
    this.swipeStartX = 0;
    this.swipeStartY = 0;
    this.swipeDeltaX = 0;
    this.swiping = false;
    this.swipeActive = false;
    this.currentBarWidth = 0;

    this.stories = this.readStories();

    this.onClick = this.onClick.bind(this);
    this.onResize = this.onResize.bind(this);
    this.onKeyDown = this.onKeyDown.bind(this);
    this.onSwipeStart = this.onSwipeStart.bind(this);
    this.onSwipeMove = this.onSwipeMove.bind(this);
    this.onSwipeEnd = this.onSwipeEnd.bind(this);
    this.onWheel = this.onWheel.bind(this);

    this.root.addEventListener('click', this.onClick);
    window.addEventListener('resize', this.onResize, { passive: true });
    document.addEventListener('keydown', this.onKeyDown);
    this.root.addEventListener('touchstart', this.onSwipeStart, { passive: true });
    this.root.addEventListener('touchmove', this.onSwipeMove, { passive: true });
    this.root.addEventListener('touchend', this.onSwipeEnd, { passive: true });
    this.root.addEventListener('mousedown', this.onSwipeStart);
    document.addEventListener('wheel', this.onWheel, { passive: false });
    this.onSwipeMouseMove = this.onSwipeMove.bind(this);
    this.onSwipeMouseUp = this.onSwipeEnd.bind(this);

    this.preloadAllStoriesMedia();
    this.renderCurrentStory();
    this.renderGroupStrip();
    this.renderSideGroupCards();
    this.updateSideWalls();
    this.syncCubeDepth();
    this.warmCubeFaces();
    this.playEnter3d();
    this.startProgress();
    this.markViewed(this.currentStory());
    this.setPauseButtonState(false);
    this.syncAudioIcon();
  }

  destroy() {
    this.root.removeEventListener('click', this.onClick);
    window.removeEventListener('resize', this.onResize);
    document.removeEventListener('keydown', this.onKeyDown);
    this.root.removeEventListener('touchstart', this.onSwipeStart);
    this.root.removeEventListener('touchmove', this.onSwipeMove);
    this.root.removeEventListener('touchend', this.onSwipeEnd);
    this.root.removeEventListener('mousedown', this.onSwipeStart);
    document.removeEventListener('wheel', this.onWheel);
    document.removeEventListener('mousemove', this.onSwipeMouseMove);
    document.removeEventListener('mouseup', this.onSwipeMouseUp);
    if (this.animationId) cancelAnimationFrame(this.animationId);
  }

  readStories() {
    const el = this.root.querySelector('[data-story-items]');
    if (!el) return [];
    try {
      const data = JSON.parse(el.textContent || '[]');
      return Array.isArray(data) ? data : [];
    } catch {
      return [];
    }
  }

  currentStory() {
    return this.stories[this.currentIndex] || null;
  }

  storyMediaSrc(story) {
    if (!story || !story.id) return { type: null, src: '' };
    const cached = globalMediaSrc[story.id];
    if (cached) return cached;

    const list = this.root.querySelector('[data-story-preload-list]');
    if (list) {
      const vid = list.querySelector(`[data-preload-story-id="${story.id}"][data-preload-type="video"]`);
      if (vid) {
        const out = { type: 'video', src: vid.dataset.preloadSrc || '' };
        globalMediaSrc[story.id] = out;
        return out;
      }
      const img = list.querySelector(`[data-preload-story-id="${story.id}"][data-preload-type="image"]`);
      if (img) {
        const out = { type: 'image', src: img.dataset.preloadSrc || '' };
        globalMediaSrc[story.id] = out;
        return out;
      }
    }

    return { type: null, src: '' };
  }

  preloadAllStoriesMedia() {
    this.stories.forEach((story) => {
      const media = this.storyMediaSrc(story);
      if (!story?.id || !media.src || globalMediaReady[story.id]) return;

      if (media.type === 'image') {
        const img = new Image();
        img.onload = () => {
          globalMediaReady[story.id] = true;
        };
        img.onerror = () => {
          globalMediaReady[story.id] = true;
        };
        img.src = media.src;
        return;
      }

      if (media.type === 'video') {
        const video = document.createElement('video');
        video.src = media.src;
        video.muted = true;
        video.playsInline = true;
        video.preload = 'auto';

        const done = () => {
          globalMediaReady[story.id] = true;
        };

        const capture = () => {
          try {
            if ((video.currentTime || 0) < 0.08) video.currentTime = 0.08;
          } catch {}
          requestAnimationFrame(() => {
            this.captureVideoPreview(video, null, story.id).finally(done);
          });
        };

        video.addEventListener('loadeddata', capture, { once: true });
        video.addEventListener('canplay', capture, { once: true });
        video.addEventListener('error', done, { once: true });
        try {
          video.load();
          const p = video.play();
          if (p && p.catch) p.catch(() => {});
        } catch {
          done();
        }
      }
    });
  }

  onResize() {
    this.syncCubeDepth();
  }

  onKeyDown(event) {
    if (event.key === 'Escape') {
      event.preventDefault();
      this.closeViewer();
    } else if (event.key === 'ArrowLeft') {
      event.preventDefault();
      this.goPrev();
    } else if (event.key === 'ArrowRight') {
      event.preventDefault();
      this.goNext();
    }
  }

  onSwipeStart(event) {
    const pos = event.touches ? event.touches[0] : event;
    this.swipeStartX = pos.clientX;
    this.swipeStartY = pos.clientY;
    this.swipeDeltaX = 0;
    this.swipeActive = true;
    this.swiping = false;

    if (event.type === 'mousedown') {
      document.addEventListener('mousemove', this.onSwipeMouseMove);
      document.addEventListener('mouseup', this.onSwipeMouseUp);
    }
  }

  onSwipeMove(event) {
    if (!this.swipeActive) return;
    const pos = event.touches ? event.touches[0] : event;
    const dx = pos.clientX - this.swipeStartX;
    const dy = pos.clientY - this.swipeStartY;

    if (!this.swiping && Math.abs(dx) > 10 && Math.abs(dx) > Math.abs(dy) * 1.5) {
      this.swiping = true;
      this.paused = true;
      this.pauseAudio();
      this.setPauseButtonState(true);
      const bar = this.root.querySelector(`[data-progress-index="${this.currentIndex}"]`);
      if (bar) this.currentBarWidth = parseFloat(bar.style.width) || 0;
    }

    if (this.swiping) {
      this.swipeDeltaX = dx;
      const card = this.getStoryCard();
      if (card) {
        const maxMove = card.offsetWidth * 0.35;
        const offset = Math.max(-maxMove, Math.min(maxMove, dx * 0.5));
        card.style.transition = 'none';
        card.style.transform = `translateX(${offset}px) scale(${1 - Math.abs(offset) / (card.offsetWidth * 2)})`;
        card.style.opacity = 1 - Math.abs(offset) / (card.offsetWidth * 0.7);
      }
    }
  }

  onSwipeEnd(event) {
    if (!this.swipeActive) return;
    this.swipeActive = false;

    if (event.type === 'mouseup') {
      document.removeEventListener('mousemove', this.onSwipeMouseMove);
      document.removeEventListener('mouseup', this.onSwipeMouseUp);
    }

    const card = this.getStoryCard();
    if (card) {
      card.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
      card.style.transform = '';
      card.style.opacity = '';
    }

    if (this.swiping) {
      const threshold = 60;
      if (this.swipeDeltaX < -threshold) {
        this.goNext();
      } else if (this.swipeDeltaX > threshold) {
        this.goPrev();
      } else if (this.paused) {
        this.paused = false;
        this.setPauseButtonState(false);
        const bar = this.root.querySelector(`[data-progress-index="${this.currentIndex}"]`);
        if (bar) {
          this.startTime = Date.now() - ((this.currentBarWidth || 0) / 100 * this.duration);
          this.animate();
        }
        this.playAudio(false);
      }
      this.swiping = false;
    }
    this.swipeDeltaX = 0;
  }

  onWheel(event) {
    event.preventDefault();
    if (this.swiping || this.transitioning) return;
    const delta = Math.abs(event.deltaX) > Math.abs(event.deltaY) ? event.deltaX : event.deltaY;
    if (delta > 20) {
      this.goNext();
    } else if (delta < -20) {
      this.goPrev();
    }
  }

  onClick(event) {
    const btn = event.target.closest('[data-action]');
    if (!btn || !this.root.contains(btn)) return;
    const action = btn.dataset.action;

    if (action === 'toggle-pause') return this.togglePause();
    if (action === 'toggle-audio') return this.toggleAudio();
    if (action === 'change-speed') return this.changeSpeed();
    if (action === 'open-viewers') return this.openViewersModal();
    if (action === 'close-viewers') return this.closeViewersModal();
    if (action === 'open-delete') return this.openDeleteModal();
    if (action === 'close-delete') return this.closeDeleteModal();
    if (action === 'delete-story') return this.deleteStory();
    if (action === 'go-next') return this.goNext();
    if (action === 'go-prev') return this.goPrev();
    if (action === 'close-viewer') return this.closeViewer();
    if (action === 'toggle-like') return this.toggleLike();
    if (action === 'send-reply') return this.sendReply();
    if (action === 'open-group') return this.openGroup(btn);
  }

  getStoryCard() {
    return this.root.querySelector('[data-story-card]');
  }

  getCubeStack() {
    return this.root.querySelector('[data-cube-stack]');
  }

  syncCubeDepth() {
    const stack = this.getCubeStack();
    const card = this.getStoryCard();
    if (!stack || !card) return;
    const width = card.getBoundingClientRect().width || 0;
    const depth = Math.max(120, Math.min(220, Math.round(width / 2)));
    stack.style.setProperty('--cube-depth', `${depth}px`);
  }

  setWallPreview(wall, src) {
    if (!wall || !src) return;
    const preview = wall.querySelector('[data-cube-preview]');
    if (!preview) return;
    preview.src = src;
    preview.classList.remove('hidden');
  }

  captureVideoPreview(video, wall, storyId) {
    return new Promise((resolve) => {
      try {
        const vw = video.videoWidth || 0;
        const vh = video.videoHeight || 0;
        if (!vw || !vh) return resolve(false);
        const canvas = document.createElement('canvas');
        canvas.width = vw;
        canvas.height = vh;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, vw, vh);
        const dataUrl = canvas.toDataURL('image/jpeg', 0.78);
        if (!dataUrl || dataUrl === 'data:,') return resolve(false);
        globalMediaPreview[storyId] = dataUrl;
        if (wall) this.setWallPreview(wall, dataUrl);
        resolve(true);
      } catch {
        resolve(false);
      }
    });
  }

  renderWall(wall, story) {
    if (!wall) return;
    const shade = '<div class="story-cube-wall-shade"></div>';
    if (!story) {
      wall.dataset.storyId = '0';
      wall.innerHTML = `<div class="absolute inset-0 w-full h-full bg-black/80"></div>${shade}`;
      return;
    }

    wall.dataset.storyId = String(story.id);
    const media = this.storyMediaSrc(story);

    if (media.type === 'video' && media.src) {
      const preview = globalMediaPreview[story.id] || '';
      wall.innerHTML = `
        <video src="${esc(media.src)}" class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline preload="auto" data-cube-media></video>
        <img alt="Anteprima" class="absolute inset-0 w-full h-full object-cover ${preview ? '' : 'hidden'}" data-cube-preview ${preview ? `src="${esc(preview)}"` : ''}>
        ${shade}`;
      return;
    }

    if (media.type === 'image' && media.src) {
      wall.innerHTML = `<img src="${esc(media.src)}" alt="Story" class="absolute inset-0 w-full h-full object-cover" data-cube-media>${shade}`;
      return;
    }

    wall.innerHTML = `<div class="absolute inset-0 w-full h-full bg-gradient-to-br from-orange-500 via-pink-500 to-purple-600"></div>${shade}`;
  }

  updateSideWalls() {
    const prev = this.currentIndex > 0 ? this.stories[this.currentIndex - 1] : null;
    const next = this.currentIndex < this.stories.length - 1 ? this.stories[this.currentIndex + 1] : null;
    this.renderWall(this.root.querySelector('.story-cube-wall-prev'), prev);
    this.renderWall(this.root.querySelector('.story-cube-wall-next'), next);
  }

  getQueueMeta() {
    return Array.isArray(window.__storyQueueGroupsMeta) ? window.__storyQueueGroupsMeta : [];
  }

  idsEqual(a, b) {
    if (!Array.isArray(a) || !Array.isArray(b) || a.length !== b.length) return false;
    const an = [...a].map((id) => Number(id)).filter(Boolean).sort((x, y) => x - y);
    const bn = [...b].map((id) => Number(id)).filter(Boolean).sort((x, y) => x - y);
    if (an.length !== bn.length) return false;
    return an.every((id, i) => id === bn[i]);
  }

  getActiveQueueIndex() {
    const groups = this.getQueueMeta();
    if (!groups.length) return -1;
    const currentIds = this.stories.map((s) => Number(s?.id)).filter(Boolean);
    const idx = groups.findIndex((group) => this.idsEqual(group?.ids || [], currentIds));
    if (idx >= 0) {
      window.__storyQueueActiveIndex = idx;
      return idx;
    }

    const currentStoryId = Number(this.currentStory()?.id || 0);
    if (currentStoryId) {
      const containsIdx = groups.findIndex((group) => Array.isArray(group?.ids) && group.ids.map((id) => Number(id)).includes(currentStoryId));
      if (containsIdx >= 0) {
        window.__storyQueueActiveIndex = containsIdx;
        return containsIdx;
      }
    }

    const raw = Number(window.__storyQueueActiveIndex ?? -1);
    return raw >= 0 && raw < groups.length ? raw : -1;
  }

  openGroup(btn) {
    if (!btn || typeof window.openUserStories !== 'function') return;
    const targetIndex = Number(btn.dataset.groupIndex ?? -1);
    const activeIndex = this.getActiveQueueIndex();
    const direction = targetIndex >= 0 && activeIndex >= 0 && targetIndex < activeIndex ? 'back' : 'forward';
    if (targetIndex >= 0 && activeIndex >= 0) window.__storyCubeDir = direction;
    const raw = btn.dataset.groupIds || '';
    const ids = raw.split(',').map((v) => Number(v.trim())).filter(Boolean);
    if (!ids.length) return;
    this.transitionToGroup(direction, ids);
  }

  renderGroupStrip() {
    const strip = this.root.querySelector('[data-group-strip]');
    if (!strip) return;
    this.queueMeta = this.getQueueMeta();
    const groups = this.queueMeta;
    if (!Array.isArray(groups) || groups.length <= 1) {
      strip.innerHTML = '';
      return;
    }

    const active = this.getActiveQueueIndex();
    strip.innerHTML = groups.map((group, idx) => {
      const ids = Array.isArray(group?.ids) ? group.ids : [];
      const isActive = idx === active;
      const avatar = group?.avatar || '';
      const label = group?.label || 'Stories';
      return `<button type="button" data-action="open-group" data-group-index="${idx}" data-group-ids="${ids.join(',')}" class="flex items-center gap-2 px-2 py-1.5 rounded-xl border ${isActive ? 'border-white/80 bg-white/25' : 'border-white/30 bg-black/30'} text-white/95 backdrop-blur-sm shrink-0"><img src="${esc(avatar)}" class="w-6 h-6 rounded-full object-cover border border-white/40" alt="${esc(label)}"><span class="text-xs font-medium max-w-[90px] truncate">${esc(label)}</span></button>`;
    }).join('');
  }

  renderSideGroupCards() {
    const prevSlot = this.root.querySelector('[data-side-group-prev]');
    const nextSlot = this.root.querySelector('[data-side-group-next]');
    if (!prevSlot && !nextSlot) return;

    this.queueMeta = this.getQueueMeta();
    const groups = this.queueMeta;
    const active = this.getActiveQueueIndex();

    const prevGroups = active > 0 ? [groups[active - 1]] : [];
    const nextGroups = active >= 0 && active < groups.length - 1 ? [groups[active + 1]] : [];

    if (prevSlot) {
      prevSlot.innerHTML = prevGroups.map((group, i) => this.renderSideGroupCard(group, active - 1 - i, 'back', i)).join('');
    }
    if (nextSlot) {
      nextSlot.innerHTML = nextGroups.map((group, i) => this.renderSideGroupCard(group, active + 1 + i, 'forward', i)).join('');
    }
  }

  renderSideGroupCard(group, index, dir, depth = 0) {
    if (!group || !Array.isArray(group?.ids) || !group.ids.length || index < 0) return '';
    const avatar = group?.avatar || '';
    const previewType = (group?.previewType || 'image') === 'video' ? 'video' : 'image';
    const previewSrc = group?.previewSrc || avatar || '';
    const username = (group?.label || '').trim();
    const depthScale = Math.max(0.78, 0.92 - (depth * 0.08));
    const xOffset = dir === 'back' ? -(6 + depth * 6) : (6 + depth * 6);
    const cardTransform = `transform: translateX(${xOffset}px) scale(${depthScale});`;
    const mediaMarkup = previewSrc
      ? (previewType === 'video'
        ? `<video src="${esc(previewSrc)}" class="w-full h-full object-cover" autoplay muted loop playsinline preload="metadata"></video>`
        : `<img src="${esc(previewSrc)}" alt="${esc(username)}" class="w-full h-full object-cover">`)
      : '<div class="w-full h-full bg-gradient-to-br from-slate-700 via-slate-800 to-slate-900"></div>';

    return `<button type="button" data-action="open-group" data-group-index="${index}" data-group-ids="${group.ids.join(',')}" class="group relative w-[110px] sm:w-[145px] lg:w-[175px] rounded-2xl text-left text-white shadow-xl transition-transform hover:scale-[1.02]" style="${cardTransform}">
      <div class="relative w-full aspect-[9/16] rounded-2xl overflow-hidden border border-white/20 bg-[#111318]">
        ${mediaMarkup}
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
        <div class="absolute left-2 right-2 bottom-2 flex items-center gap-2">
          <div class="w-7 h-7 rounded-full p-[2px] bg-gradient-to-br from-fuchsia-500 via-orange-400 to-yellow-300 shrink-0">
            <div class="w-full h-full rounded-full overflow-hidden bg-black/70">
              ${avatar ? `<img src="${esc(avatar)}" alt="${esc(username)}" class="w-full h-full object-cover">` : '<div class="w-full h-full bg-slate-700"></div>'}
            </div>
          </div>
          <span class="text-[11px] font-semibold truncate text-white">${esc(username || '...')}</span>
        </div>
      </div>
    </button>`;
  }

  transitionToGroup(direction, storyIds) {
    if (!Array.isArray(storyIds) || !storyIds.length || typeof window.openUserStories !== 'function') return;
    if (this.transitioning) return;
    this.transitioning = true;
    this.paused = true;
    this.pauseAudio();
    window.__storyCubeDir = direction === 'back' ? 'back' : 'forward';

    const scene = this.root.querySelector('.story-cube-scene');
    if (scene) {
      scene.classList.remove('story-group-shift-forward', 'story-group-shift-back');
      // Force reflow so animation can replay reliably on quick changes.
      // eslint-disable-next-line no-unused-expressions
      scene.offsetHeight;
      scene.classList.add(direction === 'back' ? 'story-group-shift-back' : 'story-group-shift-forward');
    }

    setTimeout(() => {
      this.transitioning = false;
      if (scene) scene.classList.remove('story-group-shift-forward', 'story-group-shift-back');
      window.openUserStories(storyIds);
    }, this.groupAnimMs);
  }

  renderCurrentStory() {
    const story = this.currentStory();
    if (!story) return;

    this.storyId = Number(story.id || 0);
    this.audioId = `story-audio-${this.storyId}`;
    this.duration = (Number(story.duration || 15) * 1000);

    const card = this.getStoryCard();
    if (!card) return;

    const media = this.storyMediaSrc(story);
    const drawData = this.safeObj(story.draw_data);
    const templateBg = drawData._background || '';
    const noteBg = story.note_background || '';
    const effectiveBg = templateBg || noteBg;
    let mediaHtml = effectiveBg
      ? `<div class="absolute inset-0 w-full h-full rounded-[1.2rem]" style="background:${this.safeCss(effectiveBg)}"></div>`
      : '<div class="absolute inset-0 w-full h-full rounded-[1.2rem] bg-gradient-to-br from-orange-500 via-pink-500 to-purple-600"></div>';
    if (media.type === 'video' && media.src) {
      mediaHtml = `<video src="${esc(media.src)}" class="absolute inset-0 w-full h-full object-cover rounded-[1.2rem]" autoplay loop muted playsinline></video>`;
    } else if (media.type === 'image' && media.src) {
      mediaHtml = `<img src="${esc(media.src)}" class="absolute inset-0 w-full h-full object-cover rounded-[1.2rem]" alt="Story">`;
    }

    const drawElements = Array.isArray(drawData.elements) ? drawData.elements : [];
    const hasTextElements = drawElements.some((el) => (el?.type || '') === 'text');
    const noteMusicText = story.music_title ? esc(story.music_title) + (story.music_artist ? ' • ' + esc(story.music_artist) : '') : '';
    const noteMusicScroll = noteMusicText !== '' && noteMusicText.length > 20;
    const noteMusicHtml = noteMusicText ? `<div class="story-note-marquee max-w-full"><div class="story-note-track${noteMusicScroll ? ' is-scroll' : ''}"><span class="text-white/55 text-[10px] font-medium whitespace-nowrap">${noteMusicText}</span><span class="text-white/55 text-[10px] mx-2">•</span><span class="text-white/55 text-[10px] font-medium whitespace-nowrap">${noteMusicText}</span></div></div>` : '';
    const note = story.note && !hasTextElements
      ? `<div class="absolute top-3 right-3 z-20 max-w-[78%] flex flex-col items-end gap-1"><div class="text-white font-bold text-xs leading-tight drop-shadow-[0_2px_4px_rgba(0,0,0,0.5)] text-right max-w-full">${esc(story.note)}</div>${noteMusicHtml}</div>`
      : '';
    const drawOverlay = this.renderDrawElements(story);
    const musicOverlay = this.renderMusicOverlay(story);
    const music = story.music_preview_url ? `<audio id="story-audio-${story.id}" src="${esc(story.music_preview_url)}" data-start-ms="${Number(story.music_start_ms || 0)}" preload="auto" playsinline></audio>` : '';

    const tplBadge = drawData._templateName
      ? `<div class="absolute top-3 left-3 z-30 flex items-center gap-1 px-2 py-0.5 rounded-full bg-black/40 backdrop-blur-sm border border-white/20 text-white/80 text-[10px] font-medium"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="opacity-70 -mt-0.5"><path d="M2 6C2 3.79086 3.79086 2 6 2C8.20914 2 10 3.79086 10 6V18C10 20.2091 8.20914 22 6 22C3.79086 22 2 20.2091 2 18V6Z" stroke="currentColor" stroke-width="1.5"/><path d="M10 8.24256L13.3137 4.9289C14.8758 3.3668 17.4084 3.3668 18.9705 4.9289C20.5326 6.49099 20.5326 9.02365 18.9705 10.5858L9.3064 20.2499" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M6 22L18 22C20.2091 22 22 20.2091 22 18C22 15.7909 20.2091 14 18 14L15.5 14" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M7 18C7 18.5523 6.55228 19 6 19C5.44772 19 5 18.5523 5 18C5 17.4477 5.44772 17 6 17C6.55228 17 7 17.4477 7 18Z" stroke="currentColor" stroke-width="1.5"/></svg> ${esc(drawData._templateName)}</div>`
      : '';
    card.innerHTML = `${mediaHtml}<div class="absolute inset-0 pointer-events-none z-10"></div>${drawOverlay}${musicOverlay}${note}${music}${tplBadge}`;

    const name = story.user?.username || story.user?.name || 'User';
    const avatar = story.user?.avatar ? `/storage/${story.user.avatar}` : '';
    const userLinks = this.root.querySelectorAll('[data-story-user-link]');
    userLinks.forEach((a) => {
      a.href = story.user?.username ? `/profile/${story.user.username}` : '#';
    });
    const avatarEl = this.root.querySelector('[data-story-user-avatar]');
    if (avatarEl && avatar) avatarEl.src = avatar;
    const nameEl = this.root.querySelector('[data-story-user-name]');
    if (nameEl) nameEl.textContent = name;
    const timeEl = this.root.querySelector('[data-story-time]');
    if (timeEl) timeEl.textContent = timeAgo(story.created_at);

    this.syncLikeUI(story);
    this.updateNavVisibility();
    this.renderGroupStrip();
    this.renderSideGroupCards();
  }

  safeObj(input) {
    if (input && typeof input === 'object' && !Array.isArray(input)) return input;
    if (typeof input !== 'string') return {};
    try {
      const parsed = JSON.parse(input);
      return parsed && typeof parsed === 'object' && !Array.isArray(parsed) ? parsed : {};
    } catch {
      return {};
    }
  }

  num(value, fallback = 0) {
    const out = Number(value);
    return Number.isFinite(out) ? out : fallback;
  }

  nullableNum(value) {
    const out = Number(value);
    return Number.isFinite(out) ? out : null;
  }

  safeCss(value) {
    return String(value ?? '').replace(/[;"<>]/g, '');
  }

  textShadowFor(effect) {
    if (effect === 'shadow') return '0 2px 8px rgba(0,0,0,.55)';
    if (effect === 'glow') return '0 0 10px rgba(255,255,255,.65), 0 0 18px rgba(255,255,255,.45)';
    if (effect === 'outline') return '-1px -1px 0 rgba(0,0,0,.8), 1px -1px 0 rgba(0,0,0,.8), -1px 1px 0 rgba(0,0,0,.8), 1px 1px 0 rgba(0,0,0,.8)';
    if (effect === 'neon') return '0 0 4px rgba(255,255,255,.95), 0 0 12px rgba(56,189,248,.85), 0 0 24px rgba(6,182,212,.7)';
    if (effect === 'retro') return '2px 2px 0 rgba(0,0,0,.35), 4px 4px 0 rgba(0,0,0,.15)';
    if (effect === 'soft3d') return '0 1px 0 rgba(255,255,255,.22), 0 2px 0 rgba(0,0,0,.2), 0 4px 12px rgba(0,0,0,.35)';
    if (effect === 'cinema') return '0 3px 16px rgba(0,0,0,.75)';
    if (effect === 'blur') return '0 0 16px rgba(255,255,255,.55), 0 0 28px rgba(59,130,246,.45)';
    if (effect === 'metal') return '0 1px 0 rgba(255,255,255,.35), 0 2px 6px rgba(0,0,0,.45)';
    if (effect === 'sticker') return '0 4px 14px rgba(0,0,0,.45)';
    return 'none';
  }

  filterFor(effect) {
    if (effect === 'cinema') return 'saturate(1.2)';
    if (effect === 'blur') return 'contrast(1.05)';
    if (effect === 'metal') return 'grayscale(0.15)';
    return 'none';
  }

  renderDrawElements(story) {
    const draw = this.safeObj(story?.draw_data);
    const elements = Array.isArray(draw.elements) ? draw.elements : [];
    if (!elements.length) return '';

    return elements.map((el) => {
      const type = el?.type || '';
      const content = String(el?.content || '');
      const style = this.safeObj(el?.style);
      const x = this.num(el?.x, 0);
      const y = this.num(el?.y, 0);
      const size = this.num(style.size, type === 'emoji' ? 34 : 26);
      const color = this.safeCss(style.color || '#ffffff');
      const bg = this.safeCss(style.bg || 'rgba(17,24,39,0.68)');
      const align = this.safeCss(style.align || 'left');
      const font = this.safeCss(style.font || 'inherit');
      const effect = style.effect || 'none';
      const textCase = style.textCase || 'none';
      const tracking = this.num(style.tracking, 0);
      const weight = this.num(style.weight, 700);
      const rotate = this.num(style.rotate ?? el?.rotate, 0);
      const scale = this.num(style.scale ?? el?.scale, 1);
      const transform = [];
      if (rotate !== 0) transform.push(`rotate(${rotate}deg)`);
      if (scale !== 1) transform.push(`scale(${Math.max(0.2, Math.min(6, scale))})`);
      const transformStyle = transform.length ? `transform:${transform.join(' ')};transform-origin:top left;` : '';
      const baseStyle = `left:${x}px;top:${y}px;font-size:${size}px;color:${color};font-family:${font};font-weight:${weight};text-align:${align};${transformStyle}`;

      if (type === 'emoji') {
        const unifiedRaw = String(style.unified || '').toLowerCase().replace(/_/g, '-').trim();
        const emojiCdn = unifiedRaw ? `https://unpkg.com/emoji-datasource-facebook/img/facebook/64/${unifiedRaw}.png` : '';
        if (emojiCdn) {
          return `<div class="absolute z-20 leading-none pointer-events-none" style="left:${x}px;top:${y}px;${transformStyle}"><img src="${esc(emojiCdn)}" alt="${esc(content)}" class="inline-block align-middle" style="width:${size}px;height:${size}px;"></div>`;
        }
        return `<div class="absolute z-20 leading-none pointer-events-none" style="${baseStyle}">${esc(content)}</div>`;
      }

      if (type === 'tag') {
        const variant = style.variant || 'solid';
        const variantClass = variant === 'glass'
          ? 'bg-white/25 text-white backdrop-blur'
          : variant === 'outline'
            ? 'bg-black/35 text-white border-2 border-white/80'
            : 'bg-orange-500/90 text-white';
        return `<div class="absolute z-20 max-w-[78%] rounded-xl px-2.5 py-2 leading-tight font-bold border border-white/45 shadow-lg break-words whitespace-pre-wrap ${variantClass}" style="${baseStyle}">${esc(content)}</div>`;
      }

      if (type === 'text') {
        const textTransform = textCase === 'none' ? 'none' : this.safeCss(textCase);
        const textShadow = this.textShadowFor(effect);
        const filter = this.filterFor(effect);
        const stickerBorder = effect === 'sticker' ? 'border:2px solid rgba(255,255,255,.9);' : '';
        return `<div class="absolute z-20 max-w-[78%] rounded-xl px-2.5 py-2 leading-tight font-bold border border-white/45 shadow-lg break-words whitespace-pre-wrap" style="${baseStyle}background:${bg};text-transform:${textTransform};text-shadow:${textShadow};letter-spacing:${tracking}px;filter:${filter};${stickerBorder}">${esc(content)}</div>`;
      }

      return '';
    }).join('');
  }

  waveMarkup() {
    return '<span class="w-0.5 h-3 rounded-full bg-white/90 animate-pulse"></span><span class="w-0.5 h-3 rounded-full bg-white/80 animate-pulse"></span><span class="w-0.5 h-3 rounded-full bg-white/90 animate-pulse"></span>';
  }

  renderMusicOverlay(story) {
    if (!story?.music_title || !story?.music_artist) return '';
    const drawData = this.safeObj(story?.draw_data);
    const musicPos = this.safeObj(story?.music_position);
    const drawMusicCustom = this.safeObj(drawData?.musicCustomPos);
    const drawMusicRel = this.safeObj(drawData?.musicCustomRel);

    const mode = musicPos.mode || drawData.musicPosition || 'auto';
    const musicX = this.nullableNum(musicPos.x ?? drawMusicCustom.x);
    const musicY = this.nullableNum(musicPos.y ?? drawMusicCustom.y);
    const relX = this.nullableNum(musicPos.relX ?? drawMusicRel.x);
    const relY = this.nullableNum(musicPos.relY ?? drawMusicRel.y);
    const scale = this.num(musicPos.scale, 1);
    let effective = mode === 'auto' ? 'bottom-left' : mode;
    if (musicX !== null && musicY !== null) effective = 'custom';

    const positionClass = effective === 'top-left'
      ? 'left-3 top-3'
      : effective === 'top-right'
        ? 'right-3 top-3'
        : effective === 'bottom-right'
          ? 'right-3 bottom-3'
          : 'left-3 bottom-3';

    let inline = '';
    if (effective === 'custom') {
      if (relX !== null && relY !== null) {
        inline += `left:${Math.max(0, Math.min(100, relX * 100))}%;top:${Math.max(0, Math.min(100, relY * 100))}%;`;
      } else if (musicX !== null && musicY !== null) {
        inline += `left:${musicX}px;top:${musicY}px;`;
      }
    }
    if (scale !== 1) {
      inline += `transform:scale(${Math.max(0.3, Math.min(3, scale))});transform-origin:top left;`;
    }

    const cover = story.music_cover_url
      ? `<img src="${esc(story.music_cover_url)}" alt="Cover" class="w-full h-full object-cover">`
      : '<div class="w-full h-full bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center"><svg class="w-5 h-5 text-white/80" viewBox="0 0 24 24" fill="none"><path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19C3 17.3 4.3 16 6 16C7.7 16 9 17.3 9 19Z" stroke="currentColor" stroke-width="1.5"/><path d="M21 17C21 18.7 19.7 20 18 20C16.3 20 15 18.7 15 17C15 15.3 16.3 14 18 14C19.7 14 21 15.3 21 17Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5"/><path d="M15.7 3.8L11.7 5.1C10.4 5.5 9.8 5.7 9.4 6.3C9 6.8 9 7.5 9 8.9V12L21 8V7.5C21 5 21 3.8 20.2 3.2C19.3 2.6 18.1 3 15.7 3.8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></div>';
    const title = esc(story.music_title);
    const artist = esc(story.music_artist);
    const musicStyle = story.music_style || drawData.musicStyle || 'wave-inline';

    let card = '';
    if (musicStyle === 'hero-cover') {
      card = `<div class="w-48 rounded-2xl bg-black/35 border border-white/30 backdrop-blur-md p-2 shadow-xl"><div class="relative rounded-xl overflow-hidden"><div class="w-full aspect-square">${cover}</div><div class="absolute left-2 bottom-2 inline-flex items-center gap-1.5 px-2 py-1 rounded-full bg-black/55 text-white text-[11px] border border-white/40">${this.waveMarkup()}</div></div><div class="mt-2 text-center"><div class="text-xs font-bold truncate text-white">${title}</div><div class="text-[11px] text-white/85 truncate">${artist}</div></div></div>`;
    } else if (musicStyle === 'vinyl-spin') {
      card = `<div class="w-56 rounded-2xl bg-black/35 border border-white/30 backdrop-blur-md p-3 shadow-xl text-center"><div class="mx-auto relative w-28 h-28 rounded-full border-4 border-black/70 bg-black/80 flex items-center justify-center animate-spin [animation-duration:4s]"><div class="w-14 h-14 rounded-full overflow-hidden border border-white/50">${cover}</div><span class="absolute w-2 h-2 rounded-full bg-white"></span></div><div class="mt-3 text-xs font-bold truncate text-white">${title}</div><div class="text-[11px] text-white/85 truncate">${artist}</div></div>`;
    } else {
      card = `<div class="max-w-[290px] inline-flex items-center gap-2 rounded-2xl bg-black/35 border border-white/30 backdrop-blur-md p-2 shadow-xl"><div class="relative w-12 h-12 rounded-xl overflow-hidden shrink-0">${cover}<div class="absolute inset-x-0 bottom-0 py-0.5 flex items-center justify-center gap-0.5 bg-black/45">${this.waveMarkup()}</div></div><div class="min-w-0"><div class="text-xs font-bold truncate text-white">${title}</div><div class="text-[11px] text-white/85 truncate">${artist}</div></div></div>`;
    }

    return `<div class="absolute z-20 text-white max-w-[88%] ${positionClass}" style="${inline}">${card}</div>`;
  }

  syncLikeUI(story) {
    const likeBtn = this.root.querySelector('[data-action="toggle-like"]');
    const likeIcon = this.root.querySelector('[data-like-icon]');
    const likeWrap = this.root.querySelector('[data-like-count-wrap]');
    const likeCount = this.root.querySelector('[data-like-count]');
    if (!likeBtn || !likeIcon || !likeWrap || !likeCount) return;

    const isLiked = !!story.is_liked;
    const count = Number(story.likes_count || 0);

    likeBtn.classList.toggle('text-red-500', isLiked);
    likeBtn.classList.toggle('bg-red-500/20', isLiked);
    likeBtn.classList.toggle('text-white', !isLiked);
    likeBtn.classList.toggle('bg-white/20', !isLiked);

    if (isLiked) {
      likeIcon.innerHTML = '<path d="M12 21C12 21 3 13.5 3 8.5C3 5.4 5.4 3 8.5 3C10.2 3 11.7 3.8 12 5C12.3 3.8 13.8 3 15.5 3C18.6 3 21 5.4 21 8.5C21 13.5 12 21 12 21Z" fill="currentColor"/>';
    } else {
      likeIcon.innerHTML = '<path opacity="0.5" d="M12 21C12 21 3 13.5 3 8.5C3 5.4 5.4 3 8.5 3C10.2 3 11.7 3.8 12 5C12.3 3.8 13.8 3 15.5 3C18.6 3 21 5.4 21 8.5C21 13.5 12 21 12 21Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>';
    }
    likeCount.textContent = String(Math.max(0, count));
    likeWrap.classList.toggle('hidden', count <= 0);
  }

  updateNavVisibility() {
    const prevBtn = this.root.querySelector('[data-action="go-prev"]');
    const nextBtn = this.root.querySelector('[data-action="go-next"]');
    const hasPrevInGroup = this.currentIndex > 0;
    const hasNextInGroup = this.currentIndex < this.stories.length - 1;
    const groups = this.getQueueMeta();
    const active = this.getActiveQueueIndex();
    const hasPrevGroup = active > 0;
    const hasNextGroup = active >= 0 && active < groups.length - 1;

    if (prevBtn) {
      const hasPrev = hasPrevInGroup || hasPrevGroup;
      prevBtn.style.opacity = hasPrev ? '1' : '0';
      prevBtn.style.pointerEvents = hasPrev ? 'auto' : 'none';
    }
    if (nextBtn) {
      const hasNext = hasNextInGroup || hasNextGroup;
      nextBtn.style.opacity = hasNext ? '1' : '0';
      nextBtn.style.pointerEvents = hasNext ? 'auto' : 'none';
    }
  }

  markViewed(story) {
    if (!story?.id || this.viewedSent.has(story.id) || story.is_ad) return;
    this.viewedSent.add(story.id);

    const url = this.viewUrlTemplate.replace('__STORY__', String(story.id));
    fetch(url, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': this.csrf,
        'X-Requested-With': 'XMLHttpRequest'
      }
    }).catch(() => {});

    window.Livewire?.dispatch('markViewed', { storyId: String(story.id) });

    window.dispatchEvent(new CustomEvent('stories-viewed-updated', {
      detail: { viewedStoryIds: [story.id] }
    }));
  }

  updateProgressBar() {
    this.root.querySelectorAll('[data-progress-index]').forEach((bar) => {
      const idx = Number(bar.dataset.progressIndex || -1);
      if (idx < this.currentIndex) {
        bar.style.width = '100%';
        bar.className = 'h-full bg-white/50 transition-none';
      } else if (idx === this.currentIndex) {
        bar.style.width = '0%';
        bar.className = 'h-full bg-white transition-none';
      } else {
        bar.style.width = '0%';
        bar.className = 'h-full bg-white transition-none';
      }
    });
  }

  setWallPreviewIfCached(wall) {
    if (!wall) return;
    const storyId = Number(wall.dataset.storyId || 0);
    if (!storyId || !globalMediaPreview[storyId]) return;
    this.setWallPreview(wall, globalMediaPreview[storyId]);
  }

  waitForFaceReady(direction) {
    return new Promise((resolve) => {
      const stack = this.getCubeStack();
      if (!stack) return resolve();
      const wall = stack.querySelector(direction === 'back' ? '.story-cube-wall-prev' : '.story-cube-wall-next');
      if (!wall) return resolve();

      this.setWallPreviewIfCached(wall);
      const storyId = Number(wall.dataset.storyId || 0);
      if (!storyId || globalMediaReady[storyId]) return resolve();

      const img = wall.querySelector('img[data-cube-media]');
      if (img) {
        if (img.complete && img.naturalWidth > 0) {
          globalMediaReady[storyId] = true;
          return resolve();
        }
        const done = () => {
          globalMediaReady[storyId] = true;
          resolve();
        };
        img.addEventListener('load', done, { once: true });
        img.addEventListener('error', done, { once: true });
        return;
      }

      const video = wall.querySelector('video[data-cube-media]');
      if (video) {
        const done = () => {
          this.captureVideoPreview(video, wall, storyId).finally(() => {
            globalMediaReady[storyId] = true;
            resolve();
          });
        };
        if (globalMediaPreview[storyId]) {
          this.setWallPreview(wall, globalMediaPreview[storyId]);
          globalMediaReady[storyId] = true;
          return resolve();
        }
        if (video.readyState >= 2) return done();
        video.addEventListener('loadeddata', done, { once: true });
        video.addEventListener('canplay', done, { once: true });
        video.addEventListener('error', () => {
          globalMediaReady[storyId] = true;
          resolve();
        }, { once: true });
        try {
          video.preload = 'auto';
          video.load();
          const p = video.play();
          if (p && p.catch) p.catch(() => {});
        } catch {
          globalMediaReady[storyId] = true;
          resolve();
        }
        return;
      }

      resolve();
    });
  }

  warmCubeFaces() {
    this.primeFace('back');
    this.primeFace('forward');
  }

  primeFace(direction) {
    const stack = this.getCubeStack();
    if (!stack) return;
    const wall = stack.querySelector(direction === 'back' ? '.story-cube-wall-prev' : '.story-cube-wall-next');
    if (!wall) return;

    const storyId = Number(wall.dataset.storyId || 0);
    if (!storyId || globalMediaReady[storyId]) return;

    this.setWallPreviewIfCached(wall);

    const video = wall.querySelector('video[data-cube-media]');
    if (video) {
      const done = () => {
        this.captureVideoPreview(video, wall, storyId).finally(() => {
          globalMediaReady[storyId] = true;
        });
      };
      if (video.readyState >= 2) return done();
      video.addEventListener('loadeddata', done, { once: true });
      video.addEventListener('canplay', done, { once: true });
      video.addEventListener('error', () => {
        globalMediaReady[storyId] = true;
      }, { once: true });
      try {
        video.preload = 'auto';
        video.load();
        const p = video.play();
        if (p && p.catch) p.catch(() => {});
      } catch {
        globalMediaReady[storyId] = true;
      }
      return;
    }

    const img = wall.querySelector('img[data-cube-media]');
    if (img) {
      if (img.complete && img.naturalWidth > 0) {
        globalMediaReady[storyId] = true;
        return;
      }
      const done = () => {
        globalMediaReady[storyId] = true;
      };
      img.addEventListener('load', done, { once: true });
      img.addEventListener('error', done, { once: true });
    }
  }

  playEnter3d() {
    const stack = this.getCubeStack();
    const card = this.getStoryCard();
    if (!stack || !card) return;
    this.syncCubeDepth();

    card.classList.remove('opacity-0');
    const dir = window.__storyCubeDir === 'back' ? 'back' : 'forward';
    window.__storyCubeDir = null;

    stack.classList.remove('story-cube-turn-forward', 'story-cube-turn-back', 'story-cube-enter-forward', 'story-cube-enter-back', 'story-cube-turning');
    stack.style.setProperty('--cube-rot', '0');
    stack.classList.add(dir === 'back' ? 'story-cube-enter-back' : 'story-cube-enter-forward');
    setTimeout(() => stack.classList.remove('story-cube-enter-forward', 'story-cube-enter-back'), this.cubeAnimMs);
  }

  async transitionStory(direction, nextIndex) {
    if (this.transitioning) return;
    this.transitioning = true;
    this.paused = true;
    this.pauseAudio();
    window.__storyCubeDir = direction;

    await this.waitForFaceReady(direction);

    const stack = this.getCubeStack();
    if (stack) {
      this.syncCubeDepth();
      stack.classList.remove('story-cube-enter-forward', 'story-cube-enter-back', 'story-cube-turn-forward', 'story-cube-turn-back');
      stack.classList.add('story-cube-turning', direction === 'back' ? 'story-cube-turn-back' : 'story-cube-turn-forward');
      stack.style.setProperty('--cube-rot', direction === 'back' ? '1' : '-1');
    }

    setTimeout(() => {
      this.currentIndex = nextIndex;
      this.renderCurrentStory();
      this.updateSideWalls();
      this.warmCubeFaces();
      this.updateProgressBar();
      this.markViewed(this.currentStory());

      this.started = false;
      this.transitioning = false;
      this.paused = false;
      this.playEnter3d();
      this.startProgress();
    }, this.cubeLeaveMs);
  }

  goNext() {
    if (this.currentIndex < this.stories.length - 1) {
      this.transitionStory('forward', this.currentIndex + 1);
    } else {
      const groups = this.getQueueMeta();
      const idx = this.getActiveQueueIndex();
      const nextGroup = idx >= 0 ? groups[idx + 1] : (groups.length ? groups[0] : null);
      const nextIds = Array.isArray(nextGroup?.ids) ? nextGroup.ids : null;
      if (Array.isArray(nextIds) && nextIds.length && typeof window.openUserStories === 'function') {
        this.transitionToGroup('forward', nextIds);
        return;
      }
      this.closeViewer();
    }
  }

  goPrev() {
    if (this.currentIndex > 0) {
      this.transitionStory('back', this.currentIndex - 1);
      return;
    }

    const groups = this.getQueueMeta();
    const active = this.getActiveQueueIndex();
    const prev = active > 0 ? groups[active - 1] : null;
    if (prev && Array.isArray(prev.ids) && prev.ids.length && typeof window.openUserStories === 'function') {
      this.transitionToGroup('back', prev.ids);
    }
  }

  startProgress() {
    if (this.started) return;
    this.started = true;
    this.transitioning = false;
    this.paused = false;

    const bar = this.root.querySelector(`[data-progress-index="${this.currentIndex}"]`);
    if (!bar) return;

    bar.style.width = '0%';
    bar.className = 'h-full bg-white transition-none';

    this.startTime = Date.now();
    this.playAudio(true);
    this.animate();
  }

  animate() {
    if (this.paused || !this.started) return;
    if (!document.body.contains(this.root)) {
      this.destroy();
      return;
    }
    const bar = this.root.querySelector(`[data-progress-index="${this.currentIndex}"]`);
    if (!bar) return;

    const elapsed = Date.now() - this.startTime;
    const progress = Math.min((elapsed / this.duration) * 100, 100);
    bar.style.width = `${progress}%`;

    if (progress >= 100) {
      this.goNext();
    } else {
      this.animationId = requestAnimationFrame(() => this.animate());
    }
  }

  setPauseButtonState(paused) {
    const btn = this.root.querySelector('[data-paused]');
    if (!btn) return;
    btn.dataset.paused = paused ? 'true' : 'false';
    const icon = btn.querySelector('[data-pause-icon]');
    setStoryIcon(icon, paused ? storyIcons.play : storyIcons.pause);
  }

  togglePause() {
    this.paused = !this.paused;
    this.setPauseButtonState(this.paused);

    if (!this.paused) {
      const bar = this.root.querySelector(`[data-progress-index="${this.currentIndex}"]`);
      if (bar) {
        const currentWidth = parseFloat(bar.style.width) || 0;
        this.startTime = Date.now() - (currentWidth / 100 * this.duration);
        this.animate();
      }
      this.playAudio(false);
    } else {
      this.pauseAudio();
    }
  }

  playAudio(reset) {
    const audio = document.getElementById(this.audioId);
    if (!audio || !audio.src || !this.audioEnabled) return;

    audio.muted = false;
    audio.volume = 1;

    if (reset) {
      const startMs = parseInt(audio.dataset.startMs || '0', 10);
      if (audio.readyState < 1) {
        audio.onloadedmetadata = () => {
          audio.currentTime = startMs / 1000;
          const p = audio.play();
          if (p && p.catch) p.catch(() => {});
        };
        audio.load();
        return;
      }
      audio.currentTime = startMs / 1000;
    }

    const p = audio.play();
    if (p && p.catch) {
      p.catch(() => {
        this.audioBlocked = true;
        this.audioEnabled = false;
        this.syncAudioIcon();
      });
    }
  }

  pauseAudio() {
    const audio = document.getElementById(this.audioId);
    if (!audio || !audio.src) return;
    audio.pause();
  }

  syncAudioIcon() {
    const icon = this.root.querySelector('[data-audio-icon]');
    setStoryIcon(icon, this.audioEnabled ? storyIcons.volumeOn : storyIcons.volumeOff);
  }

  toggleAudio() {
    this.audioEnabled = !this.audioEnabled;
    this.syncAudioIcon();
    if (this.audioEnabled) this.playAudio(false);
    else this.pauseAudio();
  }

  changeSpeed() {
    const btn = this.root.querySelector('[data-speed]');
    if (!btn) return;

    const speeds = [1, 1.5, 2, 0.5];
    const currentSpeed = parseFloat(btn.dataset.speed || '1');
    const idx = speeds.indexOf(currentSpeed);
    const newSpeed = speeds[(idx + 1) % speeds.length];

    btn.dataset.speed = String(newSpeed);
    btn.textContent = `${newSpeed}x`;

    if (this.animationId) cancelAnimationFrame(this.animationId);

    this.duration = this.baseDuration * newSpeed;
    this.startTime = Date.now();
    this.animate();
  }

  openViewersModal() {
    this.paused = true;
    this.setPauseButtonState(true);
    this.pauseAudio();

    const modal = document.getElementById('viewersModal');
    const container = document.getElementById('viewersContainer');
    if (!modal || !container) return;

    modal.classList.remove('hidden');
    container.innerHTML = '<p class="text-center text-gray-500 py-4">Caricamento...</p>';

    fetch(`/stories/${this.storyId}/viewers`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then((r) => r.ok ? r.json() : Promise.reject())
      .then((data) => {
        const viewers = Array.isArray(data?.viewers) ? data.viewers : [];
        if (!viewers.length) {
          container.innerHTML = '<p class="text-center text-gray-500 py-4">Nessuna visualizzazione</p>';
          return;
        }
        container.innerHTML = viewers.map((u) => {
          const avatar = u?.profile?.avatar ? `/storage/${u.profile.avatar}` : '/storage/images/def-avatar.png';
          const name = u.username || u.name || 'User';
          return `<div class="flex items-center gap-3 p-2 rounded-lg"><img src="${esc(avatar)}" class="w-10 h-10 rounded-full object-cover"><div class="min-w-0"><div class="text-sm font-medium truncate">${esc(name)}</div></div></div>`;
        }).join('');
      })
      .catch(() => {
        container.innerHTML = '<p class="text-center text-gray-500 py-4">Errore nel caricamento</p>';
      });
  }

  closeViewersModal() {
    const modal = document.getElementById('viewersModal');
    if (modal) modal.classList.add('hidden');
  }

  openDeleteModal() {
    this.paused = true;
    this.setPauseButtonState(true);
    this.pauseAudio();
    const modal = document.getElementById('deleteModal');
    if (modal) modal.classList.remove('hidden');
  }

  closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    if (modal) modal.classList.add('hidden');
  }

  deleteStory() {
    fetch(`/stories/${this.storyId}/destroy`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': this.csrf,
        'X-Requested-With': 'XMLHttpRequest'
      }
    }).then(() => {
      window.dispatchEvent(new CustomEvent('stories-viewed-updated', {
        detail: { viewedStoryIds: [this.storyId] }
      }));
      this.closeViewer();
    });
  }

  toggleLike() {
    const story = this.currentStory();
    if (!story?.id) return;
    const url = this.likeUrlTemplate.replace('__STORY__', String(story.id));

    fetch(url, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': this.csrf,
        'X-Requested-With': 'XMLHttpRequest'
      }
    }).then(() => {
      story.is_liked = !story.is_liked;
      story.likes_count = Math.max(0, Number(story.likes_count || 0) + (story.is_liked ? 1 : -1));
      this.syncLikeUI(story);
    });
  }

  sendReply() {
    const story = this.currentStory();
    if (!story?.id) return;
    const input = this.root.querySelector('[data-reply-input]');
    if (!input) return;
    const message = String(input.value || '').trim();
    if (!message) return;

    const url = this.replyUrlTemplate.replace('__STORY__', String(story.id));
    fetch(url, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': this.csrf,
        'X-Requested-With': 'XMLHttpRequest',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ message })
    }).then(() => {
      input.value = '';
    });
  }

  closeViewer() {
    window.Livewire?.dispatch('closeViewer');
  }
}

const instances = new Map();

function initStoryViewers() {
  for (const [root, inst] of instances.entries()) {
    if (!document.body.contains(root)) {
      inst.destroy();
      instances.delete(root);
    }
  }

  document.querySelectorAll('[data-story-viewer="1"]').forEach((root) => {
    if (instances.has(root)) return;
    instances.set(root, new StoryViewerController(root));
  });
}

document.addEventListener('DOMContentLoaded', initStoryViewers);
document.addEventListener('livewire:init', initStoryViewers);
document.addEventListener('livewire:updated', initStoryViewers);
window.addEventListener('story-opened', initStoryViewers);

const observer = new MutationObserver(() => initStoryViewers());
if (document.body) observer.observe(document.body, { childList: true, subtree: true });

export { initStoryViewers };
