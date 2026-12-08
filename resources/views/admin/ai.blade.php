<x-admin-layout title="{{ __('ui.admin_tab_ai') }}">
    <div class="max-w-6xl">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6">
            <div class="flex items-center gap-3 mb-6">
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-500 to-pink-500 text-white flex items-center justify-center shadow-lg shadow-orange-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 flex-shrink-0 text-center transition-colors duration-300 text-orange-400"
                        viewBox="0 0 24 24" fill="none">
                        <rect x="7" y="7" width="10" height="10" rx="2" stroke="currentColor"
                            stroke-width="1.5"></rect>
                        <path opacity="0.5" d="M4 9H7M4 15H7M17 9H20M17 15H20M9 4V7M15 4V7M9 17V20M15 17V20"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">{{ __('ui.admin_tab_ai') }}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Gestisci i provider e i modelli IA, mantenendo le impostazioni nel DB.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="group" value="ai">

                @php
                    $sections = [
                        [
                            'key' => 'ai_enabled',
                            'label' => 'Funzioni IA attive',
                            'type' => 'checkbox',
                            'desc' => 'Abilita le funzioni IA nel progetto (ricerca e moderazione)',
                        ],
                        [
                            'key' => 'ai_provider',
                            'label' => 'Provider IA',
                            'type' => 'select',
                            'options' => [
                                ['value' => 'none', 'label' => 'Disattivato'],
                                ['value' => 'openai', 'label' => 'OpenAI'],
                                ['value' => 'openrouter', 'label' => 'OpenRouter'],
                                ['value' => 'groq', 'label' => 'Groq (free tier)'],
                                ['value' => 'mistral', 'label' => 'Mistral'],
                                ['value' => 'ollama', 'label' => 'Ollama (locale)'],
                            ],
                        ],
                        [
                            'key' => 'ai_api_key',
                            'label' => 'API Key',
                            'type' => 'password',
                            'placeholder' => 'sk-... / opzionale per Ollama',
                        ],
                        [
                            'key' => 'ai_base_url',
                            'label' => 'Base URL',
                            'type' => 'text',
                            'placeholder' => 'https://api.openai.com/v1',
                            'desc' =>
                                'Esempi: OpenAI https://api.openai.com/v1, Groq https://api.groq.com/openai/v1, OpenRouter https://openrouter.ai/api/v1, Mistral https://api.mistral.ai/v1, Ollama http://localhost:11434/v1',
                        ],
                        [
                            'key' => 'ai_model',
                            'label' => 'Modello IA',
                            'type' => 'text',
                            'placeholder' => 'gpt-4o-mini / llama3-8b-8192 / mistral-small',
                            'desc' =>
                                'Esempi: OpenAI gpt-4o-mini, Groq llama3-8b-8192, OpenRouter meta-llama/llama-3.1-8b-instruct:free, Ollama llama3',
                        ],
                        [
                            'key' => 'ai_search_enabled',
                            'label' => 'Ricerca intelligente',
                            'type' => 'checkbox',
                            'desc' => 'Espandi le ricerche con contesto semantico',
                        ],
                        [
                            'key' => 'ai_moderation_enabled',
                            'label' => 'Moderazione IA',
                            'type' => 'checkbox',
                            'desc' => 'Valuta i testi per contenuti non sicuri',
                        ],
                    ];

                    $humanizeKey = function (string $key): string {
                        return ucwords(str_replace('_', ' ', $key));
                    };

                    $translateFallbackText = function (?string $text): ?string {
                        if (!$text) {
                            return null;
                        }
                        return __($text) === $text ? $text : __($text);
                    };

                    $settingText = function (array $section, string $type) use ($humanizeKey, $translateFallbackText) {
                        $langKey = "ui.admin_settings.{$section['key']}.{$type}";
                        if (__($langKey) !== $langKey) {
                            return __($langKey);
                        }

                        if ($type === 'label') {
                            $label = $section['label'] ?? $humanizeKey($section['key']);
                            return $translateFallbackText($label);
                        }
                        if ($type === 'desc') {
                            return $translateFallbackText($section['desc'] ?? null);
                        }
                        if ($type === 'placeholder') {
                            return $translateFallbackText($section['placeholder'] ?? null);
                        }
                        return null;
                    };
                @endphp

                <div class="space-y-6">
                    @foreach ($sections as $section)
                        @if ($section['type'] === 'text' || $section['type'] === 'email' || $section['type'] === 'password')
                            <div data-setting-highlight="{{ $section['key'] }}">
                                <label class="block text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $settingText($section, 'label') }}
                                </label>
                                <input type="{{ $section['type'] }}" name="settings[{{ $section['key'] }}]"
                                    value="{{ old('settings.' . $section['key'], App\Models\Setting::get($section['key'], '')) }}"
                                    placeholder="{{ $settingText($section, 'placeholder') ?? '' }}"
                                    class="mt-2 w-full px-4 py-3 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-orange-500/40 focus:border-orange-500">
                                @isset($section['desc'])
                                    <p class="text-sm text-gray-500 mt-2">{{ $settingText($section, 'desc') }}</p>
                                @endisset
                            </div>
                        @elseif($section['type'] === 'textarea')
                            <div data-setting-highlight="{{ $section['key'] }}">
                                <label class="block text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $settingText($section, 'label') }}
                                </label>
                                <textarea name="settings[{{ $section['key'] }}]" rows="3"
                                    placeholder="{{ $settingText($section, 'placeholder') ?? '' }}"
                                    class="mt-2 w-full px-4 py-3 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-orange-500/40 focus:border-orange-500">{{ old('settings.' . $section['key'], App\Models\Setting::get($section['key'], '')) }}</textarea>
                                @isset($section['desc'])
                                    <p class="text-sm text-gray-500 mt-2">{{ $settingText($section, 'desc') }}</p>
                                @endisset
                            </div>
                        @elseif($section['type'] === 'checkbox')
                            <div data-setting-highlight="{{ $section['key'] }}"
                                class="flex items-start justify-between gap-4 p-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50/60 dark:bg-gray-900/40">
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ $settingText($section, 'label') }}
                                    </p>
                                    @isset($section['desc'])
                                        <p class="text-sm text-gray-500 mt-1">{{ $settingText($section, 'desc') }}</p>
                                    @endisset
                                </div>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only" name="settings[{{ $section['key'] }}]"
                                        value="1"
                                        {{ App\Models\Setting::get($section['key'], '0') === '1' ? 'checked' : '' }}>
                                    <div
                                        class="w-11 h-6 bg-gray-200 rounded-full dark:bg-gray-700 peer-focus:ring-2 peer-focus:ring-orange-500/40 transition relative">
                                        <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow-sm transition-transform duration-300"
                                            style="transform: translateX({{ App\Models\Setting::get($section['key'], '0') === '1' ? '20px' : '0px' }});">
                                        </div>
                                    </div>
                                </label>
                            </div>
                        @elseif($section['type'] === 'select')
                            <div data-setting-highlight="{{ $section['key'] }}">
                                <label class="block text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $settingText($section, 'label') }}
                                </label>
                                <select name="settings[{{ $section['key'] }}]"
                                    class="mt-2 w-full px-4 py-3 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500/40 focus:border-orange-500">
                                    @foreach ($section['options'] ?? [] as $option)
                                        <option value="{{ $option['value'] }}"
                                            {{ App\Models\Setting::get($section['key'], '') == $option['value'] ? 'selected' : '' }}>
                                            {{ $option['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                                @isset($section['desc'])
                                    <p class="text-sm text-gray-500 mt-2">{{ $settingText($section, 'desc') }}</p>
                                @endisset
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="flex justify-end mt-8">
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-semibold shadow-lg shadow-orange-500/30 hover:from-orange-400 hover:to-pink-400 transition">
                        {{ __('ui.save_changes') ?? 'Salva modifiche' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
