<x-layout :hideLayout="true" title="Errore 404">
    <div class="bg-gray-100 dark:bg-gray-900 min-h-screen flex items-center justify-center">
        <div class="text-center px-4">
            <div class="mb-8">
                <i class="fas fa-ghost text-6xl text-gray-400 dark:text-gray-600 mb-4"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">404</h1>
            <p class="text-xl text-gray-600 dark:text-gray-400 mb-8">Oops! La pagina che stai cercando non esiste.</p>
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                <i class="fas fa-home"></i>
                Torna alla home
            </a>
        </div>
    </div>
</x-layout>
