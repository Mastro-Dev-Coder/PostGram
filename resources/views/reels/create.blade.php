<x-layout title="Crea Reel">
<div class="max-w-3xl mx-auto">
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-800">
            <div>
                <h1 class="text-lg font-semibold text-gray-900 dark:text-white">Crea un Reel</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">Carica un video, aggiungi una caption e scegli la musica</p>
            </div>
            <a href="{{ route('reels.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors p-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M18 6L6 18M6 6L18 18"/></svg>
            </a>
        </div>

        <form method="POST" action="{{ route('reels.store') }}" enctype="multipart/form-data" class="p-6">
            @csrf
            <input type="hidden" name="music_title" id="musicTitle" value="{{ old('music_title') }}">
            <input type="hidden" name="music_artist" id="musicArtist" value="{{ old('music_artist') }}">
            <input type="hidden" name="music_recording_id" id="musicRecordingId" value="{{ old('music_recording_id') }}">
            <input type="hidden" name="music_artist_id" id="musicArtistId" value="{{ old('music_artist_id') }}">
            <input type="hidden" name="music_preview_url" id="musicPreviewUrl" value="{{ old('music_preview_url') }}">
            <input type="hidden" name="music_cover_url" id="musicCoverUrl" value="{{ old('music_cover_url') }}">
            <input type="hidden" name="music_start_ms" id="musicStartMs" value="{{ old('music_start_ms', 0) }}">

            <div class="grid md:grid-cols-5 gap-6">
                <!-- Left: Video upload -->
                <div class="md:col-span-3">
                    <div id="videoPreviewWrap" class="hidden relative rounded-2xl overflow-hidden aspect-[9/16] bg-black mb-3 shadow-lg">
                        <video id="videoPreview" class="w-full h-full object-cover" controls playsinline></video>
                        <button type="button" id="clearVideoBtn"
                            class="absolute top-3 right-3 w-9 h-9 rounded-full bg-black/50 backdrop-blur-sm text-white flex items-center justify-center hover:bg-black/70 transition-all z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6L18 18"/></svg>
                        </button>
                    </div>
                    <label id="videoDropzone" for="videoFile"
                        class="flex flex-col items-center justify-center min-h-[300px] rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-700 cursor-pointer transition-all duration-300 hover:border-orange-400 dark:hover:border-orange-500 hover:bg-orange-50/30 dark:hover:bg-orange-900/10 p-8 text-center">
                        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-orange-100 to-pink-100 dark:from-orange-900/30 dark:to-pink-900/30 flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M23 7L16 12L23 17V7Z"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
                        </div>
                        <p class="font-semibold text-gray-800 dark:text-white mb-1">Trascina il video o clicca</p>
                        <p class="text-sm text-gray-400">MP4/MOV/M4V/WEBM &mdash; max 100 MB</p>
                        <input id="videoFile" name="video" type="file" accept="video/mp4,video/mov,video/m4v,video/webm" class="hidden">
                    </label>
                    @error('video') <p class="mt-2 text-sm text-red-500 flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8V12M12 16H12.01"/></svg>{{ $message }}</p> @enderror
                </div>

                <!-- Right: Details -->
                <div class="md:col-span-2 space-y-4">
                    <!-- Caption -->
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                        <label for="caption" class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Caption</label>
                        <div class="relative mt-1.5" id="reelCaptionArea">
                            <textarea id="caption" name="caption" rows="4" maxlength="2200"
                                class="w-full resize-none rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 p-3 text-sm text-gray-900 dark:text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 placeholder:text-gray-400"
                                placeholder="Scrivi una caption..." data-facebook-emoji-input
                                data-facebook-emoji-placeholder="Scrivi una caption...">{{ old('caption') }}</textarea>
                            <!-- Mention popup -->
                            <div id="reelMentionPopup"
                                class="hidden absolute z-30 bottom-full left-0 mb-1 w-72 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-xl max-h-60 overflow-y-auto">
                                <div class="p-2">
                                    <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider px-2 py-1.5">{{ __('ui.following') }}</p>
                                    @foreach (auth()->user()->following as $following)
                                        <button type="button" onclick="reelInsertMention('{{ $following->profile->username }}')"
                                            class="w-full flex items-center gap-2.5 p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors text-left">
                                            <img src="{{ asset('storage/' . $following->profile->avatar) }}" alt="{{ $following->profile->username }}" class="w-8 h-8 rounded-full object-cover">
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">{{ $following->profile->username }}</p>
                                                <p class="text-xs text-gray-500 truncate">{{ $following->profile->name }}</p>
                                            </div>
                                        </button>
                                    @endforeach
                                    @if (auth()->user()->following->isEmpty())
                                        <p class="text-sm text-gray-500 dark:text-gray-400 px-2 py-4 text-center">{{ __('ui.not_following_yet') }}</p>
                                    @endif
                                </div>
                            </div>
                            <!-- Emoji Picker -->
                            <div id="reelEmojiPicker"
                                class="hidden absolute z-30 bottom-full left-0 mb-1 w-[320px] max-w-[90vw]"></div>
                        </div>
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                            <div class="flex items-center gap-1">
                                <button type="button" id="reelMentionBtn"
                                    class="text-gray-400 hover:text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/20 p-1.5 rounded-lg transition-all text-sm" title="{{ __('ui.mention_user') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><path d="M7 7h.01"/></svg>
                                </button>
                                <button type="button" id="reelEmojiBtn"
                                    class="text-gray-400 hover:text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/20 p-1.5 rounded-lg transition-all text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14C8 14 9.5 16 12 16C14.5 16 16 14 16 14"/><circle cx="9" cy="9" r="1" fill="currentColor"/><circle cx="15" cy="9" r="1" fill="currentColor"/></svg>
                                </button>
                                <button type="button" id="reelLocationBtn"
                                    class="flex items-center gap-1.5 text-gray-400 hover:text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/20 p-1.5 rounded-lg transition-all text-sm" title="{{ __('ui.add_location') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                                    <span id="reelLocationLabel" class="text-xs font-medium">Aggiungi luogo</span>
                                </button>
                            </div>
                            <span class="text-[11px] text-gray-400"><span id="captionCount">0</span>/2.200</span>
                        </div>
                        @error('caption') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <input type="hidden" name="location_id" id="reelLocationId" value="">

                    <!-- Music -->
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                        <div class="flex items-center justify-between mb-3">
                            <label class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Suono</label>
                            <button type="button" id="openMusicModal"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5L21 3V16"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                                Scegli
                            </button>
                        </div>
                        <div id="selectedMusicCard" class="hidden flex items-center gap-3 p-2.5 rounded-xl bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                            <img id="selectedMusicCover" src="" alt="cover" class="w-11 h-11 rounded-lg object-cover bg-gray-200 dark:bg-gray-700 shrink-0">
                            <div class="min-w-0 flex-1">
                                <p id="selectedMusicTitle" class="text-sm font-semibold text-gray-900 dark:text-white truncate"></p>
                                <p id="selectedMusicArtist" class="text-xs text-gray-500 truncate"></p>
                            </div>
                            <button type="button" id="clearMusicBtn" class="w-7 h-7 rounded-full bg-red-100 dark:bg-red-900/30 text-red-500 flex items-center justify-center hover:bg-red-200 dark:hover:bg-red-900/50 transition-colors shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6L6 18M6 6L18 18"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('reels.index') }}"
                            class="px-4 py-2 rounded-full border border-gray-300 dark:border-gray-600 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 transition-all">
                            Annulla
                        </a>
                        <button type="submit"
                            class="px-5 py-2 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shadow-lg shadow-orange-500/25">
                            Pubblica
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Music Modal -->
<div id="reelMusicModal" class="fixed inset-0 bg-black/60 z-[130] hidden backdrop-blur-sm" aria-hidden="true" inert>
    <div class="absolute inset-0" data-action="close-music"></div>
    <aside class="absolute right-0 top-0 h-full w-[min(94vw,430px)] bg-white dark:bg-gray-900 shadow-2xl flex flex-col">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-800">
            <h2 class="font-semibold text-gray-900 dark:text-white">Seleziona suono</h2>
            <button type="button" data-action="close-music" class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6L6 18M6 6L18 18"/></svg>
            </button>
        </div>
        <div class="p-4">
            <div class="flex gap-2">
                <div class="relative flex-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21L16.65 16.65"/></svg>
                    <input id="musicSearchInput" class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-sm text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500/50" placeholder="Cerca canzone o artista">
                </div>
                <button type="button" id="musicSearchBtn" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition-all shrink-0">Cerca</button>
            </div>
        </div>
        <div id="musicResults" class="flex-1 overflow-y-auto px-4 pb-4 space-y-1"></div>
        <div id="musicPreviewBox" class="hidden border-t border-gray-200 dark:border-gray-800 px-5 py-4">
            <div class="flex items-center justify-between mb-2">
                <button type="button" id="musicPreviewToggle" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-100 dark:bg-gray-800 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5V19L19 12L8 5Z"/></svg>
                    Anteprima
                </button>
                <small class="text-gray-500"><span id="musicCurrentTime">00:00</span> <span class="opacity-50">/</span> <span id="musicTotalTime">00:30</span></small>
            </div>
            <input type="range" id="musicStartSlider" min="0" max="30" step="0.1" value="0" class="w-full accent-orange-500">
            <div class="flex justify-between text-xs text-gray-400 mt-1">
                <span id="musicStartLabel">00:00</span>
                <span>Inizio</span>
            </div>
        </div>
    </aside>
