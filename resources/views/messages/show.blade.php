<x-layout title="{{ __('ui.chat_with') }} {{ $otherUser->profile->username }}">
    <!-- GIF Modal - Modern and Organized -->
    <div id="gifModal" class="fixed inset-0 z-[100] hidden" role="dialog" aria-modal="true">
        <!-- Backdrop with blur -->
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeGifModal()"></div>

        <!-- Modal Content - Centered and properly sized -->
        <div class="absolute bottom-0 left-0 right-0 mx-auto max-w-2xl bg-white dark:bg-gray-900 rounded-t-3xl overflow-hidden flex flex-col shadow-2xl"
            style="max-height: 85vh;">
            <!-- Header with gradient -->
            <div
                class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-orange-500 to-pink-500">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-laugh-sbeam text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-white">{{ __('ui.choose_gif') }}</h3>
                        <p class="text-xs text-white/70">{{ __('ui.click_to_send') }}</p>
                    </div>
                </div>
                <button onclick="closeGifModal()"
                    class="p-2 hover:bg-white/20 rounded-full transition-all duration-200 text-white hover:rotate-90">
                    <i class="fas fa-times text-lg"></i>
                </button>
            </div>

            <!-- Search Section -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="gifSearchInput" placeholder="{{ __('ui.search_gif') }}..."
                        oninput="debounceSearchGif(this.value)"
                        class="w-full pl-12 pr-4 py-3 bg-white dark:bg-gray-700 rounded-2xl text-gray-900 dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:shadow-lg transition-all duration-200 border border-gray-200 dark:border-gray-600 shadow-sm">
                </div>
            </div>

            <!-- GIF Grid - Properly organized -->
            <div id="gifModalLoading" class="hidden flex justify-center items-center py-16">
                <div class="flex flex-col items-center gap-3">
                    <div class="animate-spin rounded-full h-10 w-10 border-4 border-orange-500 border-t-transparent">
                    </div>
                    <span class="text-sm text-gray-500">{{ __('ui.loading_gif') }}</span>
                </div>
            </div>

            <div id="gifModalGrid"
                class="flex-1 overflow-y-auto p-4 grid grid-cols-3 gap-3 content-start min-h-[300px]">
                <!-- GIFs will be loaded here -->
            </div>
        </div>
    </div>

    <div
        class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-3xl overflow-hidden shadow-2xl border border-gray-200/50 dark:border-gray-800/50">
        <!-- Chat with Livewire -->
        <div class="h-full">
            <livewire:chat :user-id="$otherUser?->id" />
        </div>
    </div>

    <!-- Image Lightbox Popup -->
    <div id="imageLightbox" class="fixed inset-0 z-50 hidden"
        style="background: rgba(0, 0, 0, 0.95); backdrop-filter: blur(10px);">
        <!-- Close Button -->
        <button onclick="closeLightbox()"
            class="absolute top-4 right-4 z-50 text-white/70 hover:text-white p-3 rounded-full hover:bg-white/10 transition-all duration-300 group">
            <i class="fas fa-times text-2xl group-hover:rotate-90 transition-transform"></i>
        </button>

        <!-- Navigation -->
        <button onclick="prevImage()"
            class="absolute left-4 top-1/2 -translate-y-1/2 z-50 text-white/70 hover:text-white p-3 rounded-full hover:bg-white/10 transition-all duration-300 group">
            <i class="fas fa-chevron-left text-2xl group-hover:-translate-x-1 transition-transform"></i>
        </button>
        <button onclick="nextImage()"
            class="absolute right-4 top-1/2 -translate-y-1/2 z-50 text-white/70 hover:text-white p-3 rounded-full hover:bg-white/10 transition-all duration-300 group">
            <i class="fas fa-chevron-right text-2xl group-hover:translate-x-1 transition-transform"></i>
        </button>

        <!-- Image Container -->
        <div class="flex items-center justify-center h-full p-4">
            <img id="lightboxImage" src="" alt="Immagine"
                class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl cursor-zoom-in transition-transform duration-300"
                onclick="toggleZoom(this)">
        </div>

        <!-- Bottom Actions -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-4 z-50">
            <a id="lightboxDownload" href="" download
                class="flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-full transition-all duration-300 backdrop-blur-md">
                <i class="fas fa-download"></i>
                <span>{{ __('ui.download') }}</span>
            </a>
            <button onclick="openInNewTab()"
                class="flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-full transition-all duration-300 backdrop-blur-md">
                <i class="fas fa-external-link-alt"></i>
                <span>{{ __('ui.open') }}</span>
            </button>
        </div>

        <!-- Image Counter -->
        <div id="imageCounter"
            class="absolute top-4 left-1/2 -translate-x-1/2 text-white/60 text-sm bg-black/30 px-3 py-1 rounded-full backdrop-blur-md">
            1 / 1
        </div>
    </div>

    <script>
        // Lightbox functionality
        let currentImageSrc = '';
        let isZoomed = false;

        function openLightbox(src) {
            const lightbox = document.getElementById('imageLightbox');
            const img = document.getElementById('lightboxImage');
            const download = document.getElementById('lightboxDownload');

            currentImageSrc = src;
            img.src = src;
            img.style.transform = 'scale(1)';
            isZoomed = false;
            download.href = src;

            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            // Animate in
            lightbox.style.opacity = '0';
            setTimeout(() => {
                lightbox.style.transition = 'opacity 0.3s ease';
                lightbox.style.opacity = '1';
            }, 10);
        }

        function closeLightbox() {
            const lightbox = document.getElementById('imageLightbox');

            lightbox.style.opacity = '0';
            setTimeout(() => {
                lightbox.classList.add('hidden');
                document.body.style.overflow = '';
            }, 300);
        }

        function toggleZoom(img) {
            if (isZoomed) {
                img.style.transform = 'scale(1)';
                img.style.cursor = 'zoom-in';
                isZoomed = false;
            } else {
                img.style.transform = 'scale(2)';
                img.style.cursor = 'zoom-out';
                isZoomed = true;
            }
        }

        function openInNewTab() {
            window.open(currentImageSrc, '_blank');
        }

        function prevImage() {
            // Placeholder for multiple images navigation
        }

        function nextImage() {
            // Placeholder for multiple images navigation
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const lightbox = document.getElementById('imageLightbox');
                if (!lightbox.classList.contains('hidden')) {
                    closeLightbox();
                }
            }
        });

        // Close on background click
        document.getElementById('imageLightbox').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });
    </script>
</x-layout>
