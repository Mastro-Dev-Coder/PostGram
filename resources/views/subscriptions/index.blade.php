<x-layout title="Abbonamenti">
    <div class="max-w-3xl mx-auto py-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Abbonamenti</h1>
        <p class="text-gray-500 dark:text-gray-400 mb-8">Sblocca vantaggi esclusivi per il tuo profilo</p>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-xl">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-xl">{{ session('error') }}</div>
        @endif

        @if ($active)
            <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm mb-8">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-orange-500 to-pink-500 flex items-center justify-center">
                        <i class="fas fa-crown text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Piano {{ ucfirst($active->plan) }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            Attivo dal {{ $active->starts_at->format('d/m/Y') }}
                            @if ($active->ends_at)
                                · Scade il {{ $active->ends_at->format('d/m/Y') }}
                            @endif
                        </p>
                    </div>
                    <span class="ml-auto px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">Attivo</span>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 mb-4">
                    <h4 class="text-sm font-semibold mb-2">Vantaggi inclusi:</h4>
                    <ul class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Vedi chi visita il tuo profilo</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Statistiche avanzate</li>
                        @if ($active->plan === 'business')
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Badge azienda verificata</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Titolo personalizzato sul profilo</li>
                        @endif
                        <li><i class="fas fa-check text-green-500 mr-2"></i>Supporto prioritario</li>
                    </ul>
                </div>
                <form action="{{ route('subscriptions.cancel') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-semibold" onclick="return confirm('Cancellare l\'abbonamento?')">Cancella abbonamento</button>
                </form>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border-2 border-transparent hover:border-orange-500 transition">
                    <div class="text-center py-6">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-orange-500 to-pink-500 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-crown text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Premium</h3>
                        <p class="text-3xl font-bold text-orange-500 mb-2">€4.99<span class="text-sm text-gray-400">/mese</span></p>
                        <ul class="text-sm text-gray-500 space-y-2 mb-6 text-left max-w-xs mx-auto">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Vedi chi visita il profilo</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Statistiche avanzate</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Supporto prioritario</li>
                        </ul>
                        <form action="{{ route('subscriptions.subscribe') }}" method="POST">
                            @csrf
                            <input type="hidden" name="plan" value="premium">
                            <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold py-3 rounded-full hover:opacity-90 transition">
                                @if($stripeEnabled) Abbonati con Stripe @else Abbonati ora @endif
                            </button>
                        </form>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-2xl p-6 shadow-sm border-2 border-transparent hover:border-orange-500 transition">
                    <div class="text-center py-6">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-building text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Business</h3>
                        <p class="text-3xl font-bold text-blue-500 mb-2">€9.99<span class="text-sm text-gray-400">/mese</span></p>
                        <ul class="text-sm text-gray-500 space-y-2 mb-6 text-left max-w-xs mx-auto">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Tutto del piano Premium</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Badge azienda verificata</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Titolo personalizzato sul profilo</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Priorità nei suggerimenti</li>
                        </ul>
                        <form action="{{ route('subscriptions.subscribe') }}" method="POST">
                            @csrf
                            <input type="hidden" name="plan" value="business">
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-500 text-white font-semibold py-3 rounded-full hover:opacity-90 transition">
                                @if($stripeEnabled) Abbonati con Stripe @else Abbonati ora @endif
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            @if(!$stripeEnabled)
                <div class="mt-6 p-4 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded-xl text-sm">
                    <i class="fas fa-info-circle mr-1"></i> Stripe non è ancora configurato. Gli abbonamenti verranno attivati direttamente in modalità test. L'amministratore può configurare Stripe nelle impostazioni.
                </div>
            @endif
        @endif
    </div>
</x-layout>
