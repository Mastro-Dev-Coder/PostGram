<x-layout title="Highlights">
    <div class="container mx-auto px-4 py-8 max-w-4xl bg-white dark:bg-gray-900 rounded-2xl overflow-hidden shadow-sm">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.highlights') }}</h1>
            <a href="{{ route('highlights.create') }}"
                class="px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                <i class="fas fa-plus mr-2"></i>{{ __('ui.new_highlight') }}
            </a>
        </div>

        @if ($highlights->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach ($highlights as $highlight)
                    <div class="text-center group">
                        <a href="{{ route('highlights.edit', $highlight->id) }}" class="block relative">
                            <div
                                class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-gray-200 dark:border-gray-700 group-hover:border-orange-500 transition-colors">
                                @if ($highlight->cover_image_url)
                                    <img src="{{ $highlight->cover_image_url }}" alt="{{ $highlight->name }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div
                                        class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                        <i class="fas fa-star text-gray-400 text-2xl"></i>
                                    </div>
                                @endif
                            </div>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white truncate">
                                {{ $highlight->name }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $highlight->stories->count() }}
                                {{ $highlight->stories->count() == 1 ? __('ui.story') : __('ui.stories') }}
                            </p>
                        </a>
                        <div
                            class="mt-2 flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <form action="{{ route('highlights.destroy', $highlight->id) }}" method="POST"
                                onsubmit="return confirm('{{ __('ui.delete_highlight_confirm') }}');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-600 text-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <div
                    class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-star text-4xl text-orange-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.no_highlights_yet') }}</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-6">{{ __('ui.create_first_highlight_desc') }}</p>
                <a href="{{ route('highlights.create') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                    <i class="fas fa-plus"></i>
                    {{ __('ui.create_highlight') }}
                </a>
            </div>
        @endif
    </div>
</x-layout>
