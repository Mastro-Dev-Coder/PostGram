<x-layout title="{{ __('ui.stories') }}">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.stories') }}</h1>
    </div>

    @if (isset($stories) && $stories->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($stories as $userId => $userStories)
                @foreach ($userStories as $story)
                    <div class="relative aspect-[9/16] rounded-2xl overflow-hidden group">
                        @if (!empty($story->image))
                            <img src="{{ asset('storage/' . $story->image) }}" alt="Story"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-orange-500 via-pink-500 to-purple-600"></div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('storage/' . $story->user->profile->avatar) }}"
                                    alt="{{ $story->user->profile->username }}"
                                    class="w-10 h-10 rounded-full object-cover border-2 border-white">
                                <div>
                                    <p class="text-white font-semibold text-sm inline-flex items-center gap-1">
                                        {{ $story->user->profile->username }}
                                        <x-verified-badge :user="$story->user" size="xs" />
                                    </p>
                                    <p class="text-white/70 text-xs">{{ $story->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>

                        @if ($story->user_id === auth()->id())
                            <form action="{{ route('stories.destroy', $story->id) }}" method="POST"
                                class="absolute top-4 right-4">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-8 h-8 rounded-full bg-black/50 flex items-center justify-center text-white hover:bg-black/70">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12Z" stroke="currentColor" stroke-width="1.5"/><path d="M16 8L8 16M8 8L16 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            @endforeach
        </div>
    @else
        <div class="text-center py-16">
            <div
                class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-orange-400" viewBox="0 0 24 24" fill="none"><path d="M14.5 4C14.5 5.4 13.6 6 12 6C10.4 6 9.5 5.4 9.5 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.4 4H17.6C18.9 4 20 5.1 20 6.4V17.6C20 18.9 18.9 20 17.6 20H6.4C5.1 20 4 18.9 4 17.6V6.4C4 5.1 5.1 4 6.4 4Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="13" r="4" stroke="currentColor" stroke-width="1.5"/><circle cx="17" cy="7" r="0.5" fill="currentColor"/></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.no_stories') }}</h2>
            <p class="text-gray-500 dark:text-gray-400 mb-6">{{ __('ui.no_stories_desc') }}</p>
            <a href="{{ route('stories.create') }}"
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-xl w-5" viewBox="0 0 24 24" fill="none">
                            <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"></circle>
                            <path d="M15 12L12 12M12 12L9 12M12 12L12 9M12 12L12 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                        </svg>
                {{ __('ui.create_story') }}
            </a>
        </div>
    @endif
</x-layout>
