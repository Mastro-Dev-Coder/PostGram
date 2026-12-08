@php
    $uniqueId = 'video-player-' . uniqid();
@endphp

<div id="{{ $uniqueId }}"
    class="relative w-full h-full bg-black rounded-2xl overflow-hidden group select-none cursor-pointer
           shadow-2xl ring-1 ring-white/10">

    <!-- AMBIENT MODE (blurred) -->
    <div class="absolute inset-0 z-0 pointer-events-none opacity-0 transition-opacity duration-500" data-ambient-wrap>
        <video src="{{ asset('storage/' . $post->image_path) }}"
            class="w-full h-full object-cover scale-125 blur-3xl saturate-150 contrast-110" playsinline autoplay loop
            preload="metadata" aria-hidden="true" data-ambient-video></video>
        <div class="absolute inset-0 bg-black/40"></div>
    </div>

    <!-- VIDEO -->
    <video src="{{ asset('storage/' . $post->image_path) }}" class="relative z-10 w-full h-full object-contain"
        preload="metadata" playsinline data-video oncontextmenu="return false;">
    </video>

    <!-- VIDEO OVERLAY EFFECT -->
    <div class="absolute inset-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500"
        style="background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.3) 100%);">
    </div>

    <!-- LOADING SPINNER -->
    <div class="absolute inset-0 flex items-center justify-center z-20 pointer-events-none opacity-0 transition-all duration-300"
        data-loading>
        <div class="relative">
            <div class="w-16 h-16 border-4 border-white/10 border-t-orange-500 rounded-full animate-spin"></div>
            <div
                class="absolute inset-0 w-16 h-16 border-4 border-transparent border-t-orange-300/50 rounded-full animate-ping opacity-30">
            </div>
        </div>
    </div>

    <!-- CENTER PLAY BUTTON -->
    <div class="absolute inset-0 flex items-center justify-center z-15 pointer-events-none transition-all duration-500 ease-out"
        data-center-wrapper>
        <div class="center-play-btn pointer-events-auto w-16 h-16 rounded-full bg-white/10 backdrop-blur-xl border border-white/20
                    flex items-center justify-center text-white text-3xl transition-all duration-300 transform
                    group-hover:scale-105 group-hover:bg-white/20 group-hover:border-white/40
                    shadow-xl shadow-black/50"
            data-play>
            <span class="inline-flex w-5 h-5 text-white" data-center-icon>
                <!-- Solar Line Duotone: Play -->
            </span>
        </div>
    </div>

    <!-- CONTROLS -->
    <div class="absolute bottom-0 left-0 right-0 pb-3 pr-4 pl-4
                bg-gradient-to-t from-black/90 via-black/55 to-transparent
                opacity-0 group-hover:opacity-100 transition-all duration-400 z-30
                translate-y-3 group-hover:translate-y-0"
        data-controls>

        <!-- QUALITY BADGE (optional) -->
        <div class="absolute top-0 right-4 transform -translate-y-full mt-2">
            <span
                class="px-2 py-0.5 bg-black/50 backdrop-blur-md text-white/70 text-[11px] rounded-full font-medium tracking-wide">
                HD
            </span>
        </div>

        <!-- PROGRESS BAR WITHIN CONTROLS -->
        <div class="mb-3 group/progress">
            <div class="h-1.5 bg-white/15 rounded-full cursor-pointer overflow-hidden backdrop-blur-sm
                        hover:h-2 transition-all duration-200 relative"
                data-progress-track>
                <div class="h-full bg-gradient-to-r from-orange-400 via-pink-400 to-orange-400 rounded-full relative
                            transition-all duration-100 shadow-md"
                    style="width:0%" data-bar>
                    <!-- Glow effect -->
                    <div
                        class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-1/2 w-2.5 h-2.5 bg-white rounded-full
                                shadow-md shadow-orange-500/40 opacity-0 group-hover/progress:opacity-100 scale-0
                                group-hover/progress:scale-100 transition-all duration-200 ring-2 ring-white/80">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between text-white">

            <!-- LEFT CONTROLS -->
            <div class="flex items-center gap-2">

                <!-- PLAY/PAUSE -->
                <button data-play
                    class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/15 flex items-center justify-center transition-all duration-200
                           active:scale-95 group/btn">
                    <span class="inline-flex w-4 h-4 text-white" data-play-icon>
                        <!-- Solar Line Duotone: Play -->
                    </span>
                </button>

                <!-- VOLUME -->
                <div class="relative flex items-center group/volume">
                    <button data-mute
                        class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/15 flex items-center justify-center transition-all duration-200
                               active:scale-95">
                        <span class="inline-flex w-4 h-4 text-white" data-volume-icon>
                            <!-- Solar Line Duotone: Volume -->
                        </span>
                    </button>
                    <!-- Volume Slider -->
                    <div class="w-0 overflow-hidden group-hover/volume:w-28 transition-all duration-300 ease-out">
                        <div
                            class="p-2.5 bg-black/80 backdrop-blur-xl rounded-xl mt-[-8px] shadow-2xl ring-1 ring-white/10">
                            <input type="range" min="0" max="1" step="0.01" value="1"
                                class="volume-slider w-24 h-1.5 appearance-none bg-gradient-to-r from-orange-500 to-pink-500 rounded-full cursor-pointer
                                       [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-4 [&::-webkit-slider-thumb]:h-4
                                       [&::-webkit-slider-thumb]:bg-white [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:cursor-pointer
                                       [&::-webkit-slider-thumb]:shadow-lg [&::-webkit-slider-thumb]:transition-transform [&::-webkit-slider-thumb]:hover:scale-125
                                       [&::-webkit-slider-thumb]:ring-2 [&::-webkit-slider-thumb]:ring-orange-500/50">
                        </div>
                    </div>
                </div>

                <!-- TIME DISPLAY -->
                <div class="flex items-center gap-1.5 ml-1.5">
                    <span class="text-xs font-mono font-medium text-white/90" data-current>0:00</span>
                    <span class="text-white/40">/</span>
                    <span class="text-xs font-mono text-white/70" data-duration>0:00</span>
                </div>
            </div>

            <!-- RIGHT CONTROLS -->
            <div class="flex items-center gap-1">

                <!-- SPEED -->
                <div class="relative group/speed">
                    <button data-speed
                        class="px-2.5 py-1 text-xs font-semibold rounded-full hover:bg-white/20 transition-all duration-200
                               bg-white/10 backdrop-blur-sm tracking-wide">
                        1x
                    </button>
                </div>

                <!-- PICTURE IN PICTURE -->
                <button data-pip
                    class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/15 flex items-center justify-center transition-all duration-200
                           active:scale-95"
                    title="Picture in Picture">
                    <span class="inline-flex w-4 h-4 text-white" data-pip-icon>
                        <!-- Solar Line Duotone: PiP -->
                    </span>
                </button>

                <!-- AMBIENT MODE -->
                <button data-ambient
                    class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/15 flex items-center justify-center transition-all duration-200
                           active:scale-95"
                    title="Ambient Mode">
                    <span class="inline-flex w-4 h-4 text-white" data-ambient-icon>
                        <!-- Solar Line Duotone: Ambient -->
                    </span>
                </button>

                <!-- FULLSCREEN -->
                <button data-fullscreen
                    class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/15 flex items-center justify-center transition-all duration-200
                           active:scale-95">
                    <span class="inline-flex w-4 h-4 text-white" data-fullscreen-icon>
                        <!-- Solar Line Duotone: Fullscreen -->
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- KEYBOARD SHORTCUTS HINT (shows briefly) -->
    <div class="absolute bottom-20 left-4 z-40 opacity-0 transition-opacity duration-300 pointer-events-none"
        data-shortcuts>
        <div class="bg-black/80 backdrop-blur-xl rounded-xl p-3 shadow-2xl ring-1 ring-white/10">
            <div class="flex items-center gap-3 text-white/80 text-xs space-y-1">
                <span class="flex items-center gap-1"><kbd class="px-1.5 py-0.5 bg-white/20 rounded">Space</kbd>
                    Play/Pause</span>
                <span class="flex items-center gap-1"><kbd class="px-1.5 py-0.5 bg-white/20 rounded">M</kbd>
                    Mute</span>
                <span class="flex items-center gap-1"><kbd class="px-1.5 py-0.5 bg-white/20 rounded">F</kbd>
                    Fullscreen</span>
            </div>
        </div>
    </div>
</div>

<style>
    .volume-slider {
        -webkit-appearance: none;
        appearance: none;
        background: linear-gradient(to right, #f97316 0%, #ec4899 50%, rgba(255, 255, 255, 0.3) 50%);
        height: 6px;
        border-radius: 3px;
        outline: none;
    }

    .volume-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 16px;
        height: 16px;
        background: white;
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4), 0 0 10px rgba(249, 115, 22, 0.3);
        transition: all 0.15s ease;
    }

    .volume-slider::-webkit-slider-thumb:hover {
        transform: scale(1.25);
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.5), 0 0 15px rgba(249, 115, 22, 0.5);
    }

    .volume-slider::-moz-range-thumb {
        width: 16px;
        height: 16px;
        background: white;
        border-radius: 50%;
        cursor: pointer;
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
    }

    /* Glow animation for progress bar */
    @keyframes progressGlow {

        0%,
        100% {
            filter: drop-shadow(0 0 3px rgba(249, 115, 22, 0.5));
        }

        50% {
            filter: drop-shadow(0 0 6px rgba(249, 115, 22, 0.8));
        }
    }

    /* Pulse animation for play button when paused */
    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.05);
            opacity: 0.9;
        }
    }

    .center-play-btn {
        animation: pulse 2.6s ease-in-out infinite;
    }

    /* Keyboard hint transition */
    #{{ $uniqueId }}[data-show-shortcuts="true"] [data-shortcuts] {
        opacity: 1;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('{{ $uniqueId }}');
        const video = container.querySelector('[data-video]');
        const centerBtn = container.querySelector('[data-center-wrapper]');
        const playBtn = container.querySelector('[data-play]');
        const playBtnIcon = container.querySelector('[data-play-icon]');
        const centerIcon = container.querySelector('[data-center-icon]');
        const controls = container.querySelector('[data-controls]');
        const progressTrack = container.querySelector('[data-progress-track]');
        const bar = container.querySelector('[data-bar]');
        const buffered = container.querySelector('[data-buffered]');
        const current = container.querySelector('[data-current]');
        const duration = container.querySelector('[data-duration]');
        const muteBtn = container.querySelector('[data-mute]');
        const volumeIcon = container.querySelector('[data-volume-icon]');
        const volumeSlider = container.querySelector('.volume-slider');
        const speedBtn = container.querySelector('[data-speed]');
        const pipBtn = container.querySelector('[data-pip]');
        const ambientBtn = container.querySelector('[data-ambient]');
        const ambientIcon = container.querySelector('[data-ambient-icon]');
        const fullBtn = container.querySelector('[data-fullscreen]');
        const fullIcon = container.querySelector('[data-fullscreen-icon]');
        const pipIcon = container.querySelector('[data-pip-icon]');
        const loading = container.querySelector('[data-loading]');
        const ambientWrap = container.querySelector('[data-ambient-wrap]');
        const ambientVideo = container.querySelector('[data-ambient-video]');

        const speeds = [0.25, 0.5, 0.75, 1, 1.25, 1.5, 2];
        let speedIndex = 3;

        let hideTimeout;
        let progressHovered = false;
        let ambientEnabled = true;

        const icons = {
            play: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M7 5.5v13l11-6.5L7 5.5Z" fill="currentColor"/></svg>',
            pause: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M7 5h4v14H7V5Zm6 0h4v14h-4V5Z" fill="currentColor"/></svg>',
            volumeHigh: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M4 9v6h4l5 4V5L8 9H4Z" fill="currentColor"/><path d="M16 9a4 4 0 0 1 0 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M18.5 7.5a7 7 0 0 1 0 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" opacity="0.6"/></svg>',
            volumeLow: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M4 9v6h4l5 4V5L8 9H4Z" fill="currentColor"/><path d="M16 10.5a2.5 2.5 0 0 1 0 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
            volumeMute: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M4 9v6h4l5 4V5L8 9H4Z" fill="currentColor"/><path d="M16 9l4 4m0-4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
            pip: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.5"/><rect x="13.5" y="11" width="6" height="5" rx="1" stroke="currentColor" stroke-width="1.5"/></svg>',
            ambientOn: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><circle cx="12" cy="12" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M12 3v2M12 19v2M3 12h2M19 12h2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
            ambientOff: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><circle cx="12" cy="12" r="7" stroke="currentColor" stroke-width="1.5" opacity="0.5"/><path d="M5 5l14 14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>',
            fullscreen: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            fullscreenExit: '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-full h-full" fill="none"><path d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>'
        };

        const setIcon = (el, svg) => {
            if (!el) return;
            el.innerHTML = svg;
        };

        // Format time
        const format = s => {
            if (isNaN(s) || !isFinite(s)) return '0:00';
            const mins = Math.floor(s / 60);
            const secs = Math.floor(s % 60);
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        };

        // Update volume icon based on level
        const updateVolumeIcon = () => {
            if (video.muted || video.volume === 0) {
                setIcon(volumeIcon, icons.volumeMute);
            } else if (video.volume < 0.5) {
                setIcon(volumeIcon, icons.volumeLow);
            } else {
                setIcon(volumeIcon, icons.volumeHigh);
            }
        };

        // Update buffered progress
        const updateBuffered = () => {
            if (video.buffered.length > 0) {
                const bufferedEnd = video.buffered.end(video.buffered.length - 1);
                const pct = (bufferedEnd / video.duration) * 100;
                buffered.style.width = `${pct}%`;
            }
        };

        // Update UI
        const updateUI = () => {
            const playing = !video.paused;

            // Center button animation
            if (playing) {
                centerBtn.style.opacity = '0';
                centerBtn.style.transform = 'scale(0.8)';
                centerBtn.querySelector('.center-play-btn').style.animation = 'none';
            } else {
                centerBtn.style.opacity = '1';
                centerBtn.style.transform = 'scale(1)';
                centerBtn.querySelector('.center-play-btn').style.animation =
                    'pulse 2s ease-in-out infinite';
            }

            // Center icon
            setIcon(centerIcon, playing ? icons.pause : icons.play);

            // Play button icon
            setIcon(playBtnIcon, playing ? icons.pause : icons.play);
        };

        // Toggle play/pause
        const togglePlay = () => {
            if (video.paused) {
                video.play().catch(() => {});
            } else {
                video.pause();
            }
        };

        // Show controls
        const showControls = (force = false) => {
            controls.style.opacity = '1';
            controls.style.transform = 'translateY(0)';
            clearTimeout(hideTimeout);
            if (!video.paused && !force) {
                hideTimeout = setTimeout(() => {
                    if (!progressHovered) {
                        controls.style.opacity = '0';
                        controls.style.transform = 'translateY(10px)';
                    }
                }, 3500);
            }
        };

        // Loading state
        video.addEventListener('waiting', () => {
            loading.style.opacity = '1';
            loading.style.transform = 'scale(1)';
        });

        video.addEventListener('canplay', () => {
            loading.style.opacity = '0';
            loading.style.transform = 'scale(0.8)';
        });

        video.addEventListener('progress', updateBuffered);

        // Play/pause events
        centerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            togglePlay();
        });
        playBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            togglePlay();
        });

        video.addEventListener('play', () => {
            updateUI();
            showControls();
        });

        video.addEventListener('pause', () => {
            updateUI();
            showControls(true);
        });

        video.addEventListener('ended', () => {
            centerBtn.style.opacity = '1';
            centerBtn.style.transform = 'scale(1)';
            setIcon(centerIcon, icons.play);
        });

        // Time update
        video.addEventListener('timeupdate', () => {
            const pct = (video.currentTime / video.duration) * 100;
            bar.style.width = `${pct}%`;
            current.textContent = format(video.currentTime);

            if (ambientEnabled && ambientVideo) {
                const delta = Math.abs(ambientVideo.currentTime - video.currentTime);
                if (delta > 0.25) {
                    ambientVideo.currentTime = video.currentTime;
                }
            }
        });

        video.addEventListener('loadedmetadata', () => {
            duration.textContent = format(video.duration);
            updateVolumeIcon();
            updateBuffered();
        });

        // Progress bar click
        const handleProgressClick = (e, element) => {
            const rect = element.getBoundingClientRect();
            const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
            video.currentTime = pct * video.duration;
            showControls();
        };

        progressTrack.addEventListener('click', (e) => handleProgressClick(e, progressTrack));

        // Progress hover effect
        progressTrack.addEventListener('mouseenter', () => {
            progressHovered = true;
            showControls(true);
        });

        progressTrack.addEventListener('mouseleave', () => {
            progressHovered = false;
            if (!video.paused) {
                hideTimeout = setTimeout(() => {
                    controls.style.opacity = '0';
                    controls.style.transform = 'translateY(10px)';
                }, 2000);
            }
        });

        // Mute / Volume
        muteBtn.addEventListener('click', () => {
            video.muted = !video.muted;
            updateVolumeIcon();
            // Update slider background
            if (video.muted || video.volume === 0) {
                volumeSlider.style.background =
                    `linear-gradient(to right, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.3) 0%)`;
            } else {
                const pct = video.volume * 100;
                volumeSlider.style.background =
                    `linear-gradient(to right, #f97316 ${pct}%, #ec4899 50%, rgba(255,255,255,0.3) ${pct}%)`;
            }
        });

        volumeSlider.addEventListener('input', (e) => {
            video.volume = e.target.value;
            video.muted = e.target.value == 0;
            updateVolumeIcon();
            // Update slider background
            const pct = e.target.value * 100;
            volumeSlider.style.background =
                `linear-gradient(to right, #f97316 ${pct}%, #ec4899 50%, rgba(255,255,255,0.3) ${pct}%)`;
        });

        // Speed control with cycling animation
        speedBtn.addEventListener('click', () => {
            speedIndex = (speedIndex + 1) % speeds.length;
            video.playbackRate = speeds[speedIndex];

            // Add click effect
            speedBtn.style.transform = 'scale(0.9)';
            setTimeout(() => {
                speedBtn.style.transform = 'scale(1)';
            }, 100);

            speedBtn.textContent = speeds[speedIndex] + 'x';
            speedBtn.classList.add('bg-orange-500/30');
            setTimeout(() => {
                speedBtn.classList.remove('bg-orange-500/30');
            }, 300);
        });

        // Picture in Picture
        pipBtn.addEventListener('click', async () => {
            try {
                if (document.pictureInPictureElement) {
                    await document.exitPictureInPicture();
                } else if (video.pictureInPictureEnabled) {
                    await video.requestPictureInPicture();
                }
            } catch (error) {
                console.log('PiP not supported');
            }
        });

        // Ambient Mode
        const setAmbient = (enabled) => {
            ambientEnabled = enabled;
            if (ambientWrap) {
                ambientWrap.style.opacity = enabled ? '1' : '0';
            }
            if (ambientVideo) {
                if (enabled && !video.paused) {
                    ambientVideo.play().catch(() => {});
                } else {
                    ambientVideo.pause();
                }
            }
            setIcon(ambientIcon, enabled ? icons.ambientOn : icons.ambientOff);
            ambientBtn?.classList.toggle('bg-white/20', enabled);
        };

        ambientBtn?.addEventListener('click', () => setAmbient(!ambientEnabled));

        // Fullscreen
        fullBtn.addEventListener('click', () => {
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                container.requestFullscreen();
            }
        });

        // Update fullscreen icon
        document.addEventListener('fullscreenchange', () => {
            setIcon(fullIcon, document.fullscreenElement ? icons.fullscreenExit : icons.fullscreen);
        });

        // Keyboard shortcuts
        let shortcutsTimeout;
        document.addEventListener('keydown', (e) => {
            if (['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) return;

            // Show shortcuts hint on '?'
            if (e.key === '?' || (e.shiftKey && e.key === '/')) {
                e.preventDefault();
                container.setAttribute('data-show-shortcuts', 'true');
                clearTimeout(shortcutsTimeout);
                shortcutsTimeout = setTimeout(() => {
                    container.setAttribute('data-show-shortcuts', 'false');
                }, 3000);
                return;
            }

            switch (e.key) {
                case ' ':
                case 'k':
                    e.preventDefault();
                    togglePlay();
                    break;
                case 'ArrowRight':
                    e.preventDefault();
                    video.currentTime = Math.min(video.currentTime + 5, video.duration);
                    showControls();
                    break;
                case 'ArrowLeft':
                    e.preventDefault();
                    video.currentTime = Math.max(video.currentTime - 5, 0);
                    showControls();
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    video.volume = Math.min(video.volume + 0.1, 1);
                    updateVolumeIcon();
                    const pct = video.volume * 100;
                    volumeSlider.style.background =
                        `linear-gradient(to right, #f97316 ${pct}%, #ec4899 50%, rgba(255,255,255,0.3) ${pct}%)`;
                    break;
                case 'ArrowDown':
                    e.preventDefault();
                    video.volume = Math.max(video.volume - 0.1, 0);
                    updateVolumeIcon();
                    const volPct = video.volume * 100;
                    volumeSlider.style.background =
                        `linear-gradient(to right, #f97316 ${volPct}%, #ec4899 50%, rgba(255,255,255,0.3) ${volPct}%)`;
                    break;
                case 'm':
                    video.muted = !video.muted;
                    updateVolumeIcon();
                    break;
                case 'f':
                    if (document.fullscreenElement) {
                        document.exitFullscreen();
                    } else {
                        container.requestFullscreen();
                    }
                    break;
                case 'l':
                    // Cycle through speeds
                    speedBtn.click();
                    break;
            }
        });

        // Mouse movement - show/hide controls
        let mouseMoveTimeout;
        container.addEventListener('mousemove', () => {
            showControls();
            clearTimeout(mouseMoveTimeout);
            mouseMoveTimeout = setTimeout(() => {
                if (!video.paused && !progressHovered) {
                    controls.style.opacity = '0';
                    controls.style.transform = 'translateY(10px)';
                }
            }, 3000);
        });

        // Click to toggle play (when not clicking on controls)
        container.addEventListener('click', (e) => {
            if (e.target.closest('button') || e.target.closest('[data-progress-track]')) return;
            togglePlay();
        });

        // Disable context menu on video area
        container.addEventListener('contextmenu', (e) => {
            if (e.target.closest('video') || e.target.closest('[data-controls]')) {
                e.preventDefault();
            }
        });

        // Double click for fullscreen
        container.addEventListener('dblclick', (e) => {
            if (!e.target.closest('button') && !e.target.closest('[data-progress-track]')) {
                if (document.fullscreenElement) {
                    document.exitFullscreen();
                } else {
                    container.requestFullscreen();
                }
            }
        });

        // Init icons + ambient
        setIcon(playBtnIcon, icons.play);
        setIcon(centerIcon, icons.play);
        setIcon(pipIcon, icons.pip);
        setIcon(fullIcon, icons.fullscreen);
        updateVolumeIcon();
        setAmbient(true);

        // Sync ambient playback with main video
        if (ambientVideo) {
            ambientVideo.volume = 0;
            ambientVideo.muted = true;
            ambientVideo.playbackRate = video.playbackRate;

            video.addEventListener('play', () => {
                if (ambientEnabled) ambientVideo.play().catch(() => {});
            });
            video.addEventListener('pause', () => ambientVideo.pause());
            video.addEventListener('ratechange', () => {
                ambientVideo.playbackRate = video.playbackRate;
            });
            video.addEventListener('seeking', () => {
                ambientVideo.currentTime = video.currentTime;
            });
        }
    });
</script>
