<!-- Step 5: Admin User -->
<div class="text-center">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Account Amministratore</h2>
    
    <form action="{{ route('installer.post-step') }}" method="POST" data-step="admin" class="installer-form text-left max-w-md mx-auto">
        @csrf
        <input type="hidden" name="step" value="admin">
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nome Completo <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="Admin" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username <span class="text-red-500">*</span></label>
                <input type="text" name="username" id="username" value="admin" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" value="admin@postgram.test" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password" id="password" value="admin123" required minlength="8"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Minimo 8 caratteri</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Conferma Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" value="admin123" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>
        </div>
        
        <div class="mt-6 flex gap-4">
            <a href="{{ route('installer.step', ['step' => 'site']) }}" class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 text-center hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Indietro
            </a>
            <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg">
                Continua <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </form>
</div>
