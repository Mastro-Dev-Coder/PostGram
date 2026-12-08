<!-- Step 4: Site Configuration -->
<div class="text-center">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Configurazione Sito</h2>

    <form action="{{ route('installer.post-step') }}" method="POST" data-step="site"
        class="installer-form text-left max-w-md mx-auto">
        @csrf
        <input type="hidden" name="step" value="site">

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nome del Sito <span
                        class="text-red-500">*</span></label>
                <input type="text" name="site_name" id="site_name" value="Postgram" required
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descrizione del
                    Sito</label>
                <textarea name="site_description" id="site_description" rows="3"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                    placeholder="Una moderna piattaforma di social media">Una moderna piattaforma di social media</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">URL del Sito</label>
                <input type="url" name="site_url" id="site_url" value="{{ request()->root() }}"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Lingua
                    Predefinita</label>
                <select name="site_language" id="site_language"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    <option value="it" selected>Italiano</option>
                    <option value="en">English</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fuso Orario</label>
                <select name="site_timezone" id="site_timezone"
                    class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    <option value="Europe/Rome" selected>Europe/Rome (GMT+1)</option>
                    <option value="UTC">UTC</option>
                    <option value="America/New_York">America/New_York (GMT-5)</option>
                    <option value="America/Los_Angeles">America/Los_Angeles (GMT-8)</option>
                    <option value="Europe/London">Europe/London (GMT+0)</option>
                    <option value="Europe/Paris">Europe/Paris (GMT+1)</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex gap-4">
            <a href="{{ route('installer.step', ['step' => 'database']) }}"
                class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-700 dark:text-gray-300 text-center hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Indietro
            </a>
            <button type="submit"
                class="flex-1 px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg">
                Continua <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </form>
</div>
