<x-layout title="Registrati">
    @php
        $showCaptcha =
            \App\Models\Setting::get('security_captcha_enabled', '0') === '1' &&
            \App\Models\Setting::get('security_captcha_on_register', '0') === '1';
    @endphp
    <div class="max-w-md mx-auto mt-10">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-8 text-center shadow-sm">
            <div class="mb-6">
                <div class="flex items-center justify-center">
                    <img class="w-20 h-20 rounded-lg" src="{{ asset('storage/' . App\Models\Setting::get('site_logo')) }}"
                        alt="{{ App\Models\Setting::get('site_name') }}">
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Iscriviti</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Iscriviti per vedere foto e video dei tuoi amici.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="text-left">
                @csrf

                <div class="mb-4">
                    <input type="text" name="name" placeholder="Nome completo" value="{{ old('name') }}"
                        required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    @error('name')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">@</span>
                        <input type="text" name="username" placeholder="Nome utente" value="{{ old('username') }}"
                            required
                            class="w-full pl-8 pr-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    </div>
                    @error('username')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="password" name="password" placeholder="Password" required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    @error('password')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                    <!-- Password requirements info -->
                    @php
                        $minLength = \App\Models\Setting::get('security_password_min_length', '8');
                        $requireUpper = \App\Models\Setting::get('security_require_uppercase', '1') === '1';
                        $requireNumber = \App\Models\Setting::get('security_require_number', '1') === '1';
                        $requireSpecial = \App\Models\Setting::get('security_require_special', '0') === '1';
                    @endphp
                    <div class="mt-2 text-xs text-gray-500 dark:text-gray-400 space-y-1">
                        <p class="font-medium">Requisiti password:</p>
                        <ul class="list-disc list-inside space-y-0.5 ml-2">
                            <li class="{{ $minLength ? 'text-green-500' : '' }}">Almeno {{ $minLength }} caratteri
                            </li>
                            @if ($requireUpper)
                                <li>Almeno una lettera maiuscola</li>
                            @endif
                            @if ($requireNumber)
                                <li>Almeno un numero</li>
                            @endif
                            @if ($requireSpecial)
                                <li>Almeno un carattere speciale</li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="mb-6">
                    <input type="password" name="password_confirmation" placeholder="Conferma password" required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                </div>

                @if ($showCaptcha)
                    <div class="mb-6">
                        <div class="g-recaptcha" data-sitekey="{{ \App\Models\Setting::get('nocaptcha_sitekey', '') }}"></div>
                        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                        @error('g-recaptcha-response')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                @endif

                <button type="submit"
                    class="w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">Iscriviti</button>
            </form>

            <div class="flex items-center my-6">
                <div class="flex-1 border-t border-gray-200 dark:border-gray-700"></div>
                <span class="px-4 text-xs text-gray-500 uppercase">OPPURE</span>
                <div class="flex-1 border-t border-gray-200 dark:border-gray-700"></div>
            </div>

            <a href="#"
                class="inline-flex items-center justify-center w-full px-4 py-3 text-white rounded-xl font-semibold transition-colors"
                style="background-color: #0095f6;">
                <i class="fab fa-facebook mr-2"></i> Accedi con Facebook
            </a>

            <p class="text-xs text-gray-500 dark:text-gray-400 mt-6 leading-5">
                Iscrivendoti, accetti le nostre Condizioni e la nostra Informativa sulla privacy.
            </p>
        </div>

        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 text-center mt-4 shadow-sm">
            <p class="text-sm text-gray-900 dark:text-white">Hai un account? <a href="{{ route('login') }}"
                    class="text-orange-500 font-semibold hover:underline">Accedi</a></p>
        </div>
    </div>
</x-layout>
