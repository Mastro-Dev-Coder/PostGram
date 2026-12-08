<!-- Step 3: Database -->
<div class="text-center">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Configurazione Database</h2>
    
    <form action="{{ route('installer.post-step') }}" method="POST" data-step="database" class="installer-form text-left max-w-md mx-auto">
        @csrf
        <input type="hidden" name="step" value="database">
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Host Database</label>
                <input type="text" name="host" id="host" value="127.0.0.1" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Porta</label>
                <input type="text" name="port" id="port" value="3306" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nome Database</label>
                <input type="text" name="database" id="database" value="postgram" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username</label>
                <input type="text" name="username" id="username" value="root" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
                <input type="password" name="password" id="password"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
        </div>
        
        <div class="mt-4">
            <button type="button" id="testBtn" onclick="testDatabase()"
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                <i class="fas fa-plug mr-2"></i> Test Connessione
            </button>
            <div id="testResult"></div>
        </div>
        
        <div class="mt-6 flex gap-4">
            <a href="{{ route('installer.step', ['step' => 'license']) }}" class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 text-center hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Indietro
            </a>
            <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg">
                Continua <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </form>
</div>
