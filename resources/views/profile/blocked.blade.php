<x-layout title="{{ __('ui.blocked') }}">
    <div class="max-w-4xl mx-auto py-12">
        <div class="text-center">
            <!-- Default Avatar -->
            <div class="w-32 h-32 mx-auto mb-6 rounded-full overflow-hidden bg-gray-200 dark:bg-gray-800">
                <img src="{{ asset('storage/images/def-avatar.png') }}" alt="Default Avatar"
                    class="w-full h-full object-cover">
            </div>

            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('ui.account_not_available') }}</h1>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                {{ __('ui.user_blocked_you') }}
            </p>

            <a href="{{ route('feed') }}"
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-medium hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg">
                <i class="fas fa-home"></i>
                {{ __('ui.back_to_home') }}
            </a>
        </div>
    </div>
</x-layout>
