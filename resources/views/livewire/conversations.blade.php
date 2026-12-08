<div class="flex-1 overflow-y-auto" wire:poll.10s='loadConversations'>
    @forelse($conversations as $conv)
        <a href="{{ route('messages.show', $conv['user']->id) }}"
            class="flex items-center gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-all duration-300 border-b border-gray-100 dark:border-gray-800
                   {{ $conv['unread_count'] > 0 ? 'bg-orange-50/50 dark:bg-orange-900/10' : '' }}">

            <!-- Avatar with Online Indicator -->
            <div class="relative flex-shrink-0 w-14 h-14">
                <img src="{{ $conv['user']->avatar_url }}" alt="{{ $conv['user']->profile->username }}"
                    class="w-14 h-14 rounded-full object-cover ring-2 ring-gray-200 dark:ring-gray-700 {{ $conv['unread_count'] > 0 ? 'ring-orange-400' : '' }}">
                <span
                    class="absolute bottom-0 right-0 w-4 h-4 rounded-full border-2 border-white dark:border-gray-900 {{ $conv['is_online'] ? 'bg-green-500' : 'bg-gray-400 dark:bg-gray-500' }}"></span>
            </div>

            <!-- Conversation Info -->
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900 dark:text-white truncate inline-flex items-center gap-1">
                        {{ $conv['user']->profile->username }}
                        <x-verified-badge :user="$conv['user']" size="xs" />
                    </h3>
                    <div class="text-right">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">
                            {{ $conv['last_message']->formatted_created_at }}
                        </span>
                        @if ($conv['is_online'])
                            <span class="block text-[10px] text-green-500">{{ __('ui.online') }}</span>
                        @elseif($conv['last_seen_at'])
                            <span class="block text-[10px] text-gray-400">{{ __('ui.active_now') }}
                                {{ \Carbon\Carbon::parse($conv['last_seen_at'])->diffForHumans() }}</span>
                        @else
                            <span class="block text-[10px] text-gray-400">{{ __('ui.offline') }}</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between mt-1">
                    <p
                        class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 truncate {{ $conv['unread_count'] > 0 ? 'font-medium text-gray-700 dark:text-gray-300' : '' }}">
                        @if ($conv['last_message']->sender_id === auth()->id())
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.5"
                                    d="M22 10.5V12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2H13.5"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <circle cx="19" cy="5" r="3" stroke="currentColor" stroke-width="1.5" />
                                <path d="M7 14H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <path d="M7 17.5H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                        @endif
                        @if ($conv['last_message']->image_path)
                            <span class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3" viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                                        stroke="currentColor" stroke-width="1.5" />
                                    <circle opacity="0.5" cx="16" cy="8" r="2" stroke="currentColor"
                                        stroke-width="1.5" />
                                    <path opacity="0.5"
                                        d="M2 12.5001L3.75159 10.9675C4.66286 10.1702 6.03628 10.2159 6.89249 11.0721L11.1822 15.3618C11.8694 16.0491 12.9512 16.1428 13.7464 15.5839L14.0446 15.3744C15.1888 14.5702 16.7369 14.6634 17.7765 15.599L21 18.5001"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                </svg>
                                {{ __('ui.photo') }}
                            </span>
                        @elseif($conv['last_message']->post_id)
                            <span class="flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3" viewBox="0 0 24 24"
                                    fill="none">
                                    <path d="M8.99991 11.9999H14.9999" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" />
                                    <path opacity="0.5" d="M9 18H8C4.68629 18 2 15.3137 2 12C2 8.68629 4.68629 6 8 6H9"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                    <path opacity="0.5"
                                        d="M15 6H16C19.3137 6 22 8.68629 22 12C22 15.3137 19.3137 18 16 18H15"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                </svg>
                                {{ __('ui.post_shared') }}
                            </span>
                        @else
                            {{ Str::limit($conv['last_message']->content, 35) }}
                        @endif
                    </p>

                    <!-- Unread Badge -->
                    @if ($conv['unread_count'] > 0)
                        <span
                            class="flex-shrink-0 ml-2 px-2.5 py-0.5 text-xs font-bold text-white bg-gradient-to-r from-orange-500 to-pink-500 rounded-full shadow-lg shadow-orange-500/30">
                            {{ $conv['unread_count'] }}
                        </span>
                    @endif
                </div>
            </div>
        </a>
    @empty
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center h-full py-20">
            <div class="relative mb-6">
                <div
                    class="w-24 h-24 bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 rounded-full flex items-center justify-center">
                    <i class="far fa-comment-dots text-4xl text-orange-500"></i>
                </div>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">{{ __('ui.no_conversations') }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-center max-w-sm">
                {{ __('ui.start_conversation_with_user') }}
            </p>
        </div>
    @endforelse
</div>

@script
    <script>
        document.addEventListener('livewire:init', () => {
            // Dispatch event for navbar badge update
            Livewire.on('conversationsUpdated', () => {
                // Update global unread count badge
                @this.totalUnread;
            });
        });
    </script>
@endscript
