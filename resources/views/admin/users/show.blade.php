<x-admin-layout title="{{ $user->name }}">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.users') }}" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">
            <i class="fas fa-arrow-left text-gray-500"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.user_details') }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- User Info -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <div class="text-center mb-6">
                <img src="{{ asset('storage/' . $user->profile->avatar) }}"
                    alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover mx-auto mb-4">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white inline-flex items-center gap-1">
                    {{ $user->name }}
                    <x-verified-badge :user="$user" size="xs" />
                </h2>
                <p class="text-gray-500 inline-flex items-center gap-1">
                    @ {{ $user->profile->username ?? 'N/A' }}
                    <x-verified-badge :user="$user" size="xs" />
                </p>
                @if ($user->is_admin)
                    <span
                        class="inline-flex items-center gap-1 px-3 py-1 bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 text-sm rounded-full mt-2">
                        <i class="fas fa-shield-alt"></i> {{ __('ui.admin') }}
                    </span>
                @endif
            </div>

            <div class="space-y-4">
                <div class="flex justify-between py-2 border-b dark:border-gray-700">
                    <span class="text-gray-500">{{ __('ui.email') }}</span>
                    <span class="text-gray-900 dark:text-white">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between py-2 border-b dark:border-gray-700">
                    <span class="text-gray-500">{{ __('ui.registered') }}</span>
                    <span class="text-gray-900 dark:text-white">{{ $user->created_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex justify-between py-2 border-b dark:border-gray-700">
                    <span class="text-gray-500">{{ __('ui.posts') }}</span>
                    <span class="text-gray-900 dark:text-white">{{ $user->posts->count() }}</span>
                </div>
                <div class="flex justify-between py-2 border-b dark:border-gray-700">
                    <span class="text-gray-500">{{ __('ui.followers') }}</span>
                    <span class="text-gray-900 dark:text-white">{{ $user->followers->count() }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-gray-500">{{ __('ui.following') }}</span>
                    <span class="text-gray-900 dark:text-white">{{ $user->following->count() }}</span>
                </div>
            </div>

            @if ($user->profile->bio)
                <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <p class="text-sm text-gray-600 dark:text-gray-300">{{ $user->profile->bio }}</p>
                </div>
            @endif
        </div>

        <!-- User Posts -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.user_posts') }}</h3>
            @if ($user->posts->count() > 0)
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($user->posts->take(12) as $post)
                        <a href="{{ route('posts.show', $post->id) }}"
                            class="relative aspect-square overflow-hidden rounded-lg group">
                            @if ($post->image_type === 'video')
                                <video src="{{ asset('storage/' . $post->image_path) }}"
                                    class="w-full h-full object-cover"></video>
                            @else
                                <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
                                    class="w-full h-full object-cover">
                            @endif
                            <div
                                class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <div class="flex items-center gap-3 text-white text-sm">
                                    <span><i class="fas fa-heart mr-1"></i>{{ $post->likes->count() }}</span>
                                    <span><i class="fas fa-comment mr-1"></i>{{ $post->comments->count() }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                @if ($user->posts->count() > 12)
                    <p class="text-center text-gray-500 mt-4">{{ $user->posts->count() - 12 }} {{ __('ui.other_posts') }}</p>
                @endif
            @else
                <p class="text-center text-gray-500 py-8">{{ __('ui.no_posts_yet') }}</p>
            @endif
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-6 flex gap-4">
        @if ($user->id !== auth()->id())
            <form action="{{ route('admin.users.toggleAdmin', $user->id) }}" method="POST">
                @csrf
                <button type="submit"
                    class="px-4 py-2 {{ $user->is_admin ? 'bg-red-500 hover:bg-red-600' : 'bg-orange-500 hover:bg-orange-600' }} text-white rounded-xl transition-colors">
                    <i class="fas fa-{{ $user->is_admin ? 'user-minus' : 'user-plus' }} mr-2"></i>
                    {{ $user->is_admin ? __('ui.remove_from_admin') : __('ui.promote_to_admin') }}
                </button>
            </form>

            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="hidden"
                id="delete-form">
                @csrf
                @method('DELETE')
            </form>
            <button
                onclick="if(confirm('{{ __('ui.are_you_sure_delete_user') }}')) { document.getElementById('delete-form').submit(); }"
                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-colors">
                <i class="fas fa-trash mr-2"></i>{{ __('ui.delete_user') }}
            </button>
        @else
            <div class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-500 rounded-xl">
                <i class="fas fa-info-circle mr-2"></i>{{ __('ui.cannot_delete_yourself') }}
            </div>
        @endif
    </div>
</x-admin-layout>
