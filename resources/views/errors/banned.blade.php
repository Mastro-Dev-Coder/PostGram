<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.account_banned') }} - {{ App\Models\Setting::get('site_name') }}</title>
    <link rel="shortcut icon" href="{{ asset('storage/' . App\Models\Setting::get('site_favicon')) }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center">
    <div class="text-center px-4">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 max-w-md mx-auto">
            <div
                class="w-20 h-20 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-ban text-red-500 text-4xl"></i>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">{{ __('ui.account_banned') }}</h1>

            <p class="text-gray-600 dark:text-gray-400 mb-6">
                {{ __('ui.account_banned_message') }}
            </p>

            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6">
                <p class="text-sm text-red-600 dark:text-red-400">
                    <i class="fas fa-info-circle mr-2"></i>
                    {{ __('ui.contact_admin_ban') }}
                </p>
                <a href="{{ route('contact') }}"
                    class="inline-block mt-3 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm">
                    <i class="fas fa-envelope mr-2"></i>
                    {{ __('ui.contact_us') }}
                </a>
            </div>

            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __('ui.thank_you') }}
            </p>
        </div>
    </div>
</body>

</html>
