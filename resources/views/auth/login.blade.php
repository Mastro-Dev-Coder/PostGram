<x-layout title="{{ __('ui.login') }}">
    @php
        $showRemember = \App\Models\Setting::get('login_remember_me', '1') === '1';
        $allowRegistration = \App\Models\Setting::get('login_registration_enabled', '1') === '1';
        $showGoogle = \App\Models\Setting::get('login_social_google', '0') === '1';
        $showFacebook = \App\Models\Setting::get('login_social_facebook', '0') === '1';
        $showApple = \App\Models\Setting::get('login_social_apple', '0') === '1';
        $showCaptcha =
            \App\Models\Setting::get('security_captcha_enabled', '0') === '1' &&
            \App\Models\Setting::get('security_captcha_on_login', '0') === '1';
    @endphp

    <div class="max-w-md mx-auto mt-10">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-8 text-center shadow-sm">
            <div class="mb-6">
                <div class="flex items-center justify-center">
                    <img class="w-20 h-20 rounded-lg" src="{{ asset('storage/' . App\Models\Setting::get('site_logo')) }}"
                        alt="{{ App\Models\Setting::get('site_name') }}">
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                    {{ App\Models\Setting::get('site_name') }}</h1>
                <p class="text-gray-500 dark:text-gray-400">{{ __('ui.login_subtitle') ?? 'Accedi per vedere foto e video dei tuoi amici.' }}</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="text-left">
                @csrf

                <div class="mb-4">
                    <input type="email" name="email" placeholder="{{ __('ui.email') }}" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="password" name="password" placeholder="{{ __('ui.password') }}" required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    @error('password')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                @if ($showRemember)
                    <div class="mb-4 flex items-center">
                        <input type="checkbox" name="remember" id="remember"
                            class="w-4 h-4 text-orange-500 border-gray-300 rounded focus:ring-orange-500 dark:focus:ring-orange-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="remember" class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ __('ui.remember_me') }}</label>
                    </div>
                @endif

                @if ($showCaptcha)
                    <div class="mb-4">
                        <div class="g-recaptcha" data-sitekey="{{ \App\Models\Setting::get('nocaptcha_sitekey', '') }}">
                        </div>
                        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                        @error('g-recaptcha-response')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

                <button type="submit"
                    class="w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl disabled:opacity-50"
                    disabled>{{ __('ui.login') }}</button>
            </form>

            @if ($showGoogle || $showFacebook || $showApple)
                <div class="flex items-center my-6">
                    <div class="flex-1 border-t border-gray-200 dark:border-gray-700"></div>
                    <span class="px-4 text-xs text-gray-500 uppercase">{{ __('ui.or') ?? 'OR' }}</span>
                    <div class="flex-1 border-t border-gray-200 dark:border-gray-700"></div>
                </div>

                <div class="space-y-3">
                    @if ($showGoogle)
                        <a href="{{ route('social.login', 'google') }}"
                            class="inline-flex items-center justify-center w-full px-4 py-3 text-white rounded-xl font-semibold transition-colors"
                            style="background-color: #4285F4;">
                            <i class="fab fa-google mr-2"></i> {{ __('ui.login_with_google') ?? 'Accedi con Google' }}
                        </a>
                    @endif

                    @if ($showFacebook)
                        <a href="{{ route('social.login', 'facebook') }}"
                            class="inline-flex items-center justify-center w-full px-4 py-3 text-white rounded-xl font-semibold transition-colors"
                            style="background-color: #1877F2;">
                            <i class="fab fa-facebook mr-2"></i> {{ __('ui.login_with_facebook') ?? 'Accedi con Facebook' }}
                        </a>
                    @endif

                    @if ($showApple)
                        <a href="{{ route('social.login', 'apple') }}"
                            class="inline-flex items-center justify-center w-full px-4 py-3 text-white rounded-xl font-semibold transition-colors"
                            style="background-color: #000000;">
                            <i
                                class="fab fa-apple mr-2\"></i> Accedi con Apple
                </a>
@endif
            </div>
            @endif

            <div class="mt-6">
                                <a href="{{ route('password.request') }}"
                                    class="text-sm text-blue-600 dark:text-blue-400 hover:underline">{{ __('ui.forgot_password') }}</a>
                </div>
        </div>

        @if ($allowRegistration)
            <div
                class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 text-center mt-4 shadow-sm">
                <p class="text-sm text-gray-900 dark:text-white">{{ __('ui.no_account') ?? 'Non hai un account?' }} <a href="{{ route('register') }}"
                        class="text-orange-500 font-semibold hover:underline">{{ __('ui.register') }}</a></p>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = form.querySelector('button[type="submit"]');
            const passwordInput = form.querySelector('input[name="password"]');
            const emailInput = form.querySelector('input[name="email"]');

            function checkForm() {
                const emailValid = emailInput.value.trim();
                const passwordValid = passwordInput.value.trim();
                submitBtn.disabled = !emailValid || !passwordValid;
            }

            emailInput.addEventListener('input', checkForm);
            passwordInput.addEventListener('input', checkForm);

            // Check remember checkbox on load if it has a value
            const rememberCheckbox = form.querySelector('input[name="remember"]');
            if (rememberCheckbox && rememberCheckbox.checked) {
                checkForm();
            }
        });
    </script>
</x-layout>
