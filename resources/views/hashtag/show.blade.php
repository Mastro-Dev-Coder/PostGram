<x-layout title="#{{ $tag }}">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex items-center gap-4 mb-8">
            <div
                class="w-16 h-16 rounded-full bg-gradient-to-br from-orange-400 to-pink-500 flex items-center justify-center">
                <i class="fas fa-hashtag text-white text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">#{{ $tag }}</h1>
                <p class="text-gray-500 dark:text-gray-400">{{ $posts->total() }} post</p>
            </div>
        </div>

        <!-- Posts Grid -->
        @if ($posts->count() > 0)
            <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
                @foreach ($posts as $post)
                    <div class="break-inside-avoid">
                        <x-post-card :post="$post" />
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-16">
                <div
                    class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-hashtag text-4xl text-orange-400"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Nessun post con questo tag</h2>
                <p class="text-gray-500 dark:text-gray-400">Quando qualcuno usa #{{ $tag }}, apparirà qui.</p>
            </div>
        @endif
    </div>
</x-layout>
