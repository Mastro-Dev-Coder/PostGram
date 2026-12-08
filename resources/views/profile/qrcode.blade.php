<x-layout title="{{ __('ui.qr_code') }}">
    <div class="max-w-md mx-auto">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
            <header class="p-4 border-b border-gray-200 dark:border-gray-800 text-center">
                <h1 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.qr_code') }}</h1>
            </header>

            <div class="p-8 text-center">
                <div class="mb-6">
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username }}"
                        class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-orange-500">
                </div>

                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-1">
                    <span class="inline-flex items-center gap-1">
                        {{ $user->name ?? $user->username }}
                        <x-verified-badge :user="$user" size="xs" />
                    </span>
                </h2>
                <p class="text-gray-500 dark:text-gray-400 mb-6 inline-flex items-center gap-1">
                    <span>@</span>{{ $user->username }}
                    <x-verified-badge :user="$user" size="xs" />
                </p>

                <div class="bg-white dark:bg-gray-900 p-4 rounded-xl shadow-inner inline-block mb-6">
                    <img src="https://quickchart.io/qr?size=200&text={{ urlencode($profileUrl) }}" alt="QR Code"
                        class="w-48 h-48">
                </div>

                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                    {{ __('ui.qr_visit_profile') }}
                </p>

                <div class="flex gap-3 justify-center">
                    <a href="{{ $profileUrl }}"
                        class="px-6 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all">
                        {{ __('ui.profile') }}
                    </a>
                    <button onclick="navigator.clipboard.writeText('{{ $profileUrl }}'); alert(@json(__('ui.link_copied')));"
                        class="px-6 py-2 border border-gray-300 dark:border-gray-600 rounded-full text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                        {{ __('ui.copy_link') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layout>
