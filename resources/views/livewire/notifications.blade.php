<div>
    <div x-data="{
        open: false,
        init() {
            this.$watch('open', value => {
                if (value) {
                    this.$refs.dropdown.scrollTop = 0;
                }
            });
    
            // Polling for new notifications every 30 seconds
            setInterval(() => {
                if (this.open || document.visibilityState === 'visible') {
                    @this.pollNotifications();
                }
            }, 30000);
    
            // Listen for real-time notifications
            window.addEventListener('notification-received', (event) => {
                @this.refreshNotifications();
            });
        }
    }" @click.outside="open = false" class="relative">
        <!-- Bell Button -->
        <button @click="open = !open"
            class="relative py-2.5 px-3 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full transition-all duration-200 hover:scale-105 cursor-pointer group">
            <svg xmlns="http://www.w3.org/2000/svg" class="sidebar-icon text-xl w-5" viewBox="0 0 24 24" fill="none">
                <path
                    d="M18.7491 9.70957V9.00497C18.7491 5.13623 15.7274 2 12 2C8.27256 2 5.25087 5.13623 5.25087 9.00497V9.70957C5.25087 10.5552 5.00972 11.3818 4.5578 12.0854L3.45036 13.8095C2.43882 15.3843 3.21105 17.5249 4.97036 18.0229C9.57274 19.3257 14.4273 19.3257 19.0296 18.0229C20.789 17.5249 21.5612 15.3843 20.5496 13.8095L19.4422 12.0854C18.9903 11.3818 18.7491 10.5552 18.7491 9.70957Z"
                    stroke="currentColor" stroke-width="1.5"></path>
                <path opacity="0.5" d="M7.5 19C8.15503 20.7478 9.92246 22 12 22C14.0775 22 15.845 20.7478 16.5 19"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                <path opacity="0.5" d="M12 6V10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                </path>
            </svg>
            @if ($unreadCount > 0)
                <span
                    class="absolute -top-1 -right-1 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center shadow-lg animate-pulse">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @endif
        </button>

        <!-- Dropdown -->
        <div x-show="open" x-ref="dropdown" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="absolute right-0 mt-3 w-96 bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-800 z-50 overflow-hidden"
            style="display: none;">
            <!-- Header -->
            <div
                class="p-5 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between bg-gradient-to-r from-orange-50 to-pink-50 dark:from-gray-800 dark:to-gray-800">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-gradient-to-br from-orange-500 to-pink-500 flex items-center justify-center">
                        <i class="fas fa-bell text-white text-sm"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 dark:text-white text-lg">{{ __('ui.notifications_title') }}
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('ui.recent_activities') }}</p>
                    </div>
                </div>
                @if ($unreadCount > 0)
                    <button wire:click="markAllAsRead"
                        class="text-sm text-orange-500 hover:text-orange-600 font-semibold cursor-pointer px-3 py-1.5 rounded-full hover:bg-orange-100 dark:hover:bg-orange-900/30 transition-colors">
                        <i class="fas fa-check-double mr-1"></i>{{ __('ui.mark_all_read') }}
                    </button>
                @endif
            </div>

            <!-- Notifications List -->
            <div class="max-h-80 overflow-y-auto custom-scrollbar">
                @forelse($notifications as $notification)
                    <a href="{{ $notification->link }}" wire:click="markAsRead({{ $notification->id }})"
                        @click="open = false"
                        class="flex items-start gap-4 p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-all duration-200 border-b border-gray-50 dark:border-gray-800/50 {{ !$notification->is_read ? 'bg-orange-50/30 dark:bg-orange-900/10' : '' }} group">
                        <!-- Avatar con status ring -->
                        <div class="relative flex-shrink-0">
                            @if ($notification->fromUser)
                                <div
                                    class="w-12 h-12 rounded-full p-[2px] bg-gradient-to-tr {{ !$notification->is_read ? 'from-orange-400 via-pink-500 to-purple-600' : 'from-gray-300 to-gray-400 dark:from-gray-600 dark:to-gray-700' }}">
                                    <div class="w-full h-full rounded-full overflow-hidden bg-white dark:bg-gray-900">
                                        <img src="{{ asset('storage/' . $notification->fromUser->profile->avatar) }}"
                                            alt="{{ $notification->fromUser->profile->name ?? $notification->fromUser->email }}"
                                            class="w-full h-full object-cover">
                                    </div>
                                </div>
                                <!-- Badge tipo notifica -->
                                <div
                                    class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-white dark:bg-gray-900 flex items-center justify-center shadow-md">
                                    <i class="fas {{ $this->getIcon($notification->type) }} text-xs"></i>
                                </div>
                            @else
                                <div
                                    class="w-12 h-12 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                    <i class="fas fa-user text-gray-400"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-900 dark:text-white leading-relaxed">
                                @if ($notification->fromUser)
                                    <span
                                        class="font-bold">{{ $notification->fromUser->profile->name ?? $notification->fromUser->email }}</span>
                                @endif
                                <span class="text-gray-600 dark:text-gray-300">{{ $notification->message }}</span>
                            </p>
                            <div class="flex items-center gap-2 mt-1.5">
                                <span class="text-xs text-gray-400 dark:text-gray-500">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                                @if (!$notification->is_read)
                                    <span
                                        class="w-2 h-2 rounded-full bg-gradient-to-r from-orange-500 to-pink-500"></span>
                                @endif
                            </div>
                        </div>

                        <!-- Unread indicator / Preview -->
                        <div class="flex-shrink-0 flex flex-col items-end gap-2">
                            @if (!$notification->is_read)
                                <div class="w-2 h-2 rounded-full bg-gradient-to-r from-orange-500 to-pink-500"></div>
                            @endif
                            @if ($notification->post_id)
                                <div
                                    class="w-10 h-10 rounded-lg overflow-hidden opacity-70 group-hover:opacity-100 transition-opacity">
                                    @if (isset($notification->post) && $notification->post->image_type === 'video')
                                        <div
                                            class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                            <i class="fas fa-play text-gray-400 text-xs"></i>
                                        </div>
                                    @else
                                        @if (isset($notification->post))
                                            <img src="{{ asset('storage/' . $notification->post->image_path) }}"
                                                alt="Post preview" class="w-full h-full object-cover">
                                        @else
                                            <div
                                                class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                                <i class="fas fa-image text-gray-400 text-xs"></i>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="p-10 text-center">
                        <div
                            class="w-20 h-20 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-bell-slash text-3xl text-gray-400"></i>
                        </div>
                        <h4 class="text-gray-900 dark:text-white font-semibold mb-1">{{ __('ui.no_notifications') }}
                        </h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ui.notifications_appear_here') }}
                        </p>
                    </div>
                @endforelse
            </div>

            <!-- Footer -->
            <div class="p-3 border-t border-gray-100 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
                <a href="{{ route('notifications') }}" @click="open = false"
                    class="flex items-center justify-center gap-2 text-sm text-gray-600 dark:text-gray-300 hover:text-orange-500 dark:hover:text-orange-400 font-medium cursor-pointer py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition-all">
                    <span>{{ __('ui.view_all_notifications') }}</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </div>
</div>
