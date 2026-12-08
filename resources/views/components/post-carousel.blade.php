@php
    $allImages = [];

    if (!empty($post->carousel_images) && is_array($post->carousel_images)) {
        $allImages = array_merge([$post->image_path], $post->carousel_images);
    } elseif ($post->image_path) {
        $allImages = [$post->image_path];
    }

    $totalSlides = count($allImages);
    $isCarousel = $totalSlides > 1;
@endphp

<div class="relative w-full h-full {{ $containerClass ?? 'aspect-square' }}"
    data-carousel="{{ $isCarousel ? 'true' : 'false' }}" data-total-slides="{{ $totalSlides }}"
    id="carousel-{{ $post->id }}">

    <!-- Slides Container -->
    <div class="carousel-slides w-full h-full flex transition-transform duration-300 ease-out"
        id="slides-{{ $post->id }}">

        @foreach ($allImages as $index => $image)
            <div class="carousel-slide w-full h-full flex-shrink-0 flex items-center justify-center bg-black relative"
                data-index="{{ $index }}">

                @if ($post->image_type === 'video' && $index === 0)
                    <!-- Video on first slide -->
                    <video src="{{ asset('storage/' . $image) }}" class="w-full h-full object-contain"
                        {{ $autoplay ?? false ? 'autoplay muted loop' : '' }} {{ $controls ?? true ? 'controls' : '' }}
                        poster="{{ asset('storage/' . $image) }}">
                    </video>

                    @if ($post->video_duration)
                        <div
                            class="absolute bottom-4 right-4 bg-black/70 text-white px-2 py-1 rounded text-sm font-semibold flex items-center gap-1">
                            <i class="fas fa-play text-[10px]"></i>
                            {{ $post->formatted_video_duration }}
                        </div>
                    @endif
                @else
                    <!-- Image slide -->
                    <img src="{{ asset('storage/' . $image) }}"
                        alt="{{ $post->caption ?? 'Post image ' . ($index + 1) }}"
                        class="w-full h-full object-contain">
                @endif
            </div>
        @endforeach
    </div>

    <!-- Only show navigation if carousel has multiple slides -->
    @if ($isCarousel)
        <!-- Navigation Arrows - Hidden by default, show on hover -->
        <button type="button"
            class="carousel-nav-btn carousel-prev absolute top-1/2 left-2 -translate-y-1/2 w-8 h-8 md:w-10 md:h-10 bg-white/80 dark:bg-gray-800/80 rounded-full flex items-center justify-center text-gray-900 dark:text-white opacity-0 hover:opacity-100 hover:scale-110 transition-all duration-200 z-10"
            data-action="prev">
            <i class="fas fa-chevron-left text-sm md:text-base"></i>
        </button>

        <button type="button"
            class="carousel-nav-btn carousel-next absolute top-1/2 right-2 -translate-y-1/2 w-8 h-8 md:w-10 md:h-10 bg-white/80 dark:bg-gray-800/80 rounded-full flex items-center justify-center text-gray-900 dark:text-white opacity-0 hover:opacity-100 hover:scale-110 transition-all duration-200 z-10"
            data-action="next">
            <i class="fas fa-chevron-right text-sm md:text-base"></i>
        </button>

        <!-- Indicators -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-1.5 z-10" id="indicators-{{ $post->id }}">
            @for ($i = 0; $i < $totalSlides; $i++)
                <span
                    class="carousel-indicator w-2 h-2 rounded-full {{ $i === 0 ? 'bg-white' : 'bg-white/50' }} transition-all duration-200"></span>
            @endfor
        </div>

        <!-- Slide Counter -->
        <div
            class="absolute top-4 right-4 bg-black/70 text-white px-2.5 py-1 rounded-full text-xs font-semibold flex items-center gap-1.5 z-10">
            <i class="fas fa-images text-[10px]"></i>
            <span class="carousel-counter">
                <span class="current-slide">1</span>/{{ $totalSlides }}
            </span>
        </div>
    @endif

    <!-- Video Badge for Reels -->
    @if ($post->image_type === 'video')
        <div
            class="absolute top-4 left-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 z-10">
            <i class="fas fa-play text-[10px]"></i>
            Reel
        </div>
    @endif
</div>

