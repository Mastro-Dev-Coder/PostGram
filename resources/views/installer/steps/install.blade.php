<!-- Step 6: Install -->
<div class="text-center">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Installazione</h2>
    
    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 text-left max-w-md mx-auto mb-6">
        <h3 class="font-semibold text-gray-900 dark:text-white mb-4">Riepilogo Installazione:</h3>
        
        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Database:</span>
                <span class="text-gray-900 dark:text-white font-medium">{{ session('installer_data.database.database', 'postgram') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Host:</span>
                <span class="text-gray-900 dark:text-white font-medium">{{ session('installer_data.database.host', '127.0.0.1') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Nome Sito:</span>
                <span class="text-gray-900 dark:text-white font-medium">{{ session('installer_data.site.site_name', 'Postgram') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Admin Email:</span>
                <span class="text-gray-900 dark:text-white font-medium">{{ session('installer_data.admin.email', 'admin@postgram.test') }}</span>
            </div>
        </div>
        
        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                <i class="fas fa-info-circle mr-1"></i>
                L'installazione creerà tutte le tabelle del database e configurerà il sito con le impostazioni fornite.
            </p>
        </div>
    </div>
    
    <div id="installProgress" class="hidden mb-6">
        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
            <div class="bg-gradient-to-r from-orange-500 to-pink-500 h-2.5 rounded-full" style="width: 100%"></div>
        </div>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Installazione in corso...</p>
    </div>
    
    <div id="installStatus"></div>
    
    <div class="mt-6 flex gap-4 justify-center">
        <a href="{{ route('installer.step', ['step' => 'admin']) }}" class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Indietro
        </a>
        <button type="button" id="installBtn" onclick="runInstall()"
            class="px-8 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg">
            <i class="fas fa-play mr-2"></i> Installa Ora
        </button>
    </div>
</div>
