<x-layout title="{{ __('ui.followers') }}">
    <div class="max-w-xl mx-auto">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
            <header class="flex items-center p-4 border-b border-gray-200 dark:border-gray-800">
                <a href="{{ route('profile.show', $user->username) }}"
                    class="p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-full transition-colors mr-2">
                    <i class="fas fa-arrow-left text-gray-600 dark:text-gray-400"></i>
                </a>
                <h1 class="text-lg font-semibold text-gray-900 dark:text-white inline-flex items-center gap-1">
                    {{ $user->username }}
                    <x-verified-badge :user="$user" size="xs" />
                </h1>
            </header>

            <div class="flex border-b border-gray-200 dark:border-gray-800">
                <a href="{{ route('profile.followers', $user->username) }}"
                    class="flex-1 text-center py-3 text-sm font-semibold border-b-2 border-orange-500 text-orange-500">{{ __('ui.followers') }}</a>
                <a href="{{ route('profile.following', $user->username) }}"
                    class="flex-1 text-center py-3 text-sm font-semibold border-b-2 border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">{{ __('ui.following') }}</a>
            </div>

            <div class="p-4">
                @forelse($followers as $follow)
                    @php $profileUsername = optional($follow->profile)->username ?? 'user'; @endphp
                    @if ($follow->profile)
                        <div class="flex items-center justify-between gap-3 py-3">
                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                <div class="shrink-0">
                                    <x-user-avatar :user="$follow" size="md" />
                                </div>

                                <a href="{{ route('profile.show', $profileUsername) }}"
                                    class="min-w-0 flex-1 hover:opacity-80">

                                    <span class="font-semibold text-sm text-gray-900 dark:text-white block truncate inline-flex items-center gap-1">
                                        {{ $profileUsername }}
                                        <x-verified-badge :user="$follow" size="xs" />
                                    </span>

                                    @if ($follow->profile->name)
                                        <span class="text-sm text-gray-500 dark:text-gray-400 block truncate inline-flex items-center gap-1">
                                            {{ $follow->profile->name }}
                                            <x-verified-badge :user="$follow" size="xs" />
                                        </span>
                                    @endif
                                </a>
                            </div>

                            @if (auth()->check() && auth()->id() !== $follow->id)
                                <div class="shrink-0">

                                    @if (auth()->user()->isFollowing($follow->id))
                                        <form action="{{ route('follow.destroy', $follow->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-4 py-1.5 border border-gray-300 dark:border-gray-600 rounded-full text-xs font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition whitespace-nowrap">
                                                {{ __('ui.unfollow') }}
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('follow.store', $follow->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-4 py-1.5 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full text-xs font-semibold hover:from-orange-600 hover:to-pink-600 transition whitespace-nowrap">
                                                {{ __('ui.follow') }}
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            @endif
                        </div>
                    @endif
                @empty
                    <div class="text-center py-10">
                        <div
                            class="bg-gray-100 dark:bg-gray-800 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-users text-2xl text-gray-400"></i>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400">{{ __('ui.no_followers') }}</p>
                    </div>
                @endforelse
            </div>

            @if ($followers->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-800">
                    {{ $followers->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layout>
