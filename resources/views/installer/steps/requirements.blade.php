<div class="text-center">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
        Requisiti di Sistema
    </h2>

    <div class="space-y-4 text-left max-w-md mx-auto">
        @php $allOk = collect($requirements)->every('ok'); @endphp

        @foreach ($requirements as $req)
            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
                <div class="flex items-center">
                    <i class="fas {{ $req['icon'] }} text-orange-500 mr-3 text-xl"></i>
                    <span class="text-gray-700 dark:text-gray-300">
                        {{ $req['label'] }}
                    </span>
                </div>

                @if ($req['ok'])
                    <span class="text-emerald-500">
                        <i class="fas fa-check-circle text-xl"></i>
                    </span>
                @else
                    <span class="text-red-500">
                        <i class="fas fa-times-circle text-xl"></i>
                    </span>
                @endif
            </div>
        @endforeach
    </div>

    <form action="{{ route('installer.post-step') }}" method="POST" data-step="requirements"
        class="installer-form mt-8">
        @csrf
        <input type="hidden" name="step" value="requirements">

        <button type="submit" {{ !$allOk ? 'disabled' : '' }}
            class="px-8 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white font-semibold rounded-xl transition-all shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
            Continua <i class="fas fa-arrow-right ml-2"></i>
        </button>
    </form>

    @unless ($allOk)
        <p class="text-red-500 text-sm mt-4">
            Alcuni requisiti non sono soddisfatti. Sistemali prima di continuare.
        </p>
    @endunless
</div>
