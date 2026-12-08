<!-- MODAL -->
<div id="shareModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm" onclick="if(event.target===this)closeModal('shareModal')">
    <div id="shareModalContent"
        class="relative mx-auto my-8 bg-white dark:bg-gray-900 rounded-xl w-full max-w-lg shadow-lg overflow-hidden transform scale-95 transition-all duration-300">

        <!-- Header -->
        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h5 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('ui.share_post') }}</h5>
            <button type="button" class="text-gray-500 hover:text-gray-900 dark:hover:text-white transition"
                onclick="closeModal('shareModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="px-6 py-4 max-h-[70vh] overflow-y-auto">
            <form action="{{ route('share.send', $post) }}" method="POST" id="shareForm">
                @csrf
                <input type="hidden" name="post_id" value="{{ $post->id }}">
                <!-- destinatario -->
                <div class="mb-4">
                    <label for="recipient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Invia a:
                    </label>
                    <select name="recipient_id" id="recipient_id"
                        class="bg-white dark:bg-gray-800 w-full rounded-lg border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        required>
                        <option value="">Seleziona un utente...</option>
                        @foreach ($followers as $follower)
                            <option value="{{ $follower->id }}">{{ $follower->name }}
                                ({{ $follower->profile->username }})
                            </option>
                        @endforeach
                    </select>
                    @error('recipient_id')
                        <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- ricerca -->
                <div class="mb-4">
                    <input type="text" id="userSearch"
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="{{ __('ui.search_users') }}">
                </div>

                <!-- lista follower -->
                <div class="mb-4 max-h-48 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                    @forelse($followers as $follower)
                        <div class="follower-item flex items-center gap-3 px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer rounded transition"
                            data-id="{{ $follower->id }}" data-name="{{ strtolower($follower->name) }}"
                            data-username="{{ strtolower($follower->profile->username) }}">
                            <img src="{{ asset('storage/' . $follower->profile->avatar) }}" alt="{{ $follower->name }}"
                                class="w-10 h-10 rounded-full object-cover">
                            <div>
                                <strong class="block text-gray-900 dark:text-white inline-flex items-center gap-1">
                                    {{ $follower->name }}
                                    <x-verified-badge :user="$follower" size="xs" />
                                </strong>
                                <small class="block text-gray-500 dark:text-gray-400 inline-flex items-center gap-1">
                                    <span>@</span>{{ $follower->profile->username }}
                                    <x-verified-badge :user="$follower" size="xs" />
                                </small>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400 text-center py-4">
                            Non hai follower a cui inviare il post.
                        </p>
                    @endforelse
                </div>

                <!-- messaggio -->
                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Messaggio (opzionale):
                    </label>
                    <textarea name="content" id="content" rows="3"
                        class="w-full rounded-lg border border-gray-300 dark:border-gray-700 px-3 py-2 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="Aggiungi un messaggio..."></textarea>
                    <small class="block text-gray-400 dark:text-gray-500 mt-1 text-xs">
                        {{ $post->user->name }} potrà vedere il tuo messaggio.
                    </small>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="flex justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            <button type="button"
                class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition"
                onclick="closeModal('shareModal')">
                Annulla
            </button>
            <button type="submit" form="shareForm"
                class="px-4 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white font-semibold transition">
                Invia
            </button>
        </div>
    </div>
</div>

<script>
    let modalTimeout = null;

    function openModal(id) {
        const modal = document.getElementById(id);
        const content = document.getElementById('shareModalContent');
        if (!modal || !content) return;
        if (modalTimeout) clearTimeout(modalTimeout);
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
        });
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        const content = document.getElementById('shareModalContent');
        if (!modal || !content) return;
        if (modalTimeout) clearTimeout(modalTimeout);
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
        modalTimeout = setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            modalTimeout = null;
        }, 200);
    }

    function toggleModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        if (modal.classList.contains('hidden')) {
            openModal(id);
        } else {
            closeModal(id);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('userSearch');
        const followersList = document.querySelectorAll('.follower-item');
        const select = document.getElementById('recipient_id');

        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            followersList.forEach(item => {
                const name = item.dataset.name;
                const username = item.dataset.username;
                item.style.display = name.includes(query) || username.includes(query) ? 'flex' :
                    'none';
            });
        });

        followersList.forEach(item => {
            item.addEventListener('click', function() {
                const id = this.dataset.id;
                followersList.forEach(f => f.classList.remove('bg-gray-200',
                    'dark:bg-gray-700'));
                this.classList.add('bg-gray-200', 'dark:bg-gray-700');
                select.value = id;
            });
        });
    });
</script>
