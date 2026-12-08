<x-admin-layout title="{{ __('ui.edit_user') }}">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ __('ui.edit_user') }}</h1>
            <a href="{{ route('admin.users') }}"
                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>{{ __('ui.back') }}
            </a>
        </div>

        <!-- User Form -->
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST"
            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden mb-6">
            @csrf
            @method('PUT')

            <div class="p-6">
                <!-- Avatar -->
                <div class="flex items-center gap-4 mb-6">
                    <img src="{{ asset('storage/' . $user->profile->avatar) }}" alt="{{ $user->name }}"
                        class="w-20 h-20 rounded-full object-cover">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white inline-flex items-center gap-1">
                            {{ $user->name }}
                            <x-verified-badge :user="$user" size="xs" />
                        </p>
                        <p class="text-sm text-gray-500 inline-flex items-center gap-1">
                            @ {{ $user->profile->username }}
                            <x-verified-badge :user="$user" size="xs" />
                        </p>
                    </div>
                </div>

                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.name') }}
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                        class="w-full px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('ui.email') }}
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                        class="w-full px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                </div>

                <!-- Role -->
                <div class="mb-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}
                            class="w-5 h-5 text-orange-500 rounded focus:ring-orange-500">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="fas fa-shield-alt mr-1 text-orange-500"></i>{{ __('ui.admin') }}
                        </span>
                    </label>
                </div>

                <!-- Verified User -->
                <div class="mb-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_verified" value="1" {{ $user->is_verified ? 'checked' : '' }}
                            class="w-5 h-5 text-blue-500 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="fas fa-check-circle mr-1 text-blue-500"></i>{{ __('ui.verified_user') }}
                        </span>
                    </label>
                </div>

                <!-- Business Account -->
                <div class="mb-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_business" value="1" {{ $user->is_business ? 'checked' : '' }}
                            class="w-5 h-5 text-purple-500 rounded focus:ring-purple-500">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="fas fa-building mr-1 text-purple-500"></i>Azienda verificata
                        </span>
                    </label>
                </div>

                <!-- Badge Title -->
                <div class="mb-4">
                    <label for="badge_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-tag mr-1 text-orange-500"></i>Titolo badge (es. Azienda Verificata, Artista, Creator)
                    </label>
                    <input type="text" name="badge_title" id="badge_title" value="{{ old('badge_title', $user->badge_title) }}"
                        class="w-full px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500" placeholder="es. Azienda Verificata">
                </div>

                <!-- Private Account -->
                <div class="mb-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_private" value="1" {{ $user->is_private ? 'checked' : '' }}
                            class="w-5 h-5 text-gray-700 rounded focus:ring-gray-500">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="fas fa-lock mr-1 text-gray-500"></i>{{ __('ui.private_account') }}
                        </span>
                    </label>
                </div>

                <!-- Ban -->
                <div class="mb-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_banned" value="1"
                            {{ $user->is_banned ? 'checked' : '' }}
                            class="w-5 h-5 text-red-500 rounded focus:ring-red-500">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="fas fa-ban mr-1 text-red-500"></i>{{ __('ui.banned') }}
                        </span>
                    </label>
                </div>

                <!-- Email Verified -->
                <div class="mb-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="email_verified" value="1"
                            {{ $user->email_verified_at ? 'checked' : '' }}
                            class="w-5 h-5 text-green-500 rounded focus:ring-green-500">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            <i class="fas fa-envelope-open-text mr-1 text-green-500"></i>{{ __('ui.email_verified_toggle') }}
                        </span>
                    </label>
                    <div class="mt-2 flex items-center gap-2">
                        @if ($user->email_verified_at)
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-xs text-gray-600 dark:text-gray-300">{{ __('ui.email_verified') }}:
                                {{ $user->email_verified_at->format('d/m/Y H:i') }}</span>
                        @else
                            <i class="fas fa-times-circle text-red-500"></i>
                            <span class="text-xs text-red-500">{{ __('ui.email_not_verified') }}</span>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('admin.users.show', $user->id) }}"
                        class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                        <i class="fas fa-eye mr-1"></i>{{ __('ui.view_details') }}
                    </a>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.users') }}"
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

        <!-- User Info -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.user_details') }}</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">{{ __('ui.registered') }}</p>
                    <p class="text-gray-900 dark:text-white">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">{{ __('ui.posts') }}</p>
                    <p class="text-gray-900 dark:text-white">{{ $user->posts->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">{{ __('ui.followers') }}</p>
                    <p class="text-gray-900 dark:text-white">{{ $user->followers->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">{{ __('ui.following') }}</p>
                    <p class="text-gray-900 dark:text-white">{{ $user->following->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
