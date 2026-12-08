<x-layout title="{{ __('ui.create_post') }}">
    <div class="max-w-lg mx-auto">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm overflow-hidden">
            <header class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800">
                <h1 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.create_post') }}</h1>
                <a href="{{ route('feed') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </a>
            </header>

            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" id="createPostForm">
                @csrf

                <!-- Upload placeholder -->
                <div id="uploadPlaceholder"
                    class="flex flex-col items-center justify-center py-20 px-8 m-6 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-700 transition-all duration-300 cursor-pointer hover:border-orange-400 dark:hover:border-orange-500 hover:bg-orange-50/30 dark:hover:bg-orange-900/10">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 flex items-center justify-center mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M21 15V19C21 20.1046 20.1046 21 19 21H5C3.89543 21 3 20.1046 3 19V15" stroke-linecap="round"/>
                            <path d="M17 8L12 3L7 8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 3V15" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-semibold text-gray-800 dark:text-white mb-1">{{ __('ui.drag_photos_videos') }}</h2>
                    <p class="text-sm text-gray-400 mb-5">{{ __('ui.or') }}</p>
                    <label for="imageInput"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg shadow-orange-500/25 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5V19M5 12H19" stroke-linecap="round"/>
                        </svg>
                        {{ __('ui.select_from_computer') }}
                    </label>
                    <input type="file" name="images[]" id="imageInput" accept="image/*,video/mp4,video/quicktime,video/x-m4v,video/*" multiple class="hidden">
                </div>

                <!-- Preview section -->
                <div id="imagePreview" class="hidden">
                    <div class="relative bg-black dark:bg-gray-900 flex items-center justify-center" id="previewCarousel">
                        <div class="preview-slides w-full flex transition-transform duration-300 ease-out" id="previewSlides"></div>

                        <button type="button" id="prevSlideBtn"
                            class="preview-nav-btn absolute top-1/2 left-3 -translate-y-1/2 w-10 h-10 bg-white/90 dark:bg-gray-800/90 rounded-full flex items-center justify-center text-gray-800 dark:text-white opacity-0 hover:opacity-100 hover:scale-110 transition-all duration-200 z-10 shadow-lg backdrop-blur-sm hidden">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M15 18L9 12L15 6"/></svg>
                        </button>
                        <button type="button" id="nextSlideBtn"
                            class="preview-nav-btn absolute top-1/2 right-3 -translate-y-1/2 w-10 h-10 bg-white/90 dark:bg-gray-800/90 rounded-full flex items-center justify-center text-gray-800 dark:text-white opacity-0 hover:opacity-100 hover:scale-110 transition-all duration-200 z-10 shadow-lg backdrop-blur-sm hidden">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M9 6L15 12L9 18"/></svg>
                        </button>

                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-1.5 z-10 hidden" id="previewIndicators"></div>

                        <div class="absolute top-4 right-4 z-10 hidden" id="previewCounter">
                            <span class="bg-black/60 backdrop-blur-sm text-white px-3 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15L16 10L5 21"/></svg>
                                <span id="currentSlideNum">1</span><span class="opacity-50">/</span><span id="totalSlidesNum">1</span>
                            </span>
                        </div>

                        <button type="button" id="removeImageBtn"
                            class="absolute top-4 left-4 z-10 w-9 h-9 rounded-full bg-black/50 backdrop-blur-sm text-white flex items-center justify-center hover:bg-black/70 transition-all opacity-0 hover:opacity-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6L18 18"/></svg>
                        </button>
                    </div>

                    <!-- Caption -->
                    <div class="p-5 border-t border-gray-200 dark:border-gray-800">
                        <div class="flex items-start gap-3">
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}"
                                class="w-9 h-9 rounded-full object-cover shrink-0 mt-1">
                            <div class="flex-1 min-w-0 relative" id="captionArea">
                                <span class="font-semibold text-sm text-gray-900 dark:text-white inline-flex items-center gap-1">
                                    {{ auth()->user()->username }}
                                    <x-verified-badge :user="auth()->user()" size="xs" />
                                </span>
                                <div class="relative mt-2">
                                    <textarea name="caption" placeholder="{{ __('ui.write_caption') }}"
                                        class="w-full min-h-[112px] resize-none border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 p-4 pt-3 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500"
                                        id="captionTextarea" data-facebook-emoji-input
                                        data-facebook-emoji-placeholder="{{ __('ui.write_caption') }}"></textarea>
                                </div>

                                <!-- Mention / Emoji toolbar -->
                                <div class="flex items-center justify-between mt-2">
                                    <div class="flex items-center gap-1">
                                        <button type="button" id="mentionBtn"
                                            class="text-gray-400 hover:text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/20 p-1.5 rounded-lg transition-all text-sm" title="{{ __('ui.mention_user') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><path d="M7 7h.01"/></svg>
                                        </button>
                                        <button type="button" id="emojiBtn"
                                            class="text-gray-400 hover:text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/20 p-1.5 rounded-lg transition-all text-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14C8 14 9.5 16 12 16C14.5 16 16 14 16 14"/><circle cx="9" cy="9" r="1" fill="currentColor"/><circle cx="15" cy="9" r="1" fill="currentColor"/></svg>
                                        </button>
                                        <button type="button" id="addLocationBtn"
                                            class="flex items-center gap-1.5 text-gray-400 hover:text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/20 p-1.5 rounded-lg transition-all text-sm" title="{{ __('ui.add_location') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                                            <span id="locationLabel" class="text-xs font-medium">Aggiungi luogo</span>
                                        </button>
                                    </div>
                                    <span class="text-[11px] text-gray-400"><span id="charCount">0</span><span class="opacity-50">/2.200</span></span>
                                </div>

                                <!-- Mention popup -->
                                <div id="mentionPopup"
                                    class="hidden absolute z-30 bottom-full left-0 mb-1 w-72 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-xl max-h-60 overflow-y-auto">
                                    <div class="p-2">
                                        <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider px-2 py-1.5">{{ __('ui.following') }}</p>
                                        @foreach (auth()->user()->following as $following)
                                            <button type="button" onclick="insertMention('{{ $following->profile->username }}')"
                                                class="w-full flex items-center gap-2.5 p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors text-left">
                                                <img src="{{ asset('storage/' . $following->profile->avatar) }}" alt="{{ $following->profile->username }}" class="w-8 h-8 rounded-full object-cover">
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $following->profile->username }}</p>
                                                    <p class="text-xs text-gray-500 truncate">{{ $following->profile->name }}</p>
                                                </div>
                                            </button>
                                        @endforeach
                                        @if (auth()->user()->following->isEmpty())
                                            <p class="text-sm text-gray-500 dark:text-gray-400 px-2 py-4 text-center">{{ __('ui.not_following_yet') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Emoji Picker -->
                                <div id="emojiPickerContainer"
                                    class="hidden absolute z-30 bottom-full left-0 mb-1 w-[320px] max-w-[90vw]"></div>

                            </div>
                        </div>

                        <input type="hidden" name="location_id" id="locationIdInput" value="">

                        <div class="flex items-center justify-between mt-5 pt-4 border-t border-gray-100 dark:border-gray-800">
                            <button type="button" id="backBtn"
                                class="px-5 py-2 rounded-full border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                                {{ __('ui.back') }}
                            </button>
                            <button type="submit"
                                class="px-6 py-2 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg shadow-orange-500/25">
                                {{ __('ui.share') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        #uploadPlaceholder.drag-active {
            border-color: #f97316 !important;
            background-color: rgba(249, 115, 22, 0.06) !important;
        }
        .preview-nav-btn {
            opacity: 0;
        }
        #previewCarousel:hover .preview-nav-btn {
            opacity: 1;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const imageInput = document.getElementById('imageInput');
            const uploadPlaceholder = document.getElementById('uploadPlaceholder');
            const imagePreview = document.getElementById('imagePreview');
            const previewSlides = document.getElementById('previewSlides');
            const prevSlideBtn = document.getElementById('prevSlideBtn');
            const nextSlideBtn = document.getElementById('nextSlideBtn');
            const previewIndicators = document.getElementById('previewIndicators');
            const previewCounter = document.getElementById('previewCounter');
            const currentSlideNum = document.getElementById('currentSlideNum');
            const totalSlidesNum = document.getElementById('totalSlidesNum');
            const removeImageBtn = document.getElementById('removeImageBtn');
            const removeImageBtnOuter = document.getElementById('removeImageBtn');
            const backBtn = document.getElementById('backBtn');
            const captionTextarea = document.getElementById('captionTextarea');
            const charCount = document.getElementById('charCount');
            const createPostForm = document.getElementById('createPostForm');

            let uploadedFiles = [];
            let currentSlide = 0;

            function formatDuration(seconds) {
                if (!seconds) return '0:00';
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${mins}:${secs.toString().padStart(2, '0')}`;
            }

            function updatePreviewCarousel() {
                const totalSlides = uploadedFiles.length;

                if (totalSlides > 1) {
                    prevSlideBtn.classList.remove('hidden');
                    nextSlideBtn.classList.remove('hidden');
                    previewIndicators.classList.remove('hidden');
                    previewCounter.classList.remove('hidden');
                } else {
                    prevSlideBtn.classList.add('hidden');
                    nextSlideBtn.classList.add('hidden');
                    previewIndicators.classList.add('hidden');
                    previewCounter.classList.add('hidden');
                }

                currentSlideNum.textContent = currentSlide + 1;
                totalSlidesNum.textContent = totalSlides;

                previewIndicators.innerHTML = '';
                for (let i = 0; i < totalSlides; i++) {
                    const indicator = document.createElement('span');
                    indicator.className =
                        `inline-block rounded-full transition-all duration-300 cursor-pointer ${i === currentSlide ? 'bg-white w-5 h-1.5' : 'bg-white/50 w-1.5 h-1.5'}`;
                    indicator.addEventListener('click', () => goToSlide(i));
                    previewIndicators.appendChild(indicator);
                }
            }

            function goToSlide(index) {
                if (index < 0 || index >= uploadedFiles.length) return;
                currentSlide = index;
                previewSlides.style.transform = `translateX(-${currentSlide * 100}%)`;
                updatePreviewCarousel();
            }

            function nextSlide() {
                if (currentSlide < uploadedFiles.length - 1) goToSlide(currentSlide + 1);
            }

            function prevSlide() {
                if (currentSlide > 0) goToSlide(currentSlide - 1);
            }

            nextSlideBtn.addEventListener('click', nextSlide);
            prevSlideBtn.addEventListener('click', prevSlide);

            function createSlideElement(file, index) {
                const slide = document.createElement('div');
                slide.className = 'preview-slide w-full flex-shrink-0 flex items-center justify-center bg-black relative';
                const isVideo = file.type.startsWith('video/');

                if (isVideo) {
                    const video = document.createElement('video');
                    video.src = file.preview;
                    video.className = 'w-full max-h-[500px] object-contain';
                    video.controls = true;
                    video.playsInline = true;
                    slide.appendChild(video);
                    if (file.duration) {
                        const badge = document.createElement('div');
                        badge.className = 'absolute bottom-3 right-3 bg-black/60 backdrop-blur-sm text-white px-2.5 py-1 rounded-lg text-xs font-semibold flex items-center gap-1.5';
                        badge.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5V19L19 12L8 5Z"/></svg>${formatDuration(file.duration)}`;
                        slide.appendChild(badge);
                    }
                } else {
                    const img = document.createElement('img');
                    img.src = file.preview;
                    img.alt = 'Preview';
                    img.className = 'w-full max-h-[500px] object-contain';
                    slide.appendChild(img);
                }
                return slide;
            }

            function processFiles(files) {
                const validFiles = files.filter(file => file.type.startsWith('image/') || file.type.startsWith('video/'));
                if (!validFiles.length) return;

                uploadedFiles = [];
                currentSlide = 0;
                previewSlides.innerHTML = '';
                let processedCount = 0;

                validFiles.forEach((file) => {
                    const isVideo = file.type.startsWith('video/');
                    const reader = new FileReader();

                    if (isVideo) {
                        reader.onload = function(e) {
                            const video = document.createElement('video');
                            video.src = e.target.result;
                            video.onloadedmetadata = function() {
                                uploadedFiles.push({ file, type: file.type, preview: e.target.result, duration: Math.round(video.duration), isVideo: true });
                                processedCount++;
                                if (processedCount === validFiles.length) showAllSlides();
                            };
                        };
                        reader.readAsDataURL(file);
                    } else {
                        reader.onload = function(e) {
                            uploadedFiles.push({ file, type: file.type, preview: e.target.result, isVideo: false });
                            processedCount++;
                            if (processedCount === validFiles.length) showAllSlides();
                        };
                        reader.readAsDataURL(file);
                    }
                });

                function showAllSlides() {
                    uploadedFiles.forEach((file, index) => {
                        previewSlides.appendChild(createSlideElement(file, index));
                    });
                    uploadPlaceholder.classList.add('hidden');
                    imagePreview.classList.remove('hidden');
                    // Re-run facebook emoji init for any new elements
                    if (window.facebookEmoji) window.facebookEmoji.init(imagePreview);
                    updatePreviewCarousel();
                }
            }

            imageInput.addEventListener('change', function(e) {
                processFiles(Array.from(e.target.files));
            });

            function setDroppedFilesOnInput(files) {
                const dataTransfer = new DataTransfer();
                files.forEach(file => dataTransfer.items.add(file));
                imageInput.files = dataTransfer.files;
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                uploadPlaceholder.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    uploadPlaceholder.classList.add('drag-active');
                });
            });

            ['dragleave', 'dragend'].forEach(eventName => {
                uploadPlaceholder.addEventListener(eventName, function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    uploadPlaceholder.classList.remove('drag-active');
                });
            });

            uploadPlaceholder.addEventListener('drop', function(e) {
                e.preventDefault();
                e.stopPropagation();
                uploadPlaceholder.classList.remove('drag-active');
                const files = Array.from(e.dataTransfer.files || []);
                const validFiles = files.filter(file => file.type.startsWith('image/') || file.type.startsWith('video/'));
                if (validFiles.length) {
                    setDroppedFilesOnInput(validFiles);
                    processFiles(validFiles);
                }
            });

            ['dragover', 'drop'].forEach(eventName => {
                window.addEventListener(eventName, function(e) {
                    if (!createPostForm.contains(e.target)) e.preventDefault();
                });
            });

            removeImageBtn?.addEventListener('click', resetForm);
            backBtn?.addEventListener('click', resetForm);

            function resetForm() {
                imageInput.value = '';
                uploadedFiles = [];
                currentSlide = 0;
                previewSlides.innerHTML = '';
                previewIndicators.innerHTML = '';
                uploadPlaceholder.classList.remove('hidden');
                imagePreview.classList.add('hidden');
            }

            captionTextarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });

            // Touch/swipe
            let touchStartX = 0;
            let touchEndX = 0;
            const previewCarousel = document.getElementById('previewCarousel');
            previewCarousel.addEventListener('touchstart', function(e) { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
            previewCarousel.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchStartX - touchEndX;
                if (diff > 50) nextSlide();
                else if (diff < -50) prevSlide();
            }, { passive: true });

            document.addEventListener('keydown', function(e) {
                if (!imagePreview.classList.contains('hidden')) {
                    if (e.key === 'ArrowLeft') prevSlide();
                    else if (e.key === 'ArrowRight') nextSlide();
                }
            });

            // Mention popup
            const mentionBtn = document.getElementById('mentionBtn');
            const mentionPopup = document.getElementById('mentionPopup');
            const emojiBtn = document.getElementById('emojiBtn');
            const emojiPickerContainer = document.getElementById('emojiPickerContainer');
            let emojiPickerInstance = null;

            mentionBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                mentionPopup.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!mentionPopup.contains(e.target) && e.target !== mentionBtn) {
                    mentionPopup.classList.add('hidden');
                }
            });

            function addEmojiToCaption(emojiChar) {
                if (!emojiChar) return;
                const textarea = captionTextarea;
                const start = textarea.selectionStart || 0;
                const end = textarea.selectionEnd || 0;
                const value = textarea.value || '';
                textarea.value = value.substring(0, start) + emojiChar + value.substring(end);
                textarea.focus();
                textarea.setSelectionRange(start + emojiChar.length, start + emojiChar.length);
                textarea.dispatchEvent(new Event('input', { bubbles: true }));
            }

            function initEmojiPicker() {
                if (emojiPickerInstance || !emojiPickerContainer) return;
                const pickerOptions = {
                    onEmojiSelect: (emoji) => {
                        const emojiChar = emoji?.skins?.[0]?.native || emoji?.native || emoji;
                        addEmojiToCaption(emojiChar);
                    },
                    theme: 'auto',
                    set: 'facebook',
                    previewPosition: 'none',
                    skinTonePosition: 'none'
                };

                if (window.EmojiMartPicker) {
                    emojiPickerInstance = new window.EmojiMartPicker.Picker(pickerOptions);
                    emojiPickerContainer.appendChild(emojiPickerInstance);
                } else if (window.EmojiMart && window.EmojiMart.Picker) {
                    emojiPickerInstance = new window.EmojiMart.Picker(pickerOptions);
                    emojiPickerContainer.appendChild(emojiPickerInstance);
                } else if (window.customElements && window.customElements.get('em-emoji-picker')) {
                    const picker = document.createElement('em-emoji-picker');
                    picker.setAttribute('set', 'facebook');
                    picker.setAttribute('theme', 'auto');
                    picker.addEventListener('emoji-click', (event) => {
                        addEmojiToCaption(event?.detail?.unicode || event?.detail?.emoji?.native || '');
                    });
                    emojiPickerContainer.appendChild(picker);
                    emojiPickerInstance = picker;
                }
            }

            emojiBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (!emojiPickerContainer) return;
                emojiPickerContainer.classList.toggle('hidden');
                if (!emojiPickerContainer.classList.contains('hidden')) initEmojiPicker();
            });

            document.addEventListener('click', function(e) {
                if (!emojiPickerContainer || emojiPickerContainer.classList.contains('hidden')) return;
                if (!emojiPickerContainer.contains(e.target) && e.target !== emojiBtn) {
                    emojiPickerContainer.classList.add('hidden');
                }
            });

            window.insertMention = function(username) {
                const textarea = captionTextarea;
                const cursorPos = textarea.selectionStart;
                const text = textarea.value;
                const before = text.substring(0, cursorPos);
                const after = text.substring(cursorPos);
                textarea.value = before + '@' + username + ' ' + after;
                textarea.selectionStart = cursorPos + username.length + 2;
                textarea.selectionEnd = cursorPos + username.length + 2;
                textarea.focus();
                mentionPopup.classList.add('hidden');
                charCount.textContent = textarea.value.length;
            };

            // Location picker
            const addLocationBtn = document.getElementById('addLocationBtn');
            const locationModal = document.getElementById('locationModal');
            if (addLocationBtn && locationModal) {
                addLocationBtn.addEventListener('click', function() {
                    locationModal.classList.remove('hidden');
                    document.getElementById('locationSearch')?.focus();
                });
            }

            window.selectLocation = function(id, name) {
                document.getElementById('locationIdInput').value = id;
                document.getElementById('locationLabel').textContent = name;
                document.getElementById('locationLabel').classList.add('text-orange-500');
                locationModal.classList.add('hidden');
            };

            document.getElementById('locationSearch')?.addEventListener('input', debounce(function() {
                const q = this.value;
                if (q.length < 2) return;
                fetch('/locations/search?q=' + encodeURIComponent(q))
                    .then(r => r.json())
                    .then(data => {
                        const list = document.getElementById('locationResults');
                        list.innerHTML = data.map(l =>
                            `<button type="button" onclick="selectLocation(${l.id}, '${l.name.replace(/'/g, "\\'")}')" class="w-full flex items-center gap-3 p-3 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors text-left">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" opacity="0.3"/><circle cx="12" cy="9" r="2.5"/></svg>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">${l.name}</p>
                                    ${l.address ? `<p class="text-xs text-gray-500 truncate">${l.address}</p>` : ''}
                                </div>
                            </button>`
                        ).join('');
                        if (!data.length) list.innerHTML = '<p class="text-sm text-gray-500 p-3 text-center">Nessun luogo trovato</p>';
                    });
            }, 300));

            function debounce(fn, ms) {
                let timer;
                return function() { clearTimeout(timer); timer = setTimeout(() => fn.apply(this, arguments), ms); };
            }


        });
    </script>

    <!-- Location Modal -->
    <div id="locationModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Aggiungi luogo</h3>
                <button type="button" onclick="document.getElementById('locationModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M18 6L6 18M6 6L18 18"/></svg>
                </button>
            </div>
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21L16.65 16.65"/></svg>
                <input type="text" id="locationSearch" placeholder="Cerca un luogo..."
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500/50 mb-4">
            </div>
            <div id="locationResults" class="space-y-0.5 max-h-60 overflow-y-auto">
                <p class="text-sm text-gray-500 p-3 text-center">Digita almeno 2 caratteri per cercare</p>
            </div>
        </div>
    </div>

</x-layout>
