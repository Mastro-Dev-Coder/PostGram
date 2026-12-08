@php
    $allImages = [];

    if (!empty($post->carousel_images) && is_array($post->carousel_images)) {
        $allImages = array_merge([$post->image_path], $post->carousel_images);
    } elseif ($post->image_path) {
        $allImages = [$post->image_path];
    }

    $totalSlides = count($allImages);
    $isCarousel = $totalSlides > 1;

    $uniqueId = 'carousel-' . uniqid();
@endphp

@if ($isCarousel)
    <div id="{{ $uniqueId }}" class="relative w-full h-full min-h-[400px] md:min-h-[500px] lg:min-h-[600px] group">
        <!-- Carousel wrapper with smooth scroll -->
        <div class="relative w-full h-full overflow-hidden rounded-xl">
            <div class="carousel-track flex h-full transition-transform duration-500 ease-in-out"
                style="transform: translateX(0)">

                @foreach ($allImages as $index => $image)
                    <div class="carousel-slide flex-shrink-0 w-full h-full flex items-center justify-center bg-black relative"
                        data-index="{{ $index }}">
                        <img src="{{ asset('storage/' . $image) }}" class="max-w-full max-h-full object-contain"
                            alt="{{ $post->caption ?? 'Slide ' . ($index + 1) }}">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Gradient overlays for smooth edges -->
        <div class="absolute inset-0 pointer-events-none z-10">
            <div class="absolute inset-y-0 left-0 w-16 bg-gradient-to-r from-black/30 to-transparent"></div>
            <div class="absolute inset-y-0 right-0 w-16 bg-gradient-to-l from-black/30 to-transparent"></div>
        </div>

        <!-- Navigation arrows -->
        <button type="button"
            class="carousel-btn-prev absolute top-1/2 left-3 -translate-y-1/2 z-20 w-12 h-12 bg-white/20 hover:bg-white/40 backdrop-blur-sm rounded-full flex items-center justify-center text-white transition-all duration-300 opacity-0 group-hover:opacity-100 hover:scale-110 cursor-pointer"
            aria-label="{{ __('ui.previous_image') }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <button type="button"
            class="carousel-btn-next absolute top-1/2 right-3 -translate-y-1/2 z-20 w-12 h-12 bg-white/20 hover:bg-white/40 backdrop-blur-sm rounded-full flex items-center justify-center text-white transition-all duration-300 opacity-0 group-hover:opacity-100 hover:scale-110 cursor-pointer"
            aria-label="{{ __('ui.next_image') }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <!-- Dots indicators -->
        <div
            class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2 px-4 py-2 bg-black/40 backdrop-blur-sm rounded-full">
            @for ($i = 0; $i < $totalSlides; $i++)
                <button type="button"
                    class="carousel-dot w-2.5 h-2.5 rounded-full transition-all duration-300 {{ $i === 0 ? 'bg-white scale-125' : 'bg-white/50 hover:bg-white/75' }}"
                    data-slide="{{ $i }}" aria-label="{{ __('ui.go_to_slide', ['num' => $i + 1]) }}"></button>
            @endfor
        </div>

        <!-- Counter badge -->
        <div
            class="absolute top-4 right-4 z-20 flex items-center gap-2 px-3 py-1.5 bg-black/40 backdrop-blur-sm rounded-full text-white text-sm font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="counter-text">{{ $totalSlides }}</span>
        </div>

        <!-- Play/Pause Autoplay Button -->
        <button type="button" id="carousel-play-{{ $uniqueId }}"
            class="carousel-play-btn absolute top-4 left-4 z-20 w-10 h-10 bg-black/40 hover:bg-black/60 backdrop-blur-sm rounded-full flex items-center justify-center text-white transition-all duration-300"
            aria-label="{{ __('ui.play_pause') }}">
            <svg class="play-icon w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M8 5v14l11-7z" />
            </svg>
            <svg class="pause-icon w-5 h-5 hidden" fill="currentColor" viewBox="0 0 24 24">
                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" />
            </svg>
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initFullWidthCarousel('{{ $uniqueId }}', {{ $totalSlides }});
        });

        function initFullWidthCarousel(uniqueId, totalSlides) {
            const carousel = document.getElementById(uniqueId);
            if (!carousel) return;

            const track = carousel.querySelector('.carousel-track');
            const prevBtn = carousel.querySelector('.carousel-btn-prev');
            const nextBtn = carousel.querySelector('.carousel-btn-next');
            const dots = carousel.querySelectorAll('.carousel-dot');
            const playBtn = document.getElementById('carousel-play-' + uniqueId);
            const playIcon = playBtn ? playBtn.querySelector('.play-icon') : null;
            const pauseIcon = playBtn ? playBtn.querySelector('.pause-icon') : null;

            let currentSlide = 0;
            let isPlaying = true;
            let autoplayInterval = null;

            function updateCarousel() {
                // Move track
                const translateX = -currentSlide * 100;
                track.style.transform = `translateX(${translateX}%)`;

                // Update dots
                dots.forEach((dot, i) => {
                    if (i === currentSlide) {
                        dot.classList.remove('bg-white/50');
                        dot.classList.add('bg-white', 'scale-125');
                    } else {
                        dot.classList.remove('bg-white', 'scale-125');
                        dot.classList.add('bg-white/50');
                    }
                });
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateCarousel();
            }

            function prevSlide() {
                currentSlide = currentSlide === 0 ? totalSlides - 1 : currentSlide - 1;
                updateCarousel();
            }

            function goToSlide(index) {
                currentSlide = index;
                updateCarousel();
            }

            function togglePlay() {
                isPlaying = !isPlaying;
                if (isPlaying) {
                    startAutoplay();
                    if (playBtn) {
                        playIcon?.classList.add('hidden');
                        pauseIcon?.classList.remove('hidden');
                    }
                } else {
                    stopAutoplay();
                    if (playBtn) {
                        playIcon?.classList.remove('hidden');
                        pauseIcon?.classList.add('hidden');
                    }
                }
            }

            function startAutoplay() {
                stopAutoplay();
                autoplayInterval = setInterval(nextSlide, 3000);
            }

            function stopAutoplay() {
                if (autoplayInterval) {
                    clearInterval(autoplayInterval);
                    autoplayInterval = null;
                }
            }

            // Event listeners
            if (prevBtn) prevBtn.addEventListener('click', function() {
                prevSlide();
                startAutoplay();
            });

            if (nextBtn) nextBtn.addEventListener('click', function() {
                nextSlide();
                startAutoplay();
            });

            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    goToSlide(index);
                    startAutoplay();
                });
            });

            // Play/Pause button
            if (playBtn) {
                playBtn.addEventListener('click', togglePlay);
            }

            // Touch/swipe support
            let touchStartX = 0;
            let touchEndX = 0;

            track.addEventListener('touchstart', function(e) {
                touchStartX = e.changedTouches[0].screenX;
                stopAutoplay();
            }, {
                passive: true
            });

            track.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
                startAutoplay();
            }, {
                passive: true
            });

            function handleSwipe() {
                const swipeThreshold = 50;
                const diff = touchStartX - touchEndX;

                if (Math.abs(diff) > swipeThreshold) {
                    if (diff > 0) {
                        nextSlide();
                    } else {
                        prevSlide();
                    }
                }
            }

            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (!carousel.offsetParent) return;

                if (e.key === 'ArrowLeft') {
                    prevSlide();
                } else if (e.key === 'ArrowRight') {
                    nextSlide();
                } else if (e.key === ' ') {
                    e.preventDefault();
                    togglePlay();
                }
            });

            // Hover to pause autoplay
            carousel.addEventListener('mouseenter', stopAutoplay);
            carousel.addEventListener('mouseleave', function() {
                if (isPlaying) startAutoplay();
            });

            // Start autoplay
            startAutoplay();
        }
    </script>

    <style>
        .carousel-track {
            will-change: transform;
        }

        .carousel-dot {
            transition: all 0.3s ease;
        }

        .carousel-btn-prev,
        .carousel-btn-next {
            transition: all 0.3s ease;
        }
    </style>
@elseif($post->image_type === 'video')
    <!-- Single video - Use custom video player -->
    <x-video-player :post="$post" />
@else
    <!-- Single image - full width -->
    <div class="relative w-full h-full min-h-[400px] md:min-h-[500px] lg:min-h-[600px]">
        <img src="{{ asset('storage/' . $post->image_path) }}" class="w-full h-full object-contain"
            alt="{{ $post->caption ?? 'Post image' }}">
    </div>
@endif
