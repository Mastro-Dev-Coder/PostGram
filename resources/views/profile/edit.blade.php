<x-layout title="Profile Eidt">
    <div class="max-w-4xl mx-auto">
        <!-- Tabs -->
        <div class="flex gap-1 mb-6 bg-gray-100 dark:bg-gray-800 p-1 rounded-xl">
            <button onclick="switchTab('profile')"
                class="tab-btn flex-1 px-4 py-3 rounded-lg font-medium transition-all {{ !session('tab') || session('tab') === 'profile' ? 'bg-white dark:bg-gray-700 text-orange-500 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}"
                data-tab="profile">
                <i class="fas fa-user mr-2"></i>{{ __('ui.profile') }}
            </button>
            <button onclick="switchTab('privacy')"
                class="tab-btn flex-1 px-4 py-3 rounded-lg font-medium transition-all {{ session('tab') === 'privacy' ? 'bg-white dark:bg-gray-700 text-orange-500 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}"
                data-tab="privacy">
                <i class="fas fa-shield-alt mr-2"></i>{{ __('ui.privacy') }}
            </button>
            <button onclick="switchTab('notifications')"
                class="tab-btn flex-1 px-4 py-3 rounded-lg font-medium transition-all {{ session('tab') === 'notifications' ? 'bg-white dark:bg-gray-700 text-orange-500 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}"
                data-tab="notifications">
                <i class="fas fa-bell mr-2"></i>{{ __('ui.notifications') }}
            </button>
            <button onclick="switchTab('security')"
                class="tab-btn flex-1 px-4 py-3 rounded-lg font-medium transition-all {{ session('tab') === 'security' ? 'bg-white dark:bg-gray-700 text-orange-500 shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200' }}"
                data-tab="security">
                <i class="fas fa-lock mr-2"></i>{{ __('ui.security') }}
            </button>
        </div>

        <!-- Success Message -->
        @if (session('success'))
            <div
                class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-xl">
                <p class="text-green-600 dark:text-green-400"><i
                        class="fas fa-check-circle mr-2"></i>{{ session('success') }}</p>
            </div>
        @endif

        <!-- TAB: PROFILO -->
        <div id="tab-profile"
            class="tab-content {{ !session('tab') || session('tab') === 'profile' ? 'block' : 'hidden' }}">
            <div
                class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
                <header class="p-4 border-b border-gray-200 dark:border-gray-800 text-center">
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.edit_profile_title') }}
                    </h1>
                </header>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                    class="p-6">
                    @csrf
                    @method('PUT')

                    <!-- Profile Image -->
                    <div class="flex items-center gap-6 mb-8">
                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username }}"
                            class="w-20 h-20 rounded-full object-cover border-2 border-gradient-to-br from-orange-400 via-pink-500 to-purple-600 p-1">
                        <div class="flex-1">
                            <span
                                class="font-semibold text-lg text-gray-900 dark:text-white block inline-flex items-center gap-1">
                                {{ $user->username }}
                                <x-verified-badge :user="$user" size="xs" />
                            </span>
                            <label for="avatar"
                                class="text-orange-500 text-sm font-semibold hover:underline cursor-pointer mt-1 inline-block">
                                <i class="fas fa-camera mr-1"></i>{{ __('ui.change_profile_photo') }}
                            </label>
                            <input type="file" name="avatar" id="avatar" accept="image/*" class="hidden">
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="mb-6">
                        <label
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.name') }}</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ __('ui.name_will_show') }}
                        </p>
                    </div>

                    <!-- Username -->
                    <div class="mb-6">
                        <label
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.username') }}</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">@</span>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}"
                                class="w-full pl-8 pr-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                        </div>
                        @error('username')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Bio -->
                    <div class="mb-6">
                        <label
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.bio') }}</label>
                        <textarea name="bio"
                            class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 resize-none min-h-[100px]"
                            maxlength="150">{{ old('bio', $user->bio) }}</textarea>
                        <span
                            class="text-xs text-gray-400 dark:text-gray-500 text-right block mt-1">{{ strlen($user->bio ?? '') }}/150</span>
                    </div>

                    <!-- Website -->
                    <div class="mb-6">
                        <label
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.website') }}</label>
                        <input type="url" name="website" value="{{ old('website', $user->website) }}"
                            placeholder="https://"
                            class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 dark:border-gray-800 my-8"></div>

                    <!-- Personal Info -->
                    <div class="mb-6">
                        <p class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">
                            {{ __('ui.personal_info') }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">{{ __('ui.personal_info_desc') }}</p>

                        <!-- Email -->
                        <div class="mb-4">
                            <label
                                class="block text-xs text-gray-500 dark:text-gray-400 mb-1">{{ __('ui.email') }}</label>
                            <input type="email" value="{{ $user->email }}" disabled
                                class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-100 dark:bg-gray-900 text-gray-500 dark:text-gray-400 cursor-not-allowed">
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            <label
                                class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.phone') }}</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                                class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                        </div>

                        <!-- Gender -->
                        <div class="mb-4">
                            <label
                                class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.gender') }}</label>
                            <select name="gender"
                                class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                                <option value="">{{ __('ui.select') }}</option>
                                <option value="male"
                                    {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>
                                    {{ __('ui.male') }}</option>
                                <option value="female"
                                    {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>
                                    {{ __('ui.female') }}
                                </option>
                                <option value="other"
                                    {{ old('gender', $user->gender) === 'other' ? 'selected' : '' }}>
                                    {{ __('ui.other') }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-4 mt-8">
                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                            {{ __('ui.save') }}
                        </button>
                        <a href="{{ route('profile.show', $user->username) }}"
                            class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-full text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors text-gray-900 dark:text-white">
                            {{ __('ui.cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- TAB: PRIVACY -->
        <div id="tab-privacy" class="tab-content {{ session('tab') === 'privacy' ? 'block' : 'hidden' }}">
            <div
                class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
                <header class="p-4 border-b border-gray-200 dark:border-gray-800 text-center">
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ __('ui.privacy_settings_title') }}</h1>
                </header>

                <form action="{{ route('profile.privacy.update') }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    <!-- Private Account -->
                    @if (\App\Models\Setting::get('profile_allow_private', '1') === '1')
                        <div class="mb-8">
                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white">
                                        {{ __('ui.private_account') }}</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                        {{ __('ui.private_account_desc') }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_private" value="1"
                                        {{ $user->is_private ? 'checked' : '' }} class="sr-only peer"
                                        onchange="this.form.submit()">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-100 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500">
                                    </div>
                                </label>
                            </div>
                        </div>
                    @endif

                    <div class="border-t border-gray-200 dark:border-gray-800 my-6"></div>

                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">
                        {{ __('ui.who_can_interact') }}</h3>

                    <!-- Follow requests -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">
                                    {{ __('ui.approve_followers') }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    {{ __('ui.approve_followers_desc') }}</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="require_follow_approval" value="1"
                                    {{ $user->is_private ? 'checked' : '' }} disabled class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-100 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500">
                                </div>
                            </label>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 ml-1">
                            {{ __('ui.enable_private_for_feature') }}</p>
                    </div>
                </form>
            </div>
        </div>

        <!-- TAB: NOTIFICHE -->
        <div id="tab-notifications"
            class="tab-content {{ session('tab') === 'notifications' ? 'block' : 'hidden' }}">
            <div
                class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
                <header class="p-4 border-b border-gray-200 dark:border-gray-800 text-center">
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ __('ui.notifications_settings') }}</h1>
                </header>

                <form action="{{ route('profile.notifications.update') }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    <!-- Email Notifications Toggle -->
                    <div class="mb-8 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center">
                                    <i class="fas fa-envelope text-orange-500"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 dark:text-white">
                                        {{ __('ui.email_notifications') }}</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ __('ui.email_notifications_desc') }}</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="email_notifications" value="1"
                                    {{ $user->email_notifications ? 'checked' : '' }} class="sr-only peer"
                                    onchange="this.form.submit()">
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-100 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500">
                                </div>
                            </label>
                        </div>
                    </div>

                    @if ($user->email_notifications)
                        <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">
                            {{ __('ui.notifications_to_receive') }}</h3>

                        <!-- Like Notifications -->
                        <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-pink-100 dark:bg-pink-900/30 rounded-full flex items-center justify-center">
                                        <i class="fas fa-heart text-pink-500"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">{{ __('ui.likes') }}
                                        </h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('ui.likes_notification_desc') }}</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="like_notifications" value="1"
                                        {{ $user->like_notifications ? 'checked' : '' }} class="sr-only peer"
                                        onchange="this.form.submit()">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-100 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500">
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Comment Notifications -->
                        <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                                        <i class="fas fa-comment text-blue-500"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">
                                            {{ __('ui.comments') }}</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('ui.comments_notification_desc') }}</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="comment_notifications" value="1"
                                        {{ $user->comment_notifications ? 'checked' : '' }} class="sr-only peer"
                                        onchange="this.form.submit()">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-100 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500">
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Follow Notifications -->
                        <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user-plus text-green-500"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">
                                            {{ __('ui.new_followers') }}</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('ui.followers_notification_desc') }}</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="follow_notifications" value="1"
                                        {{ $user->follow_notifications ? 'checked' : '' }} class="sr-only peer"
                                        onchange="this.form.submit()">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-100 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500">
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Message Notifications -->
                        <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center">
                                        <i class="fas fa-envelope-open-text text-purple-500"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">
                                            {{ __('ui.messages') }}</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('ui.messages_notification_desc') }}</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center">
                                    <input type="checkbox" name="message_notifications" value="1"
                                        {{ $user->message_notifications ? 'checked' : '' }} class="sr-only peer"
                                        onchange="this.form.submit()">
                                    <div
                                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-100 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500">
                                    </div>
                                </label>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- TAB: SICUREZZA -->
        <div id="tab-security" class="tab-content {{ session('tab') === 'security' ? 'block' : 'hidden' }}">
            <!-- 2FA Verification Modal -->
            @if (session('two_factor_verify') ||
                    request()->get('verify_2fa') == '1' ||
                    ($user->two_factor_code && !$user->two_factor_enabled))
                <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
                    <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 max-w-md w-full">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">{{ __('ui.verify_2fa') }}
                        </h2>
                        <p class="text-gray-500 dark:text-gray-400 mb-4">{{ __('ui.verify_2fa_desc') }}</p>

                        <form action="{{ route('profile.two-factor.verify') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <input type="text" name="two_factor_code" placeholder="000000" maxlength="6"
                                    class="w-full px-4 py-3 text-center text-2xl tracking-widest border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500"
                                    required>
                                @error('two_factor_code')
                                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex gap-3">
                                <button type="submit"
                                    class="flex-1 px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600">
                                    {{ __('ui.verify') }}
                                </button>
                                <a href="{{ route('profile.two-factor.resend') }}"
                                    class="px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-900 dark:text-white">
                                    {{ __('ui.resend_code') }}
                                </a>
                            </div>
                        </form>

                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <form action="{{ route('profile.two-factor.cancel') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                    class="w-full px-4 py-2 text-gray-500 dark:text-gray-400 text-sm hover:text-gray-700 dark:hover:text-gray-300">
                                    {{ __('ui.cancel_and_close') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <div class="space-y-6">
                <!-- Change Password -->
                <div
                    class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
                    <header class="p-4 border-b border-gray-200 dark:border-gray-800">
                        <h1 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ __('ui.change_password_title') }}</h1>
                    </header>

                    <form action="{{ route('profile.password.update') }}" method="POST" class="p-6">
                        @csrf
                        @method('PUT')

                        @error('current_password')
                            <div
                                class="mb-4 p-3 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl">
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            </div>
                        @enderror

                        <div class="mb-4">
                            <label
                                class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.current_password') }}</label>
                            <input type="password" name="current_password"
                                class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500"
                                required>
                        </div>

                        <div class="mb-4">
                            <label
                                class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.new_password') }}</label>
                            <input type="password" name="new_password"
                                class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500"
                                required minlength="8">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                {{ __('ui.password_requirements') }}</p>
                        </div>

                        <div class="mb-6">
                            <label
                                class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.confirm_password') }}</label>
                            <input type="password" name="new_password_confirmation"
                                class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500"
                                required>
                        </div>

                        <button type="submit"
                            class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                            {{ __('ui.update_password_btn') }}
                        </button>
                    </form>
                </div>

                <!-- Two Factor Authentication -->
                @if (\App\Models\Setting::get('security_2fa_enabled', '1') === '1')
                    <div
                        class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
                        <header class="p-4 border-b border-gray-200 dark:border-gray-800">
                            <h1 class="text-lg font-semibold text-gray-900 dark:text-white">
                                {{ __('ui.two_factor_auth_title') }}</h1>
                        </header>

                        <div class="p-6">
                            <div
                                class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800 rounded-xl mb-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 {{ $user->two_factor_enabled ? 'bg-green-100 dark:bg-green-900/30' : 'bg-gray-100 dark:bg-gray-700' }} rounded-full flex items-center justify-center">
                                        <i
                                            class="fas {{ $user->two_factor_enabled ? 'fa-shield-alt text-green-500' : 'fa-shield-alt text-gray-400' }}"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">
                                            {{ $user->two_factor_enabled ? __('ui.two_factor_enabled') : __('ui.two_factor_disabled') }}
                                        </h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $user->two_factor_enabled ? __('ui.two_factor_protected') : __('ui.two_factor_add_security') }}
                                        </p>
                                    </div>
                                </div>

                                @if ($user->two_factor_enabled)
                                    <form action="{{ route('profile.two-factor.toggle') }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="px-4 py-2 border border-red-300 dark:border-red-600 text-red-500 rounded-lg text-sm font-semibold hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors">
                                            {{ __('ui.deactivate') }}
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('profile.two-factor.toggle') }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-lg text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all">
                                            {{ __('ui.activate') }}
                                        </button>
                                    </form>
                                @endif
                            </div>

                            @if (!$user->two_factor_enabled)
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    {{ __('ui.two_factor_info') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Delete Account -->
                <div
                    class="bg-white dark:bg-gray-900 border border-red-200 dark:border-red-800 rounded-2xl overflow-hidden shadow-sm">
                    <header class="p-4 border-b border-red-200 dark:border-red-800">
                        <h1 class="text-lg font-semibold text-red-600 dark:text-red-400">
                            {{ __('ui.delete_account') }}</h1>
                    </header>

                    <div class="p-6">
                        <p class="text-gray-500 dark:text-gray-400 mb-4">
                            {{ __('ui.delete_account_warning') }}
                        </p>

                        <button onclick="openDeleteModal()"
                            class="px-4 py-2 border border-red-300 dark:border-red-600 text-red-500 rounded-lg text-sm font-semibold hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors">
                            <i class="fas fa-trash mr-2"></i>{{ __('ui.delete_account') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Account Modal -->
        <div id="delete-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4 hidden">
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 max-w-md w-full">
                <h2 class="text-xl font-bold text-red-600 dark:text-red-400 mb-4">
                    {{ __('ui.confirm_delete_account') }}</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-4">{{ __('ui.enter_password_confirm') }}</p>

                <form action="{{ route('profile.delete') }}" method="POST" onsubmit="return confirmDelete(event)">
                    @csrf
                    @method('DELETE')

                    <div class="mb-4">
                        <label
                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">{{ __('ui.password') }}</label>
                        <input type="password" name="password"
                            class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500"
                            required>
                        @error('password')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="confirm_delete" value="1" required
                                class="w-4 h-4 text-orange-500 border-gray-300 rounded focus:ring-orange-500">
                            <span
                                class="text-sm text-gray-700 dark:text-gray-300">{{ __('ui.confirm_delete_checkbox') }}</span>
                        </label>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" onclick="closeDeleteModal()"
                            class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-900 dark:text-white">
                            {{ __('ui.cancel') }}
                        </button>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-red-500 text-white rounded-xl font-semibold hover:bg-red-600 transition-colors">
                            {{ __('ui.delete') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tab) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });

            // Show selected tab
            document.getElementById('tab-' + tab).classList.remove('hidden');

            // Update tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-white', 'dark:bg-gray-700', 'text-orange-500', 'shadow-sm');
                btn.classList.add('text-gray-600', 'dark:text-gray-400');
            });

            const activeBtn = document.querySelector('[data-tab="' + tab + '"]');
            activeBtn.classList.add('bg-white', 'dark:bg-gray-700', 'text-orange-500', 'shadow-sm');
            activeBtn.classList.remove('text-gray-600', 'dark:text-gray-400');

            // Update URL without reload
            history.replaceState(null, null, '?tab=' + tab);
        }

        function openDeleteModal() {
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
        }

        function confirmDelete(event) {
            event.preventDefault();
            if (confirm('Sei assolutamente sicuro di voler eliminare il tuo account? Questa azione è irreversibile!')) {
                event.target.submit();
            }
            return false;
        }

        // Close modal on outside click
        document.getElementById('delete-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Check URL for tab
        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab');
        if (tab) {
            switchTab(tab);
        }

        // Auto-show 2FA modal if session or URL param exists
        @if (session('two_factor_verify') || request()->get('verify_2fa') == '1')
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    const input = document.querySelector('input[name="two_factor_code"]');
                    if (input) {
                        input.focus();
                    }
                }, 100);
            });
        @endif
    </script>
</x-layout>
