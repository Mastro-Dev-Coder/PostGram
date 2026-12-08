<x-layout hideLayout="true" title="Manutenzione">
    <div class="min-h-[70vh] flex items-center justify-center">
        <div class="flex flex-col items-center text-center px-6 max-w-lg mx-auto">
            <div class="relative mx-auto mb-8">
                <div
                    class="w-24 h-24 bg-gradient-to-br from-orange-500 to-pink-500 rounded-3xl flex items-center justify-center shadow-2xl shadow-orange-500/30 animate-pulse">
                    <i class="fas fa-tools text-white text-4xl"></i>
                </div>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">
                <span class="bg-gradient-to-r from-orange-500 to-pink-500 bg-clip-text text-transparent">
                    Manutenzione
                </span>
            </h1>

            <p class="text-lg text-gray-600 dark:text-gray-300 mb-6 font-medium">
                {{ App\Models\Setting::get('site_name') }}
            </p>

            <div
                class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-200 dark:border-gray-700 mb-8">
                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                    <i class="fas fa-info-circle text-orange-500 mr-2"></i>
                    {{ App\Models\Setting::get('site_maintenance_message') }}
                </p>
            </div>

            <div class="flex items-center justify-center gap-3 mb-8">
                <div class="flex items-center gap-2 px-4 py-2 bg-orange-100 dark:bg-orange-900/30 rounded-full">
                    <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                    <span class="text-sm font-medium text-orange-600 dark:text-orange-400">In manutenzione</span>
                </div>
            </div>

            <button onclick="window.location.reload()"
                class="px-8 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-full hover:shadow-lg hover:shadow-orange-500/30 transition-all duration-300 hover:scale-105 flex items-center gap-2 mx-auto">
                <i class="fas fa-sync-alt"></i>
                <span>Riprova</span>
            </button>

            <p class="text-sm text-gray-400 dark:text-gray-500 mt-10">
                <i class="fas fa-shield-alt mr-1"></i>
                {{ App\Models\Setting::get('site_name') }} - {{ App\Models\Setting::get('site_description') }}
            </p>
        </div>
    </div>
</x-layout>
