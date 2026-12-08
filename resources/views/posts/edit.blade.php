<x-layout title="{{ __('ui.edit_post') }}">
    <div class="max-w-2xl mx-auto">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-800">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ __('ui.edit_post') }}</h2>
            </div>

            <form action="{{ route('posts.update', $post->id) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <!-- Current Image Preview -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.current_image') }}
                    </label>
                    <div class="relative rounded-xl overflow-hidden max-w-md">
                        @if ($post->image_type === 'video')
                            <video src="{{ asset('storage/' . $post->image_path) }}" class="w-full h-auto" controls>
                            </video>
                        @else
                            <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post image"
                                class="w-full h-auto rounded-xl">
                        @endif
                    </div>
                </div>

                <!-- Caption -->
                <div class="mb-6">
                    <label for="caption" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.caption') }}
                    </label>
                    <textarea name="caption" id="caption" rows="4"
                        class="w-full px-4 py-3 bg-gray-100 dark:bg-gray-800 border-0 rounded-xl text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-orange-500/50"
                        placeholder="{{ __('ui.write_caption') }}" maxlength="2200">{{ old('caption', $post->caption) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1 text-right"><span
                            id="charCount">{{ strlen($post->caption ?? '') }}</span>/2200</p>
                </div>

                <!-- Actions -->
                <div class="flex gap-3">
                    <a href="{{ route('posts.show', $post->id) }}"
                        class="px-6 py-2.5 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg font-medium hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                        {{ __('ui.cancel') }}
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-lg font-medium hover:from-orange-600 hover:to-pink-600 transition-all">
                        {{ __('ui.save_changes') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Character counter
        const captionInput = document.getElementById('caption');
        const charCount = document.getElementById('charCount');

        captionInput.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    </script>
</x-layout>
