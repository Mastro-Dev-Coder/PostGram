@props(['collapsed' => true])

<aside id="app-sidebar" data-default-collapsed="{{ $collapsed ? '1' : '0' }}"
    class="sidebar fixed left-0 top-0 h-full w-72 bg-white dark:bg-gray-900 z-40 flex flex-col transition-all duration-300">
    <button id="sidebar-toggle" type="button" aria-expanded="{{ $collapsed ? 'false' : 'true' }}"
        class="absolute -right-3 top-20 z-50 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full p-1.5 shadow-md hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
        <svg data-sidebar-open-icon xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-600 dark:text-gray-400"
            viewBox="0 0 24 24" fill="none">
            <path d="M13 19L7 12L13 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            <path opacity="0.5" d="M16.9998 19L10.9998 12L16.9998 5" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <svg data-sidebar-closed-icon xmlns="http://www.w3.org/2000/svg"
            class="w-4 h-4 text-gray-600 dark:text-gray-400 hidden" viewBox="0 0 24 24" fill="none">
            <path d="M11 19L17 12L11 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            <path opacity="0.5" d="M6.99976 19L12.9998 12L6.99976 5" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>

    <div class="sidebar-logo-wrap p-6 transition-all duration-300">
        <a href="{{ route('feed') }}" class="sidebar-logo-link flex items-center gap-3 transition-all duration-300">
            @if (App\Models\Setting::get('site_logo'))
                <img src="{{ asset('storage/' . App\Models\Setting::get('site_logo')) }}"
                    class="sidebar-logo-image w-10 h-10 rounded-xl transition-all duration-300"
                    alt="{{ App\Models\Setting::get('site_name') }} logo">
            @else
                <div
                    class="sidebar-logo-fallback w-10 h-10 bg-gradient-to-br from-orange-400 via-pink-500 to-purple-600 rounded-xl flex items-center justify-center transition-all duration-300">
                    <span class="text-white font-bold text-lg">P</span>
                </div>
            @endif
            <span
                class="sidebar-label sidebar-logo-text text-3xl font-bold font-serif tracking-wide text-gray-900 dark:text-white">
                {{ App\Models\Setting::get('site_name') }}
            </span>
        </a>
    </div>

    @auth
        <div
            class="sidebar-profile-section p-6 border-b-2 border-gray-200 dark:border-gray-700 transition-all duration-300">
            <div class="sidebar-profile-stack flex flex-col items-center gap-4 transition-all duration-300">
                <x-story-avatar-popup :user="auth()->user()" size="xl" class="sidebar-profile-avatar" />

                <div class="sidebar-profile-meta sidebar-label flex flex-col items-center">
                    <a href="{{ route('profile.show', Auth::user()->username) }}">
                        <h3 class="font-semibold text-gray-900 dark:text-white inline-flex items-center gap-1">
                            {{ auth()->user()->name }}
                            <x-verified-badge :user="auth()->user()" size="xs" />
                        </h3>
                    </a>
                    <p class="text-sm text-gray-500 dark:text-gray-400 inline-flex items-center gap-1">
                        <span>@</span>{{ auth()->user()->username }}
                        <x-verified-badge :user="auth()->user()" size="xs" />
                    </p>
                </div>
            </div>
            <div
                class="sidebar-profile-stats sidebar-label flex justify-around mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="text-center px-2">
                    <p class="font-semibold text-gray-900 dark:text-white">{{ auth()->user()->posts->count() }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('ui.posts') }}</p>
                </div>
                <div class="w-px bg-gray-200 dark:bg-gray-700"></div>
                <a href="{{ route('profile.followers', auth()->user()->username) }}" class="">
                    <div class="text-center px-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg -mx-1">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ auth()->user()->followers->count() }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('ui.followers') }}</p>
                    </div>
                </a>
                <div class="w-px bg-gray-200 dark:bg-gray-700"></div>
                <a href="{{ route('profile.following', auth()->user()->username) }}" class="">
                    <div class="text-center px-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ auth()->user()->following->count() }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('ui.following') }}</p>
                    </div>
                </a>
            </div>
        </div>

        @php $sidebarAds = \App\Models\Advertisement::active()->forPlacement('sidebar')->orderBy('sort_order')->get(); @endphp
        @if($sidebarAds->isNotEmpty())
            <div class="px-4 pt-2">
                @foreach($sidebarAds as $ad)
                    <x-sidebar-ad-item :ad="$ad" />
                @endforeach
            </div>
        @endif

        <nav class="flex-1 p-4 overflow-y-auto">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('feed') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('feed') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                            fill="none">
                            <path opacity="0.5"
                                d="M2.36407 12.9579C1.98463 10.3208 1.79491 9.00229 2.33537 7.87495C2.87583 6.7476 4.02619 6.06234 6.32691 4.69181L7.71175 3.86687C9.80104 2.62229 10.8457 2 12 2C13.1543 2 14.199 2.62229 16.2882 3.86687L17.6731 4.69181C19.9738 6.06234 21.1242 6.7476 21.6646 7.87495C22.2051 9.00229 22.0154 10.3208 21.6359 12.9579L21.3572 14.8952C20.8697 18.2827 20.626 19.9764 19.451 20.9882C18.2759 22 16.5526 22 13.1061 22H10.8939C7.44737 22 5.72409 22 4.54903 20.9882C3.37396 19.9764 3.13025 18.2827 2.64284 14.8952L2.36407 12.9579Z"
                                stroke="currentColor" stroke-width="1.5" />
                            <path d="M15 18H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                        <span class="sidebar-label font-medium">{{ __('ui.feed') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('explore') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('explore') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                            fill="none">
                            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="1.5" />
                            <path
                                d="M13.024 14.5601C10.7142 15.484 9.5593 15.946 8.89964 15.4977C8.74324 15.3914 8.60834 15.2565 8.50206 15.1001C8.0538 14.4405 8.51575 13.2856 9.43967 10.9758C9.63673 10.4831 9.73527 10.2368 9.90474 10.0435C9.94792 9.99429 9.99429 9.94792 10.0435 9.90474C10.2368 9.73527 10.4831 9.63673 10.9758 9.43966C13.2856 8.51575 14.4405 8.0538 15.1001 8.50206C15.2565 8.60834 15.3914 8.74324 15.4977 8.89964C15.946 9.5593 15.484 10.7142 14.5601 13.024C14.363 13.5166 14.2645 13.763 14.095 13.9562C14.0518 14.0055 14.0055 14.0518 13.9562 14.095C13.763 14.2645 13.5166 14.363 13.024 14.5601Z"
                                stroke="currentColor" stroke-width="1.5" />
                        </svg>
                        <span class="sidebar-label font-medium">{{ __('ui.explore') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('reels.index') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('reels.*') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24">
                            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="1.5" />
                            <path
                                d="M13.8876 9.9348C14.9625 10.8117 15.5 11.2501 15.5 12C15.5 12.7499 14.9625 13.1883 13.8876 14.0652C13.5909 14.3073 13.2966 14.5352 13.0261 14.7251C12.7888 14.8917 12.5201 15.064 12.2419 15.2332C11.1695 15.8853 10.6333 16.2114 10.1524 15.8504C9.6715 15.4894 9.62779 14.7336 9.54038 13.2222C9.51566 12.7947 9.5 12.3757 9.5 12C9.5 11.6243 9.51566 11.2053 9.54038 10.7778C9.62779 9.26636 9.6715 8.51061 10.1524 8.1496C10.6333 7.78859 11.1695 8.11466 12.2419 8.76679C12.5201 8.93597 12.7888 9.10831 13.0261 9.27492C13.2966 9.46483 13.5909 9.69274 13.8876 9.9348Z"
                                stroke="currentColor" stroke-width="1.5" />
                        </svg>
                        <span class="sidebar-label font-medium">{{ __('ui.reels') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('notifications') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('notifications') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M18.7491 9.70957V9.00497C18.7491 5.13623 15.7274 2 12 2C8.27256 2 5.25087 5.13623 5.25087 9.00497V9.70957C5.25087 10.5552 5.00972 11.3818 4.5578 12.0854L3.45036 13.8095C2.43882 15.3843 3.21105 17.5249 4.97036 18.0229C9.57274 19.3257 14.4273 19.3257 19.0296 18.0229C20.789 17.5249 21.5612 15.3843 20.5496 13.8095L19.4422 12.0854C18.9903 11.3818 18.7491 10.5552 18.7491 9.70957Z"
                                stroke="currentColor" stroke-width="1.5" />
                            <path opacity="0.5"
                                d="M7.5 19C8.15503 20.7478 9.92246 22 12 22C14.0775 22 15.845 20.7478 16.5 19"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path opacity="0.5" d="M12 6V10" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" />
                        </svg>
                        <span class="sidebar-label font-medium">{{ __('ui.notifications') }}</span>
                        @php $unreadCount = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
                        @if ($unreadCount > 0)
                            <span
                                class="sidebar-collapsed-hidden ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $unreadCount }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('messages') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('messages*') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <div class="relative">
                            <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                                fill="none">
                                <circle cx="3" cy="3" r="3" transform="matrix(-1 0 0 1 22 2)"
                                    stroke="currentColor" stroke-width="1.5" />
                                <path opacity="0.5"
                                    d="M14 2.20004C13.3538 2.06886 12.6849 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22C17.5228 22 22 17.5228 22 12C22 11.3151 21.9311 10.6462 21.8 10"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                            @if (auth()->check() && auth()->user()->unreadMessagesCount() > 0)
                                <span
                                    class="absolute -top-2 -right-2 w-4 h-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-md">
                                    {{ auth()->user()->unreadMessagesCount() > 9 ? '9+' : auth()->user()->unreadMessagesCount() }}
                                </span>
                            @endif
                        </div>
                        <span class="sidebar-label font-medium">{{ __('ui.messages') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('collections.index') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('collections.*') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M21 16.0909V11.0975C21 6.80891 21 4.6646 19.682 3.3323C18.364 2 16.2426 2 12 2C7.75736 2 5.63604 2 4.31802 3.3323C3 4.6646 3 6.80891 3 11.0975V16.0909C3 19.1875 3 20.7358 3.73411 21.4123C4.08421 21.735 4.52615 21.9377 4.99692 21.9915C5.98402 22.1045 7.13673 21.0849 9.44216 19.0458C10.4612 18.1445 10.9708 17.6938 11.5603 17.5751C11.8506 17.5166 12.1494 17.5166 12.4397 17.5751C13.0292 17.6938 13.5388 18.1445 14.5578 19.0458C16.8633 21.0849 18.016 22.1045 19.0031 21.9915C19.4739 21.9377 19.9158 21.735 20.2659 21.4123C21 20.7358 21 19.1875 21 16.0909Z"
                                stroke="currentColor" stroke-width="1.5" />
                            <path opacity="0.5" d="M15 6H9" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" />
                        </svg>
                        <span class="sidebar-label font-medium">{{ __('ui.collections') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('subscriptions.index') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('subscriptions.*') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24" fill="none">
                            <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="sidebar-label font-medium">Abbonamenti</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('stats') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('stats') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                            fill="none">
                            <path d="M22 22H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path opacity="0.5"
                                d="M21 22V14.5C21 13.6716 20.3284 13 19.5 13H16.5C15.6716 13 15 13.6716 15 14.5V22"
                                stroke="currentColor" stroke-width="1.5" />
                            <path
                                d="M15 22V5C15 3.58579 15 2.87868 14.5607 2.43934C14.1213 2 13.4142 2 12 2C10.5858 2 9.87868 2 9.43934 2.43934C9 2.87868 9 3.58579 9 5V22"
                                stroke="currentColor" stroke-width="1.5" />
                            <path opacity="0.5" d="M9 22V9.5C9 8.67157 8.32843 8 7.5 8H4.5C3.67157 8 3 8.67157 3 9.5V22"
                                stroke="currentColor" stroke-width="1.5" />
                        </svg>
                        <span class="sidebar-label font-medium">{{ __('ui.stats') }}</span>
                    </a>
                </li>
                @if (auth()->user()->is_admin || auth()->user()->is_demo)
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                            class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-orange-600 dark:text-orange-400 hover:bg-orange-50 dark:hover:bg-orange-900/20 transition-all duration-200 {{ request()->routeIs('admin.*') ? 'bg-orange-100 dark:bg-orange-900/30 sidebar-link-active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                                fill="none">
                                <path opacity="0.5"
                                    d="M3 10.4167C3 7.21907 3 5.62028 3.37752 5.08241C3.75503 4.54454 5.25832 4.02996 8.26491 3.00079L8.83772 2.80472C10.405 2.26824 11.1886 2 12 2C12.8114 2 13.595 2.26824 15.1623 2.80472L15.7351 3.00079C18.7417 4.02996 20.245 4.54454 20.6225 5.08241C21 5.62028 21 7.21907 21 10.4167C21 10.8996 21 11.4234 21 11.9914C21 17.6294 16.761 20.3655 14.1014 21.5273C13.38 21.8424 13.0193 22 12 22C10.9807 22 10.62 21.8424 9.89856 21.5273C7.23896 20.3655 3 17.6294 3 11.9914C3 11.4234 3 10.8996 3 10.4167Z"
                                    stroke="currentColor" stroke-width="1.5" />
                                <circle cx="12" cy="9" r="2" stroke="currentColor" stroke-width="1.5" />
                                <path
                                    d="M16 15C16 16.1046 16 17 12 17C8 17 8 16.1046 8 15C8 13.8954 9.79086 13 12 13C14.2091 13 16 13.8954 16 15Z"
                                    stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span class="sidebar-label font-medium">{{ __('ui.admin_panel') }}</span>
                            {{-- <span
                                class="sidebar-collapsed-hidden ml-auto bg-orange-500 text-white text-xs px-2 py-0.5 rounded-full">{{ __('ui.admin') }}
                            </span> --}}
                        </a>
                    </li>
                @endif
                <li>
                    <a href="{{ route('settings') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200 {{ request()->routeIs('settings') ? 'bg-gray-100 dark:bg-gray-800 text-orange-500 sidebar-link-active' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                            fill="none">
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5" />
                            <path opacity="0.5"
                                d="M13.7654 2.15224C13.3978 2 12.9319 2 12 2C11.0681 2 10.6022 2 10.2346 2.15224C9.74457 2.35523 9.35522 2.74458 9.15223 3.23463C9.05957 3.45834 9.0233 3.7185 9.00911 4.09799C8.98826 4.65568 8.70226 5.17189 8.21894 5.45093C7.73564 5.72996 7.14559 5.71954 6.65219 5.45876C6.31645 5.2813 6.07301 5.18262 5.83294 5.15102C5.30704 5.08178 4.77518 5.22429 4.35436 5.5472C4.03874 5.78938 3.80577 6.1929 3.33983 6.99993C2.87389 7.80697 2.64092 8.21048 2.58899 8.60491C2.51976 9.1308 2.66227 9.66266 2.98518 10.0835C3.13256 10.2756 3.3397 10.437 3.66119 10.639C4.1338 10.936 4.43789 11.4419 4.43786 12C4.43783 12.5581 4.13375 13.0639 3.66118 13.3608C3.33965 13.5629 3.13248 13.7244 2.98508 13.9165C2.66217 14.3373 2.51966 14.8691 2.5889 15.395C2.64082 15.7894 2.87379 16.193 3.33973 17C3.80568 17.807 4.03865 18.2106 4.35426 18.4527C4.77508 18.7756 5.30694 18.9181 5.83284 18.8489C6.07289 18.8173 6.31632 18.7186 6.65204 18.5412C7.14547 18.2804 7.73556 18.27 8.2189 18.549C8.70224 18.8281 8.98826 19.3443 9.00911 19.9021C9.02331 20.2815 9.05957 20.5417 9.15223 20.7654C9.35522 21.2554 9.74457 21.6448 10.2346 21.8478C10.6022 22 11.0681 22 12 22C12.9319 22 13.3978 22 13.7654 21.8478C14.2554 21.6448 14.6448 21.2554 14.8477 20.7654C14.9404 20.5417 14.9767 20.2815 14.9909 19.902C15.0117 19.3443 15.2977 18.8281 15.781 18.549C16.2643 18.2699 16.8544 18.2804 17.3479 18.5412C17.6836 18.7186 17.927 18.8172 18.167 18.8488C18.6929 18.9181 19.2248 18.7756 19.6456 18.4527C19.9612 18.2105 20.1942 17.807 20.6601 16.9999C21.1261 16.1929 21.3591 15.7894 21.411 15.395C21.4802 14.8691 21.3377 14.3372 21.0148 13.9164C20.8674 13.7243 20.6602 13.5628 20.3387 13.3608C19.8662 13.0639 19.5621 12.558 19.5621 11.9999C19.5621 11.4418 19.8662 10.9361 20.3387 10.6392C20.6603 10.4371 20.8675 10.2757 21.0149 10.0835C21.3378 9.66273 21.4803 9.13087 21.4111 8.60497C21.3592 8.21055 21.1262 7.80703 20.6602 7C20.1943 6.19297 19.9613 5.78945 19.6457 5.54727C19.2249 5.22436 18.693 5.08185 18.1671 5.15109C17.9271 5.18269 17.6837 5.28136 17.3479 5.4588C16.8545 5.71959 16.2644 5.73002 15.7811 5.45096C15.2977 5.17191 15.0117 4.65566 14.9909 4.09794C14.9767 3.71848 14.9404 3.45833 14.8477 3.23463C14.6448 2.74458 14.2554 2.35523 13.7654 2.15224Z"
                                stroke="currentColor" stroke-width="1.5" />
                        </svg>
                        <span class="sidebar-label font-medium">{{ __('ui.settings') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('posts.create') }}"
                        class="sidebar-link relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                            fill="none">
                            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="1.5" />
                            <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                        <span class="sidebar-label font-medium">{{ __('ui.add_photo') }}</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-logout-wrap p-4 border-t-2 border-gray-200 dark:border-gray-700 transition-all duration-300">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="sidebar-link sidebar-logout-button relative flex items-center gap-4 px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 w-full transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-6" viewBox="0 0 24 24"
                        fill="none">
                        <path opacity="0.5" d="M12 20C7.58172 20 4 16.4183 4 12C4 7.58172 7.58172 4 12 4"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M10 12H20M20 12L17 9M20 12L17 15" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span class="sidebar-label font-medium">{{ __('ui.logout') }}</span>
                </button>
            </form>
        </div>
    @endauth
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('app-sidebar');

        if (!sidebar) {
            return;
        }

        const toggleButton = document.getElementById('sidebar-toggle');
        const openIcon = sidebar.querySelector('[data-sidebar-open-icon]');
        const closedIcon = sidebar.querySelector('[data-sidebar-closed-icon]');
        const mainContent = document.getElementById('app-main-content');
        const storageKey = 'app.sidebar.collapsed';

        function setCollapsed(collapsed) {
            sidebar.classList.toggle('sidebar-collapsed', collapsed);
            sidebar.classList.toggle('w-20', collapsed);
            sidebar.classList.toggle('w-72', !collapsed);

            sidebar.querySelectorAll('.sidebar-label, .sidebar-collapsed-hidden').forEach(function(el) {
                el.classList.toggle('hidden', collapsed);
            });

            sidebar.querySelectorAll('.sidebar-link').forEach(function(link) {
                link.classList.toggle('justify-center', collapsed);
                link.classList.toggle('gap-0', collapsed);
                link.classList.toggle('px-2', collapsed);
                link.classList.toggle('gap-4', !collapsed);
                link.classList.toggle('px-4', !collapsed);
            });

            const logoWrap = sidebar.querySelector('.sidebar-logo-wrap');
            const logoLink = sidebar.querySelector('.sidebar-logo-link');
            const profileSection = sidebar.querySelector('.sidebar-profile-section');
            const profileStack = sidebar.querySelector('.sidebar-profile-stack');
            const logoutWrap = sidebar.querySelector('.sidebar-logout-wrap');
            const logoutButton = sidebar.querySelector('.sidebar-logout-button');

            if (logoWrap) {
                logoWrap.classList.toggle('p-3', collapsed);
                logoWrap.classList.toggle('p-6', !collapsed);
            }

            if (logoLink) {
                logoLink.classList.toggle('justify-center', collapsed);
                logoLink.classList.toggle('gap-0', collapsed);
                logoLink.classList.toggle('gap-3', !collapsed);
            }

            if (profileSection) {
                profileSection.classList.toggle('p-3', collapsed);
                profileSection.classList.toggle('p-6', !collapsed);
            }

            if (profileStack) {
                profileStack.classList.toggle('gap-2', collapsed);
                profileStack.classList.toggle('gap-4', !collapsed);
            }

            if (logoutWrap) {
                logoutWrap.classList.toggle('p-2', collapsed);
                logoutWrap.classList.toggle('p-4', !collapsed);
            }

            if (logoutButton) {
                logoutButton.classList.toggle('justify-center', collapsed);
            }

            if (openIcon && closedIcon) {
                openIcon.classList.toggle('hidden', collapsed);
                closedIcon.classList.toggle('hidden', !collapsed);
            }

            if (toggleButton) {
                toggleButton.setAttribute('aria-expanded', String(!collapsed));
            }

            if (mainContent) {
                mainContent.classList.toggle('ml-20', collapsed);
                mainContent.classList.toggle('ml-72', !collapsed);
            }

            try {
                localStorage.setItem(storageKey, collapsed ? '1' : '0');
            } catch (e) {}

            window.dispatchEvent(new CustomEvent('sidebar-collapse', {
                detail: {
                    collapsed: collapsed
                }
            }));
        }

        const defaultCollapsed = sidebar.dataset.defaultCollapsed === '1';
        let initialCollapsed = defaultCollapsed;
        try {
            const stored = localStorage.getItem(storageKey);
            if (stored === '1' || stored === '0') {
                initialCollapsed = stored === '1';
            }
        } catch (e) {}

        setCollapsed(initialCollapsed);

        if (toggleButton) {
            toggleButton.addEventListener('click', function() {
                setCollapsed(!sidebar.classList.contains('sidebar-collapsed'));
            });
        }
    });
</script>
