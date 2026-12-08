<x-admin-layout title="{{ __('ui.edit_post') }}">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.edit_post') }}</h1>
            <a href="{{ route('admin.posts') }}"
                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>{{ __('ui.back') }}
            </a>
        </div>

        <!-- Post Form -->
        <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data"
            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden mb-6">
            @csrf
            @method('PUT')

            <!-- Image/Video -->
            <div class="relative">
                @if ($post->image_type === 'video')
                    <video src="{{ asset('storage/' . $post->image_path) }}"
                        class="w-full max-h-96 object-contain bg-black" controls></video>
                @elseif($post->image_path)
                    <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post"
                        class="w-full max-h-96 object-contain" id="imagePreview">
                @else
                    <div class="w-full max-h-96 bg-gray-100 dark:bg-gray-700 flex items-center justify-center"
                        id="imagePlaceholder">
                        <p class="text-gray-500">{{ __('ui.no_image') }}</p>
                    </div>
                @endif
            </div>

            <!-- Image Actions -->
            @if ($post->image_type !== 'video' && $post->image_path)
                <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex flex-wrap gap-3">
                        <!-- Change Image -->
                        <label for="image"
                            class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors cursor-pointer">
                            <i class="fas fa-image mr-2"></i>{{ __('ui.change_image') }}
                            <input type="file" name="image" id="image" accept="image/*" class="hidden"
                                onchange="previewImage(this)">
                        </label>

                        <!-- Delete Image -->
                        <button type="button"
                            onclick="document.getElementById('delete_image').value='1'; document.getElementById('imagePreview').style.display='none'; document.getElementById('deleteBadge').style.display='inline-flex';"
                            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                            <i class="fas fa-trash mr-2"></i>{{ __('ui.delete_image') }}
                        </button>
                    </div>
                    <input type="hidden" name="delete_image" id="delete_image" value="0">
                    <span id="deleteBadge"
                        class="hidden inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 mt-2">
                        <i class="fas fa-times-circle mr-1"></i>{{ __('ui.image_will_be_deleted') }}
                    </span>
                </div>
            @elseif($post->image_type === 'video')
                <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-yellow-50 dark:bg-yellow-900/20">
                    <p class="text-sm text-yellow-700 dark:text-yellow-400">
                        <i class="fas fa-video mr-2"></i>{{ __('ui.video_cannot_change') }}
                    </p>
                </div>
            @endif

            <!-- Caption -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                <div class="mb-4">
                    <label for="caption" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.caption') }}
                    </label>
                    <textarea name="caption" id="caption" rows="4" maxlength="2200"
                        class="w-full px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 resize-none"
                        placeholder="{{ __('ui.write_caption') }}">{{ old('caption', $post->caption) }}</textarea>
                    <p class="text-sm text-gray-500 mt-1 text-right">
                        <span id="charCount">{{ strlen($post->caption ?? '') }}</span>/2200
                    </p>
                </div>

                <div class="flex items-center justify-between">
                    <!-- Author Info -->
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('storage/' . $post->user->profile->avatar) }}"
                            alt="{{ $post->user->name }}" class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $post->user->name }}</p>
                            <p class="text-sm text-gray-500 inline-flex items-center gap-1">
                                @ {{ $post->user->profile->username }}
                                <x-verified-badge :user="$post->user" size="xs" />
                            </p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <a href="{{ route('admin.posts') }}"
                            class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                            {{ __('ui.cancel') }}
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors">
                            <i class="fas fa-save mr-2"></i>{{ __('ui.save') }}
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Post Info -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.post_details') }}</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">{{ __('ui.created_at') }}</p>
                    <p class="text-gray-900 dark:text-white">{{ $post->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">{{ __('ui.updated_at') }}</p>
                    <p class="text-gray-900 dark:text-white">{{ $post->updated_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">{{ __('ui.likes_count') }}</p>
                    <p class="text-gray-900 dark:text-white">{{ $post->likes_count }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">{{ __('ui.comments_count') }}</p>
                    <p class="text-gray-900 dark:text-white">{{ $post->comments_count }}</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Character count for caption
        const captionTextarea = document.getElementById('caption');
        const charCount = document.getElementById('charCount');

        if (captionTextarea && charCount) {
            captionTextarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });
        }

        // Image preview
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    const placeholder = document.getElementById('imagePlaceholder');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                    // Reset delete flag
                    document.getElementById('delete_image').value = '0';
                    document.getElementById('deleteBadge').style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-admin-layout>
