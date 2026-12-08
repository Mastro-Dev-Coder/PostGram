<x-installer-layout>
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-50 via-pink-50 to-purple-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
        <div class="text-center max-w-lg mx-auto px-4">
            <!-- Success Icon -->
            <div class="mb-8">
                <div
                    class="w-24 h-24 mx-auto bg-gradient-to-r from-green-400 to-emerald-500 rounded-full flex items-center justify-center shadow-2xl animate-pulse">
                    <i class="fas fa-check text-5xl text-white"></i>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Installazione Completata! 🎉
            </h1>

            <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
                Postgram è stato installato con successo. Ora puoi accedere al pannello di amministrazione e iniziare a
                utilizzare la piattaforma.
            </p>

            <!-- Admin Info Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 mb-8 text-left">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                    <i class="fas fa-user-shield text-orange-500 mr-2"></i>
                    Credenziali Amministratore
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Email:</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $adminEmail }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Password:</span>
                        <span class="text-gray-900 dark:text-white font-medium">••••••••</span>
                    </div>
                </div>
                <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                    <p class="text-xs text-yellow-800 dark:text-yellow-200">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Conserva queste credenziali in un luogo sicuro. La password non può essere recuperata.
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('admin.dashboard') }}"
                    class="px-8 py-4 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Vai al Pannello Admin
                </a>
                <a href="{{ url('/') }}"
                    class="px-8 py-4 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                    <i class="fas fa-home mr-2"></i>
                    Vai al Sito
                </a>
            </div>

            <!-- Footer -->
            <div class="mt-12 text-sm text-gray-500 dark:text-gray-400">
                <p>Grazie per aver scelto Postgram!</p>
            </div>
        </div>
    </div>
</x-installer-layout>
