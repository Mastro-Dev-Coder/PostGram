<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="dark smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ App\Models\Setting::get('site_name') }}</title>
    <link rel="shortcut icon" href="{{ asset('storage/' . App\Models\Setting::get('site_favicon')) }}" type="image/x-icon">
    <script>
        (function() {
            const saved = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = saved ? saved === 'dark' : prefersDark;
            document.documentElement.classList.toggle('dark', isDark);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 dark:bg-gray-900 transition-colors duration-300">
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
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside
            class="w-64 bg-gray-900 dark:bg-gray-800 text-white flex flex-col flex-shrink-0 shadow-2xl relative overflow-hidden">
            <!-- Decorative gradient -->
            <div class="absolute inset-0 bg-gradient-to-b from-gray-800/30 to-gray-900/50 pointer-events-none"></div>

            <!-- Logo Header -->
            <div class="p-6 border-b border-gray-700/50 dark:border-gray-600/50 relative z-10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-orange-500 to-pink-500 rounded-xl flex items-center justify-center flex-shrink-0 transition-transform duration-300 group-hover:scale-105 shadow-lg shadow-orange-500/30">
                        @if (App\Models\Setting::get('site_logo') && file_exists(public_path('storage/' . App\Models\Setting::get('site_logo'))))
                            <img src="{{ asset('storage/' . App\Models\Setting::get('site_logo')) }}"
                                class="w-10 h-10 rounded-lg object-contain bg-white" alt="Logo">
                        @else
                            <i class="fas fa-bolt text-white text-xl"></i>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <span
                            class="text-lg font-bold text-white truncate block">{{ App\Models\Setting::get('site_name') }}</span>
                        <span class="text-xs text-orange-400 font-medium flex items-center gap-1">
                            <i class="fas fa-shield-alt text-xs"></i> {{ __('ui.admin') }}
                        </span>
                    </div>
                </a>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto relative z-10">
                @php $currentRoute = Route::currentRouteName(); @endphp

                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->routeIs('admin.dashboard')
                               ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                               : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.dashboard') ? 'text-orange-400' : 'group-hover:text-white' }}"
                        viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M2.5 6.5a4 4 0 1 1 8 0a4 4 0 0 1-8 0Zm11 11a4 4 0 1 1 8 0a4 4 0 0 1-8 0Z"
                                opacity=".5"></path>
                            <path d="M21.5 6.5a4 4 0 1 0-8 0a4 4 0 0 0 8 0Zm-11 11a4 4 0 1 0-8 0a4 4 0 0 0 8 0Z"></path>
                        </g>
                    </svg>
                    <span
                        class="font-medium transition-colors duration-300 {{ request()->routeIs('admin.dashboard') ? 'text-orange-400' : '' }}">{{ __('ui.dashboard') }}</span>
                </a>

                <!-- Utenti -->
                <a href="{{ route('admin.users') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->routeIs('admin.users*')
                               ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                               : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.users*') ? 'text-orange-400' : 'group-hover:text-white' }}"
                        viewBox="0 0 24 24" fill="none">
                        <circle cx="9" cy="6" r="4" stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M12.5 4.3411C13.0375 3.53275 13.9565 3 15 3C16.6569 3 18 4.34315 18 6C18 7.65685 16.6569 9 15 9C13.9565 9 13.0375 8.46725 12.5 7.6589"
                            stroke="currentColor" stroke-width="1.5" />
                        <ellipse cx="9" cy="17" rx="7" ry="4" stroke="currentColor"
                            stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M18 14C19.7542 14.3847 21 15.3589 21 16.5C21 17.5293 19.9863 18.4229 18.5 18.8704"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span
                        class="font-medium transition-colors duration-300 {{ request()->routeIs('admin.users*') ? 'text-orange-400' : '' }}">{{ __('ui.users') }}</span>
                </a>

                <!-- Post -->
                <a href="{{ route('admin.posts') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->routeIs('admin.posts*')
                               ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                               : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.posts*') ? 'text-orange-400' : 'group-hover:text-white' }}"
                        viewBox="0 0 24 24" fill="none">
                        <path
                            d="M2.38351 13.793C1.93748 10.6294 1.71447 9.04765 2.66232 8.02383C3.61017 7 5.29758 7 8.67239 7H15.3276C18.7024 7 20.3898 7 21.3377 8.02383C22.2855 9.04765 22.0625 10.6294 21.6165 13.793L21.1935 16.793C20.8437 19.2739 20.6689 20.5143 19.7717 21.2572C18.8745 22 17.5512 22 14.9046 22H9.09536C6.44881 22 5.12553 22 4.22834 21.2572C3.33115 20.5143 3.15626 19.2739 2.80648 16.793L2.38351 13.793Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M19.5617 7C19.7904 5.69523 18.7863 4.5 17.4617 4.5H6.53788C5.21323 4.5 4.20922 5.69523 4.43784 7M17.4999 4.5C17.5283 4.24092 17.5425 4.11135 17.5427 4.00435C17.545 2.98072 16.7739 2.12064 15.7561 2.01142C15.6497 2 15.5194 2 15.2588 2H8.74099C8.48035 2 8.35002 2 8.24362 2.01142C7.22584 2.12064 6.45481 2.98072 6.45704 4.00434C6.45727 4.11135 6.47146 4.2409 6.49983 4.5"
                            stroke="currentColor" stroke-width="1.5" />
                        <circle opacity="0.5" cx="16.5" cy="11.5" r="1.5" stroke="currentColor"
                            stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M19.9999 20L17.1157 17.8514C16.1856 17.1586 14.8004 17.0896 13.7766 17.6851L13.5098 17.8403C12.7984 18.2542 11.8304 18.1848 11.2156 17.6758L7.37738 14.4989C6.6113 13.8648 5.38245 13.8309 4.5671 14.4214L3.24316 15.3803"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span
                        class="font-medium transition-colors duration-300 {{ request()->routeIs('admin.posts*') ? 'text-orange-400' : '' }}">{{ __('ui.posts') }}</span>
                </a>

                <!-- Segnalazioni -->
                <a href="{{ route('admin.reports') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->routeIs('admin.reports*')
                               ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                               : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.reports*') ? 'text-orange-400' : 'group-hover:text-white' }}"
                        viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                            <path d="M5 22V2"></path>
                            <path
                                d="m5 14l2.47-.494a8.7 8.7 0 0 1 4.925.452a8.68 8.68 0 0 0 5.327.361l.214-.053A1.404 1.404 0 0 0 19 12.904V5.537a1.2 1.2 0 0 0-1.49-1.164a8 8 0 0 1-4.911-.334l-.204-.081a8.7 8.7 0 0 0-4.924-.452L5 4"
                                opacity=".5"></path>
                        </g>
                    </svg>
                    <span
                        class="font-medium transition-colors duration-300 {{ request()->routeIs('admin.reports*') ? 'text-orange-400' : '' }}">{{ __('ui.reports') }}</span>
                    @php $pendingReports = \App\Models\Report::where('status', 'pending')->count(); @endphp
                    @if ($pendingReports > 0)
                        <span
                            class="ml-auto bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs  px-2 py-1 rounded-full flex-shrink-0 animate-pulse shadow-lg">{{ $pendingReports }}</span>
                    @endif
                </a>

                <!-- Statistiche -->
                <a href="{{ route('admin.stats') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->routeIs('admin.stats')
                               ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                               : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.stats') ? 'text-orange-400' : 'group-hover:text-white' }}"
                        viewBox="0 0 24 24" fill="none">
                        <path opacity="0.5" d="M3 22H21" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M3 11C3 10.0572 3 9.58579 3.29289 9.29289C3.58579 9 4.05719 9 5 9C5.94281 9 6.41421 9 6.70711 9.29289C7 9.58579 7 10.0572 7 11V17C7 17.9428 7 18.4142 6.70711 18.7071C6.41421 19 5.94281 19 5 19C4.05719 19 3.58579 19 3.29289 18.7071C3 18.4142 3 17.9428 3 17V11Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M10 7C10 6.05719 10 5.58579 10.2929 5.29289C10.5858 5 11.0572 5 12 5C12.9428 5 13.4142 5 13.7071 5.29289C14 5.58579 14 6.05719 14 7V17C14 17.9428 14 18.4142 13.7071 18.7071C13.4142 19 12.9428 19 12 19C11.0572 19 10.5858 19 10.2929 18.7071C10 18.4142 10 17.9428 10 17V7Z"
                            stroke="currentColor" stroke-width="1.5" />
                        <path
                            d="M17 4C17 3.05719 17 2.58579 17.2929 2.29289C17.5858 2 18.0572 2 19 2C19.9428 2 20.4142 2 20.7071 2.29289C21 2.58579 21 3.05719 21 4V17C21 17.9428 21 18.4142 20.7071 18.7071C20.4142 19 19.9428 19 19 19C18.0572 19 17.5858 19 17.2929 18.7071C17 18.4142 17 17.9428 17 17V4Z"
                            stroke="currentColor" stroke-width="1.5" />
                    </svg>
                    <span
                        class="font-medium transition-colors duration-300 {{ request()->routeIs('admin.stats') ? 'text-orange-400' : '' }}">{{ __('ui.stats') }}</span>
                </a>

                <!-- Pubblicità -->
                <a href="{{ route('admin.advertisements') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->routeIs('admin.advertisements*')
                                ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                                : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 text-center transition-colors duration-300" viewBox="0 0 24 24" fill="none">
                        <path d="M9 12C9 13.3807 10.1193 14.5 11.5 14.5C12.8807 14.5 14 13.3807 14 12C14 10.6193 12.8807 9.5 11.5 9.5C10.1193 9.5 9 10.6193 9 12Z" stroke="currentColor" stroke-width="1.5"/>
                        <path opacity="0.5" d="M20 10V14C20 16.2091 18.2091 18 16 18H8C5.79086 18 4 16.2091 4 14V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M22 10V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M2 10V14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <span class="font-medium transition-colors duration-300 {{ request()->routeIs('admin.advertisements*') ? 'text-orange-400' : '' }}">Pubblicità</span>
                </a>

                <!-- Abbonamenti Admin -->
                <a href="{{ route('admin.subscriptions') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->routeIs('admin.subscriptions*')
                                ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                                : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 text-center transition-colors duration-300" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="font-medium transition-colors duration-300 {{ request()->routeIs('admin.subscriptions*') ? 'text-orange-400' : '' }}">Abbonamenti</span>
                </a>

                <!-- IA -->
                <a href="{{ route('admin.ia') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->is('admin/ia')
                               ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                               : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 flex-shrink-0 text-center transition-colors duration-300 {{ request()->is('admin/ia') ? 'text-orange-400' : 'group-hover:text-white' }}"
                        viewBox="0 0 24 24" fill="none">
                        <rect x="7" y="7" width="10" height="10" rx="2" stroke="currentColor" stroke-width="1.5" />
                        <path opacity="0.5"
                            d="M4 9H7M4 15H7M17 9H20M17 15H20M9 4V7M15 4V7M9 17V20M15 17V20"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                    <span
                        class="font-medium transition-colors duration-300 {{ request()->is('admin/ia') ? 'text-orange-400' : '' }}">{{ __('ui.admin_tab_ai') }}</span>
                </a>

                <!-- Impostazioni -->
                <a href="{{ route('admin.settings') }}"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out
                           {{ request()->routeIs('admin.settings*')
                               ? 'bg-gradient-to-r from-orange-500/20 to-transparent text-orange-400 admin-nav-link-active'
                               : 'text-gray-400 hover:bg-gray-800/50 hover:text-white' }}">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 text-center transition-colors duration-300 {{ request()->routeIs('admin.settings*') ? 'text-orange-400' : 'group-hover:text-white' }}"
                        viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path
                                d="M13.765 2.152C13.398 2 12.932 2 12 2s-1.398 0-1.765.152a2 2 0 0 0-1.083 1.083c-.092.223-.129.484-.143.863a1.62 1.62 0 0 1-.79 1.353a1.62 1.62 0 0 1-1.567.008c-.336-.178-.579-.276-.82-.308a2 2 0 0 0-1.478.396C4.04 5.79 3.806 6.193 3.34 7s-.7 1.21-.751 1.605a2 2 0 0 0 .396 1.479c.148.192.355.353.676.555c.473.297.777.803.777 1.361s-.304 1.064-.777 1.36c-.321.203-.529.364-.676.556a2 2 0 0 0-.396 1.479c.052.394.285.798.75 1.605c.467.807.7 1.21 1.015 1.453a2 2 0 0 0 1.479.396c.24-.032.483-.13.819-.308a1.62 1.62 0 0 1 1.567.008c.483.28.77.795.79 1.353c.014.38.05.64.143.863a2 2 0 0 0 1.083 1.083C10.602 22 11.068 22 12 22s1.398 0 1.765-.152a2 2 0 0 0 1.083-1.083c.092-.223.129-.483.143-.863c.02-.558.307-1.074.79-1.353a1.62 1.62 0 0 1 1.567-.008c.336.178.579.276.819.308a2 2 0 0 0 1.479-.396c.315-.242.548-.646 1.014-1.453s.7-1.21.751-1.605a2 2 0 0 0-.396-1.479c-.148-.192-.355-.353-.676-.555A1.62 1.62 0 0 1 19.562 12c0-.558.304-1.064.777-1.36c.321-.203.529-.364.676-.556a2 2 0 0 0 .396-1.479c-.052-.394-.285-.798-.75-1.605c-.467-.807-.7-1.21-1.015-1.453a2 2 0 0 0-1.479-.396c-.24.032-.483.13-.82.308a1.62 1.62 0 0 1-1.566-.008a1.62 1.62 0 0 1-.79-1.353c-.014-.38-.05-.64-.143-.863a2 2 0 0 0-1.083-1.083Z"
                                opacity=".5"></path>
                        </g>
                    </svg>
                    <span
                        class="font-medium transition-colors duration-300 {{ request()->routeIs('admin.settings*') ? 'text-orange-400' : '' }}">{{ __('ui.settings') }}</span>
                </a>

                <!-- Divider -->
                <div class="my-4 border-t border-gray-700/50 dark:border-gray-600/50"></div>

                <!-- vai al sito -->
                <a href="{{ route('home') }}" target="_blank"
                    class="admin-nav-link group relative flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-out text-gray-400 hover:bg-gray-800/50 hover:text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.5"
                            d="M2.36407 12.9579C1.98463 10.3208 1.79491 9.00229 2.33537 7.87495C2.87583 6.7476 4.02619 6.06234 6.32691 4.69181L7.71175 3.86687C9.80104 2.62229 10.8457 2 12 2C13.1543 2 14.199 2.62229 16.2882 3.86687L17.6731 4.69181C19.9738 6.06234 21.1242 6.7476 21.6646 7.87495C22.2051 9.00229 22.0154 10.3208 21.6359 12.9579L21.3572 14.8952C20.8697 18.2827 20.626 19.9764 19.451 20.9882C18.2759 22 16.5526 22 13.1061 22H10.8939C7.44737 22 5.72409 22 4.54903 20.9882C3.37396 19.9764 3.13025 18.2827 2.64284 14.8952L2.36407 12.9579Z"
                            stroke="currentColor" stroke-width="1.5"></path>
                        <path d="M15 18H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    <span class="font-medium">{{ __('ui.go_to_site') }}</span>
                    <i
                        class="fas fa-arrow-right ml-auto text-xs text-gray-500 group-hover:text-gray-400 transition-colors"></i>
                </a>
            </nav>

            <!-- User Section -->
            <div class="p-4 border-t border-gray-700/50 dark:border-gray-600/50 relative z-10">
                <div class="flex items-center gap-3 px-3 py-3 mb-3 bg-gray-800/50 dark:bg-gray-700/50 rounded-xl">
                    <img src="{{ asset('storage/' . (auth()->user()->profile->avatar ?? 'images/def-avatar.png')) }}"
                        alt="{{ auth()->user()->name }}"
                        class="w-10 h-10 rounded-xl object-cover flex-shrink-0 border-2 border-orange-500/50">
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-sm text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <div class="relative">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse shadow-lg shadow-green-500/50">
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('profile.show', auth()->user()->profile->username ?? 'me') }}"
                        class="flex items-center justify-center gap-2 px-3 py-2.5 bg-gray-700/50 hover:bg-gray-700 rounded-xl text-sm text-white transition-all duration-300 hover:scale-105 border border-gray-600/50">
                        <i class="fas fa-user"></i>
                        <span>{{ __('ui.profile') }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-3 py-2.5 bg-gradient-to-r from-orange-600 to-pink-600 hover:from-orange-500 hover:to-pink-500 rounded-xl text-sm text-white transition-all duration-300 hover:scale-105 shadow-lg shadow-orange-500/30">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>{{ __('ui.logout') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header
                class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-6 py-4 flex-shrink-0 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $title ?? __('ui.dashboard') }}
                        </h1>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            {{ now()->locale(app()->getLocale())->isoFormat('dddd, D MMMM YYYY') }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <!-- Settings Search Livewire -->
                        @livewire('admin.settings-search')

                        <!-- Lang Switcher -->
                        <div class="relative">
                            <button id="languageToggle"
                                class="p-2.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition-all duration-300 hover:scale-105 cursor-pointer"
                                title="{{ __('ui.language') }}">
                                <i class="fas fa-globe text-gray-500 dark:text-gray-300"></i>
                            </button>
                            <div id="languageDropdown"
                                class="hidden absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 py-1 z-50">
                                <a href="{{ route('language.switch', 'it') }}"
                                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ app()->getLocale() == 'it' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                                    <span class="text-lg">🇮🇹</span>
                                    <span>{{ __('ui.lang_italian') }}</span>
                                </a>
                                <a href="{{ route('language.switch', 'en') }}"
                                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ app()->getLocale() == 'en' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                                    <span class="text-lg">🇬🇧</span>
                                    <span>{{ __('ui.lang_english') }}</span>
                                </a>
                            </div>
                        </div>

                        <!-- Theme Toggle -->
                        <button onclick="toggleTheme()"
                            class="p-2.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition-all duration-300 hover:scale-105 cursor-pointer"
                            title="{{ __('ui.dark_mode') }}">
                            <i class="fas fa-moon text-gray-500 dark:text-gray-300"></i>
                        </button>

                        <!-- Admin Notifications Livewire -->
                        @livewire('admin.notifications')
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="flex-1 overflow-y-auto p-6 bg-gray-50 dark:bg-gray-900">
                @if (auth()->user()->is_demo)
                    <div
                        class="mb-6 p-4 bg-gradient-to-r from-amber-500/20 to-amber-500/5 border border-amber-500/30 rounded-xl flex items-center gap-3 animate-fade-in">
                        <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-eye text-white text-sm"></i>
                        </div>
                        <span class="text-amber-700 dark:text-amber-300 font-medium">{{ __('dashboard.demo_user_cannot_save') }}</span>
                    </div>
                @endif
                @if (session('success'))
                    <div
                        class="mb-6 p-4 bg-gradient-to-r from-green-500/20 to-green-500/5 border border-green-500/30 rounded-xl flex items-center gap-3 animate-fade-in">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-white text-sm"></i>
                        </div>
                        <span class="text-green-700 dark:text-green-300 font-medium">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div
                        class="mb-6 p-4 bg-gradient-to-r from-red-500/20 to-red-500/5 border border-red-500/30 rounded-xl flex items-center gap-3 animate-fade-in">
                        <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-exclamation text-white text-sm"></i>
                        </div>
                        <span class="text-red-700 dark:text-red-300 font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>

    <!-- Highlight setting if searched -->
    @if (request()->has('highlight'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const highlightKey = '{{ request()->get('highlight') }}';
                setTimeout(() => {
                    const foundSetting = document.querySelector('[data-setting-highlight="' + highlightKey +
                        '"]');
                    if (foundSetting) {
                        foundSetting.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                        foundSetting.classList.add('ring-4', 'ring-orange-500', 'ring-opacity-50');

                        // Pulse animation
                        let pulseCount = 0;
                        const pulse = setInterval(() => {
                            foundSetting.classList.toggle('ring-4');
                            pulseCount++;
                            if (pulseCount >= 6) {
                                clearInterval(pulse);
                                foundSetting.classList.add('ring-4');
                            }
                        }, 250);

                        // Remove after 5 seconds
                        setTimeout(() => {
                            foundSetting.classList.remove('ring-4', 'ring-orange-500',
                                'ring-opacity-50');
                        }, 5000);
                    }
                }, 500);
            });
        </script>
    @endif

    <style>
        .admin-nav-link-active::after {
            content: "";
            position: absolute;
            right: -0.625rem;
            top: 0.35rem;
            bottom: 0.35rem;
            width: 4px;
            border-radius: 9999px;
            background-color: #f97316;
            z-index: 2;
        }
    </style>

    <script>
        function toggleTheme() {
            const el = document.documentElement;
            el.classList.toggle('dark');
            localStorage.setItem('theme', el.classList.contains('dark') ? 'dark' : 'light');
        }
    </script>

    <script>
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

    @livewireScripts
</body>

</html>
