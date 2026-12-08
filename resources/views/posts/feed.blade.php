<x-layout title="Feed">
    <div class="w-full max-w-full min-w-0 overflow-x-hidden">
        <div class="w-full min-w-0">
            <x-stories :stories="$stories" />

            <!-- Feed Title and Filter -->
            <div class="flex items-center justify-between gap-3 flex-wrap mb-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Feed</h2>
                <div class="flex items-center gap-6 flex-wrap">
                    <button id="latest-btn"
                        class="relative py-2 text-sm font-medium cursor-pointer transition-colors
                    text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200"
                        onclick="switchFeedFilter('latest')">
                        {{ __('ui.latest') }}
                        <span id="latest-dot"
                            class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1 w-1.5 h-1.5 rounded-full bg-orange-500 transition-opacity"></span>
                    </button>
                    <button id="popular-btn"
                        class="relative py-2 text-sm font-medium cursor-pointer transition-colors
                    text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200"
                        onclick="switchFeedFilter('popular')">
                        {{ __('ui.popular') }}
                        <span id="popular-dot"
                            class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1 w-1.5 h-1.5 rounded-full bg-orange-500 transition-opacity opacity-0"></span>
                    </button>
                </div>
            </div>

            <!-- Hidden data for filter -->
            <input type="hidden" id="feed-filter" value="latest">

            <!-- Pinterest-style Masonry Feed -->
            <div id="posts-container"
                class="w-full max-w-full min-w-0 columns-1 sm:columns-2 lg:columns-3 2xl:columns-4 [column-gap:0.9rem] lg:[column-gap:1rem]">
                @forelse($posts as $i => $post)
                    @include('posts.partials.feed-post-item', ['post' => $post])
                    @php $ad = $feedAds->get(floor($i / 3)); @endphp
                    @if($ad && ($i + 1) % 3 === 0)
                        <x-feed-ad-item :ad="$ad" />
                    @endif
                @empty
                    <div id="empty-state" class="w-full text-center py-16">
                        <div
                            class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-camera text-4xl text-orange-400"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.no_posts_yet') }}
                        </h2>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">{{ __('ui.share_first_photo') }}</p>
                        <a href="{{ route('posts.create') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                            <i class="fas fa-plus"></i>
                            {{ __('ui.create_first_post') }}
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Loading Spinner -->
            <div id="loading-indicator" class="hidden flex justify-center py-8">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-orange-500"></div>
            </div>

            <!-- End of Feed Message -->
            <div id="end-of-feed" class="hidden text-center py-8">
                <p class="text-gray-500 dark:text-gray-400">{{ __('ui.no_more_posts') }}</p>
            </div>
        </div>
    </div>

    <!-- Hidden data for JavaScript -->
    @auth
        <script>
            window.authUserId = {{ auth()->id() }};
            window.feedViewMode = localStorage.getItem('feedViewMode') || 'grid';
            window.feedFilter = localStorage.getItem('feedFilter') || 'latest';
        </script>
    @else
        <script>
            window.authUserId = null;
            window.feedViewMode = localStorage.getItem('feedViewMode') || 'grid';
            window.feedFilter = 'latest';
        </script>
    @endauth

    <script>
        window.feedData = {
            currentPage: 1,
            lastPostId: {{ $posts->last()?->id ?? 'null' }},
            hasMore: true,
            isLoading: false,
            filter: window.feedFilter || 'latest'
        };
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Feed Filter UI on page load
            const popularDot = document.getElementById('popular-dot');
            if (popularDot) {
                popularDot.classList.add('opacity-0');
            }
            const initialFilter = window.feedData.filter || 'latest';
            updateFilterUI(initialFilter);

            function updateFilterUI(filter) {
                const latestBtn = document.getElementById('latest-btn');
                const popularBtn = document.getElementById('popular-btn');
                const latestDot = document.getElementById('latest-dot');
                const popularDot = document.getElementById('popular-dot');

                if (filter === 'latest') {
                    latestBtn?.classList.remove('text-gray-500', 'dark:text-gray-400');
                    latestBtn?.classList.add('text-gray-900', 'dark:text-white');
                    latestDot?.classList.remove('opacity-0');
                    popularBtn?.classList.remove('text-gray-900', 'dark:text-white');
                    popularBtn?.classList.add('text-gray-500', 'dark:text-gray-400');
                    popularDot?.classList.add('opacity-0');
                } else {
                    popularBtn?.classList.remove('text-gray-500', 'dark:text-gray-400');
                    popularBtn?.classList.add('text-gray-900', 'dark:text-white');
                    popularDot?.classList.remove('opacity-0');
                    latestBtn?.classList.remove('text-gray-900', 'dark:text-white');
                    latestBtn?.classList.add('text-gray-500', 'dark:text-gray-400');
                    latestDot?.classList.add('opacity-0');
                }
            }

            // Make switchFeedFilter global for onclick handlers
            window.switchFeedFilter = function(filter) {
                // Update UI
                updateFilterUI(filter);

                // Update global filter
                window.feedData.filter = filter;
                localStorage.setItem('feedFilter', filter);

                // Reset and reload posts
                resetAndReloadPosts();
            };

            function resetAndReloadPosts() {
                const container = document.getElementById('posts-container');
                const emptyState = document.getElementById('empty-state');

                // Remove all existing posts except empty state
                document.querySelectorAll('.post-item').forEach(post => post.remove());

                // Reset feed data
                window.feedData.currentPage = 1;
                window.feedData.lastPostId = null;
                window.feedData.hasMore = true;
                window.feedData.isLoading = false;

                // Hide end of feed message
                document.getElementById('end-of-feed').classList.add('hidden');

                // Reload posts
                loadMorePosts();
            }

            async function toggleLike(btn) {
                const postId = btn.dataset.postId;
                const countSpan = btn.querySelector('span');
                const heartIcon = btn.querySelector('svg');

                const response = await fetch(`/posts/${postId}/like/toggle`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.liked) {
                    btn.classList.add('text-red-500');
                    btn.classList.remove('hover:text-red-500');
                    if (heartIcon) {
                        heartIcon.classList.add('fill-current');
                        heartIcon.setAttribute('fill', 'currentColor');
                    }
                } else {
                    btn.classList.remove('text-red-500');
                    btn.classList.add('hover:text-red-500');
                    if (heartIcon) {
                        heartIcon.classList.remove('fill-current');
                        heartIcon.setAttribute('fill', 'none');
                    }
                }
                if (countSpan) countSpan.textContent = data.count;
            }

            async function toggleBookmark(btn) {
                const postId = btn.dataset.postId;
                const icon = btn.querySelector('i');

                const response = await fetch(`/posts/${postId}/bookmark/toggle`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.saved) {
                    icon?.classList.remove('far');
                    icon?.classList.add('fas', 'text-yellow-500');
                } else {
                    icon?.classList.remove('fas', 'text-yellow-500');
                    icon?.classList.add('far');
                }
            }

            document.addEventListener('click', async function(event) {
                const likeBtn = event.target.closest('.like-btn');
                if (likeBtn) {
                    try {
                        await toggleLike(likeBtn);
                    } catch (error) {
                        console.error('Error toggling like:', error);
                    }
                    return;
                }

                const bookmarkBtn = event.target.closest('.bookmark-btn, .save-btn');
                if (bookmarkBtn) {
                    event.stopPropagation();
                    try {
                        await toggleBookmark(bookmarkBtn);
                    } catch (error) {
                        console.error('Error toggling bookmark:', error);
                    }
                }
            });

            // Use backend-rendered post-card HTML to keep UI consistent on filter changes
            function createPostCard(post) {
                if (typeof post?.card_html === 'string' && post.card_html.trim().length > 0) {
                    return post.card_html;
                }
                return '';
            }

            // Infinite Scroll Implementation
            const loadMorePosts = async function() {
                if (window.feedData.isLoading || !window.feedData.hasMore) {
                    console.log('loadMorePosts skipped: isLoading=' + window.feedData.isLoading +
                        ', hasMore=' + window.feedData.hasMore);
                    return;
                }

                window.feedData.isLoading = true;
                document.getElementById('loading-indicator').classList.remove('hidden');

                try {
                    const filter = window.feedData.filter || 'latest';
                    // Build URL without last_id if null
                    let url = '/api/posts/load-more?filter=' + filter;
                    if (window.feedData.lastPostId !== null) {
                        url += '&last_id=' + window.feedData.lastPostId;
                    }
                    console.log('Fetching posts with URL:', url);

                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    console.log('Response status:', response.status);
                    const data = await response.json();
                    console.log('Response data:', data);

                    if (data.posts && data.posts.length > 0) {
                        console.log('Adding ' + data.posts.length + ' items');
                        const container = document.getElementById('posts-container');
                        const emptyState = document.getElementById('empty-state');

                        if (emptyState) {
                            emptyState.remove();
                        }

                        let lastPostId = null;
                        data.posts.forEach(item => {
                            if (item.type === 'ad') {
                                container.insertAdjacentHTML('beforeend', item.card_html);
                                return;
                            }
                            const post = item;
                            lastPostId = post.id;
                            const postHtml = createPostCard(post);
                            if (!postHtml) {
                                return;
                            }

                            if (postHtml.includes('post-item')) {
                                container.insertAdjacentHTML('beforeend', postHtml);
                            } else {
                                const postDiv = document.createElement('div');
                                postDiv.className =
                                    'post-item inline-block align-top w-full max-w-full mb-4 break-inside-avoid overflow-hidden';
                                postDiv.setAttribute('data-post-id', post.id);
                                postDiv.innerHTML = postHtml;
                                container.appendChild(postDiv);
                            }
                        });

                        window.feedData.lastPostId = lastPostId;
                        window.feedData.hasMore = data.has_more;
                        console.log('Updated feedData:', window.feedData);
                    } else {
                        console.log('No posts in response, setting hasMore to false');
                        window.feedData.hasMore = false;
                    }

                    if (!window.feedData.hasMore) {
                        document.getElementById('end-of-feed').classList.remove('hidden');
                    }
                } catch (error) {
                    console.error('Error loading more posts:', error);
                } finally {
                    window.feedData.isLoading = false;
                    document.getElementById('loading-indicator').classList.add('hidden');
                }
            };

            // Intersection Observer for infinite scroll
            const observerOptions = {
                root: null,
                rootMargin: '200px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && window.feedData.hasMore && !window.feedData
                        .isLoading) {
                        loadMorePosts();
                    }
                });
            }, observerOptions);

            // Observe the loading indicator and end of feed
            const loadingIndicator = document.getElementById('loading-indicator');
            const endOfFeed = document.getElementById('end-of-feed');

            if (loadingIndicator) {
                observer.observe(loadingIndicator);
            }
            if (endOfFeed) {
                observer.observe(endOfFeed);
            }
        });
    </script>
</x-layout>
