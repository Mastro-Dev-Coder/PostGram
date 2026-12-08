<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - {{ App\Models\Setting::get('site_name') }}</title>
    <link rel="shortcut icon" href="{{ asset('storage/' . App\Models\Setting::get('site_favicon')) }}" type="image/x-icon">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <script>
        (function() {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = saved ? saved === 'dark' : prefersDark;
            document.documentElement.classList.toggle('dark', isDark);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Courier+Prime:wght@400;700&family=Caveat:wght@400;700&family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-gray-100 dark:bg-gray-950 text-gray-900 dark:text-gray-100 font-inter antialiased transition-colors duration-300">
    <div id="app-loader" class="app-loader">
        <div class="app-loader-inner">
            @if (App\Models\Setting::get('site_logo'))
                <img src="{{ asset('storage/' . App\Models\Setting::get('site_logo')) }}"
                    alt="{{ App\Models\Setting::get('site_name') }} logo" class="app-loader-logo">
            @else
                <div class="app-loader-logo-fallback">
                    {{ strtoupper(substr(App\Models\Setting::get('site_name'), 0, 1)) }}
                </div>
            @endif
            <div class="app-loader-title">{{ App\Models\Setting::get('site_name') }}</div>
        </div>
    </div>
    @if (!isset($hideLayout))
        @php
            $showSidebar = !request()->routeIs('register') && !request()->routeIs('login') && !request()->routeIs('password.request');
            $sidebarCollapsedByDefault = false;
        @endphp
        <div class="flex min-h-screen">
            @if ($showSidebar)
                <x-sidebar :collapsed="$sidebarCollapsedByDefault" />
            @endif

            <!-- Main Content -->
            <main id="app-main-content" class="transition-all duration-300 flex-1 min-h-screen {{ $showSidebar ? ($sidebarCollapsedByDefault ? 'ml-20' : 'ml-72') : 'ml-0' }}">
                @if ($showSidebar)
                    <x-header />
                @endif

                <!-- Content Area -->
                <div class="max-w-full mx-auto px-6 py-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    @else
        <div class="max-w-full">
            {{ $slot }}
        </div>
    @endif

    <!-- Flash Messages -->
    @if (session('success'))
        <div
            class="fixed bottom-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 z-50 animate-slide-in">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
                <path d="M8 12.5L10.5 15L16 9.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div
            class="fixed bottom-5 right-5 bg-red-500 text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-2 z-50 animate-slide-in">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5" />
                <path d="M12 8.5V12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                <circle cx="12" cy="15.5" r="1" fill="currentColor" />
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <script>
        // Theme toggle
        const toggleBtn = document.getElementById('themeToggle');
        const icon = document.getElementById('themeIcon');

        function setIcon(isDark) {
            if (!icon) return;
            if (isDark) {
                icon.innerHTML = '<circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.5"></circle><path d="M12 2.75V4.25M12 19.75V21.25M4.75 12H3.25M20.75 12H19.25M5.8 5.8L4.75 4.75M19.25 19.25L18.2 18.2M18.2 5.8L19.25 4.75M4.75 19.25L5.8 18.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />';
            } else {
                icon.innerHTML = '<path d="M20 14.5A8.5 8.5 0 1110 4a7 7 0 0010 10.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"></path>';
            }
        }

        function applyTheme(isDark) {
            document.documentElement.classList.toggle('dark', isDark);
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            setIcon(isDark);
        }

        const saved = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        const isDark = saved ? saved === 'dark' : prefersDark;
        applyTheme(isDark);

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                const nowDark = !document.documentElement.classList.contains('dark');
                applyTheme(nowDark);
            });
        }

        // Auto-hide flash messages
        setTimeout(() => {
            document.querySelectorAll('.animate-slide-in').forEach(msg => {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 300);
            });
        }, 5000);

        function collectStoryQueueGroups() {
            const groups = [];
            const seen = new Set();
            const uniqueOrderedIds = (ids) => {
                const out = [];
                const seenIds = new Set();
                ids.forEach((id) => {
                    const n = Number(id);
                    if (!Number.isFinite(n) || n <= 0 || seenIds.has(n)) return;
                    seenIds.add(n);
                    out.push(n);
                });
                return out;
            };

            const primaryButtons = Array.from(document.querySelectorAll('.story-btn[data-story-ids]'));
            const fallbackRings = primaryButtons.length ? [] : Array.from(document.querySelectorAll('.story-ring[data-story-ids]'));
            const queueEls = [...primaryButtons, ...fallbackRings];

            queueEls.forEach((el) => {
                const raw = el.dataset.storyIds || '';
                const ids = uniqueOrderedIds(raw.split(',').map((id) => id.trim()));
                if (!ids.length) return;
                const key = ids.join(',');
                if (seen.has(key)) return;
                seen.add(key);

                const btn = el.classList.contains('story-btn') ? el : el.closest('.story-btn');
                const labelEl = btn?.querySelector('span');
                const imgEl = btn?.querySelector('img');
                const fallbackLabel = (btn?.dataset?.storyLabel || btn?.dataset?.username || imgEl?.alt || '').trim();

                groups.push({
                    ids,
                    label: (labelEl?.textContent || '').trim() || fallbackLabel,
                    avatar: imgEl?.src || '',
                    previewType: btn?.dataset?.previewType || 'image',
                    previewSrc: btn?.dataset?.previewSrc || (imgEl?.src || ''),
                });
            });

            return groups;
        }

        // Open user stories
        function openUserStories(storyIds) {
            if (!storyIds || storyIds.length === 0) return;
            const normalized = (() => {
                const out = [];
                const seenIds = new Set();
                storyIds.forEach((id) => {
                    const n = Number(id);
                    if (!Number.isFinite(n) || n <= 0 || seenIds.has(n)) return;
                    seenIds.add(n);
                    out.push(n);
                });
                return out;
            })();
            if (!normalized.length) return;

            const queueGroups = collectStoryQueueGroups();
            window.__storyQueueGroupsMeta = queueGroups;
            window.__storyQueueGroups = queueGroups.map((g) => g.ids);
            window.__storyQueueActiveIndex = window.__storyQueueGroups.findIndex((group) =>
                group.length === normalized.length && group.every((id, i) => id === normalized[i])
            );

            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('openStories', {
                    storyIds: normalized
                });

                setTimeout(() => {
                    window.dispatchEvent(new CustomEvent('story-opened'));
                }, 100);
            } else {
                window.location.href = '{{ route('stories.index') }}?ids=' + normalized.join(',');
            }
        }
        window.openUserStories = openUserStories;

        window.openHighlightStories = function(storyIds) {
            if (!storyIds || storyIds.length === 0) return;
            const normalized = storyIds.map(id => Number(id)).filter(n => Number.isFinite(n) && n > 0);
            if (!normalized.length) return;
            if (typeof Livewire !== 'undefined') {
                Livewire.dispatch('openStories', { storyIds: normalized, skipExpiryCheck: true });
                setTimeout(() => window.dispatchEvent(new CustomEvent('story-opened')), 100);
            }
        };

        function applyViewedStoryRings(viewedStoryIds) {
            const viewedSet = new Set((viewedStoryIds || []).map((id) => Number(id)).filter(Boolean));
            if (!viewedSet.size) return;

            document.querySelectorAll('.story-ring[data-story-ids]').forEach((ring) => {
                const ids = (ring.dataset.storyIds || '')
                    .split(',')
                    .map((id) => Number(id.trim()))
                    .filter(Boolean);
                if (!ids.length) return;

                const hasViewed = ids.some((id) => viewedSet.has(id));
                if (!hasViewed) return;

                ring.classList.remove('unseen');
                ring.classList.add('viewed');
            });
        }

        window.addEventListener('stories-viewed-updated', (event) => {
            applyViewedStoryRings(event?.detail?.viewedStoryIds || []);
        });

        // Sidebar popup handlers
        document.addEventListener('DOMContentLoaded', function() {
            // Chiudi popup quando si clicca fuori
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.sidebar-btn') && !e.target.closest('.sidebar-popup')) {
                    document.querySelectorAll('.sidebar-popup').forEach(function(popup) {
                        popup.classList.add('hidden');
                    });
                }
            });

            // Gestisci click sui bottoni della sidebar
            document.querySelectorAll('.sidebar-btn').forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    var popupId = this.getAttribute('data-popup');
                    var popup = document.getElementById(popupId);

                    if (popup) {
                        // Chiudi tutti gli altri popup
                        document.querySelectorAll('.sidebar-popup').forEach(function(p) {
                            if (p.id !== popupId) {
                                p.classList.add('hidden');
                            }
                        });
                        popup.classList.toggle('hidden');
                    }
                });
            });
        });

        function hideSidebarPopup() {
            document.querySelectorAll('.sidebar-popup').forEach(function(popup) {
                popup.classList.add('hidden');
            });
        }

        // Close post card menus when clicking outside
        document.addEventListener('click', function(e) {
            // Close post option menus
            document.querySelectorAll('[id^="postCardMenu-"]').forEach(function(menu) {
                if (!menu.classList.contains('hidden')) {
                    if (!e.target.closest('[id^="postCardMenu-"]') && !e.target.closest(
                            'button[onclick*="postCardMenu"]')) {
                        menu.classList.add('hidden');
                    }
                }
            });
        });

        function hideAppLoader() {
            const loader = document.getElementById('app-loader');
            if (!loader || loader.classList.contains('app-loader--hide')) return;
            loader.classList.add('app-loader--hide');
            setTimeout(() => loader.remove(), 450);
        }

        if (document.readyState === 'complete') {
            hideAppLoader();
        } else {
            window.addEventListener('load', hideAppLoader, {
                once: true
            });
            setTimeout(hideAppLoader, 2500);
        }
    </script>

    @livewire('story-viewer')
</body>

</html>
