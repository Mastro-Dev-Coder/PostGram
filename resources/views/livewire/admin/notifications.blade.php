<div x-data="{ open: false }" @click.outside="open = false" @polling.window="$wire.pollNotifications()" class="relative">
    <!-- Bell Button -->
    <button @click="open = !open"
        class="relative p-2.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-xl transition-all duration-300 hover:scale-105 cursor-pointer group"
        title="{{ __('ui.notifications') }}">
        <i
            class="fas fa-bell text-gray-500 dark:text-gray-300 group-hover:text-orange-500 transition-colors text-lg"></i>
        @if ($unreadCount > 0)
            <span
                class="absolute -top-1 -right-1 w-5 h-5 bg-gradient-to-r from-orange-500 to-pink-500 rounded-full text-xs flex items-center justify-center text-white shadow-lg animate-pulse">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="absolute right-0 mt-3 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 z-50 overflow-hidden"
        style="display: none;">
        <!-- Header -->
        <div
            class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-orange-50 to-pink-50 dark:from-gray-700 dark:to-gray-700">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-8 h-8 rounded-lg bg-gradient-to-br from-orange-500 to-pink-500 flex items-center justify-center">
                        <i class="fas fa-bell text-white text-sm"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 dark:text-white">{{ __('ui.notifications_title') }}</h3>
                </div>
                @if ($unreadCount > 0)
                    <button wire:click="markAllAsRead"
                        class="text-xs text-orange-500 hover:text-orange-600 font-medium px-3 py-1 rounded-lg hover:bg-orange-100 dark:hover:bg-orange-900/30 transition-colors">
                        <i class="fas fa-check-double mr-1"></i>{{ __('ui.mark_all_read') }}
                    </button>
                @endif
            </div>
        </div>

        <!-- Notifications List -->
        <div class="max-h-80 overflow-y-auto custom-scrollbar">
            @forelse($notifications as $notification)
                <div wire:click="markAsRead({{ $notification->id }})" @click="open = false"
                    class="flex items-start gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all duration-200 border-b border-gray-100 dark:border-gray-700 cursor-pointer {{ !$notification->is_read ? 'bg-orange-50/50 dark:bg-orange-900/10' : '' }}">
                    <!-- Avatar -->
                    <div class="relative flex-shrink-0">
                        @if ($notification->fromUser)
                            <div
                                class="w-10 h-10 rounded-full p-[1.5px] bg-gradient-to-tr {{ !$notification->is_read ? 'from-orange-400 via-pink-500 to-purple-600' : 'from-gray-300 to-gray-400 dark:from-gray-600 dark:to-gray-700' }}">
                                <div class="w-full h-full rounded-full overflow-hidden bg-white dark:bg-gray-800">
                                    <img src="{{ asset('storage/' . $notification->fromUser->profile->avatar) }}"
                                        alt="{{ $notification->fromUser->profile->name }}"
                                        class="w-full h-full object-cover">
                                </div>
                            </div>
                        @else
                            <div
                                class="w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-600 flex items-center justify-center">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                        @endif
                        <!-- Type Badge -->
                        <div
                            class="absolute -bottom-1 -right-1 w-5 h-5 rounded-full bg-white dark:bg-gray-800 flex items-center justify-center shadow">
                            <i class="fas {{ $this->getIcon($notification->type) }} text-xs"></i>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900 dark:text-white leading-snug">
                            @if ($notification->fromUser)
                                <span
                                    class="font-semibold">{{ $notification->fromUser->profile->name ?? $notification->fromUser->email }}</span>
                            @endif
                            <span class="text-gray-600 dark:text-gray-300">{{ $notification->message }}</span>
                        </p>
                        <div class="flex items-center gap-2 mt-1">
                            <span
                                class="text-xs text-gray-400 dark:text-gray-500">{{ $notification->created_at->diffForHumans() }}</span>
                            @if (!$notification->is_read)
                                <span class="w-2 h-2 rounded-full bg-gradient-to-r from-orange-500 to-pink-500"></span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <div
                        class="w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-bell-slash text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">{{ __('ui.no_notifications') }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ __('ui.notifications_appear_here') }}</p>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        <div class="p-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
            <a href="{{ route('notifications') }}" @click="open = false"
                class="flex items-center justify-center gap-2 text-sm text-gray-600 dark:text-gray-300 hover:text-orange-500 dark:hover:text-orange-400 font-medium py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                <span>{{ __('ui.view_all_notifications') }}</span>
                <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</div>
