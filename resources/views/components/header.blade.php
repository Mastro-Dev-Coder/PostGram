<header class="sticky top-0 bg-gray-100 dark:bg-gray-950 backdrop-blur-md z-30">
    <div class="max-w-full mx-auto px-6 py-4">
        <div class="flex items-center justify-between gap-6">
            <!-- Search -->
            <div class="flex justify-start max-w-lg">
                @auth
                    @livewire('search')
                @else
                    <div class="relative">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" placeholder="{{ __('ui.search') }}..."
                            class="w-full pl-12 pr-4 py-2.5 bg-gray-100 dark:bg-gray-800 border-none rounded-lg text-sm text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500/50">
                    </div>
                @endauth
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-3">
                <!-- Language Switcher -->
                <div class="relative">
                    <button id="languageToggle"
                        class="py-2.5 px-3 rounded-full text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors cursor-pointer group"
                        title="{{ __('ui.language') ?? 'Language' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-lg w-5" viewBox="0 0 24 24" fill="none">
                            <path opacity="0.5"
                                d="M2 12H22M16 12C16 13.3132 15.8965 14.6136 15.6955 15.8268C15.4945 17.0401 15.1999 18.1425 14.8284 19.0711C14.457 19.9997 14.016 20.7362 13.5307 21.2388C13.0454 21.7413 12.5253 22 12 22C11.4747 22 10.9546 21.7413 10.4693 21.2388C9.98396 20.7362 9.54301 19.9997 9.17157 19.0711C8.80014 18.1425 8.5055 17.0401 8.30448 15.8268C8.10346 14.6136 8 13.3132 8 12C8 10.6868 8.10346 9.38642 8.30448 8.17316C8.5055 6.95991 8.80014 5.85752 9.17157 4.92893C9.54301 4.00035 9.98396 3.26375 10.4693 2.7612C10.9546 2.25866 11.4747 2 12 2C12.5253 2 13.0454 2.25866 13.5307 2.76121C14.016 3.26375 14.457 4.00035 14.8284 4.92893C15.1999 5.85752 15.4945 6.95991 15.6955 8.17317C15.8965 9.38642 16 10.6868 16 12Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path
                                d="M22 12C22 13.3132 21.7413 14.6136 21.2388 15.8268C20.7362 17.0401 19.9997 18.1425 19.0711 19.0711C18.1425 19.9997 17.0401 20.7362 15.8268 21.2388C14.6136 21.7413 13.3132 22 12 22C10.6868 22 9.38642 21.7413 8.17317 21.2388C6.95991 20.7362 5.85752 19.9997 4.92893 19.0711C4.00035 18.1425 3.26375 17.0401 2.7612 15.8268C2.25866 14.6136 2 13.3132 2 12C2 10.6868 2.25866 9.38642 2.76121 8.17316C3.26375 6.95991 4.00035 5.85752 4.92893 4.92893C5.85752 4.00035 6.95991 3.26375 8.17317 2.7612C9.38642 2.25866 10.6868 2 12 2C13.3132 2 14.6136 2.25866 15.8268 2.76121C17.0401 3.26375 18.1425 4.00035 19.0711 4.92893C19.9997 5.85752 20.7362 6.95991 21.2388 8.17317C21.7413 9.38642 22 10.6868 22 12L22 12Z"
                                stroke="currentColor" stroke-width="1.5" />
                        </svg>
                    </button>
                    <div id="languageDropdown"
                        class="hidden absolute right-0 mt-2 w-40 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 py-1 z-50">
                        <a href="{{ route('language.switch', 'it') }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ app()->getLocale() == 'it' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                            <span class="text-lg font-['Apple_Color_Emoji','Segoe_UI_Emoji','Noto_Color_Emoji']"
                                aria-hidden="true">&#x1F1EE;&#x1F1F9;</span>
                            <span>Italiano</span>
                        </a>
                        <a href="{{ route('language.switch', 'en') }}"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ app()->getLocale() == 'en' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                            <span class="text-lg font-['Apple_Color_Emoji','Segoe_UI_Emoji','Noto_Color_Emoji']"
                                aria-hidden="true">&#x1F1EC;&#x1F1E7;</span>
                            <span>English</span>
                        </a>
                    </div>
                </div>

                <!-- Dark Mode Toggle -->
                <button id="themeToggle"
                    class="py-2.5 px-3 rounded-full text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors cursor-pointer group"
                    title="{{ __('ui.dark_mode') ?? 'Dark theme' }}">
                    <svg id="themeIcon" xmlns="http://www.w3.org/2000/svg" class="text-lg w-5" viewBox="0 0 24 24"
                        fill="none">
                        <circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.5" />
                        <path d="M12 2V4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M12 20V22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M4 12L2 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M22 12L20 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path opacity="0.5" d="M19.7778 4.22266L17.5558 6.25424" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" />
                        <path opacity="0.5" d="M4.22217 4.22266L6.44418 6.25424" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" />
                        <path opacity="0.5" d="M6.44434 17.5557L4.22211 19.7779" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" />
                        <path opacity="0.5" d="M19.7778 19.7773L17.5558 17.5551" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </button>

                <!-- Notifications Bell -->
                @auth
                    @livewire('notifications')
                @endauth

                <a href="{{ route('messages') }}"
                    class="py-2.5 px-3 rounded-full text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors relative cursor-pointer group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-5" viewBox="0 0 24 24"
                        fill="none">
                        <circle cx="3" cy="3" r="3" transform="matrix(-1 0 0 1 22 2)"
                            stroke="currentColor" stroke-width="1.5"></circle>
                        <path opacity="0.5"
                            d="M14 2.20004C13.3538 2.06886 12.6849 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22C17.5228 22 22 17.5228 22 12C22 11.3151 21.9311 10.6462 21.8 10"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                    @auth
                        @livewire('conversations-badge')
                    @endauth
                </a>
                <a href="{{ route('posts.create') }}">
                    <button
                        class="px-5 py-2.5 bg-gradient-to-r from-pink-500 to-orange-500 text-white rounded-lg font-medium hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl flex items-center gap-2 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-5" viewBox="0 0 24 24"
                            fill="none">
                            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="1.5"></circle>
                            <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                        <span>{{ __('ui.add_photo') }}</span>
                    </button>
                </a>
            </div>
        </div>
    </div>
</header>
