const C = window.__storyCreateConfig || {};
document.addEventListener('DOMContentLoaded', function() {
        const DRAFT_KEY = 'story-advanced-editor-v2';
        const GRID_SIZE = 12;
        const ALIGN_THRESHOLD = 5;

        const MODE_CONFIGS = [{
                id: 'camera',
                name: 'Standard',
                desc: 'Foto o video singoli',
                icon: 'fa-camera',
                supports: ['image', 'video'],
                section: 'media',
                layout: 'default'
            },
            {
                id: 'create',
                name: 'Crea',
                desc: 'Testo su sfondo colore/gradiente',
                icon: 'fa-pen-fancy',
                supports: ['text'],
                section: 'create',
                layout: 'default'
            },
            {
                id: 'boomerang',
                name: 'Boomerang',
                desc: 'Video loop avanti e indietro',
                icon: 'fa-infinity',
                supports: ['video'],
                section: 'boomerang',
                layout: 'default'
            },
            {
                id: 'layout',
                name: 'Layout',
                desc: 'Collage di piÃ¹ foto',
                icon: 'fa-th',
                supports: ['image'],
                section: 'layout',
                layout: 'default'
            },
            {
                id: 'music',
                name: 'Musica',
                desc: 'Musica con copertina album',
                icon: 'fa-music',
                supports: ['image', 'video', 'music'],
                section: 'music',
                layout: 'default'
            },
        ];

        const TAG_SUGGESTIONS = C.tagSuggestions;

        const FILTER_PREVIEW_SRC = 'data:image/svg+xml,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128"><rect width="128" height="128" fill="#87CEEB"/><ellipse cx="30" cy="22" rx="18" ry="8" fill="#fff" opacity=".9"/><ellipse cx="44" cy="18" rx="12" ry="6" fill="#fff" opacity=".8"/><ellipse cx="95" cy="30" rx="16" ry="7" fill="#fff" opacity=".85"/><ellipse cx="106" cy="27" rx="10" ry="5" fill="#fff" opacity=".75"/><circle cx="112" cy="18" r="11" fill="#FFD700"/><rect x="0" y="92" width="128" height="36" fill="#4CAF50"/><rect x="0" y="102" width="128" height="26" fill="#388E3C"/><circle cx="64" cy="55" r="18" fill="#F5CBA7"/><ellipse cx="64" cy="72" rx="14" ry="18" fill="#E67E22"/><circle cx="57" cy="51" r="1.5" fill="#333"/><circle cx="71" cy="51" r="1.5" fill="#333"/><path d="M58 59 Q64 64 70 59" stroke="#333" stroke-width="1.3" fill="none"/><ellipse cx="64" cy="40" rx="19" ry="11" fill="#5D4037"/><circle cx="26" cy="88" r="5" fill="#E53935"/><circle cx="26" cy="88" r="2" fill="#FFD700"/><line x1="26" y1="93" x2="26" y2="104" stroke="#2E7D32" stroke-width="1.5"/><ellipse cx="104" cy="112" rx="18" ry="5" fill="#2196F3" opacity=".7"/></svg>');

        const FILTERS = [
            { id: 'normal', name: 'Normale', css: '' },
            { id: 'clarendon', name: 'Clarendon', css: 'brightness(1.1) contrast(1.2) saturate(1.3)' },
            { id: 'gingham', name: 'Gingham', css: 'brightness(1.05) hue-rotate(-10deg) saturate(0.8)' },
            { id: 'moon', name: 'Moon', css: 'grayscale(1) contrast(1.1) brightness(1.05)' },
            { id: 'lark', name: 'Lark', css: 'brightness(1.05) contrast(0.95) saturate(1.1)' },
            { id: 'reyes', name: 'Reyes', css: 'sepia(0.3) brightness(1.1) contrast(0.85) saturate(0.75)' },
            { id: 'juno', name: 'Juno', css: 'brightness(1.05) contrast(1.1) saturate(1.3) hue-rotate(-5deg)' },
            { id: 'slumber', name: 'Slumber', css: 'brightness(0.9) contrast(1.1) saturate(0.6) hue-rotate(20deg)' },
            { id: 'crema', name: 'Crema', css: 'sepia(0.2) brightness(1.1) contrast(0.9) saturate(0.8)' },
            { id: 'ludwig', name: 'Ludwig', css: 'brightness(1.05) contrast(0.95) saturate(1.05) hue-rotate(-5deg)' },
            { id: 'aden', name: 'Aden', css: 'sepia(0.2) brightness(1.15) saturate(1.1) hue-rotate(-10deg)' },
            { id: 'perpetua', name: 'Perpetua', css: 'brightness(1.05) contrast(0.9) saturate(0.8) sepia(0.1)' },
            { id: 'mayfair', name: 'Mayfair', css: 'brightness(1.05) contrast(1.1) saturate(1.1) hue-rotate(5deg)' },
            { id: 'rise', name: 'Rise', css: 'brightness(1.1) contrast(0.9) saturate(0.8) sepia(0.15) hue-rotate(-5deg)' },
            { id: 'hudson', name: 'Hudson', css: 'brightness(1.15) contrast(0.95) saturate(1.1) hue-rotate(-15deg)' },
            { id: 'valencia', name: 'Valencia', css: 'sepia(0.2) brightness(1.08) contrast(0.92) saturate(0.85) hue-rotate(5deg)' },
        ];

        const state = {
            elements: [],
            dragging: null,
            draggingMusic: null,
            gridEnabled: true,
            currentTemplate: 'camera',
            mediaType: 'image',
            collageMode: 'auto',
            collageOpacity: 70,
            collageItems: [null, null, null, null],
            musicPosition: 'auto',
            musicCustomPos: null,
            musicScale: 1,
            previewAudio: new Audio(),
            waveformPeaks: [],
            waveformDuration: 0,
            waveformScrubbing: false,
            waveformBarWidth: 3,
            waveformGap: 1.5,
            waveformStep: 4.5,
            searchTimeout: null,
            emojiRetryCount: 0,
            activeFilter: 'normal',
            boomerangSpeed: 1,
            selectedElementId: null
        };

        const refs = {
            form: document.getElementById('storyForm'),
            previewStage: document.getElementById('previewStage'),
            uploadPlaceholder: document.getElementById('uploadPlaceholder'),
            stageBackdrop: document.getElementById('stageBackdrop'),
            imagePreview: document.getElementById('imagePreview'),
            videoPreview: document.getElementById('videoPreview'),
            templateOverlay: document.getElementById('templateOverlay'),
            gridOverlay: document.getElementById('gridOverlay'),
            alignmentGuides: document.getElementById('alignmentGuides'),
            guideH: document.querySelector('#alignmentGuides .guide-horizontal'),
            guideV: document.querySelector('#alignmentGuides .guide-vertical'),
            elementsLayer: document.getElementById('elementsLayer'),
            elementsList: document.getElementById('elementsList'),
            elementsCount: document.getElementById('elementsCount'),
            trashDock: document.getElementById('trashDock'),

            mediaTypeInput: document.getElementById('mediaTypeInput'),
            storyTemplateInput: document.getElementById('storyTemplateInput'),
            musicStyleInput: document.getElementById('musicStyleInput'),
            textOverlayInput: document.getElementById('textOverlayInput'),
            stickersInput: document.getElementById('stickersInput'),
            mentionsInput: document.getElementById('mentionsInput'),
            drawDataInput: document.getElementById('drawDataInput'),
            noteEmojiInput: document.getElementById('noteEmojiInput'),
            noteInput: document.getElementById('noteInput'),
            noteBackgroundInput: document.getElementById('noteBackgroundInput'),
            musicPositionInput: document.getElementById('musicPositionInput'),

            imageInput: document.getElementById('storyImageInput'),
            videoInput: document.getElementById('storyVideoInput'),

            musicSearch: document.getElementById('musicSearch'),
            musicSearchBtn: document.getElementById('musicSearchBtn'),
            musicResults: document.getElementById('musicResults'),
            musicSelected: document.getElementById('musicSelected'),
            musicSelectedLabel: document.getElementById('musicSelectedLabel'),
            musicClear: document.getElementById('musicClear'),
            musicPreviewControls: document.getElementById('musicPreviewControls'),
            musicPreviewToggle: document.getElementById('musicPreviewToggle'),
            musicPreviewTime: document.getElementById('musicPreviewTime'),
            musicPreviewTotal: document.getElementById('musicPreviewTotal'),
            musicStartSlider: document.getElementById('musicStartSlider'),
            musicStartLabel: document.getElementById('musicStartLabel'),
            musicStyleSelect: document.getElementById('musicStyleSelect'),
            musicPositionSelect: document.getElementById('musicPositionSelect'),
            musicSticker: document.getElementById('musicSticker'),

            waveformScrubber: document.getElementById('waveformScrubber'),
            waveformCanvas: document.getElementById('waveformCanvas'),
            waveformPlayhead: document.getElementById('waveformPlayhead'),
            waveformScrubHandle: document.getElementById('waveformScrubHandle'),
            waveformProgress: document.getElementById('waveformProgress'),

            musicTitle: document.getElementById('musicTitle'),
            musicArtist: document.getElementById('musicArtist'),
            musicRecordingId: document.getElementById('musicRecordingId'),
            musicArtistId: document.getElementById('musicArtistId'),
            musicPreviewUrl: document.getElementById('musicPreviewUrl'),
            musicCoverUrl: document.getElementById('musicCoverUrl'),
            musicStartMs: document.getElementById('musicStartMs'),


            emojiPickerGrid: document.getElementById('emojiPickerGrid'),
            collageModeSelect: document.getElementById('collageModeSelect'),
            collageOpacityInput: document.getElementById('collageOpacityInput'),
            collagePanel: document.getElementById('collagePanel'),
            collageSlotsGrid: document.getElementById('collageSlotsGrid'),
            tagSuggestions: document.getElementById('tagSuggestions'),
            collageInputs: [
                document.getElementById('collageInput0'),
                document.getElementById('collageInput1'),
                document.getElementById('collageInput2'),
                document.getElementById('collageInput3'),
                document.getElementById('collageInput4'),
                document.getElementById('collageInput5')
            ]
        };

        function uid() {
            return `${Date.now()}-${Math.floor(Math.random() * 100000)}`;
        }

        function clamp(v, min, max) {
            return Math.max(min, Math.min(max, v));
        }

        function snap(v) {
            return state.gridEnabled ? Math.round(v / GRID_SIZE) * GRID_SIZE : v;
        }

        function openModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            el.style.animation = 'none';
            el.offsetHeight;
            el.style.animation = '';
        }

        function closeModal(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.style.animation = 'modalFadeOut 0.15s ease-out forwards';
            setTimeout(() => {
                el.classList.add('hidden');
                el.style.animation = '';
                if (!document.querySelector('[data-editor-modal]:not(.hidden)')) {
                    document.body.classList.remove('overflow-hidden');
                }
            }, 150);
        }

        function closeAllModals() {
            document.querySelectorAll('[data-editor-modal]').forEach((m) => {
                m.style.animation = 'modalFadeOut 0.15s ease-out forwards';
                setTimeout(() => {
                    m.classList.add('hidden');
                    m.style.animation = '';
                }, 150);
            });
            document.body.classList.remove('overflow-hidden');
        }

        function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = Math.floor(seconds % 60);
            return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
        }

        function getWaveMarkup(size = 'sm') {
            const h = size === 'lg' ? 'h-4' : 'h-3';
            return `
                <div class="inline-flex items-end gap-0.5" aria-hidden="true">
                    <span class="w-0.5 ${h} bg-white/90 rounded-full animate-pulse"></span>
                    <span class="w-0.5 ${h} bg-white/80 rounded-full animate-pulse [animation-delay:120ms]"></span>
                    <span class="w-0.5 ${h} bg-white/90 rounded-full animate-pulse [animation-delay:240ms]"></span>
                    <span class="w-0.5 ${h} bg-white/80 rounded-full animate-pulse [animation-delay:360ms]"></span>
                </div>
            `;
        }

        function getMusicCardMarkup(styleValue) {
            const title = refs.musicTitle.value || C.track_title;
            const artist = refs.musicArtist.value || C.artist;
            const cover = refs.musicCoverUrl.value || '';
            const isDark = document.documentElement.classList.contains('dark');
            const glassClass = isDark ? 'bg-white/10 border-white/25' : 'bg-white/65 border-white/70';
            const coverMarkup = cover ?
                `<img src="${cover}" alt="" class="w-full h-full object-cover">` :
                `<div class="w-full h-full bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center"><svg class="w-5 h-5 text-white/80" viewBox="0 0 24 24" fill="none"><path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19C3 17.3 4.3 16 6 16C7.7 16 9 17.3 9 19Z" stroke="currentColor" stroke-width="1.5"/><path d="M21 17C21 18.7 19.7 20 18 20C16.3 20 15 18.7 15 17C15 15.3 16.3 14 18 14C19.7 14 21 15.3 21 17Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5"/><path d="M15.7 3.8L11.7 5.1C10.4 5.5 9.8 5.7 9.4 6.3C9 6.8 9 7.5 9 8.9V12L21 8V7.5C21 5 21 3.8 20.2 3.2C19.3 2.6 18.1 3 15.7 3.8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></div>`;

            if (styleValue === 'fullscreen-blur') {
                return `
                    <div class="relative w-56 mx-auto text-center">
                        <div class="w-32 h-32 mx-auto rounded-2xl overflow-hidden shadow-2xl border-2 border-white/40 ${glassClass} backdrop-blur-md">${coverMarkup}</div>
                        <div class="mt-3">
                            <div class="text-base font-bold truncate text-white drop-shadow-lg">${title}</div>
                            <div class="text-sm text-white/85 truncate drop-shadow">${artist}</div>
                        </div>
                    </div>
                `;
            }

            if (styleValue === 'hero-cover') {
                return `
                    <div class="w-48 rounded-2xl ${glassClass} border backdrop-blur-md p-2 shadow-xl">
                        <div class="relative rounded-xl overflow-hidden">
                            <div class="w-full aspect-square">${coverMarkup}</div>
                            <div class="absolute left-2 bottom-2 inline-flex items-center gap-1.5 px-2 py-1 rounded-full bg-black/55 text-white text-[11px] border border-white/40">
                                ${getWaveMarkup('sm')}
                            </div>
                        </div>
                        <div class="mt-2 text-center">
                            <div class="text-xs font-bold truncate text-white">${title}</div>
                            <div class="text-[11px] text-white/85 truncate">${artist}</div>
                        </div>
                    </div>
                `;
            }

            if (styleValue === 'vinyl-spin') {
                return `
                    <div class="w-56 rounded-2xl ${glassClass} border backdrop-blur-md p-3 shadow-xl text-center">
                        <div class="mx-auto relative w-28 h-28 rounded-full border-4 border-black/70 bg-black/80 flex items-center justify-center animate-spin [animation-duration:4s]">
                            <div class="w-14 h-14 rounded-full overflow-hidden border border-white/50">${coverMarkup}</div>
                            <span class="absolute w-2 h-2 rounded-full bg-white"></span>
                        </div>
                        <div class="mt-3 text-xs font-bold truncate text-white">${title}</div>
                        <div class="text-[11px] text-white/85 truncate">${artist}</div>
                    </div>
                `;
            }

            return `
                <div class="max-w-[290px] inline-flex items-center gap-2 rounded-2xl ${glassClass} border backdrop-blur-md p-2 shadow-xl">
                    <div class="relative w-12 h-12 rounded-xl overflow-hidden shrink-0">
                        ${coverMarkup}
                        <div class="absolute inset-x-0 bottom-0 py-0.5 flex items-center justify-center bg-black/45">
                            ${getWaveMarkup('sm')}
                        </div>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold truncate text-white">${title}</div>
                        <div class="text-[11px] text-white/85 truncate">${artist}</div>
                    </div>
                </div>
            `;
        }

        function applyMusicStickerPosition() {
            const musicStyle = refs.musicStyleSelect?.value || 'wave-inline';
            const mode = state.musicPosition;
            const effective = mode === 'auto' ? (musicStyle === 'fullscreen-blur' ? 'center' : 'bottom-left') : mode;
            const keepHidden = refs.musicSticker.classList.contains('hidden');

            refs.musicSticker.className = 'z-[24] absolute max-w-[88%] text-white';
            refs.musicSticker.style.left = '';
            refs.musicSticker.style.top = '';
            refs.musicSticker.style.right = '';
            refs.musicSticker.style.bottom = '';
            refs.musicSticker.style.transform = '';
            refs.musicSticker.style.transformOrigin = 'top left';

            if (musicStyle === 'fullscreen-blur' && mode === 'auto') {
                refs.musicSticker.style.left = '50%';
                refs.musicSticker.style.top = '50%';
                refs.musicSticker.style.transform = 'translate(-50%, -50%)';
            } else if (effective === 'custom' && state.musicCustomPos) {
                refs.musicSticker.style.left = `${state.musicCustomPos.x}px`;
                refs.musicSticker.style.top = `${state.musicCustomPos.y}px`;
            } else if (effective === 'top-left') refs.musicSticker.classList.add('left-3', 'top-3');
            else if (effective === 'top-right') refs.musicSticker.classList.add('right-3', 'top-3');
            else if (effective === 'bottom-right') refs.musicSticker.classList.add('right-3', 'bottom-3');
            else refs.musicSticker.classList.add('left-3', 'bottom-3');
            if (state.musicScale !== 1) {
                refs.musicSticker.style.transform = `scale(${state.musicScale})`;
            }
            if (keepHidden) refs.musicSticker.classList.add('hidden');
        }

        function applyMusicStickerStyle(styleValue) {
            refs.musicStyleInput.value = styleValue;
            refs.musicSticker.innerHTML = getMusicCardMarkup(styleValue);
            applyMusicStickerPosition();
        }

        function captureMusicCustomPosFromDom() {
            if (refs.musicSticker.classList.contains('hidden')) return null;
            const stageRect = refs.previewStage.getBoundingClientRect();
            const rect = refs.musicSticker.getBoundingClientRect();
            if (!stageRect.width || !stageRect.height || !rect.width || !rect.height) return null;

            return {
                x: clamp(rect.left - stageRect.left, 0, stageRect.width - rect.width),
                y: clamp(rect.top - stageRect.top, 0, stageRect.height - rect.height)
            };
        }

        function getContentFlags() {
            const hasImage = !refs.imagePreview.classList.contains('hidden');
            const hasVideo = !refs.videoPreview.classList.contains('hidden');
            const hasMusic = refs.musicTitle.value.trim().length > 0;
            const hasTextElement = state.elements.some((e) => e.type === 'text');
            const hasCollage = state.collageItems.some((item) => item && item.previewUrl);
            return {
                hasImage,
                hasVideo,
                hasMusic,
                hasTextElement,
                hasCollage
            };
        }

        function renderFilterStrip() {
            const strip = document.getElementById('filterStrip');
            if (!strip) return;
            const previewSrc = refs.imagePreview?.src && !refs.imagePreview.classList.contains('hidden')
                ? refs.imagePreview.src : FILTER_PREVIEW_SRC;
            strip.innerHTML = FILTERS.map((f) => `
                <button type="button" data-filter="${f.id}"
                    class="filter-thumb flex flex-col items-center gap-1.5 min-w-[80px] p-1.5 rounded-xl transition ${state.activeFilter === f.id ? 'ring-2 ring-orange-500 bg-orange-50 dark:bg-orange-950/30' : 'hover:bg-gray-100 dark:hover:bg-gray-800'}">
                    <div class="w-16 h-16 rounded-xl overflow-hidden border-2 ${state.activeFilter === f.id ? 'border-orange-400' : 'border-gray-200 dark:border-gray-700'} bg-gray-100 dark:bg-gray-800 flex items-center justify-center shadow-sm">
                        <img src="${previewSrc}" class="w-full h-full object-cover" style="filter:${f.css}" alt="${f.name}" loading="lazy">
                    </div>
                    <span class="text-[11px] font-semibold ${state.activeFilter === f.id ? 'text-orange-600 dark:text-orange-400' : 'text-gray-500 dark:text-gray-400'}">${f.name}</span>
                </button>
            `).join('');
            strip.querySelectorAll('[data-filter]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.filter;
                    state.activeFilter = id;
                    const css = FILTERS.find((f) => f.id === id)?.css || '';
                    refs.imagePreview.style.filter = css;
                    refs.videoPreview.style.filter = css;
                    renderFilterStrip();
                    syncHiddenInputs();
                });
            });
        }

        function updateBoomerangBadge() {
            const badge = document.getElementById('boomerangBadge');
            if (!badge) return;
            const hasVideo = refs.videoPreview.src && !refs.videoPreview.classList.contains('hidden');
            const isBoomerang = state.mediaType === 'boomerang';
            badge.classList.toggle('hidden', !(hasVideo && isBoomerang));
        }

        function getActiveCollageSlotCount() {
            if (state.collageMode === 'triple') return 3;
            if (state.currentTemplate === 'collage_split') return 2;
            if (state.currentTemplate === 'collage_grid') return 4;
            return 0;
        }

        function renderCollageSlots() {
            const slotCount = getActiveCollageSlotCount();
            refs.collagePanel.classList.toggle('hidden', slotCount === 0);
            refs.collageSlotsGrid.innerHTML = '';

            for (let i = slotCount; i < state.collageItems.length; i += 1) {
                if (state.collageItems[i]?.previewUrl?.startsWith('blob:')) {
                    URL.revokeObjectURL(state.collageItems[i].previewUrl);
                }
                state.collageItems[i] = null;
                if (refs.collageInputs[i]) refs.collageInputs[i].value = '';
            }

            if (slotCount === 0) return;

            state.collageItems.slice(0, slotCount).forEach((item, index) => {
                const card = document.createElement('div');
                card.className =
                    'rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 p-2';

                const preview = item?.previewUrl ?
                    (item.type === 'video' ?
                        `<video src="${item.previewUrl}" class="h-20 w-full rounded-lg object-cover" muted loop autoplay playsinline></video>` :
                        `<img src="${item.previewUrl}" class="h-20 w-full rounded-lg object-cover" alt="">`) :
                    `<button type="button" data-collage-pick="${index}" class="h-20 w-full rounded-lg border border-dashed border-gray-300 dark:border-gray-700 flex flex-col items-center justify-center text-[11px] text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-800"><svg class="w-4 h-4 mb-1" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>${C.add}</button>`;

                card.innerHTML = `
                    ${preview}
                    <div class="mt-2 flex gap-1">
                        <button type="button" data-collage-pick="${index}" class="flex-1 rounded-lg border border-gray-300 dark:border-gray-600 px-2 py-1 text-[11px] font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">${item ? C.change : C.add}</button>
                        <button type="button" data-collage-remove="${index}" class="h-7 w-7 rounded-lg border border-red-300 text-red-600 ${item ? '' : 'opacity-40 pointer-events-none'}"><svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="none"><path d="M6 7L10.5 11.5M18 7L13.5 11.5M13.5 11.5L18 16M13.5 11.5L6 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M3 7H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8 7V5C8 4.4 8.4 4 9 4H15C15.6 4 16 4.4 16 5V7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    </div>
                `;
                refs.collageSlotsGrid.appendChild(card);
            });

            refs.collageSlotsGrid.querySelectorAll('[data-collage-pick]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const idx = Number(btn.dataset.collagePick);
                    refs.collageInputs[idx]?.click();
                });
            });
            refs.collageSlotsGrid.querySelectorAll('[data-collage-remove]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const idx = Number(btn.dataset.collageRemove);
                    clearCollageSlot(idx);
                });
            });
        }

        function clearCollageSlot(index) {
            const item = state.collageItems[index];
            if (item?.previewUrl?.startsWith('blob:')) {
                URL.revokeObjectURL(item.previewUrl);
            }
            state.collageItems[index] = null;
            if (refs.collageInputs[index]) refs.collageInputs[index].value = '';
            renderCollageSlots();
            applyTemplateOverlay();
            syncHiddenInputs();
        }

        function applyTemplateOverlay() {
            // Clear any fullscreen backdrop from previous mode
            refs.stageBackdrop.innerHTML = '';
            refs.stageBackdrop.classList.add('hidden');

            const mode = state.collageMode;
            const alpha = clamp(state.collageOpacity, 10, 95) / 100;
            const line = `rgba(255,255,255,${alpha})`;
            const flags = getContentFlags();
            const hasMedia = flags.hasImage || flags.hasVideo;
            const mediaMarkup = flags.hasImage ?
                `<img src="${refs.imagePreview.src}" class="w-full h-full object-cover" alt="">` :
                flags.hasVideo ?
                `<video src="${refs.videoPreview.src}" class="w-full h-full object-cover" muted autoplay loop playsinline></video>` :
                '';
            const collageSlotsMarkup = state.collageItems.map((item, idx) => {
                if (item?.previewUrl) {
                    if (item.type === 'video') {
                        return `<div class="rounded-xl overflow-hidden border border-white/50 shadow-lg"><video src="${item.previewUrl}" class="w-full h-full object-cover" muted autoplay loop playsinline></video></div>`;
                    }
                    return `<div class="rounded-xl overflow-hidden border border-white/50 shadow-lg"><img src="${item.previewUrl}" class="w-full h-full object-cover" alt=""></div>`;
                }
                return `<div class="rounded-xl border border-dashed border-white/70 bg-white/15 backdrop-blur flex items-center justify-center text-white/90 text-xs font-semibold">Slot ${idx + 1}</div>`;
            });

            refs.templateOverlay.innerHTML = '';
            refs.templateOverlay.style.backgroundImage = '';

            if (state.mediaType === 'collage') {
                if (mode === 'split') {
                    refs.templateOverlay.style.backgroundImage =
                        `linear-gradient(to right, transparent 48%, ${line} 49%, ${line} 51%, transparent 52%)`;
                    const firstTwo = collageSlotsMarkup.slice(0, 2);
                    refs.templateOverlay.innerHTML =
                        `<div class="absolute inset-0 grid grid-cols-2 gap-2 p-3">${firstTwo.join('')}</div>`;
                } else if (mode === 'grid') {
                    refs.templateOverlay.style.backgroundImage =
                        `linear-gradient(to right, transparent 33%, ${line} 34%, ${line} 35%, transparent 36%, transparent 66%, ${line} 67%, ${line} 68%, transparent 69%), linear-gradient(to bottom, transparent 33%, ${line} 34%, ${line} 35%, transparent 36%, transparent 66%, ${line} 67%, ${line} 68%, transparent 69%)`;
                    const four = collageSlotsMarkup.length >= 4 ? collageSlotsMarkup : [
                        `<div class="rounded-xl overflow-hidden border border-white/50 shadow-lg">${mediaMarkup || '<div class="w-full h-full bg-white/10"></div>'}</div>`,
                        `<div class="rounded-xl overflow-hidden border border-white/50 shadow-lg">${mediaMarkup || '<div class="w-full h-full bg-white/10"></div>'}</div>`,
                        `<div class="rounded-xl overflow-hidden border border-white/50 shadow-lg">${mediaMarkup || '<div class="w-full h-full bg-white/10"></div>'}</div>`,
                        `<div class="rounded-xl overflow-hidden border border-white/50 shadow-lg">${mediaMarkup || '<div class="w-full h-full bg-white/10"></div>'}</div>`
                    ];
                    refs.templateOverlay.innerHTML =
                        `<div class="absolute inset-0 grid grid-cols-2 grid-rows-2 gap-2 p-3">${four.join('')}</div>`;
                }
                return;
            }

            if (state.mediaType === 'music' && flags.hasMusic) {
                const musicStyle = refs.musicStyleSelect?.value || 'wave-inline';
                if (musicStyle === 'fullscreen-blur') {
                    const cover = refs.musicCoverUrl.value || '';
                    if (cover) {
                        refs.stageBackdrop.innerHTML = `
                            <div class="absolute inset-0 bg-cover bg-center" style="background-image:url('${cover}')"></div>
                            <div class="absolute inset-0 backdrop-blur-xl bg-black/30"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"></div>
                        `;
                        refs.stageBackdrop.classList.remove('hidden');
                    } else {
                        refs.stageBackdrop.innerHTML = `<div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900"></div>`;
                        refs.stageBackdrop.classList.remove('hidden');
                    }
                } else {
                    refs.stageBackdrop.innerHTML = '';
                    refs.stageBackdrop.classList.add('hidden');
                    refs.templateOverlay.innerHTML =
                        `<div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent"></div>`;
                }
            }
        }

        function applyTemplateBehavior(preset) {
            if (!preset) return;
            const supports = Array.isArray(preset.supports) ? preset.supports : [];
            const supportsCurrent = supports.includes(state.mediaType);

            if (!supportsCurrent && supports.includes('note')) {
                setMediaType('note', false);
                refs.imagePreview.classList.add('hidden');
                refs.videoPreview.classList.add('hidden');
                refs.imageInput.value = '';
                refs.videoInput.value = '';
            } else if (!supportsCurrent && supports.includes('video')) {
                setMediaType('video', false);
            } else if (!supportsCurrent && supports.includes('image')) {
                setMediaType('image', false);
            }

            if (preset.media === 'music' && !refs.musicTitle.value.trim()) {
                state.musicPosition = 'auto';
                refs.musicPositionSelect.value = 'auto';
            }
        }

        function setCollageMode(mode) {
            state.collageMode = mode;
            refs.collageModeSelect.value = mode;
        }

        function setMediaType(type) {
            const changed = state.mediaType !== type;
            state.mediaType = type;

            // Map mode to story_template value
            const templateMap = {
                image: 'camera',
                video: 'camera',
                text: 'text_poster',
                collage: 'collage_split',
                boomerang: 'boomerang',
                music: 'music',
                tocca_a_te: 'tocca_a_te'
            };
            state.currentTemplate = templateMap[type] || 'camera';
            refs.storyTemplateInput.value = state.currentTemplate;
            refs.mediaTypeInput.value = type;

            // Update mode tabs
            document.querySelectorAll('.mode-tab').forEach((tab) => {
                const isActive = tab.dataset.mode === type;
                tab.classList.toggle('bg-gradient-to-r', isActive);
                tab.classList.toggle('from-orange-500', isActive);
                tab.classList.toggle('to-pink-500', isActive);
                tab.classList.toggle('text-white', isActive);
                tab.classList.toggle('shadow-sm', isActive);
                tab.classList.toggle('bg-gray-100', !isActive);
                tab.classList.toggle('dark:bg-gray-800', !isActive);
                tab.classList.toggle('text-gray-700', !isActive);
                tab.classList.toggle('dark:text-gray-300', !isActive);
                tab.classList.toggle('hover:bg-gray-200', !isActive);
                tab.classList.toggle('dark:hover:bg-gray-700', !isActive);
            });

            // Show/hide panels
            document.querySelectorAll('.mode-panel').forEach((panel) => {
                panel.classList.add('hidden');
            });
            const panel = document.getElementById(`panel-${type}`);
            if (panel) panel.classList.remove('hidden');

            // Handle special modes
            if (type === 'text') {
                refs.imagePreview.classList.add('hidden');
                refs.videoPreview.classList.add('hidden');
                refs.imageInput.value = '';
                refs.videoInput.value = '';
                document.getElementById('createAaTool')?.classList.remove('hidden');
                document.getElementById('colorBgPanel')?.classList.remove('hidden');
            } else {
                document.getElementById('createAaTool')?.classList.add('hidden');
                document.getElementById('colorBgPanel')?.classList.add('hidden');
            }
            if (type === 'music') {
                refs.imagePreview.classList.add('hidden');
                refs.videoPreview.classList.add('hidden');
                refs.imageInput.value = '';
                refs.videoInput.value = '';
                // Set default dark background for standalone music
                refs.previewStage.style.background = '';
                const ours = Array.from(refs.previewStage.classList).filter(c => c.startsWith('from-') || c.startsWith('via-') || c.startsWith('to-'));
                refs.previewStage.classList.remove(...ours);
                refs.previewStage.classList.add('bg-gradient-to-br', 'from-slate-900', 'via-purple-900', 'to-slate-900');
                if (!refs.musicTitle.value.trim()) {
                    openModal('musicModal');
                }
            }
            if (type === 'tocca_a_te') {
                refs.imagePreview.classList.add('hidden');
                refs.videoPreview.classList.add('hidden');
                refs.imageInput.value = '';
                refs.videoInput.value = '';
                document.getElementById('isTemplateInput').value = '1';
            } else {
                document.getElementById('isTemplateInput').value = '0';
            }
            if (type === 'boomerang') {
                // Boomerang uses video mode
                document.querySelector('#panel-boomerang input[type="file"]')?.click();
            }
            if (type === 'collage') {
                state.collageMode = state.collageMode || 'split';
                renderCollageSlots();
            }

            syncHiddenInputs();
            updateStageVisibility();
        }

        // Mode tab click handler
        document.querySelectorAll('.mode-tab').forEach((tab) => {
            tab.addEventListener('click', () => {
                setMediaType(tab.dataset.mode);
            });
        });

        function updateStageVisibility() {
            const flags = getContentFlags();
            const hasElements = state.elements.length > 0;
            const isTextMode = state.mediaType === 'text';

            refs.uploadPlaceholder.classList.toggle('hidden', flags.hasImage || flags.hasVideo || flags.hasMusic || flags
                .hasCollage || hasElements || isTextMode);

            // Show Aa tool in Crea mode when no text yet
            const aaTool = document.getElementById('createAaTool');
            if (aaTool) {
                const hasText = state.elements.some(el => el.type === 'text');
                aaTool.classList.toggle('hidden', !isTextMode || hasText);
            }

            applyMusicStickerPosition();
            applyTemplateOverlay();
        }

        function applyTemplate(templateId) {
            state.currentTemplate = templateId;
            refs.storyTemplateInput.value = templateId;
            applyTemplateOverlay();
            syncHiddenInputs();
        }

        function isTemplateAvailableForMedia(preset) {
            return true;
        }

        function renderEmojiPicker() {
            refs.emojiPickerGrid.innerHTML = '';
            const handleSelect = (emojiObj) => {
                const native = emojiObj?.skins?.[0]?.native || emojiObj?.native || emojiObj;
                if (!native) return;
                addElement('emoji', native, {
                    style: {
                        size: 34,
                        emojiId: emojiObj?.id || '',
                        unified: emojiObj?.unified || ''
                    }
                });
                closeModal('emojiModal');
            };

            const pickerOptions = {
                onEmojiSelect: handleSelect,
                theme: 'auto',
                set: 'facebook',
                previewPosition: 'none',
                skinTonePosition: 'none'
            };

            if (window.EmojiMartPicker && window.EmojiMartPicker.Picker) {
                state.emojiRetryCount = 0;
                const picker = new window.EmojiMartPicker.Picker(pickerOptions);
                refs.emojiPickerGrid.appendChild(picker);
                return;
            }
            if (window.EmojiMart && window.EmojiMart.Picker) {
                state.emojiRetryCount = 0;
                const picker = new window.EmojiMart.Picker(pickerOptions);
                refs.emojiPickerGrid.appendChild(picker);
                return;
            }

            if (state.emojiRetryCount < 12) {
                state.emojiRetryCount += 1;
                const wait = document.createElement('div');
                wait.className =
                    'rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 text-sm text-gray-600 dark:text-gray-300';
                wait.textContent = C.loading;
                refs.emojiPickerGrid.appendChild(wait);
                setTimeout(renderEmojiPicker, 150);
                return;
            }

            const notice = document.createElement('div');
            notice.className =
                'rounded-2xl border border-amber-300/70 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900 dark:border-amber-500/50 dark:bg-amber-950/40 dark:text-amber-200';
            notice.textContent = C.emoji_picker_unavailable;
            refs.emojiPickerGrid.appendChild(notice);
        }

        function applyTextEffects(node, style) {
            const effect = style.effect || 'none';
            const textCase = style.textCase || 'none';
            node.style.textTransform = textCase === 'none' ? '' : textCase;
            node.style.textShadow = '';
            node.style.filter = '';
            node.style.letterSpacing = `${Number(style.tracking ?? 0)}px`;
            node.style.fontWeight = `${Number(style.weight ?? 700)}`;
            node.style.fontStyle = '';
            node.style.border = '';

            if (effect === 'shadow') {
                node.style.textShadow = '0 2px 8px rgba(0,0,0,.55)';
            } else if (effect === 'glow') {
                node.style.textShadow = '0 0 10px rgba(255,255,255,.65), 0 0 18px rgba(255,255,255,.45)';
            } else if (effect === 'outline') {
                node.style.textShadow =
                    '-1px -1px 0 rgba(0,0,0,.8), 1px -1px 0 rgba(0,0,0,.8), -1px 1px 0 rgba(0,0,0,.8), 1px 1px 0 rgba(0,0,0,.8)';
            } else if (effect === 'neon') {
                node.style.textShadow =
                    '0 0 4px rgba(255,255,255,.95), 0 0 12px rgba(56,189,248,.85), 0 0 24px rgba(6,182,212,.7)';
                node.style.letterSpacing = '0.02em';
            } else if (effect === 'retro') {
                node.style.textShadow = '2px 2px 0 rgba(0,0,0,.35), 4px 4px 0 rgba(0,0,0,.15)';
                node.style.letterSpacing = '0.03em';
            } else if (effect === 'soft3d') {
                node.style.textShadow = '0 1px 0 rgba(255,255,255,.22), 0 2px 0 rgba(0,0,0,.2), 0 4px 12px rgba(0,0,0,.35)';
            } else if (effect === 'cinema') {
                node.style.textShadow = '0 3px 16px rgba(0,0,0,.75)';
                node.style.filter = 'saturate(1.2)';
            } else if (effect === 'blur') {
                node.style.textShadow = '0 0 16px rgba(255,255,255,.55), 0 0 28px rgba(59,130,246,.45)';
                node.style.filter = 'contrast(1.05)';
            } else if (effect === 'metal') {
                node.style.textShadow = '0 1px 0 rgba(255,255,255,.35), 0 2px 6px rgba(0,0,0,.45)';
                node.style.filter = 'grayscale(0.15)';
            } else if (effect === 'sticker') {
                node.style.textShadow = '0 4px 14px rgba(0,0,0,.45)';
                node.style.border = '2px solid rgba(255,255,255,.9)';
            }
        }

        function hexToRgba(hex, opacityPercent = 80) {
            const cleaned = (hex || '#111827').replace('#', '');
            if (cleaned.length !== 6) return 'rgba(17,24,39,0.8)';
            const r = Number.parseInt(cleaned.slice(0, 2), 16);
            const g = Number.parseInt(cleaned.slice(2, 4), 16);
            const b = Number.parseInt(cleaned.slice(4, 6), 16);
            const a = clamp(Number(opacityPercent) / 100, 0, 1);
            return `rgba(${r},${g},${b},${a})`;
        }

        function applyTextPreset(preset) {
            const setValue = (id, value) => {
                const el = document.getElementById(id);
                if (el) el.value = String(value);
            };
            if (preset === 'minimal') {
                setValue('textFont', 'font-modern');
                setValue('textAlign', 'center');
                setValue('textWeight', 600);
                setValue('textEffect', 'none');
                setValue('textCase', 'none');
                setValue('textTracking', 0.5);
                setValue('textBgOpacity', 35);
                setValue('textColor', '#ffffff');
                setValue('textBg', '#0f172a');
            } else if (preset === 'headline') {
                setValue('textFont', 'font-modern');
                setValue('textAlign', 'left');
                setValue('textWeight', 800);
                setValue('textEffect', 'shadow');
                setValue('textCase', 'uppercase');
                setValue('textTracking', 1.5);
                setValue('textBgOpacity', 65);
                setValue('textColor', '#ffffff');
                setValue('textBg', '#111827');
            } else if (preset === 'neon') {
                setValue('textFont', 'font-modern');
                setValue('textAlign', 'center');
                setValue('textWeight', 700);
                setValue('textEffect', 'neon');
                setValue('textCase', 'uppercase');
                setValue('textTracking', 2);
                setValue('textBgOpacity', 30);
                setValue('textColor', '#e0f2fe');
                setValue('textBg', '#082f49');
            } else if (preset === 'editorial') {
                setValue('textFont', 'font-classic');
                setValue('textAlign', 'center');
                setValue('textWeight', 700);
                setValue('textEffect', 'soft3d');
                setValue('textCase', 'capitalize');
                setValue('textTracking', 0.5);
                setValue('textBgOpacity', 50);
                setValue('textColor', '#f8fafc');
                setValue('textBg', '#1e293b');
            }
        }

        function updateTextModalPreview() {
            const preview = document.getElementById('textModalPreview');
            if (!preview) return;

            const textValue = document.getElementById('textModalValue').value.trim() || C.preview;
            const fontClass = document.getElementById('textFont').value;
            const align = document.getElementById('textAlign').value;
            const size = Number(document.getElementById('textSize').value || 28);
            const color = document.getElementById('textColor').value;
            const bgHex = document.getElementById('textBg').value;
            const bgOpacity = Number(document.getElementById('textBgOpacity').value || 80);
            const effect = document.getElementById('textEffect').value;
            const textCase = document.getElementById('textCase').value;
            const weight = Number(document.getElementById('textWeight').value || 700);
            const tracking = Number(document.getElementById('textTracking').value || 0);
            const fontMap = {
                'font-inter': '"Inter", sans-serif',
                'font-playfair': '"Playfair Display", serif',
                'font-courier': '"Courier Prime", monospace',
                'font-caveat': '"Caveat", cursive',
                'font-classic': '"Georgia", serif'
            };

            preview.textContent = textValue;
            preview.style.fontFamily = fontMap[fontClass] || 'inherit';
            preview.style.fontSize = `${clamp(size, 14, 64)}px`;
            preview.style.color = color;
            preview.style.background = hexToRgba(bgHex, bgOpacity);
            preview.style.padding = '0.1rem 0.45rem';
            preview.style.borderRadius = '0.55rem';
            preview.style.textAlign = align;

            applyTextEffects(preview, {
                effect,
                textCase,
                weight,
                tracking
            });
        }

        function renderTagSuggestions(query) {
            const q = query.trim().toLowerCase().replace(/^@+/, '');
            if (q.length < 1) {
                refs.tagSuggestions.classList.add('hidden');
                refs.tagSuggestions.innerHTML = '';
                return;
            }

            const items = TAG_SUGGESTIONS.filter((u) => (u.username || '').length > 0 && ((u.username || '')
                    .toLowerCase().includes(q) || (u.name || '').toLowerCase().includes(q)))
                .slice(0, 8);
            if (!items.length) {
                refs.tagSuggestions.classList.add('hidden');
                refs.tagSuggestions.innerHTML = '';
                return;
            }

            refs.tagSuggestions.innerHTML = items.map((u) => `
                <button type="button" data-tag-select="${u.username}" class="w-full px-3 py-2 flex items-center gap-2 text-left hover:bg-gray-50 dark:hover:bg-gray-800">
                    ${u.avatar ? `<img src="/storage/${u.avatar}" class="w-7 h-7 rounded-full object-cover border border-gray-200" alt="">` : `<span class="w-7 h-7 rounded-full bg-gray-200 dark:bg-gray-700"></span>`}
                    <span class="min-w-0">
                        <span class="block text-sm text-gray-900 dark:text-gray-100 truncate">@${u.username}</span>
                        <span class="block text-[11px] text-gray-500 truncate">${u.name || ''}</span>
                    </span>
                </button>
            `).join('');
            refs.tagSuggestions.classList.remove('hidden');

            refs.tagSuggestions.querySelectorAll('[data-tag-select]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    document.getElementById('tagUsername').value = btn.dataset.tagSelect || '';
                    refs.tagSuggestions.classList.add('hidden');
                });
            });
        }

        function elementToDom(item) {
            const node = document.createElement('div');
            node.dataset.storyElement = '1';
            node.className =
                'absolute max-w-[78%] rounded-xl px-2.5 py-2 leading-tight font-bold cursor-grab select-none border border-white/45 shadow-lg break-words';
            node.style.left = `${item.x}px`;
            node.style.top = `${item.y}px`;
            node.dataset.id = item.id;
            node.dataset.eid = item.id;

            if (item.type === 'text') {
                node.textContent = item.content;
                node.classList.add('bg-slate-900/70', 'text-white');
                node.style.fontSize = `${item.style.size || 26}px`;
                node.style.color = item.style.color || '#ffffff';
                node.style.background = item.style.bg || 'rgba(17,24,39,0.68)';
                node.style.textAlign = item.style.align || 'left';
                node.style.fontFamily = item.style.font || 'inherit';
                applyTextEffects(node, item.style || {});
                const anim = item.style.animation || 'none';
                if (anim !== 'none') {
                    node.classList.add('story-text-anim', `anim-${anim}`);
                    node.style.setProperty('--anim-duration', `${item.style.animDuration || 500}ms`);
                }
            }

            if (item.type === 'tag') {
                node.textContent = item.content;
                node.classList.add('bg-orange-500/90', 'text-white');
                node.style.fontSize = `${item.style.size || 18}px`;
                if (item.style.variant === 'glass') {
                    node.classList.add('bg-white/25', 'backdrop-blur', 'text-white');
                } else if (item.style.variant === 'outline') {
                    node.classList.add('bg-black/35', 'border-2', 'border-white/80', 'text-white');
                }
            }

            if (item.type === 'emoji') {
                node.innerHTML = '';
                node.classList.add('!p-0', '!border-0', '!bg-transparent', '!shadow-none');
                const size = item.style.size || 34;
                if (window.customElements && window.customElements.get('em-emoji')) {
                    const em = document.createElement('em-emoji');
                    if (item.style.emojiId) em.setAttribute('id', item.style.emojiId);
                    else em.setAttribute('native', item.content);
                    em.setAttribute('set', 'facebook');
                    em.setAttribute('size', String(size));
                    node.appendChild(em);
                } else {
                    node.textContent = item.content;
                    node.style.fontSize = `${size}px`;
                }
            }

            const tb = document.createElement('div');
            tb.className =
                'floating-tb absolute -top-10 right-0 flex items-center gap-1 px-1.5 py-1 rounded-lg bg-gray-900/85 backdrop-blur-sm border border-white/15 shadow-lg opacity-0 transition-opacity duration-150 pointer-events-none';
            tb.dataset.tbFor = item.id;

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className =
                'h-7 w-7 rounded-md bg-white/10 hover:bg-red-500/80 text-white text-xs flex items-center justify-center transition-colors';
            delBtn.innerHTML = '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><path d="M6 7L10.5 11.5M18 7L13.5 11.5M13.5 11.5L18 16M13.5 11.5L6 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M3 7H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8 7V5C8 4.4 8.4 4 9 4H15C15.6 4 16 4.4 16 5V7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            delBtn.addEventListener('click', (e) => { e.stopPropagation();
                removeElement(item.id); });
            tb.appendChild(delBtn);

            if (item.type === 'text') {
                const shBtn = document.createElement('button');
                shBtn.type = 'button';
                shBtn.className =
                    'h-7 w-7 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs flex items-center justify-center transition-colors';
                shBtn.innerHTML = '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
                shBtn.addEventListener('click', (e) => { e.stopPropagation();
                    resizeTextElement(item.id, -2); });
                tb.appendChild(shBtn);

                const grBtn = document.createElement('button');
                grBtn.type = 'button';
                grBtn.className =
                    'h-7 w-7 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs flex items-center justify-center transition-colors';
                grBtn.innerHTML = '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
                grBtn.addEventListener('click', (e) => { e.stopPropagation();
                    resizeTextElement(item.id, 2); });
                tb.appendChild(grBtn);

                const edBtn = document.createElement('button');
                edBtn.type = 'button';
                edBtn.className =
                    'h-7 w-7 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs flex items-center justify-center transition-colors';
                edBtn.innerHTML = '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M4.5 20.5C5.1 21.1 6.3 21.1 8.1 20.3L19.2 13.3C21 12.2 21.8 11.7 21.8 10.9C21.8 10.1 21 9.6 19.2 8.5L12.6 4.6C10.8 3.5 9.9 3 9.1 3C8.3 3 7.4 3.5 5.6 4.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M14.5 6L19.5 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                edBtn.addEventListener('click', (e) => { e.stopPropagation();
                    editTextElement(item.id); });
                tb.appendChild(edBtn);
            }

            if (item.type === 'emoji') {
                const shBtn = document.createElement('button');
                shBtn.type = 'button';
                shBtn.className =
                    'h-7 w-7 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs flex items-center justify-center transition-colors';
                shBtn.innerHTML = '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
                shBtn.addEventListener('click', (e) => { e.stopPropagation();
                    resizeTextElement(item.id, -2); });
                tb.appendChild(shBtn);

                const grBtn = document.createElement('button');
                grBtn.type = 'button';
                grBtn.className =
                    'h-7 w-7 rounded-md bg-white/10 hover:bg-white/20 text-white text-xs flex items-center justify-center transition-colors';
                grBtn.innerHTML = '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
                grBtn.addEventListener('click', (e) => { e.stopPropagation();
                    resizeTextElement(item.id, 2); });
                tb.appendChild(grBtn);
            }

            node.appendChild(tb);

            const selectElement = (e) => {
                e.stopPropagation();
                state.selectedElementId = item.id;
                document.querySelectorAll('[data-story-element]').forEach((el) => {
                    const isSelected = el.dataset.id === item.id;
                    el.dataset.selected = isSelected ? 'true' : 'false';
                    const t = el.querySelector('.floating-tb');
                    if (t) {
                        t.classList.toggle('opacity-0', !isSelected);
                        t.classList.toggle('pointer-events-none', !isSelected);
                        t.classList.toggle('opacity-100', isSelected);
                        t.classList.toggle('pointer-events-auto', isSelected);
                    }
                });
            };

            node.addEventListener('pointerdown', selectElement);
            node.addEventListener('pointerdown', (event) => startDrag(event, item.id));
            node.addEventListener('wheel', (event) => onElementWheel(event, item.id), {
                passive: false
            });
            return node;
        }

        function onElementWheel(event, id) {
            event.preventDefault();
            const delta = event.deltaY > 0 ? -1 : 1;
            state.elements = state.elements.map((el) => {
                if (el.id !== id) return el;
                if (el.type === 'text') {
                    return {
                        ...el,
                        style: {
                            ...el.style,
                            size: clamp((el.style.size || 28) + delta, 14, 84)
                        }
                    };
                }
                if (el.type === 'emoji') {
                    return {
                        ...el,
                        style: {
                            ...el.style,
                            size: clamp((el.style.size || 34) + delta, 20, 110)
                        }
                    };
                }
                if (el.type === 'tag') {
                    return {
                        ...el,
                        style: {
                            ...el.style,
                            size: clamp((el.style.size || 18) + delta, 12, 44)
                        }
                    };
                }
                return el;
            });
            renderElements();
        }

        function renderElements(sync = true) {
            refs.elementsLayer.innerHTML = '';
            refs.elementsList.innerHTML = '';

            state.elements.forEach((item) => {
                refs.elementsLayer.appendChild(elementToDom(item));

                const row = document.createElement('div');
                row.className =
                    'flex items-center gap-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900/60 px-3 py-2 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-800/60 transition';
                const iconMap = { text: 'text-purple-500', tag: 'text-blue-500', emoji: 'text-amber-500' };
                const colorMap = { text: 'text-purple-500', tag: 'text-blue-500', emoji: 'text-amber-500' };
                const svgMap = {
                    text: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M22 8V7C22 5.1 22 4.2 21.4 3.6C20.8 3 19.9 3 18 3H12H8C6.1 3 5.2 3 4.6 3.6C4 4.2 4 5.1 4 7V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M12 3V21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 21H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                    tag: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke="currentColor" stroke-width="1.5"/><path d="M11 7L8 17M16 7L13 17M18 10H7M17 14H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                    emoji: '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M9 16C9.9 16.6 10.9 17 12 17C13.1 17 14.1 16.6 15 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M16 10.5C16 11.3 15.6 12 15 12C14.4 12 14 11.3 14 10.5C14 9.7 14.4 9 15 9C15.6 9 16 9.7 16 10.5Z" fill="currentColor"/><ellipse cx="9" cy="10.5" rx="1" ry="1.5" fill="currentColor"/></svg>'
                };
                row.innerHTML = `
                    <span class="${colorMap[item.type] || 'text-gray-400'}">${svgMap[item.type] || '<svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5"/></svg>'}</span>
                    <div class="truncate flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-800 dark:text-gray-200 truncate">${item.content}</div>
                    </div>
                `;
                row.addEventListener('click', () => {
                    const el = document.querySelector(`[data-eid="${item.id}"]`);
                    if (el) el.dispatchEvent(new PointerEvent('pointerdown', { bubbles: true }));
                });
                refs.elementsList.appendChild(row);
            });

            refs.elementsCount.textContent = `${state.elements.length}`;

            if (sync) {
                syncHiddenInputs();
            }
            updateStageVisibility();
        }

        function addElement(type, content, options = {}) {
            const item = {
                id: uid(),
                type,
                content,
                x: options.x ?? 42,
                y: options.y ?? 76,
                style: options.style || {}
            };
            state.elements.push(item);
            renderElements();
        }

        function resizeTextElement(id, delta) {
            state.elements = state.elements.map((el) => {
                if (el.id !== id) return el;
                if (el.type === 'text') {
                    const next = clamp((el.style.size || 28) + delta, 14, 84);
                    return { ...el, style: { ...el.style, size: next } };
                }
                if (el.type === 'emoji') {
                    const next = clamp((el.style.size || 34) + delta, 20, 110);
                    return { ...el, style: { ...el.style, size: next } };
                }
                return el;
            });
            renderElements();
        }

        function removeElement(id) {
            state.elements = state.elements.filter((item) => item.id !== id);
            renderElements();
        }

        function editTextElement(id) {
            const target = state.elements.find((e) => e.id === id);
            if (!target) return;

            document.getElementById('textModalValue').value = target.content;
            document.getElementById('textFont').value = target.style.fontClass || 'font-modern';
            document.getElementById('textAlign').value = target.style.align || 'left';
            document.getElementById('textSize').value = target.style.size || 28;
            document.getElementById('textColor').value = target.style.color || '#ffffff';
            document.getElementById('textBg').value = target.style.bgHex || '#111827';
            document.getElementById('textWeight').value = target.style.weight || 700;
            document.getElementById('textTracking').value = target.style.tracking || 0;
            document.getElementById('textBgOpacity').value = target.style.bgOpacity ?? 80;
            document.getElementById('textEffect').value = target.style.effect || 'none';
            document.getElementById('textCase').value = target.style.textCase || 'none';
            document.getElementById('textPreset').value = target.style.preset || 'custom';
            document.getElementById('textAnimation').value = target.style.animation || 'none';
            document.getElementById('textAnimDuration').value = target.style.animDuration || 500;
            updateTextModalPreview();

            openModal('textModal');

            const confirmBtn = document.getElementById('addTextConfirmBtn');
            confirmBtn.dataset.editing = id;
            confirmBtn.textContent = 'Aggiorna';
        }

        function startDrag(event, id) {
            event.preventDefault();
            const node = event.currentTarget;
            if (!node) return;
            const stageRect = refs.previewStage.getBoundingClientRect();
            const rect = node.getBoundingClientRect();

            state.dragging = {
                id,
                node,
                startX: event.clientX,
                startY: event.clientY,
                originX: rect.left - stageRect.left,
                originY: rect.top - stageRect.top,
                width: rect.width,
                height: rect.height
            };

            node.style.willChange = 'transform';
            node.style.zIndex = '50';
            node.classList.add('dragging', 'scale-105', 'cursor-grabbing');
            state.dragRafId = null;
            refs.trashDock.classList.remove('hidden');
        }

        function startMusicDrag(event) {
            if (refs.musicSticker.classList.contains('hidden')) return;
            event.preventDefault();
            const node = refs.musicSticker;
            const stageRect = refs.previewStage.getBoundingClientRect();
            const rect = node.getBoundingClientRect();

            state.draggingMusic = {
                startX: event.clientX,
                startY: event.clientY,
                originX: rect.left - stageRect.left,
                originY: rect.top - stageRect.top,
                width: rect.width,
                height: rect.height
            };

            node.classList.add('scale-105', 'cursor-grabbing');
            refs.trashDock.classList.remove('hidden');
            state.musicPosition = 'custom';
            refs.musicPositionSelect.value = 'custom';
            state.musicCustomPos = {
                x: clamp(rect.left - stageRect.left, 0, stageRect.width - rect.width),
                y: clamp(rect.top - stageRect.top, 0, stageRect.height - rect.height)
            };
            applyMusicStickerPosition();
            syncHiddenInputs();
        }

        function onMusicWheel(event) {
            if (refs.musicSticker.classList.contains('hidden')) return;
            event.preventDefault();
            const delta = event.deltaY > 0 ? -0.05 : 0.05;
            state.musicScale = clamp(state.musicScale + delta, 0.7, 1.6);
            applyMusicStickerPosition();
            syncHiddenInputs();
        }

        function isOverTrash() {
            if (!state.dragging && !state.draggingMusic) return false;
            const trashRect = refs.trashDock.getBoundingClientRect();
            const stageRect = refs.previewStage.getBoundingClientRect();
            let cx = 0;
            let cy = 0;

            if (state.dragging) {
                const current = state.elements.find((e) => e.id === state.dragging.id);
                if (!current) return false;
                cx = stageRect.left + current.x + (state.dragging.width / 2);
                cy = stageRect.top + current.y + (state.dragging.height / 2);
            } else {
                const x = state.musicCustomPos?.x ?? 0;
                const y = state.musicCustomPos?.y ?? 0;
                cx = stageRect.left + x + (state.draggingMusic.width / 2);
                cy = stageRect.top + y + (state.draggingMusic.height / 2);
            }

            return cx >= trashRect.left && cx <= trashRect.right && cy >= trashRect.top && cy <= trashRect.bottom;
        }

        function getElementRects() {
            const stageRect = refs.previewStage.getBoundingClientRect();
            return state.elements
                .filter((el) => el.id !== state.dragging?.id)
                .map((el) => {
                    const node = refs.elementsLayer.querySelector(`[data-eid="${el.id}"]`);
                    if (!node) return null;
                    const r = node.getBoundingClientRect();
                    return {
                        left: r.left - stageRect.left,
                        top: r.top - stageRect.top,
                        right: r.right - stageRect.left,
                        bottom: r.bottom - stageRect.top,
                        cx: r.left + r.width / 2 - stageRect.left,
                        cy: r.top + r.height / 2 - stageRect.top,
                        width: r.width,
                        height: r.height
                    };
                })
                .filter(Boolean);
        }

        function computeAlignment(x, y, w, h, stageW, stageH, elementRects) {
            let snapX = x, snapY = y;
            let guideH = null, guideV = null;

            const cx = x + w / 2, cy = y + h / 2;
            const right = x + w, bottom = y + h;

            // Canvas center alignment
            const canvasMidX = stageW / 2;
            const canvasMidY = stageH / 2;

            if (Math.abs(cx - canvasMidX) < ALIGN_THRESHOLD) {
                snapX = canvasMidX - w / 2;
                guideV = canvasMidX;
            }
            if (Math.abs(cy - canvasMidY) < ALIGN_THRESHOLD) {
                snapY = canvasMidY - h / 2;
                guideH = canvasMidY;
            }

            // Align to other elements
            for (const r of elementRects) {
                // Vertical alignment (x-axis)
                if (guideV === null) {
                    if (Math.abs(x - r.left) < ALIGN_THRESHOLD) { snapX = r.left; guideV = r.left; }
                    else if (Math.abs(cx - r.cx) < ALIGN_THRESHOLD) { snapX = r.cx - w / 2; guideV = r.cx; }
                    else if (Math.abs(right - r.right) < ALIGN_THRESHOLD) { snapX = r.right - w; guideV = r.right; }
                }
                // Horizontal alignment (y-axis)
                if (guideH === null) {
                    if (Math.abs(y - r.top) < ALIGN_THRESHOLD) { snapY = r.top; guideH = r.top; }
                    else if (Math.abs(cy - r.cy) < ALIGN_THRESHOLD) { snapY = r.cy - h / 2; guideH = r.cy; }
                    else if (Math.abs(bottom - r.bottom) < ALIGN_THRESHOLD) { snapY = r.bottom - h; guideH = r.bottom; }
                }
            }

            return { x: snapX, y: snapY, guideH, guideV };
        }

        function showGuides(guideH, guideV, stageW, stageH) {
            const hasH = guideH !== null;
            const hasV = guideV !== null;
            refs.alignmentGuides.style.display = (hasH || hasV) ? 'block' : 'none';
            if (hasH) {
                refs.guideH.style.top = `${guideH}px`;
                refs.guideH.style.display = 'block';
            } else {
                refs.guideH.style.display = 'none';
            }
            if (hasV) {
                refs.guideV.style.left = `${guideV}px`;
                refs.guideV.style.display = 'block';
            } else {
                refs.guideV.style.display = 'none';
            }
        }

        function onDrag(event) {
            if (!state.dragging && !state.draggingMusic) return;

            if (state.draggingMusic) {
                const dx = event.clientX - state.draggingMusic.startX;
                const dy = event.clientY - state.draggingMusic.startY;
                const stageRect = refs.previewStage.getBoundingClientRect();

                let x = state.draggingMusic.originX + dx;
                let y = state.draggingMusic.originY + dy;
                x = clamp(x, 0, stageRect.width - state.draggingMusic.width);
                y = clamp(y, 0, stageRect.height - state.draggingMusic.height);

                state.musicCustomPos = { x, y };
                refs.musicSticker.style.left = `${x}px`;
                refs.musicSticker.style.top = `${y}px`;
                refs.musicSticker.style.right = '';
                refs.musicSticker.style.bottom = '';
                refs.musicSticker.classList.remove('-translate-x-1/2', '-translate-y-1/2');
                refs.musicSticker.style.transformOrigin = 'top left';
                refs.musicSticker.style.transform = state.musicScale !== 1 ? `scale(${state.musicScale})` : '';
                syncHiddenInputs();
            } else if (state.dragging.node) {
                const stageRect = refs.previewStage.getBoundingClientRect();
                const dx = event.clientX - state.dragging.startX;
                const dy = event.clientY - state.dragging.startY;

                let x = state.dragging.originX + dx;
                let y = state.dragging.originY + dy;
                x = clamp(snap(x), 0, stageRect.width - state.dragging.width);
                y = clamp(snap(y), 0, stageRect.height - state.dragging.height);

                const elementRects = getElementRects();
                const align = computeAlignment(x, y, state.dragging.width, state.dragging.height, stageRect.width, stageRect.height, elementRects);
                x = align.x;
                y = align.y;

                showGuides(align.guideH, align.guideV, stageRect.width, stageRect.height);

                state.dragging.currentX = x;
                state.dragging.currentY = y;

                if (state.dragRafId) {
                    cancelAnimationFrame(state.dragRafId);
                }
                state.dragRafId = requestAnimationFrame(() => {
                    state.dragRafId = null;
                    state.dragging.node.style.transform = `translate(${x - state.dragging.originX}px, ${y - state.dragging.originY}px)`;
                    state.dragging.node.style.opacity = isOverTrash() ? '0.5' : '1';
                    refs.trashDock.classList.toggle('scale-105', isOverTrash());
                    refs.trashDock.classList.toggle('bg-red-900/95', isOverTrash());
                });
            }
        }

        function endDrag() {
            if (!state.dragging && !state.draggingMusic) return;

            if (state.dragRafId) {
                cancelAnimationFrame(state.dragRafId);
                state.dragRafId = null;
            }

            if (state.dragging) {
                const node = state.dragging.node;
                if (node) {
                    node.style.willChange = '';
                    node.style.zIndex = '';
                    node.style.transform = '';
                    node.style.opacity = '';
                    node.classList.remove('dragging', 'scale-105', 'cursor-grabbing');
                }
                if (isOverTrash()) {
                    removeElement(state.dragging.id);
                    showToast('Elemento eliminato', 'success');
                } else if (state.dragging.currentX != null) {
                    state.elements = state.elements.map((el) =>
                        el.id === state.dragging.id ? { ...el, x: state.dragging.currentX, y: state.dragging.currentY } : el
                    );
                }
                renderElements(false);
                syncHiddenInputs();
            }

            if (state.draggingMusic) {
                refs.musicSticker.classList.remove('scale-105', 'cursor-grabbing');
                if (isOverTrash()) {
                    clearSelectedMusic();
                    showToast('Elemento eliminato', 'success');
                }
            }

            state.dragging = null;
            state.draggingMusic = null;
            refs.trashDock.classList.add('hidden');
            refs.trashDock.classList.remove('scale-105', 'bg-red-900/95');
            refs.alignmentGuides.style.display = 'none';
            refs.guideH.style.display = 'none';
            refs.guideV.style.display = 'none';
        }

        function deselectAllElements() {
            state.selectedElementId = null;
            document.querySelectorAll('[data-story-element]').forEach((el) => {
                el.dataset.selected = 'false';
                const t = el.querySelector('.floating-tb');
                if (t) {
                    t.classList.add('opacity-0', 'pointer-events-none');
                    t.classList.remove('opacity-100', 'pointer-events-auto');
                }
            });
        }

        refs.previewStage.addEventListener('pointerdown', (e) => {
            if (e.target === refs.previewStage || e.target === refs.elementsLayer || e.target.id === 'trashDock') {
                deselectAllElements();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') deselectAllElements();
        });

        function syncHiddenInputs() {
            if (state.musicPosition === 'custom' && !state.musicCustomPos) {
                state.musicCustomPos = captureMusicCustomPosFromDom();
            }
            const stageRect = refs.previewStage.getBoundingClientRect();
            const stageW = Math.max(1, Math.round(stageRect.width || 0));
            const stageH = Math.max(1, Math.round(stageRect.height || 0));
            const musicCustomRel = state.musicCustomPos ? {
                x: Number((state.musicCustomPos.x / stageW).toFixed(6)),
                y: Number((state.musicCustomPos.y / stageH).toFixed(6))
            } : null;
            const textEntries = state.elements.filter((e) => e.type === 'text').map((e) => e.content);
            const emojiEntries = state.elements.filter((e) => e.type === 'emoji').map((e) => ({
                type: 'emoji',
                value: e.content,
                x: e.x,
                y: e.y,
                size: e.style.size || 34
            }));
            const mentionEntries = state.elements.filter((e) => e.type === 'tag').map((e) => ({
                username: e.content.replace('@', ''),
                x: e.x,
                y: e.y
            }));
            const firstText = state.elements.find((e) => e.type === 'text');

            refs.textOverlayInput.value = textEntries.join(' | ').slice(0, 500);
            refs.stickersInput.value = JSON.stringify(emojiEntries);
            refs.mentionsInput.value = JSON.stringify(mentionEntries);
            refs.noteEmojiInput.value = emojiEntries.length ? emojiEntries[0].value : '';
            const textOnlyTemplate = state.currentTemplate === 'text_poster' || state.mediaType === 'text';
            refs.noteInput.value = textOnlyTemplate ? (textEntries[0] || '').slice(0, 160) : '';
            // Capture actual stage background for viewer rendering
            const stage = refs.previewStage;
            let stageBg = stage.style.background || '';
            if (!stageBg) {
                const computedBg = window.getComputedStyle(stage).background;
                if (computedBg && computedBg !== 'none' && !computedBg.includes('gradient') && computedBg !== 'rgba(0, 0, 0, 0)') {
                    stageBg = computedBg;
                }
            }
            refs.noteBackgroundInput.value = textOnlyTemplate ? (stageBg || firstText?.style?.bgHex || '#111827') : '';
            const drawDataPayload = {
                grid: state.gridEnabled,
                template: state.currentTemplate,
                collageMode: state.collageMode,
                collageOpacity: state.collageOpacity,
                collageItems: state.collageItems.map((item, slot) => item ? ({
                    slot,
                    type: item.type,
                    name: item.name || ''
                }) : null).filter(Boolean),
                mediaType: state.mediaType,
                musicStyle: refs.musicStyleInput.value,
                musicPosition: state.musicPosition,
                musicCustomPos: state.musicCustomPos,
                musicCustomRel,
                musicScale: state.musicScale,
                elements: state.elements,
                _templateId: window.__appliedTemplateId || null,
                _templateName: window.__appliedTemplateName || null,
            };
            // Store background into draw_data for viewer
            if (state.mediaType === 'text' || state.mediaType === 'music' || state.currentTemplate === 'text_poster') {
                const stageBg = refs.previewStage.style.background || '';
                if (stageBg) drawDataPayload._background = stageBg;
            }
            refs.drawDataInput.value = JSON.stringify(drawDataPayload);
            const positionPayload = {
                mode: state.musicPosition,
                scale: state.musicScale
            };
            if (state.musicPosition === 'custom' && state.musicCustomPos) {
                positionPayload.x = Math.round(state.musicCustomPos.x);
                positionPayload.y = Math.round(state.musicCustomPos.y);
                positionPayload.stageW = stageW;
                positionPayload.stageH = stageH;
                positionPayload.relX = Number((state.musicCustomPos.x / stageW).toFixed(6));
                positionPayload.relY = Number((state.musicCustomPos.y / stageH).toFixed(6));
            }
            refs.musicPositionInput.value = JSON.stringify(positionPayload);
            // Sync locked elements
            const locked = state.elements.filter(el => el.locked).map(el => el.uid);
            document.getElementById('lockedElementsInput').value = JSON.stringify(locked);
        }

        function setPreviewSource(url, duration, coverUrl = null) {
            if (!url) {
                refs.musicPreviewControls.classList.add('hidden');
                refs.musicPreviewUrl.value = '';
                refs.musicCoverUrl.value = '';
                state.previewAudio.pause();
                state.previewAudio.src = '';
                resetWaveform();
                return;
            }

            const d = Math.min(duration || 30, 30);
            refs.musicPreviewTotal.textContent = formatTime(d);
            refs.musicStartSlider.max = d;
            refs.musicStartSlider.value = 0;
            refs.musicStartLabel.textContent = '00:00';
            state.previewAudio.src = url;
            state.waveformDuration = d;
            refs.musicPreviewUrl.value = url;
            refs.musicCoverUrl.value = coverUrl || '';
            refs.musicPreviewControls.classList.remove('hidden');
            initWaveform(d);
        }

        /* ── Waveform: peak generation ──────────────────────────── */

        function seededRandom(seed) {
            let s = seed;
            return function() {
                s = (s * 16807 + 0) % 2147483647;
                return (s - 1) / 2147483646;
            };
        }

        function hashString(str) {
            let h = 5381;
            for (let i = 0; i < str.length; i++) {
                h = ((h << 5) + h + str.charCodeAt(i)) | 0;
            }
            return Math.abs(h);
        }

        function generatePeaks(barCount, seed) {
            const rand = seededRandom(seed);
            const peaks = [];
            for (let i = 0; i < barCount; i++) {
                const t = i / barCount;
                const base = 0.15 + 0.55 * (0.5 + 0.5 * Math.sin(t * Math.PI * 6.3 + rand() * 2));
                const accent = 0.2 * Math.sin(t * Math.PI * 11.7 + rand() * 4);
                const noise = 0.15 * (rand() - 0.5);
                peaks.push(Math.max(0.08, Math.min(1, base + accent + noise)));
            }
            return peaks;
        }

        /* ── Waveform: canvas setup & rendering ─────────────────── */

        function initWaveform(duration) {
            state.waveformDuration = duration;
            const scrubber = refs.waveformScrubber;
            const canvas = refs.waveformCanvas;
            if (!scrubber || !canvas) return;

            requestAnimationFrame(() => {
                const rect = scrubber.getBoundingClientRect();
                const dpr = window.devicePixelRatio || 1;
                const w = rect.width || 320;
                const h = rect.height || 56;

                canvas.width = Math.round(w * dpr);
                canvas.height = Math.round(h * dpr);
                canvas.style.width = w + 'px';
                canvas.style.height = h + 'px';

                const barWidth = 3;
                const gap = 1.5;
                const step = barWidth + gap;
                const barCount = Math.floor(w / step);

                const seed = hashString((refs.musicTitle?.value || '') + (refs.musicArtist?.value || ''));
                state.waveformPeaks = generatePeaks(barCount, seed);
                state.waveformBarWidth = barWidth;
                state.waveformGap = gap;
                state.waveformStep = step;

                renderWaveform();
                updatePlayhead(0);
            });
        }

        function renderWaveform() {
            const canvas = refs.waveformCanvas;
            if (!canvas || !state.waveformPeaks.length) return;

            const ctx = canvas.getContext('2d');
            const dpr = window.devicePixelRatio || 1;
            const w = canvas.width / dpr;
            const h = canvas.height / dpr;

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, w, h);

            const peaks = state.waveformPeaks;
            const barWidth = state.waveformBarWidth || 3;
            const step = state.waveformStep || 4.5;
            const centerY = h / 2;
            const maxBarH = (h / 2) - 2;

            const currentTime = state.previewAudio.currentTime || 0;
            const duration = state.waveformDuration || 30;
            const progress = Math.min(currentTime / duration, 1);

            const isDark = document.documentElement.classList.contains('dark');

            for (let i = 0; i < peaks.length; i++) {
                const x = i * step;
                const barH = Math.max(3, peaks[i] * maxBarH);
                const normalizedPos = (i * step) / (peaks.length * step);

                let color;
                if (normalizedPos <= progress) {
                    color = isDark
                        ? 'rgba(249,115,22,0.95)'
                        : 'rgba(239,68,68,0.9)';
                } else {
                    color = isDark
                        ? 'rgba(255,255,255,0.3)'
                        : 'rgba(0,0,0,0.2)';
                }

                ctx.fillStyle = color;
                ctx.beginPath();
                const r = Math.min(barWidth / 2, 1.5);
                const bx = x;
                const by = centerY - barH;
                const bw = barWidth;
                const bh = barH * 2;
                ctx.moveTo(bx + r, by);
                ctx.lineTo(bx + bw - r, by);
                ctx.quadraticCurveTo(bx + bw, by, bx + bw, by + r);
                ctx.lineTo(bx + bw, by + bh - r);
                ctx.quadraticCurveTo(bx + bw, by + bh, bx + bw - r, by + bh);
                ctx.lineTo(bx + r, by + bh);
                ctx.quadraticCurveTo(bx, by + bh, bx, by + bh - r);
                ctx.lineTo(bx, by + r);
                ctx.quadraticCurveTo(bx, by, bx + r, by);
                ctx.closePath();
                ctx.fill();
            }
        }

        function resetWaveform() {
            state.waveformPeaks = [];
            const canvas = refs.waveformCanvas;
            if (canvas) {
                const ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
            updatePlayhead(0);
        }

        /* ── Waveform: Playhead & progress ──────────────────────── */

        function updatePlayhead(time) {
            const duration = state.waveformDuration || 30;
            const pct = Math.max(0, Math.min(1, (time || 0) / duration));
            const scrubber = refs.waveformScrubber;
            if (!scrubber) return;
            const w = scrubber.offsetWidth;
            const px = pct * w;
            refs.waveformPlayhead.style.left = px + 'px';
            refs.waveformScrubHandle.style.left = px + 'px';
            if (refs.waveformProgress) {
                refs.waveformProgress.style.width = px + 'px';
            }
        }

        /* ── Waveform: Scrub interaction ────────────────────────── */

        function scrubToPosition(clientX) {
            const scrubber = refs.waveformScrubber;
            const rect = scrubber.getBoundingClientRect();
            const pct = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
            const duration = state.waveformDuration || 30;
            const time = pct * duration;
            state.previewAudio.currentTime = time;
            refs.musicStartSlider.value = time;
            refs.musicStartMs.value = Math.round(time * 1000).toString();
            refs.musicStartLabel.textContent = formatTime(time);
            refs.musicPreviewTime.textContent = formatTime(time);
            renderWaveform();
            updatePlayhead(time);
        }

        function onScrubStart(e) {
            if (!state.waveformPeaks.length) return;
            e.preventDefault();
            state.waveformScrubbing = true;
            refs.waveformScrubber.classList.add('scrubbing');
            refs.waveformScrubHandle.style.opacity = '1';
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            scrubToPosition(clientX);
        }

        function onScrubMove(e) {
            if (!state.waveformScrubbing) return;
            e.preventDefault();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            scrubToPosition(clientX);
        }

        function onScrubEnd() {
            if (!state.waveformScrubbing) return;
            state.waveformScrubbing = false;
            refs.waveformScrubber.classList.remove('scrubbing');
        }

        async function setSelectedMusic(item) {
            refs.musicTitle.value = item.title;
            refs.musicArtist.value = item.artist;
            refs.musicRecordingId.value = item.id;
            refs.musicArtistId.value = item.artist_id || '';
            refs.musicStartMs.value = '0';
            refs.musicSelectedLabel.textContent = `${item.title} - ${item.artist}`;
            refs.musicSelected.classList.remove('hidden');
            applyMusicStickerStyle(refs.musicStyleSelect.value);
            refs.musicSticker.classList.remove('hidden');

            try {
                const response = await fetch(
                    `${C.music_preview_url}?title=${encodeURIComponent(item.title)}&artist=${encodeURIComponent(item.artist)}`
                );
                const data = await response.json();
                setPreviewSource(data.preview_url, data.duration, data.cover_url);
                applyMusicStickerStyle(refs.musicStyleSelect.value);
            } catch (error) {
                setPreviewSource(null);
            }

            updateStageVisibility();
            syncHiddenInputs();
        }

        function clearSelectedMusic() {
            refs.musicTitle.value = '';
            refs.musicArtist.value = '';
            refs.musicRecordingId.value = '';
            refs.musicArtistId.value = '';
            refs.musicPreviewUrl.value = '';
            refs.musicCoverUrl.value = '';
            refs.musicStartMs.value = '0';
            refs.musicSelected.classList.add('hidden');
            refs.musicSelectedLabel.textContent = '';
            refs.musicSticker.classList.add('hidden');
            refs.musicSticker.innerHTML = '';
            state.musicCustomPos = null;
            state.musicScale = 1;
            if (state.musicPosition === 'custom') {
                state.musicPosition = 'auto';
                refs.musicPositionSelect.value = 'auto';
            }
            refs.stageBackdrop.innerHTML = '';
            refs.stageBackdrop.classList.add('hidden');
            setPreviewSource(null);
            updateStageVisibility();
        }

        function renderMusicResults(items) {
            refs.musicResults.innerHTML = '';
            if (!items.length) {
                refs.musicResults.innerHTML = `<div class="text-sm text-gray-500">${C.no_results}.</div>`;
                return;
            }

            items.forEach((item) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className =
                    'w-full text-left rounded-xl border border-gray-200 dark:border-gray-700 px-3 py-2 bg-white dark:bg-gray-900 hover:border-orange-400 hover:bg-orange-50 dark:hover:bg-gray-800 transition';
                const release = item.release ? ` - ${item.release}` : '';
                btn.innerHTML =
                    `<div class="text-sm font-semibold truncate">${item.title}</div><div class="text-xs text-gray-500 truncate">${item.artist}${release}</div>`;
                btn.addEventListener('click', () => {
                    setSelectedMusic(item);
                    refs.musicResults.innerHTML = '';
                });
                refs.musicResults.appendChild(btn);
            });
        }

        async function searchMusic() {
            const q = refs.musicSearch.value.trim();
            if (q.length < 2) {
                refs.musicResults.innerHTML = '';
                return;
            }

            refs.musicResults.innerHTML = `<div class="text-sm text-gray-500">${C.search_in_progress}</div>`;
            try {
                const response = await fetch(`${C.music_search_url}?q=${encodeURIComponent(q)}`);
                const data = await response.json();
                renderMusicResults(data.results || []);
            } catch (error) {
                refs.musicResults.innerHTML = '<div class="text-sm text-red-500">Errore nella ricerca. Riprova.</div>';
            }
        }

        function saveDraft() {
            try {
                const payload = {
                    template: state.currentTemplate,
                    collageMode: state.collageMode,
                    collageOpacity: state.collageOpacity,
                    mediaType: state.mediaType,
                    media: {
                        imageSrc: refs.imagePreview.classList.contains('hidden') ? null : refs.imagePreview.src,
                        videoSrc: refs.videoPreview.classList.contains('hidden') ? null : refs.videoPreview.src
                    },
                    musicStyle: refs.musicStyleInput.value,
                    musicPosition: state.musicPosition,
                    musicCustomPos: state.musicCustomPos,
                    musicScale: state.musicScale,
                    music: {
                        title: refs.musicTitle.value,
                        artist: refs.musicArtist.value,
                        recordingId: refs.musicRecordingId.value,
                        artistId: refs.musicArtistId.value,
                        previewUrl: refs.musicPreviewUrl.value,
                        coverUrl: refs.musicCoverUrl.value,
                        startMs: refs.musicStartMs.value
                    },
                    gridEnabled: state.gridEnabled,
                    elements: state.elements,
                    closeFriends: Array.from(document.querySelectorAll('.close-friend-checkbox:checked')).map((n) => n
                        .value)
                };
                localStorage.setItem(DRAFT_KEY, JSON.stringify(payload));
                showToast('Bozza salvata', 'success');
            } catch (error) {
                showToast('Impossibile salvare la bozza', 'error');
            }
        }

        function loadDraft() {
            const raw = localStorage.getItem(DRAFT_KEY);
            if (!raw) {
                showToast('Nessuna bozza trovata', 'error');
                return;
            }

            try {
                const payload = JSON.parse(raw);
                applyTemplate(payload.template || 'camera');
                setMediaType(payload.mediaType || 'image');
                state.collageMode = payload.collageMode || 'auto';
                state.collageOpacity = Number(payload.collageOpacity || 70);
                refs.collageModeSelect.value = state.collageMode;
                refs.collageOpacityInput.value = state.collageOpacity;
                applyTemplateOverlay();

                if (payload.media?.imageSrc) {
                    refs.imagePreview.src = payload.media.imageSrc;
                    refs.imagePreview.classList.remove('hidden');
                    refs.videoPreview.classList.add('hidden');
                }

                if (payload.media?.videoSrc) {
                    refs.videoPreview.src = payload.media.videoSrc;
                    refs.videoPreview.classList.remove('hidden');
                    refs.imagePreview.classList.add('hidden');
                }

                refs.musicStyleSelect.value = payload.musicStyle || 'wave-inline';
                refs.musicStyleInput.value = payload.musicStyle || 'wave-inline';
                state.collageItems = [null, null, null, null];
                refs.collageInputs.forEach((input) => {
                    if (input) input.value = '';
                });
                renderCollageSlots();
                state.musicPosition = payload.musicPosition || 'auto';
                state.musicCustomPos = payload.musicCustomPos || null;
                state.musicScale = Number(payload.musicScale || 1);
                refs.musicPositionSelect.value = state.musicPosition;

                const music = payload.music || {};
                refs.musicTitle.value = music.title || '';
                refs.musicArtist.value = music.artist || '';
                refs.musicRecordingId.value = music.recordingId || '';
                refs.musicArtistId.value = music.artistId || '';
                refs.musicPreviewUrl.value = music.previewUrl || '';
                refs.musicCoverUrl.value = music.coverUrl || '';
                refs.musicStartMs.value = music.startMs || '0';

                if (refs.musicTitle.value) {
                    refs.musicSelected.classList.remove('hidden');
                    refs.musicSelectedLabel.textContent = `${refs.musicTitle.value} - ${refs.musicArtist.value}`;
                    applyMusicStickerStyle(refs.musicStyleSelect.value);
                    refs.musicSticker.classList.remove('hidden');
                    setPreviewSource(refs.musicPreviewUrl.value, 30, refs.musicCoverUrl.value);
                } else {
                    clearSelectedMusic();
                }

                state.gridEnabled = payload.gridEnabled !== false;
                refs.gridOverlay.classList.toggle('hidden', !state.gridEnabled);
                document.getElementById('toggleGridBtn').classList.toggle('bg-orange-50', state.gridEnabled);
                document.getElementById('toggleGridBtn').classList.toggle('border-orange-300', state.gridEnabled);

                state.elements = Array.isArray(payload.elements) ? payload.elements : [];
                renderElements();

                const friends = Array.isArray(payload.closeFriends) ? payload.closeFriends : [];
                document.querySelectorAll('.close-friend-checkbox').forEach((n) => {
                    n.checked = friends.includes(n.value);
                });

                updateStageVisibility();
                showToast('Bozza caricata', 'success');
            } catch (error) {
                showToast('Bozza non valida', 'error');
            }
        }

        function clearDraft() {
            localStorage.removeItem(DRAFT_KEY);
            showToast('Bozza rimossa', 'success');
        }

        document.addEventListener('pointermove', onDrag);
        document.addEventListener('pointerup', endDrag);

        document.querySelectorAll('[data-close-modal]').forEach((btn) => {
            btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
        });

        document.querySelectorAll('[data-editor-modal]').forEach((modal) => {
            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    modal.classList.add('hidden');
                    if (!document.querySelector('[data-editor-modal]:not(.hidden)')) {
                        document.body.classList.remove('overflow-hidden');
                    }
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeAllModals();
            }
        });

        document.getElementById('openTextModalBtn').addEventListener('click', () => openTextModal());
        document.getElementById('createAaTool')?.addEventListener('click', () => openTextModal());

        function openTextModal() {
            document.getElementById('addTextConfirmBtn').dataset.editing = '';
            document.getElementById('addTextConfirmBtn').textContent = C.add;
            document.getElementById('textModalValue').value = '';
            document.getElementById('textPreset').value = 'custom';
            document.getElementById('textFont').value = 'font-modern';
            document.getElementById('textAlign').value = 'left';
            document.getElementById('textWeight').value = '700';
            document.getElementById('textSize').value = '28';
            document.getElementById('textColor').value = '#ffffff';
            document.getElementById('textBg').value = '#111827';
            document.getElementById('textTracking').value = '0';
            document.getElementById('textBgOpacity').value = '80';
            document.getElementById('textEffect').value = 'none';
            document.getElementById('textCase').value = 'none';
            updateTextModalPreview();
            openModal('textModal');
        }
        document.getElementById('openTagModalBtn').addEventListener('click', () => {
            document.getElementById('tagUsername').value = '';
            refs.tagSuggestions.classList.add('hidden');
            refs.tagSuggestions.innerHTML = '';
            openModal('tagModal');
        });

        ['textModalValue', 'textFont', 'textAlign', 'textWeight', 'textSize', 'textColor', 'textBg', 'textTracking',
            'textBgOpacity', 'textEffect', 'textCase'
        ].forEach((id) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('input', updateTextModalPreview);
            el.addEventListener('change', updateTextModalPreview);
        });
        document.getElementById('openEmojiModalBtn').addEventListener('click', () => {
            state.emojiRetryCount = 0;
            renderEmojiPicker();
            openModal('emojiModal');
        });
        document.getElementById('openMusicModalBtn').addEventListener('click', () => openModal('musicModal'));
        document.getElementById('openMusicModalBtn2').addEventListener('click', () => openModal('musicModal'));
        refs.musicSticker.addEventListener('pointerdown', startMusicDrag);
        refs.musicSticker.addEventListener('wheel', onMusicWheel, {
            passive: false
        });

        document.getElementById('addTextConfirmBtn').addEventListener('click', () => {
            const value = document.getElementById('textModalValue').value.trim();
            if (!value) {
                showToast('Inserisci un testo valido', 'error');
                return;
            }

            const fontClass = document.getElementById('textFont').value;
            const align = document.getElementById('textAlign').value;
            const size = Number(document.getElementById('textSize').value || 28);
            const color = document.getElementById('textColor').value;
            const bgHex = document.getElementById('textBg').value;
            const bgOpacity = Number(document.getElementById('textBgOpacity').value || 80);
            const effect = document.getElementById('textEffect').value;
            const textCase = document.getElementById('textCase').value;
            const weight = Number(document.getElementById('textWeight').value || 700);
            const tracking = Number(document.getElementById('textTracking').value || 0);
            const preset = document.getElementById('textPreset').value || 'custom';
            const bg = hexToRgba(bgHex, bgOpacity);
            const fontMap = {
                'font-inter': '"Inter", sans-serif',
                'font-playfair': '"Playfair Display", serif',
                'font-courier': '"Courier Prime", monospace',
                'font-caveat': '"Caveat", cursive',
                'font-classic': '"Georgia", serif'
            };
            const animation = document.getElementById('textAnimation').value || 'none';
            const animDuration = Number(document.getElementById('textAnimDuration').value || 500);

            const editingId = document.getElementById('addTextConfirmBtn').dataset.editing;
            if (editingId) {
                state.elements = state.elements.map((el) => el.id === editingId ? {
                    ...el,
                    content: value,
                    style: {
                        ...el.style,
                        fontClass,
                        font: fontMap[fontClass],
                        align,
                        size,
                        color,
                        bg,
                        bgHex,
                        bgOpacity,
                        weight,
                        tracking,
                        effect,
                        textCase,
                        preset,
                        animation,
                        animDuration
                    }
                } : el);
                renderElements();
            } else {
                addElement('text', value, {
                    style: {
                        fontClass,
                        font: fontMap[fontClass],
                        align,
                        size,
                        color,
                        bg,
                        bgHex,
                        bgOpacity,
                        weight,
                        tracking,
                        effect,
                        textCase,
                        preset,
                        animation,
                        animDuration
                    }
                });
            }

            closeModal('textModal');
        });

        document.getElementById('addTagConfirmBtn').addEventListener('click', () => {
            const usernameRaw = document.getElementById('tagUsername').value.trim();
            const variant = document.getElementById('tagStyle').value;
            const clean = usernameRaw.replace(/^@+/, '').replace(/\s+/g, '');

            if (!clean.length) {
                showToast('Username non valido', 'error');
                return;
            }

            addElement('tag', `@${clean}`, {
                style: {
                    variant,
                    size: 18
                }
            });

            document.getElementById('tagUsername').value = '';
            refs.tagSuggestions.classList.add('hidden');
            closeModal('tagModal');
        });

        document.getElementById('tagUsername').addEventListener('input', (event) => {
            renderTagSuggestions(event.target.value || '');
        });
        document.getElementById('tagUsername').addEventListener('blur', () => {
            setTimeout(() => refs.tagSuggestions.classList.add('hidden'), 120);
        });

        document.getElementById('toggleGridBtn').addEventListener('click', () => {
            state.gridEnabled = !state.gridEnabled;
            refs.gridOverlay.classList.toggle('hidden', !state.gridEnabled);
            document.getElementById('toggleGridBtn').classList.toggle('bg-orange-50', state.gridEnabled);
            document.getElementById('toggleGridBtn').classList.toggle('border-orange-300', state.gridEnabled);
            syncHiddenInputs();
        });

        document.getElementById('pickImageBtn').addEventListener('click', () => refs.imageInput.click());
        document.getElementById('pickVideoBtn').addEventListener('click', () => refs.videoInput.click());

        refs.imageInput.addEventListener('change', () => {
            const file = refs.imageInput.files?.[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (event) => {
                refs.imagePreview.src = event.target.result;
                refs.imagePreview.classList.remove('hidden');
                refs.videoPreview.classList.add('hidden');
                refs.videoInput.value = '';
                setMediaType('image');
                updateStageVisibility();
                renderFilterStrip();
            };
            reader.readAsDataURL(file);
        });

        refs.uploadPlaceholder.addEventListener('click', () => {
            if (state.mediaType === 'video') {
                refs.videoInput.click();
            } else {
                refs.imageInput.click();
            }
        });

        refs.videoInput.addEventListener('change', () => {
            const file = refs.videoInput.files?.[0];
            if (!file) return;

            refs.videoPreview.src = URL.createObjectURL(file);
            refs.videoPreview.classList.remove('hidden');
            refs.videoPreview.play().catch(() => {});
            refs.imagePreview.classList.add('hidden');
            refs.imageInput.value = '';
            setMediaType('video');
            updateStageVisibility();
        });

        refs.collageInputs.forEach((input, index) => {
            input?.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) return;

                const type = file.type.startsWith('video/') ? 'video' : 'image';
                const previewUrl = URL.createObjectURL(file);

                const old = state.collageItems[index];
                if (old?.previewUrl?.startsWith('blob:')) {
                    URL.revokeObjectURL(old.previewUrl);
                }

                state.collageItems[index] = {
                    type,
                    previewUrl,
                    name: file.name
                };

                renderCollageSlots();
                updateStageVisibility();
                syncHiddenInputs();
            });
        });

        // Collage layout selection
        document.querySelectorAll('[data-collage-layout]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('[data-collage-layout]').forEach((b) => {
                    b.classList.remove('border-orange-500', 'bg-orange-50',
                    'dark:bg-orange-950/30');
                    b.classList.add('border-gray-300');
                });
                btn.classList.remove('border-gray-300');
                btn.classList.add('border-orange-500', 'bg-orange-50', 'dark:bg-orange-950/30');
                const layout = btn.dataset.collageLayout;
                if (layout === 'split') {
                    state.collageItems = [null, null];
                    setCollageMode('split');
                    renderCollageSlots();
                    applyTemplate('collage_split');
                } else if (layout === 'grid') {
                state.collageItems = [null, null, null, null, null, null];
                    setCollageMode('grid');
                    renderCollageSlots();
                    applyTemplate('collage_grid');
                } else if (layout === 'triple') {
                    state.collageItems = [null, null, null];
                    setCollageMode('triple');
                    renderCollageSlots();
                    applyTemplate('collage_split');
                }
            });
        });
        // Select first collage layout by default
        const firstCollageBtn = document.querySelector('[data-collage-layout]');
        if (firstCollageBtn) firstCollageBtn.click();

        // Boomerang file input
        document.getElementById('pickBoomerangBtn')?.addEventListener('click', () => {
            document.getElementById('storyBoomerangInput')?.click();
        });
        document.getElementById('storyBoomerangInput')?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (file) {
                setMediaType('boomerang');
                const url = URL.createObjectURL(file);
                refs.videoPreview.src = url;
                refs.videoPreview.classList.remove('hidden');
                refs.imagePreview.classList.add('hidden');
                refs.videoPreview.loop = false;
                refs.videoPreview.muted = false;
                refs.videoPreview.playbackRate = state.boomerangSpeed;
                refs.videoPreview.onended = () => {
                    refs.videoPreview.currentTime = 0;
                    refs.videoPreview.play();
                };
                refs.videoPreview.play();
                updateBoomerangBadge();
                updateStageVisibility();
                syncHiddenInputs();
            }
        });

        // Tocca a te prompt sync
        document.getElementById('toccaATePrompt')?.addEventListener('input', (e) => {
            document.getElementById('templatePromptInput').value = e.target.value;
        });
        document.getElementById('lockElementsCheck')?.addEventListener('change', (e) => {
            if (e.target.checked && state.elements.length > 0) {
                // Mark current elements as locked
                state.elements = state.elements.map((el) => ({
                    ...el,
                    locked: true
                }));
                renderElements();
            } else if (!e.target.checked) {
                state.elements = state.elements.map((el) => ({
                    ...el,
                    locked: false
                }));
                renderElements();
            }
        });

        // Show color bg panel for text/create mode
        document.getElementById('createModeShowColors')?.addEventListener('click', () => {
            setMediaType('text');
            document.getElementById('colorBgPanel')?.classList.remove('hidden');
            document.querySelector('.color-palette-grid')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
        document.getElementById('showColorBgBtn')?.addEventListener('click', () => {
            const panel = document.getElementById('colorBgPanel');
            panel?.classList.toggle('hidden');
            if (!panel?.classList.contains('hidden') && !getContentFlags().hasImage && !getContentFlags()
                .hasVideo) {
                applyTemplate('text_poster');
            }
        });

        document.querySelectorAll('#colorBgPanel [data-bg-color]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const color = btn.dataset.bgColor;
                const gradient = btn.dataset.bgGradient || '';
                const stage = refs.previewStage;
                if (gradient) {
                    stage.style.background = '';
                    const ours = Array.from(stage.classList).filter(c => c.startsWith('from-') || c
                        .startsWith('via-') || c.startsWith('to-'));
                    stage.classList.remove(...ours);
                    stage.classList.add('bg-gradient-to-br', ...gradient.split(' '));
                } else {
                    stage.classList.remove('bg-gradient-to-br');
                    const ours = Array.from(stage.classList).filter(c => c.startsWith('from-') || c
                        .startsWith('via-') || c.startsWith('to-'));
                    stage.classList.remove(...ours);
                    stage.style.background = color;
                }
                state.currentTemplate = 'text_poster';
                refs.storyTemplateInput.value = 'text_poster';
                setMediaType('text');
                applyTemplateOverlay();
                syncHiddenInputs();
                // Auto-open text modal after choosing a color/gradient (like Instagram)
                const hasText = state.elements.some(el => el.type === 'text');
                if (!hasText) {
                    document.getElementById('textModalValue').value = '';
                    document.getElementById('textFont').value = 'font-inter';
                    openModal('textModal');
                }
            });
        });

        document.querySelectorAll('#colorBgPanel [data-bg-gradient]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const gradient = btn.dataset.bgGradient;
                if (!gradient) return;
                const stage = refs.previewStage;
                stage.style.background = '';
                const ours = Array.from(stage.classList).filter(c => c.startsWith('from-') || c.startsWith(
                    'via-') || c.startsWith('to-'));
                stage.classList.remove(...ours);
                stage.classList.add('bg-gradient-to-br', ...gradient.split(' '));
                state.currentTemplate = 'text_poster';
                refs.storyTemplateInput.value = 'text_poster';
                setMediaType('text');
                applyTemplateOverlay();
                syncHiddenInputs();
                const hasText = state.elements.some(el => el.type === 'text');
                if (!hasText) {
                    document.getElementById('textModalValue').value = '';
                    document.getElementById('textFont').value = 'font-inter';
                    openModal('textModal');
                }
            });
        });

        refs.musicSearchBtn.addEventListener('click', searchMusic);
        refs.musicSearch.addEventListener('input', () => {
            clearTimeout(state.searchTimeout);
            state.searchTimeout = setTimeout(searchMusic, 350);
        });
        refs.musicSearch.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                searchMusic();
            }
        });

        refs.musicPreviewToggle.addEventListener('click', () => {
            if (!state.previewAudio.src) return;
            if (state.previewAudio.paused) {
                state.previewAudio.currentTime = parseFloat(refs.musicStartSlider.value || 0);
                state.previewAudio.play();
                refs.musicPreviewToggle.innerHTML = '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M6 4H10V20H6V4Z" fill="currentColor"/><path d="M14 4H18V20H14V4Z" fill="currentColor"/></svg>';
            } else {
                state.previewAudio.pause();
                refs.musicPreviewToggle.innerHTML = '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M7 5.5v13l11-6.5L7 5.5Z" fill="currentColor"/></svg>';
            }
        });

        refs.musicStartSlider.addEventListener('input', () => {
            const seconds = parseFloat(refs.musicStartSlider.value || 0);
            refs.musicStartMs.value = Math.round(seconds * 1000).toString();
            refs.musicStartLabel.textContent = formatTime(seconds);
            if (!state.previewAudio.paused) {
                state.previewAudio.currentTime = seconds;
            }
            renderWaveform();
            updatePlayhead(seconds);
        });

        state.previewAudio.addEventListener('timeupdate', () => {
            const t = state.previewAudio.currentTime || 0;
            refs.musicPreviewTime.textContent = formatTime(t);
            renderWaveform();
            updatePlayhead(t);
        });
        state.previewAudio.addEventListener('ended', () => {
            refs.musicPreviewToggle.innerHTML = '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M7 5.5v13l11-6.5L7 5.5Z" fill="currentColor"/></svg>';
        });

        /* ── Waveform scrubber interaction ───────────────────── */
        refs.waveformScrubber.addEventListener('pointerdown', onScrubStart);
        window.addEventListener('pointermove', onScrubMove);
        window.addEventListener('pointerup', onScrubEnd);
        refs.waveformScrubber.addEventListener('touchstart', onScrubStart, { passive: false });
        window.addEventListener('touchmove', onScrubMove, { passive: false });
        window.addEventListener('touchend', onScrubEnd);

        refs.musicClear.addEventListener('click', clearSelectedMusic);

        refs.musicStyleSelect.addEventListener('change', () => {
            refs.musicStyleInput.value = refs.musicStyleSelect.value;
            applyMusicStickerStyle(refs.musicStyleSelect.value);
            updateStageVisibility();
            syncHiddenInputs();
        });

        refs.musicPositionSelect.addEventListener('change', () => {
            state.musicPosition = refs.musicPositionSelect.value;
            if (state.musicPosition === 'custom' && !state.musicCustomPos) {
                state.musicCustomPos = captureMusicCustomPosFromDom();
            }
            if (state.musicPosition !== 'custom') {
                state.musicCustomPos = null;
            }
            applyMusicStickerPosition();
            syncHiddenInputs();
        });

        document.getElementById('textPreset').addEventListener('change', (event) => {
            const preset = event.target.value;
            if (preset !== 'custom') {
                applyTextPreset(preset);
            }
            updateTextModalPreview();
        });

        refs.collageModeSelect.addEventListener('change', () => {
            state.collageMode = refs.collageModeSelect.value;
            applyTemplateOverlay();
            syncHiddenInputs();
        });

        refs.collageOpacityInput.addEventListener('input', () => {
            state.collageOpacity = Number(refs.collageOpacityInput.value || 70);
            applyTemplateOverlay();
            syncHiddenInputs();
        });

        document.getElementById('saveDraftBtn').addEventListener('click', saveDraft);
        document.getElementById('loadDraftBtn').addEventListener('click', loadDraft);
        document.getElementById('clearDraftBtn').addEventListener('click', clearDraft);

        document.getElementById('selectAllFriends').addEventListener('click', () => {
            document.querySelectorAll('.close-friend-checkbox').forEach((n) => n.checked = true);
        });
        document.getElementById('clearAllFriends').addEventListener('click', () => {
            document.querySelectorAll('.close-friend-checkbox').forEach((n) => n.checked = false);
        });

        refs.form.addEventListener('submit', (e) => {
            syncHiddenInputs();
            closeAllModals();
            // Disable submit button to prevent double-click
            const btn = document.getElementById('publishBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<svg class="w-4 h-4 mr-1 inline animate-spin" viewBox="0 0 24 24" fill="none"><path d="M12 2V6M12 18V22M6 12H2M22 12H18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg> Pubblicazione...';
            }
            // Clean up template tracking
            window.__appliedTemplateId = null;
            window.__appliedTemplateName = null;
        });

        // Client-side file size validation (max 50MB)
        document.querySelectorAll('input[type="file"][name^="collage_media"], input[type="file"]#storyImageInput, input[type="file"]#storyVideoInput, input[type="file"]#storyBoomerangInput').forEach((input) => {
            input.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (file && file.size > 50 * 1024 * 1024) {
                    showToast('File troppo grande (max 50MB)', 'error');
                    input.value = '';
                }
            });
        });

        // Boomerang speed control
        document.querySelectorAll('[data-boomerang-speed]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const speed = parseFloat(btn.dataset.boomerangSpeed);
                state.boomerangSpeed = speed;
                document.querySelectorAll('[data-boomerang-speed]').forEach((b) => {
                    b.classList.remove('ring-2', 'ring-orange-500', 'bg-orange-50', 'dark:bg-orange-950/30');
                });
                btn.classList.add('ring-2', 'ring-orange-500', 'bg-orange-50', 'dark:bg-orange-950/30');
                if (refs.videoPreview.src) {
                    refs.videoPreview.playbackRate = speed;
                }
                syncHiddenInputs();
            });
        });
        // Filter strip scroll arrows
        document.getElementById('filterScrollLeft')?.addEventListener('click', () => {
            const strip = document.getElementById('filterStrip');
            if (strip) strip.scrollBy({ left: -220, behavior: 'smooth' });
        });
        document.getElementById('filterScrollRight')?.addEventListener('click', () => {
            const strip = document.getElementById('filterStrip');
            if (strip) strip.scrollBy({ left: 220, behavior: 'smooth' });
        });

        renderFilterStrip();
        renderEmojiPicker();
        renderCollageSlots();
        updateTextModalPreview();
        refs.gridOverlay.classList.remove('hidden');
        refs.collageModeSelect.value = state.collageMode;
        refs.collageOpacityInput.value = state.collageOpacity;
        refs.musicPositionSelect.value = state.musicPosition;
        refs.musicStyleSelect.dispatchEvent(new Event('change'));
        setMediaType('image');
        renderElements();
        updateStageVisibility();
        syncHiddenInputs();

        // =============================================
        // TEMPLATE SYSTEM
        // =============================================
        function renderTemplateCategories() {
            const container = document.getElementById('templateCategoryTabs');
            if (!container) return;
            const cats = window.__templateCategories || [];
            container.innerHTML = cats.map((cat, i) => `
                <button type="button" data-tpl-cat="${cat.id}"
                    class="tpl-cat-tab whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition
                    ${i === 0 ? 'bg-indigo-500 text-white shadow-sm' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700'}">
                    ${window.__svgIcon(cat.icon, 'w-3.5 h-3.5 inline-block -mt-0.5 mr-1')}${cat.name}
                </button>
            `).join('');
            container.querySelectorAll('[data-tpl-cat]').forEach(btn => {
                btn.addEventListener('click', () => {
                    container.querySelectorAll('[data-tpl-cat]').forEach(b => {
                        b.className = 'tpl-cat-tab whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700';
                    });
                    btn.className = 'tpl-cat-tab whitespace-nowrap px-3 py-1.5 rounded-lg text-xs font-semibold transition bg-indigo-500 text-white shadow-sm';
                    renderTemplateGrid(btn.dataset.tplCat);
                });
            });
            const first = container.querySelector('[data-tpl-cat]');
            if (first) renderTemplateGrid(first.dataset.tplCat);
        }

        function renderTemplateGrid(categoryId) {
            const grid = document.getElementById('templateGrid');
            if (!grid) return;
            const templates = getTemplatesByCategory(categoryId);
            if (!templates.length) {
                grid.innerHTML = '<div class="col-span-2 text-xs text-gray-400 text-center py-6">Nessun modello in questa categoria</div>';
                return;
            }
            grid.innerHTML = templates.map(tpl => {
                const bg = tpl.config.background || '#0f172a';
                const isGradient = bg.includes('gradient');
                const bgStyle = isGradient ? `background:${bg}` : `background:${bg}`;
                return `
                    <button type="button" data-tpl-id="${tpl.id}"
                        class="tpl-card rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:border-indigo-400 hover:shadow-md hover:shadow-indigo-500/10 transition-all group">
                        <div class="aspect-[9/12] relative flex items-center justify-center" style="${bgStyle}">
                            ${window.__svgIcon(tpl.icon, 'w-8 h-8 text-white/30 group-hover:scale-110 group-hover:text-white/50 transition-transform')}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                            <div class="absolute bottom-1.5 left-1.5 right-1.5">
                                <div class="text-white text-[10px] font-bold truncate drop-shadow-md">${tpl.name}</div>
                            </div>
                        </div>
                    </button>
                `;
            }).join('');

            grid.querySelectorAll('[data-tpl-id]').forEach(btn => {
                btn.addEventListener('click', () => applyTemplateById(btn.dataset.tplId));
            });
        }

        function applyTemplateById(templateId) {
            const tpl = getTemplateById(templateId);
            if (!tpl) { showToast('Modello non trovato', 'error'); return; }
            const cfg = tpl.config;

            window.__appliedTemplateId = tpl.id;
            window.__appliedTemplateName = tpl.name;

            // Clear existing state
            state.elements = [];
            state.musicCustomPos = null;
            state.musicScale = 1;
            state.musicPosition = 'auto';
            refs.musicPositionSelect.value = 'auto';
            refs.imagePreview.classList.add('hidden');
            refs.videoPreview.classList.add('hidden');
            refs.imageInput.value = '';
            refs.videoInput.value = '';
            refs.musicSticker.classList.add('hidden');
            clearSelectedMusic();

            // Apply background
            const stage = refs.previewStage;
            stage.style.background = '';
            const ours = Array.from(stage.classList).filter(c => c.startsWith('from-') || c.startsWith('via-') || c.startsWith('to-'));
            stage.classList.remove(...ours);

            if (cfg.background && cfg.background.includes('gradient')) {
                const gradParts = cfg.background.replace('linear-gradient(135deg,', '').replace(')', '').split(',');
                if (gradParts.length >= 3) {
                    stage.classList.add('bg-gradient-to-br');
                    const tg = { '#f97316': 'from-orange-400', '#ec4899': 'via-pink-500', '#7c3aed': 'to-violet-600', '#0f172a': 'from-slate-900', '#1e1b4b': 'via-indigo-950', '#1a0533': 'from-purple-950', '#0d2137': 'via-blue-950', '#1a1a2e': 'from-slate-900', '#16213e': 'via-blue-900', '#0f0f0f': 'from-neutral-950', '#fef3c7': 'from-amber-100', '#1a120b': 'from-stone-950', '#1e293b': 'from-slate-800', '#020617': 'from-slate-950', '#000000': 'from-black', '#f8fafc': 'from-slate-50', '#ffffff': 'from-white', '#0c0a09': 'from-neutral-950', '#fef9ef': 'from-amber-50' };
                    gradParts.forEach(p => {
                        const key = Object.keys(tg).find(k => p.trim().startsWith(k));
                        if (key) stage.classList.add(tg[key]);
                    });
                }
            } else if (cfg.background) {
                stage.style.background = cfg.background;
            }

            // Apply media type
            if (cfg.mediaType === 'text') {
                setMediaType('text');
            } else if (cfg.mediaType === 'collage') {
                setMediaType('collage');
                state.collageMode = cfg.collageMode || 'split';
                state.collageOpacity = cfg.collageOpacity || 70;
                refs.collageModeSelect.value = state.collageMode;
                refs.collageOpacityInput.value = state.collageOpacity;
                const slotCount = cfg.collageSlots || (cfg.collageMode === 'grid' ? 4 : 2);
                state.collageItems = Array(slotCount).fill(null);
                renderCollageSlots();
                applyTemplate(cfg.template || 'collage_split');
            } else if (cfg.mediaType === 'music') {
                setMediaType('music');
                if (cfg.musicStyle) {
                    refs.musicStyleSelect.value = cfg.musicStyle;
                    refs.musicStyleInput.value = cfg.musicStyle;
                }
                if (cfg.musicPosition) {
                    state.musicPosition = cfg.musicPosition;
                    refs.musicPositionSelect.value = cfg.musicPosition;
                }
                openModal('musicModal');
            } else if (cfg.mediaType === 'image') {
                setMediaType('image');
                refs.imageInput.click();
            }

            // Apply text elements
            if (cfg.elements && cfg.elements.length) {
                cfg.elements.forEach((el, idx) => {
                    const baseX = 42 + (idx * 8);
                    const baseY = 76 + (idx * 56);
                    if (el.type === 'text') {
                        addElement('text', el.placeholder || 'Testo', {
                            x: baseX, y: baseY,
                            style: { ...el.style, bg: el.style.bg || 'rgba(17,24,39,0.68)' }
                        });
                    }
                });
            }

            applyTemplateOverlay();
            renderElements();
            updateStageVisibility();
            syncHiddenInputs();

            showToast(`Modello "${tpl.name}" applicato!`, 'success');

            // Switch tab to the relevant mode
            const modeMap = { text: 'text', collage: 'collage', music: 'music', image: 'image' };
            const targetMode = modeMap[cfg.mediaType] || 'text';
            document.querySelector(`.mode-tab[data-mode="${targetMode}"]`)?.click();
        }

        // Init template system
        renderTemplateCategories();

});
