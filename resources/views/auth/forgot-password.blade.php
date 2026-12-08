<x-layout title="Password Dimenticata">
    <div class="max-w-md mx-auto mt-10">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-8 text-center shadow-sm">
            <div class="mb-6">
                <div class="flex items-center justify-center">
                    <img class="w-20 h-20 rounded-lg" src="{{ asset('storage/' . App\Models\Setting::get('site_logo')) }}"
                        alt="{{ App\Models\Setting::get('site_name') }}">
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Problemi di accesso?</h1>
                <p class="text-gray-500 dark:text-gray-400">Inserisci la tua email e ti invieremo un link per reimpostare
                    la password.</p>
            </div>

            @if (session('status'))
                <div
                    class="mb-4 p-4 bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 rounded-xl text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="text-left">
                @csrf

                <div class="mb-4">
                    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                    Invia link di reset
                </button>
            </form>

            <div class="mt-6">
                <a href="{{ route('login') }}" class="text-sm text-orange-500 hover:underline">Torna al login</a>
            </div>
        </div>
    </div>
</x-layout>
