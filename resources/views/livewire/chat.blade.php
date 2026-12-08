<div>
    @php
        $chatBackground = $chatBackground ?? 'default';
    @endphp

    <div
        class="sticky top-0 z-50 flex items-center justify-between px-4 py-3 border-b border-gray-200/50 dark:border-gray-800/50 bg-white/90 dark:bg-gray-900/90 backdrop-blur-md">
        <div class="flex items-center gap-3">
            @if ($otherUser && $otherUser->profile)
                <header
                    class="flex items-center justify-between p-4 border-b border-gray-200/50 dark:border-gray-800/50 bg-white/50 dark:bg-gray-900/50 backdrop-blur-md">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('messages') }}"
                            class="text-gray-500 hover:text-orange-500 hover:bg-gray-100 dark:hover:bg-gray-800 p-2 rounded-full transition-all duration-300 group">
                            <x-solar-icon name="arrow-left"
                                class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" />
                        </a>
                        <div class="relative">
                            <x-user-avatar :user="$otherUser" size="md" />
                            <span
                                class="absolute bottom-0 right-0 w-3 h-3 rounded-full border-2 border-white dark:border-gray-900 {{ $isOtherUserOnline ? 'bg-green-500' : 'bg-gray-400 dark:bg-gray-500' }}"></span>
                        </div>
                        <div>
                            <h1 class="text-lg font-semibold text-gray-900 dark:text-white inline-flex items-center gap-1">
                                {{ $otherUser->profile->username }}
                                <x-verified-badge :user="$otherUser" size="xs" />
                            </h1>
                            <span
                                class="text-xs flex items-center gap-1 {{ $isOtherUserOnline ? 'text-green-500' : 'text-gray-500 dark:text-gray-400' }}">
                                {{ $otherUserLastSeenHuman ?: __('ui.offline') }}
                            </span>
                        </div>
                    </div>
                </header>
            @endif
        </div>

        <!-- 3 dots menu -->
        <div class="relative">
            <button type="button" data-chat-options-trigger
                onclick="document.getElementById('chatOptionsMenu').classList.toggle('hidden')"
                class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full transition-colors cursor-pointer">
                <x-solar-icon name="ellipsis" class="w-5 h-5 text-gray-600 dark:text-gray-400" />
            </button>

            <div id="chatOptionsMenu" wire:ignore
                class="absolute right-0 top-full mt-2 hidden bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 py-2 min-w-[200px] z-[100]">
                <!-- Change Background -->
                <div class="px-2 py-1">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">{{ __('ui.chat_background') }}</p>
                </div>
                <!-- Instagram Styles -->
                <div class="border-t border-gray-200 dark:border-gray-700 my-2"></div>
                <div class="px-2 py-1">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">{{ __('ui.instagram_style') }}</p>
                </div>
                <!-- Instagram Classic -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'instagram'); clearEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'instagram' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-yellow-400 via-pink-500 to-purple-500">
                    </div>
                    <span>{{ __('ui.instagram_classic') }}</span>
                </button>
                <!-- Instagram Warm -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'instagram-warm'); clearEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'instagram-warm' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-orange-400 via-red-500 to-pink-500"></div>
                    <span>{{ __('ui.instagram_warm') }}</span>
                </button>
                <!-- Instagram Cool -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'instagram-cool'); clearEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'instagram-cool' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500"></div>
                    <span>{{ __('ui.instagram_cool') }}</span>
                </button>
                <!-- Instagram Sunset -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'instagram-sunset'); clearEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'instagram-sunset' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-pink-500 via-orange-400 to-yellow-500">
                    </div>
                    <span>{{ __('ui.instagram_sunset') }}</span>
                </button>
                <!-- Instagram Ocean -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'instagram-ocean'); clearEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'instagram-ocean' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-cyan-400 via-blue-500 to-indigo-500"></div>
                    <span>{{ __('ui.instagram_ocean') }}</span>
                </button>
                <!-- Instagram Dream -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'instagram-dream'); clearEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'instagram-dream' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-purple-400 via-pink-400 to-yellow-400">
                    </div>
                    <span>{{ __('ui.instagram_dream') }}</span>
                </button>
                <!-- Instagram Neon -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'instagram-neon'); clearEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'instagram-neon' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-fuchsia-500 via-purple-500 to-blue-500">
                    </div>
                    <span>{{ __('ui.instagram_neon') }}</span>
                </button>
                <!-- Themed Backgrounds -->
                <div class="border-t border-gray-200 dark:border-gray-700 my-2"></div>
                <div class="px-2 py-1">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">{{ __('ui.special_themes') }}</p>
                </div>
                <!-- San Valentino -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'valentine'); clearEffects(); showValentineHearts(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'valentine' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-pink-400 to-red-500 flex items-center justify-center shadow-md relative overflow-hidden">
                        <i class="fas fa-heart text-white text-xs absolute top-1 left-2 animate-pulse"></i>
                        <i class="fas fa-heart text-pink-200 text-[8px] absolute bottom-1 right-1"></i>
                        <i class="fas fa-ring text-white text-[6px] absolute top-1.5 right-2"></i>
                    </div>
                    <span>{{ __('ui.valentine') }}</span>
                </button>
                <!-- Pasqua -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'easter'); clearEffects(); showEasterEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'easter' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-200 to-green-400 flex items-center justify-center shadow-md relative overflow-hidden">
                        <i class="fas fa-egg text-green-600 text-xs absolute top-1 left-1.5"></i>
                        <i class="fas fa-carrot text-orange-400 text-[8px] absolute bottom-1 right-1"></i>
                        <i class="fas fa-leaf text-green-500 text-[6px] absolute top-1.5 right-2"></i>
                    </div>
                    <span>{{ __('ui.easter') }}</span>
                </button>
                <!-- Natale -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'christmas'); clearEffects(); showChristmasEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'christmas' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-red-500 to-green-600 flex items-center justify-center shadow-md relative overflow-hidden">
                        <i class="fas fa-snowflake text-white text-[8px] absolute top-1 left-1.5 animate-spin-slow"></i>
                        <i class="fas fa-tree text-green-300 text-[8px] absolute bottom-1 right-1"></i>
                        <i class="fas fa-gift text-pink-300 text-[6px] absolute top-1.5 right-2"></i>
                    </div>
                    <span>{{ __('ui.christmas') }}</span>
                </button>
                <!-- Halloween -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'halloween'); clearEffects(); showHalloweenEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'halloween' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-600 to-purple-900 flex items-center justify-center shadow-md relative overflow-hidden">
                        <i class="fas fa-ghost text-orange-300 text-xs absolute top-1 left-1.5"></i>
                        <i class="fas fa-pumpkin text-orange-400 text-[8px] absolute bottom-1 right-1"></i>
                        <i class="fas fa-skull text-purple-300 text-[6px] absolute top-1.5 right-2"></i>
                    </div>
                    <span>{{ __('ui.halloween') }}</span>
                </button>
                <!-- Ferragosto -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'summer'); clearEffects(); showSummerEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'summer' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-300 to-orange-500 flex items-center justify-center shadow-md relative overflow-hidden">
                        <i class="fas fa-sun text-white text-xs absolute top-1 left-1.5 animate-spin-slow"></i>
                        <i class="fas fa-umbrella-beach text-cyan-300 text-[8px] absolute bottom-1 right-1"></i>
                        <i class="fas fa-ice-cream text-pink-300 text-[6px] absolute top-1.5 right-2"></i>
                    </div>
                    <span>{{ __('ui.summer') }}</span>
                </button>
                <!-- Compleanno -->
                <button type="button"
                    onclick="Livewire.dispatch('setChatBackground', 'birthday'); clearEffects(); showBirthdayEffects(); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors {{ $chatBackground == 'birthday' ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                    <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-400 to-pink-500 flex items-center justify-center shadow-md relative overflow-hidden">
                        <i class="fas fa-birthday-cake text-white text-xs absolute top-1 left-1.5"></i>
                        <i class="fas fa-glass-cheers text-yellow-300 text-[8px] absolute bottom-1 right-1"></i>
                        <i
                            class="fas fa-party-horn text-yellow-200 text-[6px] absolute top-1.5 right-2 animate-pulse"></i>
                    </div>
                    <span>{{ __('ui.birthday') }}</span>
                </button>
                <div class="border-t border-gray-200 dark:border-gray-700 my-2"></div>
                <!-- Delete conversation -->
                <button type="button"
                    onclick="if(confirm('{{ __('ui.confirm_delete_conversation') }}')) { Livewire.dispatch('deleteConversation'); } document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                    <x-solar-icon name="trash" class="w-4 h-4" />
                    <span>{{ __('ui.delete_conversation') }}</span>
                </button>
                <!-- Block user -->
                <button type="button"
                    onclick="if(confirm('{{ __('ui.confirm_block_user') }}')) { Livewire.dispatch('blockUser'); } document.getElementById('chatOptionsMenu').classList.add('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <x-solar-icon name="user-slash" class="w-4 h-4" />
                    <span>{{ __('ui.block_user_chat') }}</span>
                </button>
                <!-- Search in conversation -->
                <button type="button"
                    onclick="document.getElementById('chatOptionsMenu').classList.add('hidden'); document.getElementById('searchContainer').classList.toggle('hidden')"
                    class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <x-solar-icon name="search" class="w-4 h-4" />
                    <span>{{ __('ui.search_in_chat') }}</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Search Container -->
    <div id="searchContainer" wire:ignore
        class="hidden px-4 py-3 border-b border-gray-200/50 dark:border-gray-800/50 bg-white/90 dark:bg-gray-900/90 backdrop-blur-md">
        <div class="flex items-center gap-2">
            <button type="button" onclick="document.getElementById('searchContainer').classList.add('hidden')"
                class="text-gray-500 hover:text-orange-500 p-2 rounded-full transition-colors">
                <x-solar-icon name="arrow-left" class="w-4 h-4" />
            </button>
            <input type="text" wire:model="searchQuery" wire:keyup.debounce.300ms="searchMessages"
                placeholder="{{ __('ui.search_messages') }}"
                class="flex-1 px-4 py-2 bg-gray-100 dark:bg-gray-800 border-0 rounded-full text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500/50">
            <button type="button" wire:click="searchMessages"
                class="p-2 text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-500/10 rounded-full transition-colors">
                <x-solar-icon name="search" class="w-4 h-4" />
            </button>
        </div>

        <!-- Search Results with Count and Highlight -->
        @if (count($searchResults) > 0)
            <div class="mt-3">
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2 flex items-center gap-1">
                    <x-solar-icon name="hashtag" class="w-4 h-4" />
                    {{ count($searchResults) }}
                    {{ count($searchResults) === 1 ? __('ui.messages_found', ['count' => 1]) : __('ui.messages_found_plural', ['count' => count($searchResults)]) }}
                </p>
                <div class="max-h-48 overflow-y-auto space-y-2">
                    @foreach ($searchResults as $result)
                        <div onclick="Livewire.dispatch('goToMessage', { messageId: {{ $result->id }} })"
                            class="p-2 bg-gray-100 dark:bg-gray-800 rounded-lg cursor-pointer hover:bg-orange-50 dark:hover:bg-orange-500/10 transition-colors">
                            <p class="text-sm text-gray-700 dark:text-gray-300 line-clamp-2">
                                @php
                                    $highlightedContent = preg_replace(
                                        '/(' . preg_quote($searchQuery, '/') . ')/i',
                                        '<mark class="bg-yellow-200 dark:bg-yellow-500/50 px-1 rounded">$1</mark>',
                                        e($result->content),
                                    );
                                @endphp
                                {!! $highlightedContent !!}
                            </p>
                            <span class="text-xs text-gray-400">{{ $result->formatted_created_at }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @elseif($searchQuery && strlen($searchQuery) >= 2)
            <p class="mt-2 text-sm text-gray-500">{{ __('ui.no_search_results') }}</p>
        @endif
    </div>

    <div class="min-h-screen flex flex-col relative">

        @php
            $backgrounds = [
                // Professionais/Moderni/Eleganti (5-6 opzioni)
                'slate' => 'linear-gradient(135deg, #1e293b 0%, #334155 50%, #475569 100%)',
                'midnight' => 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #3b82f6 100%)',
                'charcoal' => 'linear-gradient(135deg, #18181b 0%, #27272a 50%, #3f3f46 100%)',
                'storm' => 'linear-gradient(135deg, #1c1917 0%, #44403c 50%, #78716c 100%)',
                'dusk' => 'linear-gradient(135deg, #312e81 0%, #4c1d95 50%, #7c3aed 100%)',
                'emerald' => 'linear-gradient(135deg, #022c22 0%, #064e3b 50%, #10b981 100%)',
                // Instagram Styles
                'instagram' =>
                    'linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%)',
                'instagram-warm' => 'linear-gradient(135deg, #ff9a56 0%, #ff6b6b 50%, #ee5a89 100%)',
                'instagram-cool' => 'linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%)',
                'instagram-sunset' => 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                'instagram-ocean' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'instagram-dream' => 'linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%)',
                'instagram-neon' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 50%, #4facfe 100%)',
                // Temi festivi con effetti speciali
                'valentine' => 'linear-gradient(135deg, #fce4ec 0%, #f8bbd0 50%, #f48fb1 100%)',
                'easter' => 'linear-gradient(135deg, #fff9c4 0%, #c5e1a5 50%, #a5d6a7 100%)',
                'christmas' => 'linear-gradient(135deg, #c62828 0%, #1b5e20 50%, #ffd54f 100%)',
                'halloween' => 'linear-gradient(135deg, #ff6f00 0%, #4a148c 100%)',
                'summer' => 'linear-gradient(135deg, #fff176 0%, #ffb74d 50%, #ff8a65 100%)',
                'birthday' => 'linear-gradient(135deg, #ce93d8 0%, #f48fb1 50%, #fff59d 100%)',
            ];

            $style = isset($backgrounds[$chatBackground])
                ? 'background: ' . $backgrounds[$chatBackground]
                : 'background-color: #fafafa';
        @endphp

        <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-gradient-to-b from-gray-50/50 to-white/50 dark:from-gray-950/50 dark:to-gray-900/50"
            style="{{ $style }}" wire:poll.8s="loadMessages" id="messagesContainer">

            @php
                $mediaIndex = 0;
            @endphp

            @forelse($messages as $message)
                @php
                    $hasMedia = false;
                    $mediaType = '';
                    $mediaSrc = '';
                    $isDirectMessage = false;

                    if ($message->post && $message->post->image_path) {
                        $hasMedia = true;
                        $mediaType = 'image';
                        $mediaSrc = asset('storage/' . $message->post->image_path);
                        $isDirectMessage = false;
                    } elseif ($message->image_path) {
                        $hasMedia = true;
                        $mediaType = preg_match('/\.gif$/i', $message->image_path) ? 'gif' : 'image';
                        if (
                            str_starts_with($message->image_path, 'http://') ||
                            str_starts_with($message->image_path, 'https://')
                        ) {
                            $mediaSrc = $message->image_path;
                        } else {
                            $mediaSrc = asset('storage/' . $message->image_path);
                        }
                        $isDirectMessage = true;
                    }
                @endphp

                <div data-message-id="{{ $message->id }}"
                    class="flex animate-fade-in {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div
                        class="flex items-center group gap-2 max-w-[75%] {{ $message->sender_id === auth()->id() ? 'order-2' : 'order-1' }}">
                        @if ($message->sender_id !== auth()->id())
                            <div class="order-0 mt-1">
                                @if ($message->sender && $message->sender->profile)
                                    <x-user-avatar :user="$message->sender" size="sm" />
                                @endif
                            </div>
                        @endif

                        @if ($hasMedia && $isDirectMessage)
                            <div
                                class="flex items-start gap-2 {{ $message->sender_id === auth()->id() ? 'flex-row' : 'flex-row-reverse' }}">
                                @if (!$message->is_deleted)
                                    <div
                                        class="message-actions flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-all duration-200 mt-1">
                                        <button type="button"
                                            onclick="Livewire.dispatch('setReplyToMessage', { messageId: {{ $message->id }} })"
                                            class="p-1.5 text-gray-500 dark:text-gray-300 hover:text-blue-500 transition-colors"
                                            title="Rispondi">
                                            <x-solar-icon name="reply" class="w-4 h-4" />
                                        </button>
                                        <!-- Edit button -->
                                        @if ($message->sender_id === auth()->id())
                                            <button type="button"
                                                onclick="Livewire.dispatch('setEditingMessage', { messageId: {{ $message->id }}, content: {{ json_encode($message->content) }} }); document.getElementById('chatOptionsMenu').classList.add('hidden')"
                                                class="p-1.5 text-gray-500 dark:text-gray-300 hover:text-orange-500 transition-colors"
                                                title="Modifica">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.5" d="M4 22H20" stroke="currentColor"
                                                        stroke-width="1.5" stroke-linecap="round" />
                                                    <path
                                                        d="M14.6296 2.92142L13.8881 3.66293L7.07106 10.4799C6.60933 10.9416 6.37846 11.1725 6.17992 11.4271C5.94571 11.7273 5.74491 12.0522 5.58107 12.396C5.44219 12.6874 5.33894 12.9972 5.13245 13.6167L4.25745 16.2417L4.04356 16.8833C3.94194 17.1882 4.02128 17.5243 4.2485 17.7515C4.47573 17.9787 4.81182 18.0581 5.11667 17.9564L5.75834 17.7426L8.38334 16.8675L8.3834 16.8675C9.00284 16.6611 9.31256 16.5578 9.60398 16.4189C9.94775 16.2551 10.2727 16.0543 10.5729 15.8201C10.8275 15.6215 11.0583 15.3907 11.5201 14.929L11.5201 14.9289L18.3371 8.11195L19.0786 7.37044C20.3071 6.14188 20.3071 4.14999 19.0786 2.92142C17.85 1.69286 15.8581 1.69286 14.6296 2.92142Z"
                                                        stroke="currentColor" stroke-width="1.5" />
                                                    <path opacity="0.5"
                                                        d="M13.8879 3.66406C13.8879 3.66406 13.9806 5.23976 15.3709 6.63008C16.7613 8.0204 18.337 8.11308 18.337 8.11308M5.75821 17.7437L4.25732 16.2428"
                                                        stroke="currentColor" stroke-width="1.5" />
                                                </svg>
                                            </button>
                                            <button type="button"
                                                onclick="Livewire.dispatch('deleteMessage', { messageId: {{ $message->id }} })"
                                                class="p-1.5 text-gray-500 dark:text-gray-300 hover:text-red-500 transition-colors"
                                                title="Elimina">
                                                <x-solar-icon name="trash" class="w-4 h-4" />
                                            </button>
                                        @endif
                                        <button type="button"
                                            onclick="Livewire.dispatch('reactToMessage', { messageId: {{ $message->id }} })"
                                            class="p-1.5 transition-colors {{ $message->liked ? 'text-pink-500' : 'text-gray-500 dark:text-gray-300 hover:text-pink-500' }}"
                                            title="Mi piace">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="{{ $message->liked ? 'currentColor' : 'none' }}">
                                                <path opacity="0.5" d="M12 5.50098L14 7.5004" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                                <path d="M8.96173 18.9109L9.42605 18.3219L8.96173 18.9109ZM12 5.50063L11.4596 6.02073C11.601 6.16763 11.7961 6.25063 12 6.25063C12.2039 6.25063 12.399 6.16763 12.5404 6.02073L12 5.50063ZM15.0383 18.9109L15.5026 19.4999L15.0383 18.9109ZM9.42605 18.3219C7.91039 17.1271 6.25307 15.9603 4.93829 14.4798C3.64922 13.0282 2.75 11.3345 2.75 9.1371H1.25C1.25 11.8026 2.3605 13.8361 3.81672 15.4758C5.24723 17.0866 7.07077 18.3752 8.49742 19.4999L9.42605 18.3219ZM2.75 9.1371C2.75 6.98623 3.96537 5.18252 5.62436 4.42419C7.23607 3.68748 9.40166 3.88258 11.4596 6.02073L12.5404 4.98053C10.0985 2.44352 7.26409 2.02539 5.00076 3.05996C2.78471 4.07292 1.25 6.42503 1.25 9.1371H2.75ZM8.49742 19.4999C9.00965 19.9037 9.55954 20.3343 10.1168 20.6599C10.6739 20.9854 11.3096 21.25 12 21.25V19.75C11.6904 19.75 11.3261 19.6293 10.8736 19.3648C10.4213 19.1005 9.95208 18.7366 9.42605 18.3219L8.49742 19.4999ZM15.5026 19.4999C16.9292 18.3752 18.7528 17.0866 20.1833 15.4758C21.6395 13.8361 22.75 11.8026 22.75 9.1371H21.25C21.25 11.3345 20.3508 13.0282 19.0617 14.4798C17.7469 15.9603 16.0896 17.1271 14.574 18.3219L15.5026 19.4999ZM22.75 9.1371C22.75 6.42503 21.2153 4.07292 18.9992 3.05996C16.7359 2.02539 13.9015 2.44352 11.4596 4.98053L12.5404 6.02073C14.5983 3.88258 16.7639 3.68748 18.3756 4.42419C20.0346 5.18252 21.25 6.98623 21.25 9.1371H22.75ZM14.574 18.3219C14.0479 18.7366 13.5787 19.1005 13.1264 19.3648C12.6739 19.6293 12.3096 19.75 12 19.75V21.25C12.6904 21.25 13.3261 20.9854 13.8832 20.6599C14.4405 20.3343 14.9903 19.9037 15.5026 19.4999L14.574 18.3219Z"
                                                    class="{{ $message->liked ? 'fill-current' : 'fill-none' }}" stroke="{{ $message->liked ? 'none' : 'currentColor' }}"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endif

                                <div class="relative">
                                @if ($message->is_deleted)
                                    <!-- Deleted media message - show unified style -->
                                    <div
                                        class="flex items-center justify-center py-3 px-4 bg-gray-200/50 dark:bg-gray-700/50 rounded-xl">
                                        <span class="text-gray-500 dark:text-gray-400 text-sm italic">
                                            <x-solar-icon name="ban" class="w-4 h-4 mr-2" />Messaggio eliminato
                                        </span>
                                    </div>
                                @else
                                    @if (preg_match('/\.gif$/i', $message->image_path))
                                        <div class="rounded-xl overflow-hidden mb-2 cursor-pointer"
                                            onclick="openChatLightbox(this)" data-chat-media="true"
                                            data-media-type="gif"
                                            data-media-src="{{ str_starts_with($message->image_path, 'http://') || str_starts_with($message->image_path, 'https://') ? $message->image_path : asset('storage/' . $message->image_path) }}">
                                            <img src="{{ str_starts_with($message->image_path, 'http://') || str_starts_with($message->image_path, 'https://') ? $message->image_path : asset('storage/' . $message->image_path) }}"
                                                alt="GIF"
                                                class="w-full max-w-xs object-cover rounded-xl hover:opacity-90 transition-opacity">
                                        </div>
                                    @else
                                        <div class="rounded-xl overflow-hidden mb-2 cursor-pointer"
                                            onclick="openChatLightbox(this)" data-chat-media="true"
                                            data-media-type="image"
                                            data-media-src="{{ asset('storage/' . $message->image_path) }}">
                                            <img src="{{ asset('storage/' . $message->image_path) }}" alt="Immagine"
                                                class="w-full max-w-xs object-cover rounded-xl hover:opacity-90 transition-opacity">
                                        </div>
                                    @endif

                                    @if ($message->content)
                                        @if ($message->replyTo)
                                            <div
                                                class="mb-2 rounded-xl border border-white/30 bg-black/10 px-2 py-1 text-xs">
                                                @php $replySender = $message->replyTo->sender ?? null; @endphp
                                                <span class="font-semibold inline-flex items-center gap-1">
                                                    {{ optional($replySender?->profile)->username ?? 'Utente' }}
                                                    <x-verified-badge :user="$replySender" size="xs" />
                                                </span>
                                                <p class="truncate opacity-90">
                                                    {{ $message->replyTo->content ?: ($message->replyTo->image_path ? '[Media]' : '[Messaggio]') }}
                                                </p>
                                            </div>
                                        @endif
                                        <p class="leading-relaxed" data-facebook-emoji-render wire:ignore.self
                                            data-facebook-emoji-text="{{ $message->content }}">
                                            {{ $message->content }}</p>
                                    @endif

                                    <!-- Like button in bottom left -->
                                    <div class="flex items-center justify-start gap-2 mt-1">
                                        <button type="button" wire:click="reactToMessage({{ $message->id }})"
                                            class="inline-flex items-center gap-1 text-xs {{ $message->liked ? 'text-pink-500' : 'text-gray-400 hover:text-pink-500' }} transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="{{ $message->liked ? 'currentColor' : 'none' }}">
                                                <path opacity="0.5" d="M12 5.50098L14 7.5004" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                                <path d="M8.96173 18.9109L9.42605 18.3219L8.96173 18.9109ZM12 5.50063L11.4596 6.02073C11.601 6.16763 11.7961 6.25063 12 6.25063C12.2039 6.25063 12.399 6.16763 12.5404 6.02073L12 5.50063ZM15.0383 18.9109L15.5026 19.4999L15.0383 18.9109ZM9.42605 18.3219C7.91039 17.1271 6.25307 15.9603 4.93829 14.4798C3.64922 13.0282 2.75 11.3345 2.75 9.1371H1.25C1.25 11.8026 2.3605 13.8361 3.81672 15.4758C5.24723 17.0866 7.07077 18.3752 8.49742 19.4999L9.42605 18.3219ZM2.75 9.1371C2.75 6.98623 3.96537 5.18252 5.62436 4.42419C7.23607 3.68748 9.40166 3.88258 11.4596 6.02073L12.5404 4.98053C10.0985 2.44352 7.26409 2.02539 5.00076 3.05996C2.78471 4.07292 1.25 6.42503 1.25 9.1371H2.75ZM8.49742 19.4999C9.00965 19.9037 9.55954 20.3343 10.1168 20.6599C10.6739 20.9854 11.3096 21.25 12 21.25V19.75C11.6904 19.75 11.3261 19.6293 10.8736 19.3648C10.4213 19.1005 9.95208 18.7366 9.42605 18.3219L8.49742 19.4999ZM15.5026 19.4999C16.9292 18.3752 18.7528 17.0866 20.1833 15.4758C21.6395 13.8361 22.75 11.8026 22.75 9.1371H21.25C21.25 11.3345 20.3508 13.0282 19.0617 14.4798C17.7469 15.9603 16.0896 17.1271 14.574 18.3219L15.5026 19.4999ZM22.75 9.1371C22.75 6.42503 21.2153 4.07292 18.9992 3.05996C16.7359 2.02539 13.9015 2.44352 11.4596 4.98053L12.5404 6.02073C14.5983 3.88258 16.7639 3.68748 18.3756 4.42419C20.0346 5.18252 21.25 6.98623 21.25 9.1371H22.75ZM14.574 18.3219C14.0479 18.7366 13.5787 19.1005 13.1264 19.3648C12.6739 19.6293 12.3096 19.75 12 19.75V21.25C12.6904 21.25 13.3261 20.9854 13.8832 20.6599C14.4405 20.3343 14.9903 19.9037 15.5026 19.4999L14.574 18.3219Z"
                                                    class="{{ $message->liked ? 'fill-current' : 'fill-none' }}" stroke="{{ $message->liked ? 'none' : 'currentColor' }}"/>
                                            </svg>
                                        </button>
                                        <span
                                            class="text-xs text-gray-400">{{ $message->formatted_created_at }}</span>
                                    </div>
                                @endif
                                </div>
                            </div>
                        @else
                            <!-- Regular messages with background bubble -->
                            <div
                                class="flex items-start gap-2 {{ $message->sender_id === auth()->id() ? 'flex-row' : 'flex-row-reverse' }}">
                                <!-- Message Actions (visible on hover) - hide for deleted messages -->
                                @if (!$message->is_deleted)
                                    <div
                                        class="message-actions flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-all duration-200 mt-1">
                                        <button type="button" wire:click="setReplyToMessage({{ $message->id }})"
                                            class="p-1.5 text-gray-500 dark:text-gray-300 hover:text-blue-500 transition-colors"
                                            title="Rispondi">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4"
                                                viewBox="0 0 24 24" fill="none">
                                                <path d="M9.5 7L4.5 12L9.5 17" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.5" d="M4.5 12L14.5 12C16.1667 12 19.5 13 19.5 17"
                                                    stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </button>
                                        <!-- Edit button -->
                                        @if ($message->sender_id === auth()->id())
                                            <button type="button"
                                                wire:click="setEditingMessage({{ $message->id }}, '{{ addslashes($message->content) }}')"
                                                class="p-1.5 text-gray-500 dark:text-gray-300 hover:text-orange-500 transition-colors"
                                                title="Modifica">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4"
                                                    viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.5" d="M4 22H20" stroke="currentColor"
                                                        stroke-width="1.5" stroke-linecap="round" />
                                                    <path
                                                        d="M14.6296 2.92142L13.8881 3.66293L7.07106 10.4799C6.60933 10.9416 6.37846 11.1725 6.17992 11.4271C5.94571 11.7273 5.74491 12.0522 5.58107 12.396C5.44219 12.6874 5.33894 12.9972 5.13245 13.6167L4.25745 16.2417L4.04356 16.8833C3.94194 17.1882 4.02128 17.5243 4.2485 17.7515C4.47573 17.9787 4.81182 18.0581 5.11667 17.9564L5.75834 17.7426L8.38334 16.8675L8.3834 16.8675C9.00284 16.6611 9.31256 16.5578 9.60398 16.4189C9.94775 16.2551 10.2727 16.0543 10.5729 15.8201C10.8275 15.6215 11.0583 15.3907 11.5201 14.929L11.5201 14.9289L18.3371 8.11195L19.0786 7.37044C20.3071 6.14188 20.3071 4.14999 19.0786 2.92142C17.85 1.69286 15.8581 1.69286 14.6296 2.92142Z"
                                                        stroke="currentColor" stroke-width="1.5" />
                                                    <path opacity="0.5"
                                                        d="M13.8879 3.66406C13.8879 3.66406 13.9806 5.23976 15.3709 6.63008C16.7613 8.0204 18.337 8.11308 18.337 8.11308M5.75821 17.7437L4.25732 16.2428"
                                                        stroke="currentColor" stroke-width="1.5" />
                                                </svg>
                                            </button>
                                            <button type="button" wire:click="deleteMessage({{ $message->id }})"
                                                class="p-1.5 text-gray-500 dark:text-gray-300 hover:text-red-500 transition-colors"
                                                title="Elimina">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none" stroke="currentColor" stroke-width="1.5">
                                                        <path stroke-linecap="round"
                                                            d="M20.5 6h-17m15.333 2.5l-.46 6.9c-.177 2.654-.265 3.981-1.13 4.79s-2.195.81-4.856.81h-.774c-2.66 0-3.99 0-4.856-.81c-.865-.809-.953-2.136-1.13-4.79l-.46-6.9">
                                                        </path>
                                                        <path stroke-linecap="round" d="m9.5 11l.5 5m4.5-5l-.5 5"
                                                            opacity=".5">
                                                        </path>
                                                        <path
                                                            d="M6.5 6h.11a2 2 0 0 0 1.83-1.32l.034-.103l.097-.291c.083-.249.125-.373.18-.479a1.5 1.5 0 0 1 1.094-.788C9.962 3 10.093 3 10.355 3h3.29c.262 0 .393 0 .51.019a1.5 1.5 0 0 1 1.094.788c.055.106.097.23.18.479l.097.291A2 2 0 0 0 17.5 6"
                                                            opacity=".5"></path>
                                                    </g>
                                                </svg>
                                            </button>
                                        @endif
                                        <button type="button" wire:click="reactToMessage({{ $message->id }})"
                                            class="p-1.5 transition-colors {{ $message->liked ? 'text-pink-500' : 'text-gray-500 dark:text-gray-300 hover:text-pink-500' }}"
                                            title="Mi piace">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="{{ $message->liked ? 'currentColor' : 'none' }}">
                                                <path opacity="0.5" d="M12 5.50098L14 7.5004" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                                <path d="M8.96173 18.9109L9.42605 18.3219L8.96173 18.9109ZM12 5.50063L11.4596 6.02073C11.601 6.16763 11.7961 6.25063 12 6.25063C12.2039 6.25063 12.399 6.16763 12.5404 6.02073L12 5.50063ZM15.0383 18.9109L15.5026 19.4999L15.0383 18.9109ZM9.42605 18.3219C7.91039 17.1271 6.25307 15.9603 4.93829 14.4798C3.64922 13.0282 2.75 11.3345 2.75 9.1371H1.25C1.25 11.8026 2.3605 13.8361 3.81672 15.4758C5.24723 17.0866 7.07077 18.3752 8.49742 19.4999L9.42605 18.3219ZM2.75 9.1371C2.75 6.98623 3.96537 5.18252 5.62436 4.42419C7.23607 3.68748 9.40166 3.88258 11.4596 6.02073L12.5404 4.98053C10.0985 2.44352 7.26409 2.02539 5.00076 3.05996C2.78471 4.07292 1.25 6.42503 1.25 9.1371H2.75ZM8.49742 19.4999C9.00965 19.9037 9.55954 20.3343 10.1168 20.6599C10.6739 20.9854 11.3096 21.25 12 21.25V19.75C11.6904 19.75 11.3261 19.6293 10.8736 19.3648C10.4213 19.1005 9.95208 18.7366 9.42605 18.3219L8.49742 19.4999ZM15.5026 19.4999C16.9292 18.3752 18.7528 17.0866 20.1833 15.4758C21.6395 13.8361 22.75 11.8026 22.75 9.1371H21.25C21.25 11.3345 20.3508 13.0282 19.0617 14.4798C17.7469 15.9603 16.0896 17.1271 14.574 18.3219L15.5026 19.4999ZM22.75 9.1371C22.75 6.42503 21.2153 4.07292 18.9992 3.05996C16.7359 2.02539 13.9015 2.44352 11.4596 4.98053L12.5404 6.02073C14.5983 3.88258 16.7639 3.68748 18.3756 4.42419C20.0346 5.18252 21.25 6.98623 21.25 9.1371H22.75ZM14.574 18.3219C14.0479 18.7366 13.5787 19.1005 13.1264 19.3648C12.6739 19.6293 12.3096 19.75 12 19.75V21.25C12.6904 21.25 13.3261 20.9854 13.8832 20.6599C14.4405 20.3343 14.9903 19.9037 15.5026 19.4999L14.574 18.3219Z"
                                                    class="{{ $message->liked ? 'fill-current' : 'fill-none' }}" stroke="{{ $message->liked ? 'none' : 'currentColor' }}"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endif

                                <div
                                    class="{{ $message->sender_id === auth()->id() ? 'bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-3xl rounded-tr-sm' : 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-3xl rounded-tl-sm' }} px-5 py-3 shadow-lg hover:shadow-xl transition-all duration-300 border border-transparent relative {{ $message->sender_id === auth()->id() ? 'border-orange-400/30' : 'border-gray-200 dark:border-gray-700' }}">
                                @if ($message->is_deleted)
                                    <!-- Deleted message - unified style for all types -->
                                    <div
                                        class="flex items-center justify-center py-3 px-4 bg-gray-200/50 dark:bg-gray-700/50 rounded-xl">
                                        <span class="text-gray-500 dark:text-gray-400 text-sm italic">
                                                <x-solar-icon name="ban" class="w-4 h-4 mr-2" />Messaggio eliminato
                                        </span>
                                    </div>
                                @elseif ($message->post_id)
                                    @if ($message->replyTo)
                                        <div
                                            class="mb-2 rounded-xl border {{ $message->sender_id === auth()->id() ? 'border-orange-300/40 bg-orange-400/20' : 'border-gray-300/60 dark:border-gray-600/60 bg-gray-100 dark:bg-gray-700/40' }} px-2 py-1 text-xs">
                                                @php $replySender = $message->replyTo->sender ?? null; @endphp
                                                <span class="font-semibold inline-flex items-center gap-1">
                                                    {{ optional($replySender?->profile)->username ?? 'Utente' }}
                                                    <x-verified-badge :user="$replySender" size="xs" />
                                                </span>
                                            <p class="truncate opacity-90" data-facebook-emoji-render wire:ignore.self
                                                data-facebook-emoji-text="{{ $message->replyTo->content ?: ($message->replyTo->image_path ? '[Media]' : '[Messaggio]') }}">
                                                {{ $message->replyTo->content ?: ($message->replyTo->image_path ? '[Media]' : '[Messaggio]') }}
                                            </p>
                                        </div>
                                    @endif
                                    <div
                                        class="shared-post-preview mb-3 {{ $message->sender_id === auth()->id() ? 'bg-orange-500/20 rounded-xl p-2' : 'bg-gray-100 dark:bg-gray-700/50 rounded-xl p-2' }}">
                                        @if ($message->post && $message->post->image_path)
                                            <div class="relative overflow-hidden rounded-xl mb-2 group/post cursor-pointer"
                                                onclick="window.open('{{ asset('storage/' . $message->post->image_path) }}', '_blank')">
                                                <img src="{{ asset('storage/' . $message->post->image_path) }}"
                                                    alt="Post condiviso"
                                                    class="w-full h-40 object-cover transform group-hover/post:scale-105 transition-transform duration-500">
                                            </div>
                                        @endif
                                        <div class="shared-post-info">
                                            @if ($message->content)
                                                <p class="text-sm mb-2 {{ $message->sender_id === auth()->id() ? 'text-orange-50' : 'text-gray-700 dark:text-gray-300' }}"
                                                    data-facebook-emoji-render wire:ignore.self
                                                    data-facebook-emoji-text="{{ $message->content }}">
                                                    {{ $message->content }}</p>
                                            @endif
                                            <a href="{{ route('posts.show', $message->post_id) }}"
                                                class="inline-flex items-center gap-2 text-xs font-semibold {{ $message->sender_id === auth()->id() ? 'text-orange-100 hover:text-white' : 'text-orange-500 hover:text-orange-600' }} transition-colors">
                                                <x-solar-icon name="external-link" class="w-4 h-4" />
                                                {{ __('ui.view_post') }}
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    @if ($message->replyTo)
                                        <div
                                            class="mb-2 rounded-xl border {{ $message->sender_id === auth()->id() ? 'border-orange-300/40 bg-orange-400/20' : 'border-gray-300/60 dark:border-gray-600/60 bg-gray-100 dark:bg-gray-700/40' }} px-2 py-1 text-xs">
                                                @php $replySender = $message->replyTo->sender ?? null; @endphp
                                                <span class="font-semibold inline-flex items-center gap-1">
                                                    {{ optional($replySender?->profile)->username ?? 'Utente' }}
                                                    <x-verified-badge :user="$replySender" size="xs" />
                                                </span>
                                            <p class="truncate opacity-90" data-facebook-emoji-render wire:ignore.self
                                                data-facebook-emoji-text="{{ $message->replyTo->content ?: ($message->replyTo->image_path ? '[Media]' : '[Messaggio]') }}">
                                                {{ $message->replyTo->content ?: ($message->replyTo->image_path ? '[Media]' : '[Messaggio]') }}
                                            </p>
                                        </div>
                                    @endif
                                    <p class="leading-relaxed" data-facebook-emoji-render wire:ignore.self
                                        data-facebook-emoji-text="{{ $message->content }}">{{ $message->content }}
                                    </p>
                                @endif

                                <div class="flex items-center justify-between gap-2 mt-1">
                                    <!-- Like button in bottom left -->
                                    <button type="button" wire:click="reactToMessage({{ $message->id }})"
                                        class="inline-flex items-center gap-1 text-xs {{ $message->liked ? 'text-pink-300' : ($message->sender_id === auth()->id() ? 'text-orange-200' : 'text-gray-400 hover:text-pink-500') }} transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="{{ $message->liked ? 'currentColor' : 'none' }}">
                                            <path opacity="0.5" d="M12 5.50098L14 7.5004" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                            <path d="M8.96173 18.9109L9.42605 18.3219L8.96173 18.9109ZM12 5.50063L11.4596 6.02073C11.601 6.16763 11.7961 6.25063 12 6.25063C12.2039 6.25063 12.399 6.16763 12.5404 6.02073L12 5.50063ZM15.0383 18.9109L15.5026 19.4999L15.0383 18.9109ZM9.42605 18.3219C7.91039 17.1271 6.25307 15.9603 4.93829 14.4798C3.64922 13.0282 2.75 11.3345 2.75 9.1371H1.25C1.25 11.8026 2.3605 13.8361 3.81672 15.4758C5.24723 17.0866 7.07077 18.3752 8.49742 19.4999L9.42605 18.3219ZM2.75 9.1371C2.75 6.98623 3.96537 5.18252 5.62436 4.42419C7.23607 3.68748 9.40166 3.88258 11.4596 6.02073L12.5404 4.98053C10.0985 2.44352 7.26409 2.02539 5.00076 3.05996C2.78471 4.07292 1.25 6.42503 1.25 9.1371H2.75ZM8.49742 19.4999C9.00965 19.9037 9.55954 20.3343 10.1168 20.6599C10.6739 20.9854 11.3096 21.25 12 21.25V19.75C11.6904 19.75 11.3261 19.6293 10.8736 19.3648C10.4213 19.1005 9.95208 18.7366 9.42605 18.3219L8.49742 19.4999ZM15.5026 19.4999C16.9292 18.3752 18.7528 17.0866 20.1833 15.4758C21.6395 13.8361 22.75 11.8026 22.75 9.1371H21.25C21.25 11.3345 20.3508 13.0282 19.0617 14.4798C17.7469 15.9603 16.0896 17.1271 14.574 18.3219L15.5026 19.4999ZM22.75 9.1371C22.75 6.42503 21.2153 4.07292 18.9992 3.05996C16.7359 2.02539 13.9015 2.44352 11.4596 4.98053L12.5404 6.02073C14.5983 3.88258 16.7639 3.68748 18.3756 4.42419C20.0346 5.18252 21.25 6.98623 21.25 9.1371H22.75ZM14.574 18.3219C14.0479 18.7366 13.5787 19.1005 13.1264 19.3648C12.6739 19.6293 12.3096 19.75 12 19.75V21.25C12.6904 21.25 13.3261 20.9854 13.8832 20.6599C14.4405 20.3343 14.9903 19.9037 15.5026 19.4999L14.574 18.3219Z"
                                                class="{{ $message->liked ? 'fill-current' : 'fill-none' }}" stroke="{{ $message->liked ? 'none' : 'currentColor' }}"/>
                                        </svg>
                                    </button>
                                    <span
                                        class="text-xs {{ $message->sender_id === auth()->id() ? 'text-orange-100' : 'text-gray-400' }}">{{ $message->formatted_created_at }}</span>
                                    @if ($message->sender_id === auth()->id())
                                        <span class="text-xs">
                                            @if ($message->is_read)
                                                <x-solar-icon name="check-double" class="w-4 h-4 text-blue-200" />
                                            @else
                                                <x-solar-icon name="check" class="w-4 h-4 text-orange-200" />
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center h-full py-20">
                    <div class="relative mb-6">
                        <div
                            class="w-24 h-24 bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 rounded-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-orange-500"
                                viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path
                                    d="M6 9a6 6 0 0 1 12 0v3.4c0 .72.22 1.42.64 2.01l.96 1.36c.34.48-.01 1.13-.62 1.13H5.02c-.61 0-.96-.65-.62-1.13l.96-1.36c.42-.6.64-1.29.64-2.01V9Z"
                                    stroke="currentColor" stroke-width="1.5" />
                                <path opacity="0.5" d="M9.5 19a2.5 2.5 0 0 0 5 0" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" />
                                <path opacity="0.5" d="M7.5 4.5h9M7.5 6.5h9" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" />
                                <circle cx="19" cy="5" r="1.5" fill="currentColor" />
                            </svg>
                        </div>
                        <div
                            class="absolute -bottom-2 -right-2 w-8 h-8 bg-gradient-to-r from-orange-500 to-pink-500 rounded-full flex items-center justify-center text-white">
                            <x-solar-icon name="plus" class="w-4 h-4" />
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">{{ __('ui.start_conversation') }}</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-center max-w-sm">
                        @if ($otherUserProfile)
                            {{ __('ui.send_message_to_start', ['username' => $otherUserProfile->username]) }}
                        @else
                            {{ __('ui.start_conversation_to_chat') }}
                        @endif
                    </p>
                </div>
            @endforelse

            <div class="chat-effects absolute inset-0 pointer-events-none overflow-hidden -z-1" wire:ignore>
                @if (in_array($chatBackground, ['valentine', 'easter', 'christmas', 'halloween', 'summer', 'birthday']))
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            setTimeout(() => {
                                @if ($chatBackground == 'valentine')
                                    showValentineHearts();
                                @elseif ($chatBackground == 'easter')
                                    showEasterEffects();
                                @elseif ($chatBackground == 'christmas')
                                    showChristmasEffects();
                                @elseif ($chatBackground == 'halloween')
                                    showHalloweenEffects();
                                @elseif ($chatBackground == 'summer')
                                    showSummerEffects();
                                @elseif ($chatBackground == 'birthday')
                                    showBirthdayEffects();
                                @endif
                            }, 100);
                        });
                    </script>
                @endif
            </div>
        </div>

        <!-- Message Input Form -->
        <form wire:submit="{{ $editingMessageId ? 'saveEditedMessage' : 'sendMessage' }}"
            enctype="multipart/form-data"
            class="p-4 border-t border-gray-200/50 dark:border-gray-800/50 bg-white/50 dark:bg-gray-900/50 backdrop-blur-md relative">
            @csrf

            @if ($editingMessageId)
                <div class="mb-2 flex items-center gap-2 bg-orange-500 text-white px-3 py-1.5 rounded-xl text-sm">
                    <x-solar-icon name="pen" class="w-4 h-4" />
                    <span>{{ __('ui.edit_message') }}</span>
                    <button type="button" wire:click="cancelEdit"
                        class="ml-auto hover:bg-orange-600 rounded-full px-1">
                        <x-solar-icon name="x" class="w-4 h-4" />
                    </button>
                </div>
            @endif
            @if ($replyToMessageId)
                <div
                    class="mb-2 flex items-center gap-2 bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-300 px-3 py-1.5 rounded-xl text-sm border border-blue-200 dark:border-blue-500/30">
                    <x-solar-icon name="reply" class="w-4 h-4" />
                    <span class="truncate">{{ $replyToMessagePreview }}</span>
                    <button type="button" wire:click="clearReplyToMessage"
                        class="ml-auto hover:text-blue-500 rounded-full px-1">
                        <x-solar-icon name="x" class="w-4 h-4" />
                    </button>
                </div>
            @endif

            <div class="flex items-center gap-2 relative">
                <!-- Attachment Button -->
                <div class="relative" wire:ignore>
                    <button type="button"
                        onclick="document.getElementById('attachmentMenu-{{ $otherUserId ?? 'temp' }}').classList.toggle('hidden')"
                        class="text-gray-500 hover:text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-500/10 p-3 rounded-full transition-all duration-300 group">
                        <x-solar-icon name="plus-circle"
                            class="w-5 h-5 group-hover:scale-110 transition-transform" />
                    </button>
                    <div id="attachmentMenu-{{ $otherUserId ?? 'temp' }}"
                        class="absolute bottom-full left-0 mb-2 hidden bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 py-2 min-w-[160px] z-50">
                        <button type="button"
                            onclick="document.getElementById('imageInput-{{ $otherUserId ?? 'temp' }}').click()"
                            class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <x-solar-icon name="image" class="w-5 h-5 text-green-500" />
                            <span>{{ __('ui.add_photo') }}</span>
                        </button>
                        <button type="button" onclick="openGifModal()"
                            class="flex items-center gap-3 w-full px-4 py-2 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4"
                                viewBox="0 0 24 24" fill="none">
                                <path d="M9 16C9.85038 16.6303 10.8846 17 12 17C13.1154 17 14.1496 16.6303 15 16"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                                <ellipse cx="15" cy="10.5" rx="1" ry="1.5"
                                    fill="currentColor" />
                                <ellipse cx="9" cy="10.5" rx="1" ry="1.5"
                                    fill="currentColor" />
                                <path opacity="0.5"
                                    d="M15 22H12C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12V15M15 22C18.866 22 22 18.866 22 15M15 22C15 20.1387 15 19.2081 15.2447 18.4549C15.7393 16.9327 16.9327 15.7393 18.4549 15.2447C19.2081 15 20.1387 15 22 15"
                                    stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <span>{{ __('ui.choose_gif') }}</span>
                        </button>
                    </div>
                </div>

                <!-- Image Preview -->
                @if ($image)
                    <div
                        class="absolute bottom-16 left-4 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-2 max-w-xs z-20">
                        <button type="button" wire:click="$set('image', null)"
                            class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-colors">
                            <x-solar-icon name="x" class="w-4 h-4" />
                        </button>
                        <img src="{{ $image->temporaryUrl() }}" alt="Preview"
                            class="w-24 h-24 object-cover rounded-lg">
                    </div>
                @endif

                <input type="file" wire:model="image" accept="image/*" class="hidden"
                    id="imageInput-{{ $otherUserId ?? 'temp' }}">

                <!-- Input Container -->
                <div class="flex-1 relative" id="emojiInputContainer">
                    <!-- Emoji Button -->
                    <button type="button" id="emojiBtn-{{ $otherUserId ?? 'temp' }}"
                        onclick="toggleEmojiPicker('{{ $otherUserId ?? 'temp' }}')"
                        class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-orange-500 transition-colors z-30">
                    <x-solar-icon name="smile" class="w-5 h-5" />
                    </button>

                    <!-- Emoji Picker Container (Emoji Mart) -->
                    <div id="emojiPickerContainer-{{ $otherUserId ?? 'temp' }}" wire:ignore
                        class="absolute bottom-full left-0 mb-2 hidden z-50">
                    </div>

                    <input type="text" wire:model="content" placeholder="{{ __('ui.type_message_placeholder') }}"
                        data-facebook-emoji-input
                        data-facebook-emoji-placeholder="{{ __('ui.type_message_placeholder') }}"
                        class="w-full pl-12 pr-24 py-4 bg-gray-100/80 dark:bg-gray-800/80 backdrop-blur-sm border-0 rounded-2xl text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500/50 focus:bg-white dark:focus:bg-gray-700 transition-all duration-300"
                        autocomplete="off">

                    <!-- Edit mode buttons -->
                    @if ($editingMessageId)
                        <div class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center gap-1">
                            <button type="button" wire:click="saveEditedMessage"
                                class="p-2 bg-green-500 hover:bg-green-600 text-white rounded-xl transition-all duration-200 hover:scale-110"
                                title="Salva">
                                <x-solar-icon name="check" class="w-4 h-4" />
                            </button>
                            <button type="button" wire:click="cancelEdit"
                                class="p-2 bg-gray-500 hover:bg-gray-600 text-white rounded-xl transition-all duration-200 hover:scale-110"
                                title="Annulla">
                                <x-solar-icon name="x" class="w-4 h-4" />
                            </button>
                        </div>
                    @else
                        <button type="submit"
                            class="absolute right-2 top-1/2 -translate-y-1/2 p-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all duration-300 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24"
                                fill="none">
                                <path d="M4 12.5L20 4L14.5 20L11.5 13L4 12.5Z" fill="currentColor"
                                    fill-opacity="0.2" />
                                <path d="M20 4L11.5 13M11.5 13L14.5 20L20 4ZM11.5 13L4 12.5L20 4" stroke="currentColor"
                                    stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        </form>

        <script>
            // ================== EMOJI MART PICKER ==================
            let emojiPicker = null;
            let currentUserId = '{{ $otherUserId ?? 'temp' }}';

            function toggleEmojiPicker(userId) {
                currentUserId = userId;
                const container = document.getElementById('emojiPickerContainer-' + userId);
                if (!container) return;

                if (container.classList.contains('hidden')) {
                    // Show picker
                    container.classList.remove('hidden');

                    // Create picker if not exists
                    if (!emojiPicker) {
                        const pickerOptions = {
                            onEmojiSelect: (emoji) => {
                                const emojiChar = emoji?.skins?.[0]?.native || emoji?.native || emoji;
                                addEmojiToInput(emojiChar);
                            },
                            theme: 'auto',
                            set: 'facebook',
                            previewPosition: 'none',
                            skinTonePosition: 'none'
                        };

                        // Use the imported Picker from the global object
                        if (window.EmojiMartPicker) {
                            emojiPicker = new window.EmojiMartPicker.Picker(pickerOptions);
                            container.appendChild(emojiPicker);
                        } else if (window.EmojiMart && window.EmojiMart.Picker) {
                            emojiPicker = new window.EmojiMart.Picker(pickerOptions);
                            container.appendChild(emojiPicker);
                        } else {
                            console.error('EmojiMart library not loaded');
                        }
                    }
                } else {
                    container.classList.add('hidden');
                }
            }
            window.toggleEmojiPicker = toggleEmojiPicker;

            function addEmojiToInput(emoji) {
                // Find the input field - try multiple methods
                let input = document.querySelector('input[wire\\:model="content"]');

                // If not found, try finding by placeholder
                if (!input) {
                    input = document.querySelector('input[placeholder*="messaggio"]');
                }

                // If still not found, try by type
                if (!input) {
                    const inputs = document.querySelectorAll('input[type="text"]');
                    for (let i = 0; i < inputs.length; i++) {
                        if (inputs[i].placeholder && inputs[i].placeholder.includes('Scrivi')) {
                            input = inputs[i];
                            break;
                        }
                    }
                }

                if (input) {
                    const start = input.selectionStart || 0;
                    const end = input.selectionEnd || 0;
                    const value = input.value || '';
                    input.value = value.substring(0, start) + emoji + value.substring(end);
                    input.focus();
                    input.setSelectionRange(start + emoji.length, start + emoji.length);

                    // Trigger Livewire update
                    input.dispatchEvent(new Event('input', {
                        bubbles: true,
                        composed: true
                    }));
                } else {
                    console.error('Input field not found for emoji');
                }

                // Keep picker open after emoji selection - DO NOT close it
            }
            window.addEmojiToInput = addEmojiToInput;
        </script>

        <script>
            // Handle emoji-mart picker selection
            document.addEventListener('emoji-select', function(e) {
                const emoji = e.detail.emoji;
                const userId = e.detail.userId;

                // Find the input field
                const input = document.querySelector('input[wire\:model="content"]');
                if (input) {
                    const start = input.selectionStart || 0;
                    const end = input.selectionEnd || 0;
                    const value = input.value;
                    input.value = value.substring(0, start) + emoji + value.substring(end);
                    input.focus();
                    input.setSelectionRange(start + emoji.length, start + emoji.length);
                    // Trigger Livewire update
                    input.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }

                // Close picker after selection
                const container = document.getElementById('emojiPickerContainer-' + userId);
                if (container) {
                    container.classList.add('hidden');
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                if (typeof initGifPicker === 'function') setTimeout(initGifPicker, 100);
                document.addEventListener('click', function(event) {
                    // Close emoji picker when clicking outside
                    const emojiContainer = document.getElementById(
                        'emojiPickerContainer-{{ $otherUserId ?? 'temp' }}');
                    const emojiBtn = document.getElementById('emojiBtn-{{ $otherUserId ?? 'temp' }}');
                    if (emojiContainer && !emojiContainer.classList.contains('hidden')) {
                        if (!event.target.closest('#emojiPickerContainer-{{ $otherUserId ?? 'temp' }}') &&
                            !event.target.closest('#emojiBtn-{{ $otherUserId ?? 'temp' }}')) {
                            emojiContainer.classList.add('hidden');
                        }
                    }
                    // Close chat options menu when clicking outside
                    if (!event.target.closest('#chatOptionsMenu') && !event.target.closest(
                            '[data-chat-options-trigger]')) {
                        const menu = document.getElementById('chatOptionsMenu');
                        if (menu && !menu.classList.contains('hidden')) {
                            menu.classList.add('hidden');
                        }
                    }
                    // Close attachment menu when clicking outside
                    const attachmentMenu = document.getElementById(
                        'attachmentMenu-{{ $otherUserId ?? 'temp' }}');
                    if (attachmentMenu && !attachmentMenu.classList.contains('hidden')) {
                        if (!event.target.closest('#attachmentMenu-{{ $otherUserId ?? 'temp' }}') &&
                            !event.target.closest('[onclick*="attachmentMenu"]')) {
                            attachmentMenu.classList.add('hidden');
                        }
                    }
                });
            });

            function showValentineHearts() {
                const container = document.querySelector('.chat-effects');
                if (!container) return;

                container.className = 'chat-effects absolute inset-0 pointer-events-none overflow-hidden valentine-effect';

                container.innerHTML = '';

                const icons = ['fa-heart', 'fa-heart', 'fa-heart', 'fa-heart', 'fa-star', 'fa-heart'];
                const colors = ['#f43f5e', '#fb7185', '#fda4af', '#f9a8d4', '#f472b6', '#e879f9'];
                const numberOfElements = 30;

                for (let i = 0; i < numberOfElements; i++) {
                    const element = document.createElement('i');
                    element.classList.add('fas', icons[i % icons.length]);

                    element.style.color = colors[i % colors.length];
                    element.style.left = Math.random() * 100 + '%';
                    element.style.top = (Math.random() * 80 + 10) + '%';
                    element.style.animationDuration = (3 + Math.random() * 3) + 's';
                    element.style.animationDelay = (Math.random() * 2) + 's';
                    element.style.fontSize = (1.2 + Math.random() * 1) + 'rem';

                    container.appendChild(element);
                }
            }
            window.showValentineHearts = showValentineHearts;

            function showEasterEffects() {
                const container = document.querySelector('.chat-effects');
                if (!container) return;

                container.className = 'chat-effects absolute inset-0 pointer-events-none overflow-hidden easter-effect';

                container.innerHTML = '';

                const easterIcons = ['fa-star', 'fa-heart', 'fa-gift', 'fa-sun', 'fa-star', 'fa-gift', 'fa-heart'];
                const colors = ['#a5d6a7', '#c5e1a5', '#fff59d', '#f48fb1', '#ce93d8', '#b39ddb', '#ffcc80'];
                const numberOfElements = 25;

                for (let i = 0; i < numberOfElements; i++) {
                    const element = document.createElement('i');
                    element.classList.add('fas', easterIcons[i % easterIcons.length]);

                    element.style.color = colors[i % colors.length];
                    element.style.left = Math.random() * 100 + '%';
                    element.style.top = (Math.random() * 80 + 10) + '%';
                    element.style.animationDuration = (2.5 + Math.random() * 2.5) + 's';
                    element.style.animationDelay = (Math.random() * 1.5) + 's';
                    element.style.fontSize = (1.5 + Math.random() * 1) + 'rem';

                    container.appendChild(element);
                }
            }
            window.showEasterEffects = showEasterEffects;

            function showChristmasEffects() {
                const container = document.querySelector('.chat-effects');
                if (!container) return;

                container.className = 'chat-effects absolute inset-0 pointer-events-none overflow-hidden christmas-effect';

                container.innerHTML = '';

                const icons = ['fa-star', 'fa-star', 'fa-gift', 'fa-gift', 'fa-star', 'fa-heart'];
                const colors = ['#ffffff', '#a5f3fc', '#4ade80', '#f472b6', '#fbbf24', '#ef4444'];
                const numberOfElements = 30;

                for (let i = 0; i < numberOfElements; i++) {
                    const element = document.createElement('i');
                    element.classList.add('fas', icons[i % icons.length]);

                    element.style.color = colors[i % colors.length];
                    element.style.left = Math.random() * 100 + '%';
                    element.style.top = (Math.random() * 80 + 10) + '%';
                    element.style.animationDuration = (4 + Math.random() * 4) + 's';
                    element.style.animationDelay = (Math.random() * 2) + 's';
                    element.style.fontSize = (1 + Math.random() * 1.2) + 'rem';

                    container.appendChild(element);
                }
            }
            window.showChristmasEffects = showChristmasEffects;

            function showHalloweenEffects() {
                const container = document.querySelector('.chat-effects');
                if (!container) return;

                container.className = 'chat-effects absolute inset-0 pointer-events-none overflow-hidden halloween-effect';

                container.innerHTML = '';

                const icons = ['fa-moon', 'fa-star', 'fa-moon', 'fa-heart', 'fa-moon', 'fa-star'];
                const colors = ['#fb923c', '#f97316', '#a78bfa', '#c084fc', '#fbbf24', '#d946ef'];
                const numberOfElements = 25;

                for (let i = 0; i < numberOfElements; i++) {
                    const element = document.createElement('i');
                    element.classList.add('fas', icons[i % icons.length]);

                    element.style.color = colors[i % colors.length];
                    element.style.left = Math.random() * 100 + '%';
                    element.style.top = (Math.random() * 80 + 10) + '%';
                    element.style.animationDuration = (3 + Math.random() * 3) + 's';
                    element.style.animationDelay = (Math.random() * 1.5) + 's';
                    element.style.fontSize = (1.3 + Math.random() * 1) + 'rem';

                    container.appendChild(element);
                }
            }
            window.showHalloweenEffects = showHalloweenEffects;

            function showSummerEffects() {
                const container = document.querySelector('.chat-effects');
                if (!container) return;

                container.className = 'chat-effects absolute inset-0 pointer-events-none overflow-hidden summer-effect';

                container.innerHTML = '';

                const icons = ['fa-sun', 'fa-sun', 'fa-star', 'fa-heart', 'fa-gift', 'fa-sun'];
                const colors = ['#facc15', '#22d3ee', '#f472b6', '#60a5fa', '#fb923c', '#34d399'];
                const numberOfElements = 25;

                for (let i = 0; i < numberOfElements; i++) {
                    const element = document.createElement('i');
                    element.classList.add('fas', icons[i % icons.length]);

                    element.style.color = colors[i % colors.length];
                    element.style.left = Math.random() * 100 + '%';
                    element.style.top = (Math.random() * 80 + 10) + '%';
                    element.style.animationDuration = (2.5 + Math.random() * 2.5) + 's';
                    element.style.animationDelay = (Math.random() * 1.5) + 's';
                    element.style.fontSize = (1.3 + Math.random() * 1) + 'rem';

                    container.appendChild(element);
                }
            }
            window.showSummerEffects = showSummerEffects;

            function showBirthdayEffects() {
                const container = document.querySelector('.chat-effects');
                if (!container) return;

                container.className = 'chat-effects absolute inset-0 pointer-events-none overflow-hidden birthday-effect';

                container.innerHTML = '';

                const icons = ['fa-gift', 'fa-star', 'fa-heart', 'fa-star', 'fa-gift', 'fa-sun'];
                const colors = ['#f472b6', '#fbbf24', '#a78bfa', '#fb923c', '#22c55e', '#60a5fa'];
                const numberOfElements = 30;

                for (let i = 0; i < numberOfElements; i++) {
                    const element = document.createElement('i');
                    element.classList.add('fas', icons[i % icons.length]);

                    element.style.color = colors[i % colors.length];
                    element.style.left = Math.random() * 100 + '%';
                    element.style.top = (Math.random() * 80 + 10) + '%';
                    element.style.animationDuration = (2 + Math.random() * 2) + 's';
                    element.style.animationDelay = (Math.random() * 1) + 's';
                    element.style.fontSize = (1.2 + Math.random() * 1) + 'rem';

                    container.appendChild(element);
                }
            }
            window.showBirthdayEffects = showBirthdayEffects;

            function clearEffects() {
                const container = document.querySelector('.chat-effects');
                if (container) {
                    container.innerHTML = '';
                    container.className = 'chat-effects absolute inset-0 pointer-events-none overflow-hidden';
                }
            }
            window.clearEffects = clearEffects;

            function clearHearts() {
                clearEffects();
            }
            window.clearHearts = clearHearts;

            document.addEventListener('livewire:before', function() {
                const emojiPicker = document.getElementById('emojiPickerContainer-{{ $otherUserId ?? 'temp' }}');
                if (emojiPicker && !emojiPicker.classList.contains('hidden')) {
                    sessionStorage.setItem('chat_emojiPicker_open', 'true');
                }

                const chatMenu = document.getElementById('chatOptionsMenu');
                if (chatMenu && !chatMenu.classList.contains('hidden')) {
                    sessionStorage.setItem('chat_optionsMenu_open', 'true');
                }

                // Salva stato attachment menu
                const attachmentMenu = document.getElementById('attachmentMenu-{{ $otherUserId ?? 'temp' }}');
                if (attachmentMenu && !attachmentMenu.classList.contains('hidden')) {
                    sessionStorage.setItem('chat_attachmentMenu_open', 'true');
                }

                // Salva tipo effetto se presente
                const effectsContainer = document.querySelector('.chat-effects');
                if (effectsContainer) {
                    const classList = effectsContainer.classList;
                    if (classList.contains('valentine-effect')) sessionStorage.setItem('chat_effect_type', 'valentine');
                    else if (classList.contains('easter-effect')) sessionStorage.setItem('chat_effect_type', 'easter');
                    else if (classList.contains('christmas-effect')) sessionStorage.setItem('chat_effect_type',
                        'christmas');
                    else if (classList.contains('halloween-effect')) sessionStorage.setItem('chat_effect_type',
                        'halloween');
                    else if (classList.contains('summer-effect')) sessionStorage.setItem('chat_effect_type', 'summer');
                    else if (classList.contains('birthday-effect')) sessionStorage.setItem('chat_effect_type',
                        'birthday');
                }
            });

            function hydrateChatEmojis() {
                if (!window.facebookEmoji?.init) return;
                const messagesContainer = document.getElementById('messagesContainer');
                if (messagesContainer) {
                    window.facebookEmoji.init(messagesContainer);
                }
                const emojiInputContainer = document.getElementById('emojiInputContainer');
                if (emojiInputContainer) {
                    window.facebookEmoji.init(emojiInputContainer);
                }
            }
            let emojiHydrationRaf = null;
            function scheduleEmojiHydration() {
                if (emojiHydrationRaf) return;
                emojiHydrationRaf = requestAnimationFrame(() => {
                    emojiHydrationRaf = null;
                    setTimeout(hydrateChatEmojis, 0);
                });
            }
            function startEmojiObserver() {
                const messagesContainer = document.getElementById('messagesContainer');
                const emojiInputContainer = document.getElementById('emojiInputContainer');
                if (!messagesContainer && !emojiInputContainer) return;

                if (window.__chatEmojiObserver) {
                    window.__chatEmojiObserver.disconnect();
                    window.__chatEmojiObserver = null;
                }

                const observer = new MutationObserver(() => {
                    scheduleEmojiHydration();
                });

                const config = {
                    childList: true,
                    subtree: true,
                    characterData: true,
                    attributes: true,
                    attributeFilter: ['data-facebook-emoji-text'],
                };

                if (messagesContainer) observer.observe(messagesContainer, config);
                if (emojiInputContainer) observer.observe(emojiInputContainer, config);

                window.__chatEmojiObserver = observer;
            }

            // Ripristina lo stato dei popup e degli effetti dopo l'aggiornamento Livewire
            document.addEventListener('livewire:updated', function() {
                setTimeout(function() {
                    // Ripristina emoji picker
                    if (sessionStorage.getItem('chat_emojiPicker_open') === 'true') {
                        const emojiPicker = document.getElementById(
                            'emojiPickerContainer-{{ $otherUserId ?? 'temp' }}');
                        if (emojiPicker) {
                            emojiPicker.classList.remove('hidden');
                        }
                        sessionStorage.removeItem('chat_emojiPicker_open');
                    }

                    // Ripristina chat options menu
                    if (sessionStorage.getItem('chat_optionsMenu_open') === 'true') {
                        const chatMenu = document.getElementById('chatOptionsMenu');
                        if (chatMenu) {
                            chatMenu.classList.remove('hidden');
                        }
                        sessionStorage.removeItem('chat_optionsMenu_open');
                    }

                    // Ripristina attachment menu
                    if (sessionStorage.getItem('chat_attachmentMenu_open') === 'true') {
                        const attachmentMenu = document.getElementById(
                            'attachmentMenu-{{ $otherUserId ?? 'temp' }}');
                        if (attachmentMenu) {
                            attachmentMenu.classList.remove('hidden');
                        }
                        sessionStorage.removeItem('chat_attachmentMenu_open');
                    }

                    // Ripristina effetti se presenti
                    const effectType = sessionStorage.getItem('chat_effect_type');
                    if (effectType) {
                        if (effectType === 'valentine') showValentineHearts();
                        else if (effectType === 'easter') showEasterEffects();
                        else if (effectType === 'christmas') showChristmasEffects();
                        else if (effectType === 'halloween') showHalloweenEffects();
                        else if (effectType === 'summer') showSummerEffects();
                        else if (effectType === 'birthday') showBirthdayEffects();
                        sessionStorage.removeItem('chat_effect_type');
                    }

                    // Keep Facebook-style emoji rendering stable after Livewire polls/updates.
                    scheduleEmojiHydration();
                }, 100);
            });

            document.addEventListener('livewire:init', () => {
                Livewire.on('messageSent', () => {
                    const container = document.querySelector('.chat-effects');
                    const background = '{{ $chatBackground }}';
                    if (container && container.querySelectorAll('i').length === 0) {
                        if (background === 'valentine') {
                            showValentineHearts();
                        } else if (background === 'easter') {
                            showEasterEffects();
                        } else if (background === 'christmas') {
                            showChristmasEffects();
                        } else if (background === 'halloween') {
                            showHalloweenEffects();
                        } else if (background === 'summer') {
                            showSummerEffects();
                        } else if (background === 'birthday') {
                            showBirthdayEffects();
                        }
                    }
                    scheduleEmojiHydration();
                });
            });

            document.addEventListener('DOMContentLoaded', () => {
                scheduleEmojiHydration();
                startEmojiObserver();
            });

            document.addEventListener('livewire:init', () => {
                if (window.Livewire?.hook) {
                    Livewire.hook('message.processed', () => {
                        scheduleEmojiHydration();
                        startEmojiObserver();
                    });
                }
            });
        </script>
    </div>
</div>
