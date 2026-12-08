<!-- Step 2: License -->
<div class="text-center">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Licenza d'uso</h2>
    
    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 text-left max-w-2xl mx-auto mb-6 max-h-64 overflow-y-auto">
        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">
            <strong>Postgram Social Media Platform</strong><br><br>
            Copyright (c) 2024 Postgram<br><br>
            Questo software è rilasciato sotto licenza MIT.<br><br>
            Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the "Software"), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:<br><br>
            The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.<br><br>
            THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
        </p>
    </div>
    
    <form action="{{ route('installer.post-step') }}" method="POST" data-step="license" class="installer-form mt-8">
        @csrf
        <input type="hidden" name="step" value="license">
        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-xl hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
            Accetta e Continua <i class="fas fa-arrow-right ml-2"></i>
        </button>
    </form>
</div>
