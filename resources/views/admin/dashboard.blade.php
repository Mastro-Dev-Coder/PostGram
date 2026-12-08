<x-admin-layout title="Dashboard">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                    <i class="fas fa-users text-blue-500 text-xl"></i>
                </div>
                <span class="text-green-500 text-sm font-semibold"><i
                        class="fas fa-plus mr-1"></i>{{ $stats['new_users_today'] }} {{ __('ui.today') }}</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_users'] }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.total_users') }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                    <i class="fas fa-images text-orange-500 text-xl"></i>
                </div>
                <span class="text-green-500 text-sm font-semibold"><i
                        class="fas fa-plus mr-1"></i>{{ $stats['new_posts_today'] }} {{ __('ui.today') }}</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_posts'] }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.total_posts') }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                    <i class="fas fa-comments text-green-500 text-xl"></i>
                </div>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_comments'] }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.total_comments') }}</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                    <i class="fas fa-flag text-red-500 text-xl"></i>
                </div>
                @if ($stats['total_reports'] > 0)
                    <span class="text-red-500 text-sm font-semibold animate-pulse"><i
                            class="fas fa-exclamation-circle mr-1"></i>{{ __('ui.active') }}</span>
                @endif
            </div>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total_reports'] }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('ui.reports_pending') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.recent_users') }}</h3>
                <a href="{{ route('admin.users') }}"
                    class="text-orange-500 hover:text-orange-600 text-sm">{{ __('ui.see_all') }} <i
                        class="fas fa-arrow-right ml-1"></i></a>
            </div>
            <div class="space-y-4">
                @forelse($recent_users as $user)
                    <div
                        class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}"
                            class="w-12 h-12 rounded-full object-cover">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ $user->email }}</p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span>
                            @if ($user->is_admin)
                                <span class="block text-xs text-orange-500 font-medium">{{ __('ui.admin') }}</span>
                            @endif
                        </div>
                        <a href="{{ route('admin.users.show', $user->id) }}"
                            class="p-2 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-lg"><i
                                class="fas fa-chevron-right text-gray-400"></i></a>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">{{ __('ui.no_users_yet') }}</p>
                @endforelse
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.recent_posts') }}</h3>
                <a href="{{ route('admin.posts') }}"
                    class="text-orange-500 hover:text-orange-600 text-sm">{{ __('ui.see_all') }}
                    <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            <div class="space-y-4">
                @forelse($recent_posts as $post)
                    <div
                        class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        @if ($post->image_type === 'video')
                            <video src="{{ asset('storage/' . $post->image_path) }}"
                                class="w-12 h-12 rounded-lg object-cover" muted></video>
                        @else
                            <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
                                class="w-12 h-12 rounded-lg object-cover">
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900 dark:text-white truncate">{{ $post->user->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                {!! $post->caption_with_mentions ?: __('ui.no_caption') !!}</p>
                        </div>
                        <div class="flex items-center gap-3 text-sm text-gray-500">
                            <span><i class="fas fa-heart text-red-500 mr-1"></i>{{ $post->likes_count }}</span>
                            <span><i class="fas fa-comment text-blue-500 mr-1"></i>{{ $post->comments_count }}</span>
                        </div>
                        <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="hidden"
                            id="delete-form-{{ $post->id }}">@csrf @method('DELETE')</form>
                        <button
                            onclick="if(confirm('{{ __('ui.are_you_sure') }}')) { document.getElementById('delete-form-{{ $post->id }}').submit(); }"
                            class="p-2 hover:bg-red-100 dark:hover:bg-red-900/30 rounded-lg text-red-500"><i
                                class="fas fa-trash"></i></button>
                    </div>
                @empty
                    <p class="text-center text-gray-500 py-8">{{ __('ui.no_posts_yet') }}</p>
                @endforelse
            </div>
        </div>
    </div>

    @if ($pending_reports->count() > 0)
        <div class="mt-6 bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-red-100 dark:bg-red-900/30 flex items-center justify-center"><i
                            class="fas fa-flag text-red-500"></i></div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.reports_to_manage') }}
                    </h3>
                </div>
                <a href="{{ route('admin.reports') }}"
                    class="text-orange-500 hover:text-orange-600 text-sm">{{ __('ui.see_all') }}
                    <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-sm text-gray-500 border-b dark:border-gray-700">
                            <th class="pb-3 font-medium">{{ __('ui.reported_by') }}</th>
                            <th class="pb-3 font-medium">{{ __('ui.reported_user') }}</th>
                            <th class="pb-3 font-medium">{{ __('ui.reason') }}</th>
                            <th class="pb-3 font-medium">{{ __('ui.date') }}</th>
                            <th class="pb-3 font-medium text-right">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($pending_reports as $report)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 rounded-lg">
                                <td class="py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $report->reporter->profile->avatar) }}"
                                            alt="{{ $report->reporter->name }}"
                                            class="w-8 h-8 rounded-full object-cover">
                                        <span
                                            class="font-medium text-gray-900 dark:text-white">{{ $report->reporter->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $report->reportedUser->profile->avatar) }}"
                                            alt="{{ $report->reportedUser->name }}"
                                            class="w-8 h-8 rounded-full object-cover">
                                        <span
                                            class="font-medium text-gray-900 dark:text-white">{{ $report->reportedUser->name }}</span>
                                    </div>
                                </td>
                                <td class="py-4 text-gray-600 dark:text-gray-300 max-w-xs truncate">
                                    {{ $report->reason }}</td>
                                <td class="py-4 text-gray-500 text-sm">{{ $report->created_at->diffForHumans() }}</td>
                                <td class="py-4 text-right"><a href="{{ route('admin.reports') }}"
                                        class="px-3 py-1 bg-orange-500 hover:bg-orange-600 text-white text-sm rounded-lg transition-colors">{{ __('ui.manage') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-6 bg-gradient-to-r from-orange-500 to-pink-500 rounded-2xl p-6 text-white">
        <h3 class="text-lg font-bold mb-4">{{ __('ui.quick_actions') }}</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.users') }}"
                class="flex flex-col items-center gap-2 p-4 bg-white/20 hover:bg-white/30 rounded-xl transition-colors"><i
                    class="fas fa-user-plus text-2xl"></i><span
                    class="text-sm font-medium">{{ __('ui.new_user') }}</span></a>
            <a href="{{ route('admin.stats') }}"
                class="flex flex-col items-center gap-2 p-4 bg-white/20 hover:bg-white/30 rounded-xl transition-colors"><i
                    class="fas fa-chart-line text-2xl"></i><span
                    class="text-sm font-medium">{{ __('ui.stats') }}</span></a>
            <a href="{{ route('admin.reports') }}"
                class="flex flex-col items-center gap-2 p-4 bg-white/20 hover:bg-white/30 rounded-xl transition-colors"><i
                    class="fas fa-shield-alt text-2xl"></i><span
                    class="text-sm font-medium">{{ __('ui.moderation') }}</span></a>
            <a href="{{ route('admin.settings') }}"
                class="flex flex-col items-center gap-2 p-4 bg-white/20 hover:bg-white/30 rounded-xl transition-colors"><i
                    class="fas fa-cogs text-2xl"></i><span
                    class="text-sm font-medium">{{ __('ui.settings') }}</span></a>
        </div>
    </div>
</x-admin-layout>
