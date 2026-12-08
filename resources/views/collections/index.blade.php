<x-layout title="Collezioni">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Le mie collezioni</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Salva e organizza i tuoi post preferiti</p>
            </div>
            <button onclick="document.getElementById('createCollectionModal').classList.remove('hidden')"
                    class="px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-full text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg">
                + Nuova collezione
            </button>
        </div>

        @if($collections->isEmpty())
            <div class="text-center py-16">
                <div class="bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 text-orange-400" viewBox="0 0 24 24" fill="none">
                        <path d="M21 16.0909V11.0975C21 6.80891 21 4.6646 19.682 3.3323C18.364 2 16.2426 2 12 2C7.75736 2 5.63604 2 4.31802 3.3323C3 4.6646 3 6.80891 3 11.0975V16.0909C3 19.1875 3 20.7358 3.73411 21.4123C4.08421 21.735 4.52615 21.9377 4.99692 21.9915C5.98402 22.1045 7.13673 21.0849 9.44216 19.0458C10.4612 18.1445 10.9708 17.6938 11.5603 17.5751C11.8506 17.5166 12.1494 17.5166 12.4397 17.5751C13.0292 17.6938 13.5388 18.1445 14.5578 19.0458C16.8633 21.0849 18.016 22.1045 19.0031 21.9915C19.4739 21.9377 19.9158 21.735 20.2659 21.4123C21 20.7358 21 19.1875 21 16.0909Z" stroke="currentColor" stroke-width="1.5"/>
                        <path opacity="0.5" d="M15 6H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Nessuna collezione</h2>
                <p class="text-gray-500 dark:text-gray-400">Crea la tua prima collezione per organizzare i post salvati</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($collections as $collection)
                    <a href="{{ route('collections.show', $collection) }}"
                       class="group relative aspect-[4/5] rounded-2xl overflow-hidden bg-white dark:bg-gray-800 shadow-sm hover:shadow-md transition-all">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent z-10"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 z-20">
                            <h3 class="text-white font-semibold text-lg">{{ $collection->name }}</h3>
                            <p class="text-white/80 text-sm">{{ $collection->posts_count }} post</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <div id="createCollectionModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/50">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md mx-4 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Nuova collezione</h2>
                <button onclick="document.getElementById('createCollectionModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none">
                        <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
            <form action="{{ route('collections.store') }}" method="POST">
                @csrf
                <input type="text" name="name" placeholder="Nome collezione" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500 mb-4">
                <label class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400 mb-6">
                    <input type="checkbox" name="is_private" value="1"
                           class="rounded border-gray-300 dark:border-gray-600 text-orange-500 focus:ring-orange-500">
                    Collezione privata
                </label>
                <button type="submit"
                        class="w-full py-3 bg-gradient-to-r from-orange-500 to-pink-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-pink-600 transition-all">
                    Crea collezione
                </button>
            </form>
        </div>
    </div>
</x-layout>
