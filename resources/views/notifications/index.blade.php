<x-layout title="{{ __('ui.notifications') }}">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('ui.notifications') }}</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-1">{{ __('ui.notifications_subtitle') }}</p>
    </div>

    {{-- Stats Cards --}}
    @php
        $totalCount = $notifications->total();
        $unreadCount = $notifications->where('is_read', false)->count();
    @endphp
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div
            class="bg-gradient-to-br from-orange-500 to-pink-500 rounded-2xl p-4 text-white shadow-lg shadow-orange-500/20">
            <p class="text-3xl font-bold">{{ $totalCount }}</p>
            <p class="text-sm opacity-90">{{ __('ui.total') }}</p>
        </div>
        <div class="bg-gradient-to-br from-gray-500 to-gray-600 rounded-2xl p-4 text-white shadow-lg shadow-gray-500/20">
            <p class="text-3xl font-bold">{{ $unreadCount }}</p>
            <p class="text-sm opacity-90">{{ __('ui.unread') }}</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm overflow-hidden">
        {{-- Filter Tabs --}}
        <div class="flex border-b border-gray-200 dark:border-gray-800 overflow-x-auto">
            <a href="{{ route('notifications') }}"
                class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-semibold border-b-2 transition-colors whitespace-nowrap
                {{ !request('type') ? 'border-orange-500 text-orange-500 -mb-px' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                <i class="fas fa-bell"></i>
                {{ __('ui.all') }}
            </a>
            <a href="{{ route('notifications', ['type' => 'like']) }}"
                class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-semibold border-b-2 transition-colors whitespace-nowrap
                {{ request('type') === 'like' ? 'border-pink-500 text-pink-500 -mb-px' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                <i class="fas fa-heart text-pink-500"></i>
                {{ __('ui.likes') }}
            </a>
            <a href="{{ route('notifications', ['type' => 'comment']) }}"
                class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-semibold border-b-2 transition-colors whitespace-nowrap
                {{ request('type') === 'comment' ? 'border-blue-500 text-blue-500 -mb-px' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                <i class="fas fa-comment text-blue-500"></i>
                {{ __('ui.comments') }}
            </a>
            <a href="{{ route('notifications', ['type' => 'follow']) }}"
                class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-semibold border-b-2 transition-colors whitespace-nowrap
                {{ request('type') === 'follow' ? 'border-green-500 text-green-500 -mb-px' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                <i class="fas fa-user-plus text-green-500"></i>
                {{ __('ui.follows') }}
            </a>
            <a href="{{ route('notifications', ['type' => 'follow_request']) }}"
                class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-semibold border-b-2 transition-colors whitespace-nowrap
                {{ request('type') === 'follow_request' ? 'border-orange-500 text-orange-500 -mb-px' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                <i class="fas fa-user-clock text-orange-500"></i>
                {{ __('ui.requests') }}
            </a>
            <a href="{{ route('notifications', ['type' => 'mention']) }}"
                class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-semibold border-b-2 transition-colors whitespace-nowrap
                {{ request('type') === 'mention' ? 'border-purple-500 text-purple-500 -mb-px' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                <i class="fas fa-at text-purple-500"></i>
                {{ __('ui.mentions') }}
            </a>
            <a href="{{ route('notifications', ['type' => 'report_status']) }}"
                class="flex items-center justify-center gap-2 px-6 py-4 text-sm font-semibold border-b-2 transition-colors whitespace-nowrap
                {{ request('type') === 'report_status' ? 'border-orange-500 text-orange-500 -mb-px' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                <i class="fas fa-flag text-orange-500"></i>
                {{ __('ui.reports') }}
            </a>
        </div>

        {{-- Notifications List --}}
        <div class="divide-y divide-gray-100 dark:divide-gray-800">
            @forelse($notifications as $notification)
                <a href="{{ $notification->link }}"
                    class="flex items-start gap-4 p-4 hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-all cursor-pointer {{ !$notification->is_read ? 'bg-orange-50/30 dark:bg-orange-900/10' : '' }}">
                    <div class="relative flex-shrink-0">
                        @if ($notification->fromUser)
                            <img src="{{ asset('storage/' . $notification->fromUser->profile->avatar) }}"
                                alt="{{ $notification->fromUser->name }}"
                                class="w-14 h-14 rounded-full object-cover border-2 {{ !$notification->is_read ? 'border-orange-400' : 'border-gray-200 dark:border-gray-700' }} shadow-sm">
                        @else
                            <div
                                class="w-14 h-14 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 flex items-center justify-center">
                                <i class="fas fa-user text-gray-500 text-xl"></i>
                            </div>
                        @endif

                        <div
                            class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full border-2 border-white dark:border-gray-900 flex items-center justify-center shadow-md
                            @switch($notification->type)
                                @case('like')
                                    bg-pink-500
                                @break
                                @case('comment')
                                    bg-blue-500
                                @break
                                @case('follow')
                                    bg-green-500
                                @break
                                @case('follow_request')
                                    bg-orange-500
                                @break
                                @case('follow_accepted')
                                    bg-emerald-500
                                @break
                                @case('follow_rejected')
                                    bg-red-500
                                @break
                                @case('mention')
                                    bg-purple-500
                                @break
                                @case('share')
                                    bg-orange-500
                                @break
                                @case('report_status')
                                    bg-orange-600
                                @break
                                @case('story_reply')
                                    bg-indigo-500
                                @break
                                @case('story_like')
                                    bg-rose-500
                                @break
                                @default
                                    bg-gray-500
                            @endswitch
                            ">
                            @switch($notification->type)
                                @case('like')
                                    <i class="fas fa-heart text-white text-[10px]"></i>
                                @break
                                @case('comment')
                                    <i class="fas fa-comment text-white text-[10px]"></i>
                                @break
                                @case('follow')
                                    <i class="fas fa-user-plus text-white text-[10px]"></i>
                                @break
                                @case('follow_request')
                                    <i class="fas fa-user-clock text-white text-[10px]"></i>
                                @break
                                @case('follow_accepted')
                                    <i class="fas fa-check text-white text-[10px]"></i>
                                @break
                                @case('follow_rejected')
                                    <i class="fas fa-times text-white text-[10px]"></i>
                                @break
                                @case('mention')
                                    <i class="fas fa-at text-white text-[10px]"></i>
                                @break
                                @case('share')
                                    <i class="fas fa-retweet text-white text-[10px]"></i>
                                @break
                                @case('report_status')
                                    <i class="fas fa-flag text-white text-[10px]"></i>
                                @break
                                @case('story_reply')
                                    <i class="fas fa-reply text-white text-[10px]"></i>
                                @break
                                @case('story_like')
                                    <i class="fas fa-heart text-white text-[10px]"></i>
                                @break
                                @default
                                    <i class="fas fa-bell text-white text-[10px]"></i>
                            @endswitch
                        </div>

                        @if (!$notification->is_read)
                            <span
                                class="absolute -top-1 -left-1 w-4 h-4 bg-orange-500 rounded-full border-2 border-white dark:border-gray-900"></span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0 py-2">
                        <p class="text-sm text-gray-900 dark:text-white leading-relaxed">
                            @if ($notification->fromUser)
                                <span
                                    class="font-semibold">{{ $notification->fromUser->profile->name ?? $notification->fromUser->email }}</span>
                            @endif
                            {{ str_replace(['\n', '\r', '\r\n'], '<br>', e($notification->message)) }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            <i class="fas fa-clock mr-1"></i>
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </div>
                    @if ($notification->type === 'follow_request' && $notification->fromUser)
                        <div class="flex flex-col gap-2 py-2">
                            <form action="{{ route('follow.accept', $notification->fromUser->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-full text-xs font-semibold hover:from-green-600 hover:to-emerald-600 transition-all">
                                    <i class="fas fa-check mr-1"></i>{{ __('ui.accept') }}
                                </button>
                            </form>
                            <form action="{{ route('follow.reject', $notification->fromUser->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-full text-xs font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                    <i class="fas fa-times mr-1"></i>{{ __('ui.remove') }}
                                </button>
                            </form>
                        </div>
                    @elseif ($notification->post)
                        @if ($notification->post->image_path)
                            <img src="{{ asset('storage/' . $notification->post->image_path) }}" alt="Post"
                                class="w-14 h-14 rounded-xl object-cover shadow-md flex-shrink-0">
                        @endif
                    @endif
                </a>
                @empty
                    <div class="relative p-12 text-center overflow-hidden">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-orange-50/50 to-pink-50/50 dark:from-orange-900/10 dark:to-pink-900/10">
                        </div>
                        <div class="relative">
                            <div
                                class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 rounded-full flex items-center justify-center">
                                <i class="fas fa-bell-slash text-4xl text-gray-400"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.no_notifications') }}</h3>
                            <p class="text-gray-500 dark:text-gray-400 max-w-md mx-auto">
                                {{ __('ui.no_notifications_desc') }}
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($notifications->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </x-layout>
