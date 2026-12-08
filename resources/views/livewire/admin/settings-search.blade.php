<div class="relative" x-data="{ open: @entangle('showResults') }" @click.outside="open = false">
    <!-- Search Input -->
    <div class="relative">
        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        <input type="text" wire:model.live="search" placeholder="{{ __('ui.search_settings_placeholder') }}"
            class="w-80 pl-10 pr-10 py-2.5 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white border-0 rounded-xl text-sm focus:ring-2 focus:ring-orange-500 transition-all"
            @focus="if(search.length >= 2) open = true" @keydown.escape="open = false">
        @if ($search)
            <button wire:click="$set('search', '')"
                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 dark:text-white hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        @endif
    </div>

    <!-- Results Dropdown -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="absolute right-0 mt-2 w-96 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 z-50 overflow-hidden"
        style="display: none;">
        @if (strlen($search) >= 2)
            @if ($results->count() > 0)
                <div class="max-h-96 overflow-y-auto">
                    @foreach ($results as $result)
                        <button wire:click="selectSetting('{{ $result->key }}', '{{ $result->group }}')"
                            class="w-full flex items-start gap-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors border-b border-gray-100 dark:border-gray-700 last:border-0 text-left">
                            <div
                                class="w-10 h-10 rounded-lg bg-gradient-to-br from-orange-500 to-pink-500 flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-cog text-white text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 dark:text-white truncate">{{ $result->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $result->key }}</p>
                                <span
                                    class="inline-block mt-1 px-2 py-0.5 bg-gray-100 dark:bg-gray-700 text-xs text-gray-600 dark:text-gray-400 rounded-full">
                                    {{ $result->groupLabel }}
                                </span>
                            </div>
                            <i class="fas fa-arrow-right text-gray-400 mt-2"></i>
                        </button>
                    @endforeach
                </div>
                <div class="p-3 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
                    <p class="text-xs text-center text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        {{ __('ui.search_settings_hint') }}
                    </p>
                </div>
            @else
                <div class="p-6 text-center">
                    <div
                        class="w-16 h-16 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-search text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">{{ __('ui.no_settings_found') }}</p>
                    <p class="text-sm text-gray-500 mt-1">{{ __('ui.try_different_keywords') }}</p>
                </div>
            @endif
        @else
            <div class="p-4 text-center text-gray-500">
                <i class="fas fa-keyboard mr-2"></i>
                {{ __('ui.min_chars_to_search') }}
            </div>
        @endif
    </div>
</div>
