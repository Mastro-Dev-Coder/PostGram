<x-admin-layout title="{{ __('ui.posts_management') }}">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <form action="{{ route('admin.posts') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" placeholder="{{ __('ui.search_posts') }}"
                    value="{{ request('search') }}"
                    class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                <select name="type" onchange="this.form.submit()"
                    class="px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                    <option value="all" {{ request('type') === 'all' ? 'selected' : '' }}>{{ __('ui.all_types') }}
                    </option>
                    <option value="image" {{ request('type') === 'image' ? 'selected' : '' }}>{{ __('ui.images') }}
                    </option>
                    <option value="video" {{ request('type') === 'video' ? 'selected' : '' }}>{{ __('ui.videos') }}
                    </option>
                </select>
            </form>
        </div>
        <span class="text-gray-500">{{ $posts->total() }} {{ __('ui.posts') }}</span>
    </div>

    <!-- Posts Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach ($posts as $post)
            <div
                class="relative group bg-white dark:bg-gray-800 rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all">
                @if ($post->image_type === 'video')
                    <video src="{{ asset('storage/' . $post->image_path) }}"
                        class="w-full aspect-square object-cover"></video>
                    <div class="absolute top-2 right-2">
                        <span class="bg-black/70 text-white text-xs px-2 py-1 rounded-full flex items-center gap-1">
                            <i class="fas fa-video"></i>
                        </span>
                    </div>
                @else
                    <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
                        class="w-full aspect-square object-cover">
                @endif

                <!-- Overlay -->
                <div
                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-4">
                    <div class="flex items-center gap-4 text-white">
                        <span><i class="fas fa-heart text-red-500 mr-1"></i>{{ $post->likes_count }}</span>
                        <span><i class="fas fa-comment text-blue-500 mr-1"></i>{{ $post->comments_count }}</span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('posts.show', $post->id) }}"
                            class="p-2 bg-white/20 hover:bg-white/30 rounded-lg transition-colors"
                            title="{{ __('ui.view') }}">
                            <i class="fas fa-eye text-white"></i>
                        </a>
                        @if ($post->image_type === 'video' && (empty($post->video_duration) || empty($post->video_thumbnail)))
                            <form action="{{ route('admin.posts.reprocess', $post->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="p-2 bg-amber-500/80 hover:bg-amber-500 rounded-lg transition-colors"
                                    title="{{ __('ui.reprocess_video') }}">
                                    <i class="fas fa-rotate-right text-white"></i>
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('admin.posts.edit', $post->id) }}"
                            class="p-2 bg-blue-500/80 hover:bg-blue-500 rounded-lg transition-colors"
                            title="{{ __('ui.edit') }}">
                            <i class="fas fa-edit text-white"></i>
                        </a>
                        <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="hidden"
                            id="delete-form-{{ $post->id }}">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button
                            onclick="if(confirm('{{ __('ui.are_you_sure_delete_post') }}')) { document.getElementById('delete-form-{{ $post->id }}').submit(); }"
                            class="p-2 bg-red-500/80 hover:bg-red-500 rounded-lg transition-colors"
                            title="{{ __('ui.delete') }}">
                            <i class="fas fa-trash text-white"></i>
                        </button>
                    </div>
                </div>

                <!-- User info -->
                <div class="absolute bottom-0 left-0 right-0 p-2 bg-gradient-to-t from-black/80 to-transparent">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('storage/' . $post->user->profile->avatar) }}"
                            alt="{{ $post->user->name }}" class="w-6 h-6 rounded-full object-cover">
                        <span class="text-white text-xs font-medium truncate">{{ $post->user->name }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $posts->appends(request()->query())->links() }}
    </div>
</x-admin-layout>