</div>

<script>
(() => {
    const $ = (id) => document.getElementById(id);
    const refs = {
        dropzone: $('videoDropzone'), videoFile: $('videoFile'), videoPreviewWrap: $('videoPreviewWrap'), videoPreview: $('videoPreview'), clearVideoBtn: $('clearVideoBtn'),
        caption: $('caption'), captionCount: $('captionCount'), openMusicModal: $('openMusicModal'), reelMusicModal: $('reelMusicModal'), musicSearchInput: $('musicSearchInput'),
        musicSearchBtn: $('musicSearchBtn'), musicResults: $('musicResults'), musicPreviewBox: $('musicPreviewBox'), musicPreviewToggle: $('musicPreviewToggle'),
        musicCurrentTime: $('musicCurrentTime'), musicTotalTime: $('musicTotalTime'), musicStartSlider: $('musicStartSlider'), musicStartLabel: $('musicStartLabel'),
        selectedMusicCard: $('selectedMusicCard'), selectedMusicCover: $('selectedMusicCover'), selectedMusicTitle: $('selectedMusicTitle'), selectedMusicArtist: $('selectedMusicArtist'), clearMusicBtn: $('clearMusicBtn'),
        musicTitle: $('musicTitle'), musicArtist: $('musicArtist'), musicRecordingId: $('musicRecordingId'), musicArtistId: $('musicArtistId'), musicPreviewUrl: $('musicPreviewUrl'), musicCoverUrl: $('musicCoverUrl'), musicStartMs: $('musicStartMs'),
    };
    const audio = new Audio();
    const fmt = (s) => `${String(Math.floor((s||0)/60)).padStart(2,'0')}:${String(Math.floor((s||0)%60)).padStart(2,'0')}`;

    const updateCount = () => refs.captionCount && (refs.captionCount.textContent = `${refs.caption.value.length}/2200`);
    const showVideo = (file) => { if(!file) return; refs.videoPreview.src = URL.createObjectURL(file); refs.videoPreviewWrap.classList.remove('hidden'); refs.dropzone.classList.add('hidden'); };
    const clearVideo = () => { refs.videoFile.value=''; refs.videoPreview.pause(); refs.videoPreview.removeAttribute('src'); refs.videoPreview.load(); refs.videoPreviewWrap.classList.add('hidden'); refs.dropzone.classList.remove('hidden'); };
    const openModal = () => { refs.reelMusicModal.hidden=false; refs.reelMusicModal.classList.remove('hidden'); refs.reelMusicModal.removeAttribute('inert'); refs.reelMusicModal.setAttribute('aria-hidden','false'); setTimeout(()=>refs.musicSearchInput?.focus(),0); };
    const closeModal = () => { refs.reelMusicModal.classList.add('hidden'); refs.reelMusicModal.setAttribute('inert',''); refs.reelMusicModal.hidden=true; refs.reelMusicModal.setAttribute('aria-hidden','true'); refs.openMusicModal?.focus(); };

    const refreshMusicCard = () => {
        if (!refs.musicTitle.value || !refs.musicArtist.value) return refs.selectedMusicCard.classList.add('hidden');
        refs.selectedMusicTitle.textContent = refs.musicTitle.value;
        refs.selectedMusicArtist.textContent = refs.musicArtist.value;
        refs.selectedMusicCover.src = refs.musicCoverUrl.value || 'https://placehold.co/120x120/1e293b/f8fafc?text=%E2%99%AA';
        refs.selectedMusicCard.classList.remove('hidden');
    };

    const clearMusic = () => {
        ['musicTitle','musicArtist','musicRecordingId','musicArtistId','musicPreviewUrl','musicCoverUrl'].forEach((k)=>refs[k].value='');
        refs.musicStartMs.value='0'; refs.musicStartSlider.value='0'; refs.musicStartLabel.textContent='00:00'; refs.musicPreviewBox.classList.add('hidden'); refs.selectedMusicCard.classList.add('hidden');
        audio.pause(); audio.removeAttribute('src'); refs.musicPreviewToggle.innerHTML='<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5V19L19 12L8 5Z"/></svg> Anteprima';
    };

    const renderResults = (items) => {
        refs.musicResults.innerHTML='';
        if (!items.length) return refs.musicResults.innerHTML='<p class="text-sm text-gray-500 p-4 text-center">Nessun risultato</p>';
        items.forEach((item) => {
            const b = document.createElement('button'); b.type='button'; b.className='w-full text-left rounded-xl border border-gray-200 dark:border-gray-700 px-3.5 py-3 hover:border-orange-300 dark:hover:border-orange-600 hover:bg-orange-50/30 dark:hover:bg-orange-900/10 transition-all';
            b.innerHTML = `<div class="font-semibold text-sm text-gray-900 dark:text-white">${item.title || ''}</div><div class="text-xs text-gray-500 mt-0.5">${item.artist || ''}${item.release ? ' \u2022 ' + item.release : ''}</div>`;
            b.addEventListener('click', async () => {
                refs.musicTitle.value=item.title||''; refs.musicArtist.value=item.artist||''; refs.musicRecordingId.value=item.id||''; refs.musicArtistId.value=item.artist_id||'';
                refs.musicPreviewBox.classList.remove('hidden'); refs.musicCurrentTime.textContent='00:00'; refs.musicTotalTime.textContent='00:30';
                try {
                    const url = `{{ route('stories.music.preview') }}?title=${encodeURIComponent(item.title||'')}&artist=${encodeURIComponent(item.artist||'')}`;
                    const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    const data = await res.json();
                    refs.musicPreviewUrl.value=data?.preview_url||''; refs.musicCoverUrl.value=data?.cover_url||''; refs.musicTotalTime.textContent=fmt(Number(data?.duration||30));
                    refs.musicStartSlider.max=String(Math.max(1, Number(data?.duration||30))); refs.musicStartSlider.value='0'; refs.musicStartLabel.textContent='00:00'; refs.musicStartMs.value='0';
                    if (refs.musicPreviewUrl.value) { audio.src=refs.musicPreviewUrl.value; audio.currentTime=0; } else { audio.removeAttribute('src'); audio.load(); }
                } catch { refs.musicPreviewUrl.value=''; refs.musicCoverUrl.value=''; }
                refreshMusicCard(); closeModal();
            });
            refs.musicResults.appendChild(b);
        });
    };

    const searchMusic = async () => {
        const q = (refs.musicSearchInput.value || '').trim(); if (q.length < 2) return refs.musicResults.innerHTML='<p class="text-sm text-gray-500 p-4 text-center">Inserisci almeno 2 caratteri</p>';
        refs.musicResults.innerHTML='<p class="text-sm text-gray-500 p-4 text-center flex items-center justify-center gap-2"><svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>Ricerca in corso...</p>';
        try {
            const res = await fetch(`{{ route('stories.music.recordings') }}?q=${encodeURIComponent(q)}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await res.json(); renderResults(Array.isArray(data?.results) ? data.results : []);
        } catch { refs.musicResults.innerHTML='<p class="text-sm text-red-500 p-4 text-center">Errore durante la ricerca</p>'; }
    };

    refs.videoFile?.addEventListener('change', () => showVideo(refs.videoFile.files?.[0] || null));
    refs.dropzone?.addEventListener('dragover', (e) => { e.preventDefault(); refs.dropzone.classList.add('border-orange-400', 'dark:border-orange-500'); });
    refs.dropzone?.addEventListener('dragleave', () => refs.dropzone.classList.remove('border-orange-400', 'dark:border-orange-500'));
    refs.dropzone?.addEventListener('drop', (e) => { e.preventDefault(); refs.dropzone.classList.remove('border-orange-400', 'dark:border-orange-500'); const f = e.dataTransfer?.files?.[0]; if (!f) return; const dt = new DataTransfer(); dt.items.add(f); refs.videoFile.files=dt.files; showVideo(f); });
    refs.clearVideoBtn?.addEventListener('click', clearVideo);

    refs.caption?.addEventListener('input', updateCount); updateCount();
    refs.openMusicModal?.addEventListener('click', openModal);
    refs.reelMusicModal?.addEventListener('click', (e) => { if (e.target.closest('[data-action="close-music"]')) closeModal(); });
    refs.musicSearchBtn?.addEventListener('click', searchMusic);
    refs.musicSearchInput?.addEventListener('keydown', (e) => { if (e.key==='Enter') { e.preventDefault(); searchMusic(); } });
    refs.clearMusicBtn?.addEventListener('click', clearMusic);

    refs.musicPreviewToggle?.addEventListener('click', async () => {
        if (!refs.musicPreviewUrl.value) return;
        if (audio.paused) {
            try { audio.currentTime = Number(refs.musicStartSlider.value || 0); await audio.play();
                refs.musicPreviewToggle.innerHTML='<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg> Pausa';
            } catch {}
        } else {
            audio.pause();
            refs.musicPreviewToggle.innerHTML='<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5V19L19 12L8 5Z"/></svg> Anteprima';
        }
    });
    audio.addEventListener('timeupdate', () => refs.musicCurrentTime.textContent = fmt(audio.currentTime));
    audio.addEventListener('ended', () => { refs.musicPreviewToggle.innerHTML='<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5V19L19 12L8 5Z"/></svg> Anteprima'; });
    refs.musicStartSlider?.addEventListener('input', () => { const s = Number(refs.musicStartSlider.value || 0); refs.musicStartLabel.textContent = fmt(s); refs.musicStartMs.value = String(Math.floor(s * 1000)); if (!audio.paused) audio.currentTime=s; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && refs.reelMusicModal && !refs.reelMusicModal.classList.contains('hidden')) closeModal(); });
    refreshMusicCard();
})();

// Emoji, mention, location for reel caption
document.addEventListener('DOMContentLoaded', function() {
    const caption = document.getElementById('caption');
    if (!caption) return;

    // Emoji picker
    const emojiBtn = document.getElementById('reelEmojiBtn');
    const emojiContainer = document.getElementById('reelEmojiPicker');
    let emojiPickerInstance = null;

    function addEmojiToCaption(emojiChar) {
        if (!emojiChar) return;
        const start = caption.selectionStart || 0;
        const end = caption.selectionEnd || 0;
        const value = caption.value || '';
        caption.value = value.substring(0, start) + emojiChar + value.substring(end);
        caption.focus();
        caption.setSelectionRange(start + emojiChar.length, start + emojiChar.length);
        caption.dispatchEvent(new Event('input', { bubbles: true }));
    }

    function initEmojiPicker() {
        if (emojiPickerInstance || !emojiContainer) return;
        const pickerOptions = {
            onEmojiSelect: (emoji) => {
                const emojiChar = emoji?.skins?.[0]?.native || emoji?.native || emoji;
                addEmojiToCaption(emojiChar);
            },
            theme: 'auto',
            set: 'facebook',
            previewPosition: 'none',
            skinTonePosition: 'none'
        };
        if (window.EmojiMartPicker) {
            emojiPickerInstance = new window.EmojiMartPicker.Picker(pickerOptions);
            emojiContainer.appendChild(emojiPickerInstance);
        } else if (window.EmojiMart && window.EmojiMart.Picker) {
            emojiPickerInstance = new window.EmojiMart.Picker(pickerOptions);
            emojiContainer.appendChild(emojiPickerInstance);
        } else if (window.customElements && window.customElements.get('em-emoji-picker')) {
            const picker = document.createElement('em-emoji-picker');
            picker.setAttribute('set', 'facebook');
            picker.setAttribute('theme', 'auto');
            picker.addEventListener('emoji-click', (event) => {
                addEmojiToCaption(event?.detail?.unicode || event?.detail?.emoji?.native || '');
            });
            emojiContainer.appendChild(picker);
            emojiPickerInstance = picker;
        }
    }

    emojiBtn?.addEventListener('click', function(e) {
        e.stopPropagation();
        if (!emojiContainer) return;
        emojiContainer.classList.toggle('hidden');
        if (!emojiContainer.classList.contains('hidden')) initEmojiPicker();
    });

    document.addEventListener('click', function(e) {
        if (!emojiContainer || emojiContainer.classList.contains('hidden')) return;
        if (!emojiContainer.contains(e.target) && e.target !== emojiBtn) {
            emojiContainer.classList.add('hidden');
        }
    });

    // Mention
    const mentionBtn = document.getElementById('reelMentionBtn');
    const mentionPopup = document.getElementById('reelMentionPopup');

    mentionBtn?.addEventListener('click', function(e) {
        e.stopPropagation();
        mentionPopup?.classList.toggle('hidden');
    });

    document.addEventListener('click', function(e) {
        if (!mentionPopup || mentionPopup.classList.contains('hidden')) return;
        if (!mentionPopup.contains(e.target) && e.target !== mentionBtn) {
            mentionPopup.classList.add('hidden');
        }
    });

    window.reelInsertMention = function(username) {
        const cursorPos = caption.selectionStart;
        const text = caption.value;
        const before = text.substring(0, cursorPos);
        const after = text.substring(cursorPos);
        caption.value = before + '@' + username + ' ' + after;
        caption.selectionStart = cursorPos + username.length + 2;
        caption.selectionEnd = cursorPos + username.length + 2;
        caption.focus();
        mentionPopup?.classList.add('hidden');
        caption.dispatchEvent(new Event('input', { bubbles: true }));
    };

    // Location
    const locationBtn = document.getElementById('reelLocationBtn');
    const locationModal = document.getElementById('reelLocationModal');

    locationBtn?.addEventListener('click', function() {
        locationModal?.classList.remove('hidden');
        document.getElementById('reelLocationSearch')?.focus();
    });

    window.reelSelectLocation = function(id, name) {
        document.getElementById('reelLocationId').value = id;
        const label = document.getElementById('reelLocationLabel');
        label.textContent = name;
        label.classList.add('text-orange-500');
        locationModal?.classList.add('hidden');
    };

    document.getElementById('reelLocationSearch')?.addEventListener('input', debounce(function() {
        const q = this.value;
        if (q.length < 2) return;
        fetch('/locations/search?q=' + encodeURIComponent(q))
            .then(r => r.json())
            .then(data => {
                const list = document.getElementById('reelLocationResults');
                list.innerHTML = data.map(l =>
                    `<button type="button" onclick="reelSelectLocation(${l.id}, '${l.name.replace(/'/g, "\\'")}')" class="w-full flex items-center gap-3 p-3 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors text-left">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" opacity="0.3"/><circle cx="12" cy="9" r="2.5"/></svg>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">${l.name}</p>
                            ${l.address ? `<p class="text-xs text-gray-500 truncate">${l.address}</p>` : ''}
                        </div>
                    </button>`
                ).join('');
                if (!data.length) list.innerHTML = '<p class="text-sm text-gray-500 p-3 text-center">Nessun luogo trovato</p>';
            });
    }, 300));

    function debounce(fn, ms) {
        let timer;
        return function() { clearTimeout(timer); timer = setTimeout(() => fn.apply(this, arguments), ms); };
    }
});
</script>

<!-- Location Modal -->
<div id="reelLocationModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Aggiungi luogo</h3>
            <button type="button" onclick="document.getElementById('reelLocationModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors p-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M18 6L6 18M6 6L18 18"/></svg>
            </button>
        </div>
        <div class="relative">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21L16.65 16.65"/></svg>
            <input type="text" id="reelLocationSearch" placeholder="Cerca un luogo..."
                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500/50 mb-4">
        </div>
        <div id="reelLocationResults" class="space-y-0.5 max-h-60 overflow-y-auto">
            <p class="text-sm text-gray-500 p-3 text-center">Digita almeno 2 caratteri per cercare</p>
        </div>
    </div>
</div>

</x-layout>
