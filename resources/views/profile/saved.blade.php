<x-layout title="{{ __('ui.saved_posts') }}">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.saved_posts') }}</h1>
    </div>

    <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
        @forelse($posts as $bookmark)
            @if($bookmark->post)
            <div class="break-inside-avoid">
                <a href="{{ route('posts.show', $bookmark->post->id) }}" class="block aspect-[3/4] relative overflow-hidden rounded-xl group">
                    <img src="{{ asset('storage/' . $bookmark->post->image_path) }}" alt="Post" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                    <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4 text-white font-semibold">
                        <span class="flex items-center gap-1"><i class="fas fa-heart"></i> {{ $bookmark->post->likes_count }}</span>
                        <span class="flex items-center gap-1"><i class="fas fa-comment"></i> {{ $bookmark->post->comments_count }}</span>
                    </div>
                </a>
            </div>
            @endif
        @empty
            <div class="col-span-full text-center py-16">
                <div class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-bookmark text-4xl text-orange-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.no_saved_posts') }}</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-6">{{ __('ui.no_saved_posts_desc2') }}</p>
                <a href="{{ route('explore') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                    <i class="fas fa-compass"></i>
                    {{ __('ui.explore') }}
                </a>
            </div>
        @endforelse
    </div>

    @if($posts->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $posts->links() }}
        </div>
    @endif
</x-layout>
