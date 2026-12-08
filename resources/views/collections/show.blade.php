<x-layout :title="$collection->name">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('collections.index') }}" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                    <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $collection->name }}</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $posts->total() }} post</p>
            </div>
            <form action="{{ route('collections.destroy', $collection) }}" method="POST"
                  onsubmit="return confirm('Eliminare questa collezione?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-sm text-red-500 hover:text-red-600">Elimina</button>
            </form>
        </div>

        @if($posts->isEmpty())
            <div class="text-center py-16">
                <p class="text-gray-500 dark:text-gray-400">Nessun post in questa collezione.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($posts as $post)
                    <div class="break-inside-avoid">
                        <a href="{{ route('posts.show', $post->id) }}"
                           class="block aspect-[3/4] relative overflow-hidden rounded-xl group">
                            @if($post->image_type === 'video')
                                <video src="{{ asset('storage/' . $post->image_path) }}"
                                       class="w-full h-full object-cover"></video>
                            @elseif($post->is_carousel && $post->carousel_images)
                                <img src="{{ $post->carousel_first_image }}" alt="Post"
                                     class="w-full h-full object-cover transition-transform group-hover:scale-105">
                            @else
                                <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
                                     class="w-full h-full object-cover transition-transform group-hover:scale-105">
                            @endif
                            <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4 text-white font-semibold">
                                <span><i class="fas fa-heart"></i> {{ $post->likes_count }}</span>
                                <span><i class="fas fa-comment"></i> {{ $post->comments_count }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $posts->links() }}</div>
        @endif
    </div>
</x-layout>
