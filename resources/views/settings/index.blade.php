<x-layout title="{{ __('ui.settings') }}">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.settings') }}</h1>
    </div>

    <div class="max-w-2xl space-y-6">
        <!-- Account Settings -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.account_settings') }}</h2>
            <div class="space-y-4">
                <a href="{{ route('profile.edit') }}?tab=profile" class="flex items-center justify-between p-4 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center">
                            <x-solar-icon name="user" class="w-5 h-5 text-orange-500" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ __('ui.edit_profile') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ui.profile_bio_photo') }}</p>
                        </div>
                    </div>
                    <x-solar-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                </a>

                <a href="{{ route('stats') }}" class="flex items-center justify-between p-4 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                            <x-solar-icon name="chart" class="w-5 h-5 text-blue-500" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ __('ui.stats') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ui.view_stats') }}</p>
                        </div>
                    </div>
                    <x-solar-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                </a>
            </div>
        </div>

        <!-- Privacy Settings -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.privacy_settings') }}</h2>
            <div class="space-y-4">
                <a href="{{ route('profile.edit') }}?tab=privacy" class="flex items-center justify-between p-4 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                            <x-solar-icon name="lock" class="w-5 h-5 text-purple-500" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ __('ui.privacy_settings') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ui.manage_privacy') }}</p>
                        </div>
                    </div>
                    <x-solar-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                </a>

                <a href="{{ route('profile.edit') }}?tab=notifications" class="flex items-center justify-between p-4 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                            <x-solar-icon name="mail" class="w-5 h-5 text-green-500" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ __('ui.email_notifications') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ui.manage_email_notifications') }}</p>
                        </div>
                    </div>
                    <x-solar-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                </a>
            </div>
        </div>

        <!-- Security Settings -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.security_settings') }}</h2>
            <div class="space-y-4">
                <a href="{{ route('profile.edit') }}?tab=security" class="flex items-center justify-between p-4 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center">
                            <x-solar-icon name="key" class="w-5 h-5 text-red-500" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ __('ui.change_password') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ui.update_password') }}</p>
                        </div>
                    </div>
                    <x-solar-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                </a>

                <a href="{{ route('profile.edit') }}?tab=security" class="flex items-center justify-between p-4 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors cursor-pointer">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center">
                            <x-solar-icon name="shield" class="w-5 h-5 text-yellow-500" />
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ __('ui.two_factor_auth') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ui.more_security') }}</p>
                        </div>
                    </div>
                    <x-solar-icon name="chevron-right" class="w-4 h-4 text-gray-400" />
                </a>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border border-red-200 dark:border-red-900/30">
            <h2 class="text-lg font-semibold text-red-500 mb-4">{{ __('ui.danger_zone') }}</h2>
            <a href="{{ route('profile.edit') }}?tab=security" class="block w-full py-3 px-6 border border-red-500 text-red-500 rounded-full font-medium hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors text-center">
                {{ __('ui.delete_account') }}
            </a>
        </div>

        <!-- Logout -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full py-3 px-6 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-full font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                {{ __('ui.logout') }}
            </button>
        </form>
    </div>
</x-layout>
