<x-layout title="Reset Password">
    <div class="max-w-md mx-auto mt-10">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-8 text-center shadow-sm">
            <div class="mb-6">
                <div class="flex items-center justify-center">
                    <img class="w-20 h-20 rounded-lg" src="{{ asset('storage/' . App\Models\Setting::get('site_logo')) }}"
                        alt="{{ App\Models\Setting::get('site_name') }}">
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Reimposta password</h1>
                <p class="text-gray-500 dark:text-gray-400">Inserisci la tua nuova password.</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded-xl text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="text-left">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="mb-4">
                    <input type="password" name="password" placeholder="Nuova password" required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                </div>

                <div class="mb-4">
                    <input type="password" name="password_confirmation" placeholder="Conferma password" required
                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50 dark:bg-gray-800 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                </div>

                <button type="submit"
                    class="w-full px-4 py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg hover:shadow-xl">
                    Reimposta password
                </button>
            </form>
        </div>
    </div>
</x-layout>