@pushOnce('scripts')
    <script>
        (function() {
            // Initialize carousels when DOM is ready
            document.addEventListener('DOMContentLoaded', function() {
                initAllCarousels();
            });

            // Also init when Livewire updates
            document.addEventListener('livewire:init', function() {
                initAllCarousels();
            });

            function initAllCarousels() {
                document.querySelectorAll('[data-carousel="true"]').forEach(function(carousel) {
                    initCarousel(carousel);
                });
            }

            function initCarousel(carousel) {
                const postId = carousel.id.replace('carousel-', '');
                const slidesContainer = carousel.querySelector('.carousel-slides');
                const indicators = carousel.querySelectorAll('.carousel-indicator');
                const prevBtn = carousel.querySelector('.carousel-prev');
                const nextBtn = carousel.querySelector('.carousel-next');
                const counter = carousel.querySelector('.current-slide');

                if (!slidesContainer) return;

                const slides = slidesContainer.querySelectorAll('.carousel-slide');
                const totalSlides = slides.length;
                let currentSlide = 0;

                // Only init if there are multiple slides
                if (totalSlides <= 1) return;

                function updateCarousel() {
                    // Move slides container
                    slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;

                    // Update indicators
                    indicators.forEach((indicator, index) => {
                        indicator.classList.toggle('bg-white', index === currentSlide);
                        indicator.classList.toggle('bg-white/50', index !== currentSlide);
                        indicator.classList.toggle('w-3', index === currentSlide);
                        indicator.classList.toggle('w-2', index !== currentSlide);
                    });

                    // Update counter
                    if (counter) {
                        counter.textContent = currentSlide + 1;
                    }

                    // Update button visibility
                    if (prevBtn) {
                        prevBtn.style.opacity = currentSlide === 0 ? '0' : '1';
                    }
                    if (nextBtn) {
                        nextBtn.style.opacity = currentSlide === totalSlides - 1 ? '0' : '1';
                    }
                }

                // Navigation button events
                if (prevBtn) {
                    prevBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (currentSlide > 0) {
                            currentSlide--;
                            updateCarousel();
                        }
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (currentSlide < totalSlides - 1) {
                            currentSlide++;
                            updateCarousel();
                        }
                    });
                }

                // Touch/swipe support
                let touchStartX = 0;
                let touchEndX = 0;

                carousel.addEventListener('touchstart', function(e) {
                    touchStartX = e.changedTouches[0].screenX;
                }, {
                    passive: true
                });

                carousel.addEventListener('touchend', function(e) {
                    touchEndX = e.changedTouches[0].screenX;
                    handleSwipe();
                }, {
                    passive: true
                });

                function handleSwipe() {
                    const swipeThreshold = 50;
                    const diff = touchStartX - touchEndX;

                    if (diff > swipeThreshold && currentSlide < totalSlides - 1) {
                        currentSlide++;
                        updateCarousel();
                    } else if (diff < -swipeThreshold && currentSlide > 0) {
                        currentSlide--;
                        updateCarousel();
                    }
                }

                // Keyboard navigation
                document.addEventListener('keydown', function(e) {
                    // Only if this carousel is visible and focused
                    if (!carousel.offsetParent) return;

                    if (e.key === 'ArrowLeft' && currentSlide > 0) {
                        currentSlide--;
                        updateCarousel();
                    } else if (e.key === 'ArrowRight' && currentSlide < totalSlides - 1) {
                        currentSlide++;
                        updateCarousel();
                    }
                });

                // Click on indicators
                indicators.forEach((indicator, index) => {
                    indicator.style.cursor = 'pointer';
                    indicator.addEventListener('click', function() {
                        currentSlide = index;
                        updateCarousel();
                    });
                });

                // Show/hide nav buttons on hover
                carousel.addEventListener('mouseenter', function() {
                    if (currentSlide > 0 && prevBtn) {
                        prevBtn.style.opacity = '1';
                    }
                    if (currentSlide < totalSlides - 1 && nextBtn) {
                        nextBtn.style.opacity = '1';
                    }
                });

                carousel.addEventListener('mouseleave', function() {
                    if (currentSlide === 0 && prevBtn) {
                        prevBtn.style.opacity = '0';
                    }
                    if (currentSlide === totalSlides - 1 && nextBtn) {
                        nextBtn.style.opacity = '0';
                    }
                });

                // Initialize
                updateCarousel();
            }

            // Expose for dynamic content
            window.initCarousel = initCarousel;
            window.initAllCarousels = initAllCarousels;
        })
        ();
    </script>

    <style>
        .carousel-slides {
            will-change: transform;
        }

        .carousel-indicator {
            transition: all 0.2s ease;
        }

        .carousel-nav-btn {
            cursor: pointer;
            outline: none;
        }

        .carousel-nav-btn:focus {
            outline: 2px solid #f97316;
            outline-offset: 2px;
        }
    </style>
@endpushOnce
