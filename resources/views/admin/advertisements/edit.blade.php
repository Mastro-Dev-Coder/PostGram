<x-admin-layout title="Modifica pubblicità">
    <div class="max-w-2xl">
        <a href="{{ route('admin.advertisements') }}" class="text-sm text-orange-500 hover:text-orange-600 mb-4 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Torna alle pubblicità
        </a>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Modifica pubblicità</h1>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-xl">{{ session('success') }}</div>
        @endif

        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm">
            <form action="{{ route('admin.advertisements.update', $advertisement) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Titolo</label>
                    <input type="text" name="title" value="{{ old('title', $advertisement->title) }}" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Immagine attuale</label>
                    <img src="{{ asset('storage/' . $advertisement->image) }}" class="w-48 h-28 rounded object-cover mb-2">
                    <input type="file" name="image" accept="image/*" class="w-full text-gray-700 dark:text-gray-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-orange-50 dark:file:bg-orange-900/30 file:text-orange-700 dark:file:text-orange-300 hover:file:bg-orange-100 dark:hover:file:bg-orange-900/50">
                    <p class="text-xs text-gray-500 mt-1">Lascia vuoto per mantenere l'immagine corrente</p>
                    @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Link (opzionale)</label>
                    <input type="url" name="link" value="{{ old('link', $advertisement->link) }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                    @error('link') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Posizione</label>
                    <select name="placement" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                        <option value="feed" {{ $advertisement->placement === 'feed' ? 'selected' : '' }}>Feed (tra i post)</option>
                        <option value="stories" {{ $advertisement->placement === 'stories' ? 'selected' : '' }}>Storie</option>
                        <option value="sidebar" {{ $advertisement->placement === 'sidebar' ? 'selected' : '' }}>Sidebar</option>
                    </select>
                </div>
                <div class="mb-4 flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" {{ $advertisement->is_active ? 'checked' : '' }} class="w-5 h-5 rounded border-gray-300 dark:border-gray-600 text-orange-500 focus:ring-orange-500">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Attiva</span>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ordine</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $advertisement->sort_order) }}" min="0" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-900 text-gray-900 dark:text-white focus:outline-none focus:border-orange-500">
                </div>
                <div class="flex gap-3 justify-end pt-2">
                    <a href="{{ route('admin.advertisements') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition">Annulla</a>
                    <button type="submit" class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition font-semibold">Salva</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
