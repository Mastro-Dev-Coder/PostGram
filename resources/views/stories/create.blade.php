<x-layout title="{{ __('ui.create_story_title') }}">
    <x-toast />

    <form action="{{ route('stories.store') }}" method="POST" enctype="multipart/form-data" id="storyForm">
        @csrf

        <input type="hidden" name="media_type" id="mediaTypeInput" value="image">
        <input type="hidden" name="story_template" id="storyTemplateInput" value="camera">
        <input type="hidden" name="music_style" id="musicStyleInput" value="wave-inline">
        <input type="hidden" name="text_overlay" id="textOverlayInput">
        <input type="hidden" name="stickers" id="stickersInput">
        <input type="hidden" name="mentions" id="mentionsInput">
        <input type="hidden" name="draw_data" id="drawDataInput">
        <input type="hidden" name="note_emoji" id="noteEmojiInput">
        <input type="hidden" name="music_position" id="musicPositionInput">
        <input type="hidden" name="note" id="noteInput">
        <input type="hidden" name="note_background" id="noteBackgroundInput">
        <input type="hidden" name="music_title" id="musicTitle">
        <input type="hidden" name="music_artist" id="musicArtist">
        <input type="hidden" name="music_recording_id" id="musicRecordingId">
        <input type="hidden" name="music_artist_id" id="musicArtistId">
        <input type="hidden" name="music_preview_url" id="musicPreviewUrl">
        <input type="hidden" name="is_template" id="isTemplateInput" value="0">
        <input type="hidden" name="template_prompt" id="templatePromptInput" value="">
        <input type="hidden" name="locked_elements" id="lockedElementsInput" value="">
        <input type="hidden" name="music_cover_url" id="musicCoverUrl">
        <input type="hidden" name="music_start_ms" id="musicStartMs">

        <div class="sticky top-0 z-40 bg-white dark:bg-gray-950 border-b border-gray-200 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="{{ route('feed') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <div>
                        <h1 class="text-sm font-bold text-gray-900 dark:text-white">{{ __('ui.create_story_title') }}</h1>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 -mt-0.5">{{ __('ui.stories_last_24h') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="saveDraftBtn"
                        class="h-9 px-3 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 text-xs font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition">Salva bozza</button>
                    <button type="submit" id="publishBtn"
                        class="h-9 px-5 rounded-lg bg-gradient-to-r from-orange-500 to-pink-500 text-white text-xs font-semibold hover:from-orange-600 hover:to-pink-600 transition shadow-lg shadow-orange-500/20 disabled:opacity-50 disabled:cursor-not-allowed">Pubblica</button>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
            <div class="grid xl:grid-cols-[1fr_380px] gap-8 items-start">

                <div>
                    <div id="previewStage"
                        class="relative aspect-[9/16] w-full max-w-[420px] mx-auto rounded-2xl overflow-hidden border border-gray-200/60 dark:border-gray-700/60 shadow-[0_20px_60px_rgba(0,0,0,0.18)] bg-gradient-to-br from-orange-400 via-pink-500 to-violet-600">
                        <div id="uploadPlaceholder"
                            class="absolute inset-0 z-10 flex items-center justify-center border-2 border-dashed border-white/50 bg-slate-900/20 backdrop-blur-sm">
                            <label class="cursor-pointer w-full h-full flex flex-col items-center justify-center">
                                <svg class="w-10 h-10 text-gray-400 mb-4" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M16.2 17.2C17.5 16.4 18.4 15 18.4 13.3C18.4 10.4 16 8 13.1 8H11.6C10.9 6.2 9.1 5 7 5C4.2 5 2 7.2 2 10C2 12.3 3.6 14.2 5.7 14.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M12 15L12 3M12 3L8.5 6.5M12 3L15.5 6.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M19 14V20H5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <span class="text-gray-500 dark:text-gray-400 text-sm font-medium">{{ __('ui.upload_image') }}</span>
                                <span class="text-xs text-gray-400 mt-2">PNG, JPG, WEBP, MP4, MOV</span>
                            </label>
                        </div>
                        <div id="stageBackdrop" class="absolute inset-0 z-[1]"></div>
                        <img id="imagePreview" class="absolute inset-0 z-[2] w-full h-full object-cover hidden" alt="preview">
                        <video id="videoPreview" class="absolute inset-0 z-[2] w-full h-full object-cover hidden" muted loop playsinline></video>
                        <div id="templateOverlay" class="absolute inset-0 z-[3] pointer-events-none"></div>
                        <div id="gridOverlay" class="absolute inset-0 z-[4] pointer-events-none"></div>
                        <div id="boomerangBadge" class="hidden absolute top-2 left-2 z-10 flex items-center gap-1 px-2 py-1 rounded-full bg-black/50 backdrop-blur text-white text-[10px] font-semibold"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M18.1 12.3C19.3 10.8 20 9.8 20 8.5C20 6.6 18.4 5 16.5 5C14.8 5 13.4 6.2 12.9 7.8C12.6 8.7 12.5 9.5 12.5 10.5C12.5 9.5 12.4 8.7 12.1 7.8C11.6 6.2 10.2 5 8.5 5C6.6 5 5 6.6 5 8.5C5 9.8 5.7 10.8 6.9 12.3L12 18.5L18.1 12.3Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M18.1 12.3C19.3 13.8 20 14.8 20 16.5C20 18.4 18.4 20 16.5 20C14.8 20 13.4 18.8 12.9 17.2C12.6 16.3 12.5 15.5 12.5 14.5C12.5 15.5 12.4 16.3 12.1 17.2C11.6 18.8 10.2 20 8.5 20C6.6 20 5 18.4 5 16.5C5 14.8 5.7 13.8 6.9 12.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Boomerang</div>
                        <button type="button" id="toggleGridBtn" class="absolute top-2 right-2 z-10 w-7 h-7 rounded-full bg-white/80 dark:bg-gray-800/80 border border-gray-300 dark:border-gray-600 flex items-center justify-center text-[11px] text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-gray-800 transition shadow-sm"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect opacity="0.5" x="14" y="3" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect opacity="0.5" x="3" y="14" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="14" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/></svg></button>
                        <div id="elementsLayer" class="absolute inset-0 z-[20]"></div>
                        <div id="alignmentGuides" class="absolute inset-0 z-[22] pointer-events-none hidden" style="display:none">
                            <div class="guide-horizontal absolute left-0 right-0" style="height:2px;background:#22d3ee;box-shadow:0 0 10px rgba(34,211,238,0.8),0 0 20px rgba(34,211,238,0.4)"></div>
                            <div class="guide-vertical absolute top-0 bottom-0" style="width:2px;background:#22d3ee;box-shadow:0 0 10px rgba(34,211,238,0.8),0 0 20px rgba(34,211,238,0.4)"></div>
                        </div>
                        <div id="musicSticker" class="hidden z-[24] absolute left-3 bottom-3 max-w-[88%] text-white"></div>
                        <div id="createAaTool"
                            class="hidden z-[25] absolute left-1/2 -translate-x-1/2 bottom-4 w-12 h-12 rounded-full bg-white/20 backdrop-blur-md border border-white/40 text-white flex items-center justify-center cursor-pointer hover:bg-white/30 active:scale-90 transition-all shadow-lg">
                            <span class="text-lg font-bold" style="font-family:Georgia,serif">Aa</span>
                        </div>
                        <div id="trashDock"
                            class="hidden z-[30] absolute left-1/2 -translate-x-1/2 bottom-3 h-11 w-11 rounded-full bg-red-700/90 border border-white/60 text-white backdrop-blur flex items-center justify-center">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M6 7L10.5 11.5M18 7L13.5 11.5M13.5 11.5L18 16M13.5 11.5L6 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M3 7H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8 7V5C8 4.4 8.4 4 9 4H15C15.6 4 16 4.4 16 5V7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                    </div>

                    <div class="flex items-center justify-center gap-1.5 mt-4" id="modeTabs">
                        <button type="button" data-mode="image"
                            class="mode-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Foto</button>
                        <button type="button" data-mode="video"
                            class="mode-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Video</button>
                        <button type="button" data-mode="text"
                            class="mode-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Crea</button>
                        <button type="button" data-mode="collage"
                            class="mode-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Layout</button>
                        <button type="button" data-mode="boomerang"
                            class="mode-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Boomerang</button>
                        <button type="button" data-mode="music"
                            class="mode-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Musica</button>
                        <button type="button" data-mode="tocca_a_te"
                            class="mode-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Tocca a te</button>
                        <button type="button" data-mode="templates"
                            class="mode-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Modelli</button>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-900/80 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
                    <div id="modePanels" class="p-4 sm:p-5 border-b border-gray-100 dark:border-gray-800">
                        <div id="panel-image" class="mode-panel">
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-orange-500" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="13" r="3" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M10 20H14C16.8 20 18.2 20 19.2 19.3C19.7 19 20 18.7 20.3 18.2C21 17.2 21 15.8 21 13C21 10.2 21 8.8 20.3 7.8C20 7.3 19.7 7 19.2 6.7C18.2 6 16.8 6 14 6H10C7.2 6 5.8 6 4.8 6.7C4.3 7 4 7.3 3.7 7.8C3 8.8 3 10.2 3 13C3 15.8 3 17.2 3.7 18.2C4 18.7 4.3 19 4.8 19.3C5.8 20 7.2 20 10 20Z" stroke="currentColor" stroke-width="1.5"/><path d="M18 10H17.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path opacity="0.5" d="M14.5 3.5H9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Foto</div>
                            <input type="file" id="storyImageInput" name="image" accept="image/*" class="hidden">
                            <button type="button" id="pickImageBtn"
                                class="w-full rounded-xl border border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 px-4 py-3 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:border-orange-400 transition flex items-center justify-center gap-3"><svg class="w-4 h-4 text-orange-400" viewBox="0 0 24 24" fill="none"><path d="M2 12C2 7.3 2 4.9 3.5 3.5C4.9 2 7.3 2 12 2C16.7 2 19.1 2 20.5 3.5C22 4.9 22 7.3 22 12C22 16.7 22 19.1 20.5 20.5C19.1 22 16.7 22 12 22C7.3 22 4.9 22 3.5 20.5C2 19.1 2 16.7 2 12Z" stroke="currentColor" stroke-width="1.5"/><circle opacity="0.5" cx="16" cy="8" r="2" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M2 12.5L3.8 11C4.7 10.2 6 10.2 6.9 11.1L11.2 15.4C11.9 16 13 16.1 13.7 15.6L14 15.4C15.2 14.6 16.7 14.7 17.8 15.6L21 18.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Scegli foto</button>
                            <div class="mt-4">
                                <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2"><svg class="w-3.5 h-3.5 text-purple-500" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M5 3V7M3 5H7M17.8 7.4L19.9 9.5M17 3L19.2 5.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M10.4 14.3L5.3 19.4C4.5 20.2 4.5 21.5 5.3 22.3C6.1 23.1 7.4 23.1 8.2 22.3L13.3 17.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M18.6 15.8L20.8 13.6C21.6 12.8 21.6 11.5 20.8 10.7C20 9.9 18.7 9.9 17.9 10.7L15.7 12.9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M15.4 16.2L7.4 8.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M18.2 19L19 21.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Filtri</div>
                                <div class="relative flex items-center gap-1">
                                    <button type="button" id="filterScrollLeft" class="shrink-0 w-6 h-6 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 flex items-center justify-center text-[10px] text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                                    <div id="filterStrip" class="flex gap-2 overflow-x-auto pb-1 snap-x snap-mandatory scrollbar-none flex-1"></div>
                                    <button type="button" id="filterScrollRight" class="shrink-0 w-6 h-6 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 flex items-center justify-center text-[10px] text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                                </div>
                            </div>
                        </div>
                        <div id="panel-video" class="mode-panel hidden">
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-blue-500" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M19.6 7C19.8 5.7 18.8 4.5 17.5 4.5H6.5C5.2 4.5 4.2 5.7 4.4 7" stroke="currentColor" stroke-width="1.5"/><path d="M17.5 4.5C17.5 4.2 17.5 4.1 17.5 4C17.5 3 16.8 2.1 15.8 2C15.6 2 15.5 2 15.3 2H8.7C8.5 2 8.4 2 8.2 2C7.2 2.1 6.5 3 6.5 4C6.5 4.1 6.5 4.2 6.5 4.5" stroke="currentColor" stroke-width="1.5"/><path d="M14.6 13.6C15.1 14 15.1 14.9 14.6 15.2L11.2 17.3C10.7 17.6 10 17.2 10 16.5L10 12.3C10 11.6 10.7 11.2 11.2 11.5L14.6 13.6Z" stroke="currentColor" stroke-width="1.5"/><path d="M2.4 13.8C1.9 10.6 1.7 9 2.7 8C3.6 7 5.3 7 8.7 7H15.3C18.7 7 20.4 7 21.3 8C22.3 9 22.1 10.6 21.6 13.8L21.2 16.8C20.8 19.3 20.7 20.5 19.8 21.3C18.9 22 17.6 22 14.9 22H9.1C6.4 22 5.1 22 4.2 21.3C3.3 20.5 3.2 19.3 2.8 16.8L2.4 13.8Z" stroke="currentColor" stroke-width="1.5"/></svg> Video</div>
                            <input type="file" id="storyVideoInput" name="video" accept="video/mp4,video/quicktime,video/webm" class="hidden">
                            <button type="button" id="pickVideoBtn"
                                class="w-full rounded-xl border border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 px-4 py-3 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:border-blue-400 transition flex items-center justify-center gap-3"><svg class="w-4 h-4 text-blue-400" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M19.6 7C19.8 5.7 18.8 4.5 17.5 4.5H6.5C5.2 4.5 4.2 5.7 4.4 7" stroke="currentColor" stroke-width="1.5"/><path d="M17.5 4.5C17.5 4.2 17.5 4.1 17.5 4C17.5 3 16.8 2.1 15.8 2C15.6 2 15.5 2 15.3 2H8.7C8.5 2 8.4 2 8.2 2C7.2 2.1 6.5 3 6.5 4C6.5 4.1 6.5 4.2 6.5 4.5" stroke="currentColor" stroke-width="1.5"/><path d="M14.6 13.6C15.1 14 15.1 14.9 14.6 15.2L11.2 17.3C10.7 17.6 10 17.2 10 16.5L10 12.3C10 11.6 10.7 11.2 11.2 11.5L14.6 13.6Z" stroke="currentColor" stroke-width="1.5"/><path d="M2.4 13.8C1.9 10.6 1.7 9 2.7 8C3.6 7 5.3 7 8.7 7H15.3C18.7 7 20.4 7 21.3 8C22.3 9 22.1 10.6 21.6 13.8L21.2 16.8C20.8 19.3 20.7 20.5 19.8 21.3C18.9 22 17.6 22 14.9 22H9.1C6.4 22 5.1 22 4.2 21.3C3.3 20.5 3.2 19.3 2.8 16.8L2.4 13.8Z" stroke="currentColor" stroke-width="1.5"/></svg> Scegli video</button>
                        </div>
                        <div id="panel-text" class="mode-panel hidden">
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-purple-500" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M16.5 3.5L14 6L8.5 11.5L7 15L9 17L12.5 15.5L18 10L20.5 7.5C21.4 6.6 21.4 5.1 20.5 4.2L19.8 3.5C18.9 2.6 17.4 2.6 16.5 3.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 6L18 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 15L4.5 20C4.1 21 4.8 22 5.8 22L10.5 22C11.3 22 11.9 21.4 11.7 20.7L10 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Crea</div>
                            <div id="colorBgPanel" class="hidden">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-500 mb-2 flex items-center gap-1.5"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="-mt-0.5"><path d="M2 6C2 3.79086 3.79086 2 6 2C8.20914 2 10 3.79086 10 6V18C10 20.2091 8.20914 22 6 22C3.79086 22 2 20.2091 2 18V6Z" stroke="currentColor" stroke-width="1.5"/><path d="M10 8.24256L13.3137 4.9289C14.8758 3.3668 17.4084 3.3668 18.9705 4.9289C20.5326 6.49099 20.5326 9.02365 18.9705 10.5858L9.3064 20.2499" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M6 22L18 22C20.2091 22 22 20.2091 22 18C22 15.7909 20.2091 14 18 14L15.5 14" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M7 18C7 18.5523 6.55228 19 6 19C5.44772 19 5 18.5523 5 18C5 17.4477 5.44772 17 6 17C6.55228 17 7 17.4477 7 18Z" stroke="currentColor" stroke-width="1.5"/></svg> Colori</div>
                                <div class="grid grid-cols-6 gap-1.5 mb-3">
                                    <button type="button" data-bg-color="#000000" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#000000"></button>
                                    <button type="button" data-bg-color="#1a1a2e" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#1a1a2e"></button>
                                    <button type="button" data-bg-color="#16213e" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#16213e"></button>
                                    <button type="button" data-bg-color="#0f3460" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#0f3460"></button>
                                    <button type="button" data-bg-color="#e94560" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#e94560"></button>
                                    <button type="button" data-bg-color="#533483" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#533483"></button>
                                    <button type="button" data-bg-color="#ffffff" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#ffffff"></button>
                                    <button type="button" data-bg-color="#f5f5f5" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#f5f5f5"></button>
                                    <button type="button" data-bg-color="#ff6b35" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#ff6b35"></button>
                                    <button type="button" data-bg-color="#f7c59f" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#f7c59f"></button>
                                    <button type="button" data-bg-color="#2ec4b6" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#2ec4b6"></button>
                                    <button type="button" data-bg-color="#e71d36" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:#e71d36"></button>
                                </div>
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-500 mb-2 flex items-center gap-1.5"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><path d="M4 6H20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M4 12H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M4 18H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle opacity="0.5" cx="18" cy="12" r="2" stroke="currentColor" stroke-width="1.5"/><circle opacity="0.5" cx="14" cy="18" r="2" stroke="currentColor" stroke-width="1.5"/></svg> Gradienti</div>
                                <div class="grid grid-cols-4 gap-1.5 mb-3">
                                    <button type="button" data-bg-color="" data-bg-gradient="from-orange-400 via-pink-500 to-violet-600" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:linear-gradient(135deg,#f97316,#ec4899,#7c3aed)"></button>
                                    <button type="button" data-bg-color="" data-bg-gradient="from-cyan-400 via-blue-500 to-purple-600" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:linear-gradient(135deg,#22d3ee,#3b82f6,#7c3aed)"></button>
                                    <button type="button" data-bg-color="" data-bg-gradient="from-green-400 via-emerald-500 to-teal-600" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:linear-gradient(135deg,#4ade80,#10b981,#0d9488)"></button>
                                    <button type="button" data-bg-color="" data-bg-gradient="from-rose-400 via-red-500 to-pink-600" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:linear-gradient(135deg,#fb7185,#ef4444,#db2777)"></button>
                                    <button type="button" data-bg-color="" data-bg-gradient="from-amber-400 via-yellow-500 to-orange-600" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:linear-gradient(135deg,#fbbf24,#eab308,#ea580c)"></button>
                                    <button type="button" data-bg-color="" data-bg-gradient="from-slate-700 via-slate-800 to-slate-900" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:linear-gradient(135deg,#334155,#1e293b,#0f172a)"></button>
                                    <button type="button" data-bg-color="" data-bg-gradient="from-fuchsia-500 via-purple-600 to-violet-700" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:linear-gradient(135deg,#d946ef,#9333ea,#6d28d9)"></button>
                                    <button type="button" data-bg-color="" data-bg-gradient="from-sky-400 via-indigo-500 to-violet-600" class="aspect-square rounded-lg border border-gray-300 dark:border-gray-600 hover:scale-110 transition shadow-sm" style="background:linear-gradient(135deg,#38bdf8,#6366f1,#7c3aed)"></button>
                                </div>
                                <button type="button" id="createModeShowColors"
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 px-3 py-2 text-xs font-semibold text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition flex items-center justify-center gap-2"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><path d="M4 12V4H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 12V20H12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Più colori</button>
                            </div>
                            <button type="button" id="showColorBgBtn"
                                class="w-full rounded-xl border border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 px-4 py-3 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:border-purple-400 transition flex items-center justify-center gap-3"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-purple-400 -mt-0.5"><path d="M2 6C2 3.79086 3.79086 2 6 2C8.20914 2 10 3.79086 10 6V18C10 20.2091 8.20914 22 6 22C3.79086 22 2 20.2091 2 18V6Z" stroke="currentColor" stroke-width="1.5"/><path d="M10 8.24256L13.3137 4.9289C14.8758 3.3668 17.4084 3.3668 18.9705 4.9289C20.5326 6.49099 20.5326 9.02365 18.9705 10.5858L9.3064 20.2499" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M6 22L18 22C20.2091 22 22 20.2091 22 18C22 15.7909 20.2091 14 18 14L15.5 14" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M7 18C7 18.5523 6.55228 19 6 19C5.44772 19 5 18.5523 5 18C5 17.4477 5.44772 17 6 17C6.55228 17 7 17.4477 7 18Z" stroke="currentColor" stroke-width="1.5"/></svg> Scegli sfondo</button>
                        </div>
                        <div id="panel-collage" class="mode-panel hidden">
                            <div id="collagePanel" class="rounded-2xl border border-gray-300 dark:border-gray-600 p-4 bg-white dark:bg-gray-900">
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-green-500" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect opacity="0.5" x="14" y="3" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect opacity="0.5" x="3" y="14" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="14" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/></svg> Layout</div>
                            <div class="grid grid-cols-3 gap-1.5 mb-3">
                                <button type="button" data-collage-layout="split"
                                    class="rounded-lg border border-gray-200 dark:border-gray-700 p-2 hover:border-green-400 hover:bg-green-50 dark:hover:bg-green-950/20 transition text-center bg-gray-50 dark:bg-gray-800/50">
                                    <div class="grid grid-cols-2 gap-0.5 aspect-[3/4]"><div class="bg-gray-300 dark:bg-gray-600 rounded"></div><div class="bg-gray-300 dark:bg-gray-600 rounded"></div></div>
                                    <div class="text-[10px] mt-1 text-gray-500">Affiancato</div>
                                </button>
                                <button type="button" data-collage-layout="grid"
                                    class="rounded-lg border border-gray-200 dark:border-gray-700 p-2 hover:border-green-400 hover:bg-green-50 dark:hover:bg-green-950/20 transition text-center bg-gray-50 dark:bg-gray-800/50">
                                    <div class="grid grid-cols-2 grid-rows-2 gap-0.5 aspect-[3/4]"><div class="bg-gray-300 dark:bg-gray-600 rounded"></div><div class="bg-gray-300 dark:bg-gray-600 rounded"></div><div class="bg-gray-300 dark:bg-gray-600 rounded"></div><div class="bg-gray-300 dark:bg-gray-600 rounded"></div></div>
                                    <div class="text-[10px] mt-1 text-gray-500">Griglia</div>
                                </button>
                                <button type="button" data-collage-layout="triple"
                                    class="rounded-lg border border-gray-200 dark:border-gray-700 p-2 hover:border-green-400 hover:bg-green-50 dark:hover:bg-green-950/20 transition text-center bg-gray-50 dark:bg-gray-800/50">
                                    <div class="grid grid-cols-3 gap-0.5 aspect-[3/4]"><div class="bg-gray-300 dark:bg-gray-600 rounded"></div><div class="bg-gray-300 dark:bg-gray-600 rounded"></div><div class="bg-gray-300 dark:bg-gray-600 rounded"></div></div>
                                    <div class="text-[10px] mt-1 text-gray-500">Tripla</div>
                                </button>
                            </div>
                            <div id="collageSlotsGrid" class="grid grid-cols-2 gap-2"></div>
                            <input type="file" id="collageInput0" name="collage_media[0]" accept="image/*,video/mp4,video/webm,video/quicktime" class="hidden">
                            <input type="file" id="collageInput1" name="collage_media[1]" accept="image/*,video/mp4,video/webm,video/quicktime" class="hidden">
                            <input type="file" id="collageInput2" name="collage_media[2]" accept="image/*,video/mp4,video/webm,video/quicktime" class="hidden">
                            <input type="file" id="collageInput3" name="collage_media[3]" accept="image/*,video/mp4,video/webm,video/quicktime" class="hidden">
                            <input type="file" id="collageInput4" name="collage_media[4]" accept="image/*,video/mp4,video/webm,video/quicktime" class="hidden">
                            <input type="file" id="collageInput5" name="collage_media[5]" accept="image/*,video/mp4,video/webm,video/quicktime" class="hidden">
                            <div class="mt-3 grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1 flex items-center gap-1"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect opacity="0.5" x="14" y="3" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect opacity="0.5" x="3" y="14" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/><rect x="14" y="14" width="7" height="7" rx="2" stroke="currentColor" stroke-width="1.5"/></svg> Linee</label>
                                    <select id="collageModeSelect"
                                        class="w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-xs px-3 py-2.5 focus:ring-2 focus:ring-green-500 focus:border-transparent transition">
                                        <option value="split">Split</option>
                                        <option value="grid">Grid</option>
                                        <option value="none">Nessuna</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1 flex items-center gap-1"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M3 21L5.3 18.7M6.3 17.7L17.7 6.3C18.5 5.5 19.8 5.5 20.6 6.3C21.4 7.1 21.4 8.4 20.6 9.2L9.2 20.6C8.4 21.4 7.1 21.4 6.3 20.6L3 21Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M15 7L17 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path opacity="0.5" d="M12.5 9.5L14.5 11.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Opacità</label>
                                    <input id="collageOpacityInput" type="range" min="10" max="95" value="70" class="mt-2 w-full accent-green-500">
                                </div>
                            </div>
                            </div>
                        </div>
                        <div id="panel-boomerang" class="mode-panel hidden">
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-cyan-500" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M18.1 12.3C19.3 10.8 20 9.8 20 8.5C20 6.6 18.4 5 16.5 5C14.8 5 13.4 6.2 12.9 7.8C12.6 8.7 12.5 9.5 12.5 10.5C12.5 9.5 12.4 8.7 12.1 7.8C11.6 6.2 10.2 5 8.5 5C6.6 5 5 6.6 5 8.5C5 9.8 5.7 10.8 6.9 12.3L12 18.5L18.1 12.3Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M18.1 12.3C19.3 13.8 20 14.8 20 16.5C20 18.4 18.4 20 16.5 20C14.8 20 13.4 18.8 12.9 17.2C12.6 16.3 12.5 15.5 12.5 14.5C12.5 15.5 12.4 16.3 12.1 17.2C11.6 18.8 10.2 20 8.5 20C6.6 20 5 18.4 5 16.5C5 14.8 5.7 13.8 6.9 12.3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Boomerang</div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3 leading-relaxed">Il video viene riprodotto in loop avanti e indietro, creando l'effetto <span class="font-semibold text-gray-700 dark:text-gray-200">Boomerang</span> stile Instagram.</p>
                            <input type="file" id="storyBoomerangInput" name="boomerang_video" accept="video/mp4,video/quicktime,video/webm" class="hidden">
                            <button type="button" id="pickBoomerangBtn"
                                class="w-full rounded-xl border border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 px-4 py-3 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:border-cyan-400 transition flex items-center justify-center gap-3"><svg class="w-4 h-4 text-cyan-400" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M19.6 7C19.8 5.7 18.8 4.5 17.5 4.5H6.5C5.2 4.5 4.2 5.7 4.4 7" stroke="currentColor" stroke-width="1.5"/><path d="M17.5 4.5C17.5 4.2 17.5 4.1 17.5 4C17.5 3 16.8 2.1 15.8 2C15.6 2 15.5 2 15.3 2H8.7C8.5 2 8.4 2 8.2 2C7.2 2.1 6.5 3 6.5 4C6.5 4.1 6.5 4.2 6.5 4.5" stroke="currentColor" stroke-width="1.5"/><path d="M14.6 13.6C15.1 14 15.1 14.9 14.6 15.2L11.2 17.3C10.7 17.6 10 17.2 10 16.5L10 12.3C10 11.6 10.7 11.2 11.2 11.5L14.6 13.6Z" stroke="currentColor" stroke-width="1.5"/><path d="M2.4 13.8C1.9 10.6 1.7 9 2.7 8C3.6 7 5.3 7 8.7 7H15.3C18.7 7 20.4 7 21.3 8C22.3 9 22.1 10.6 21.6 13.8L21.2 16.8C20.8 19.3 20.7 20.5 19.8 21.3C18.9 22 17.6 22 14.9 22H9.1C6.4 22 5.1 22 4.2 21.3C3.3 20.5 3.2 19.3 2.8 16.8L2.4 13.8Z" stroke="currentColor" stroke-width="1.5"/></svg> Scegli video</button>
                            <div class="mt-4">
                                <div class="text-[11px] font-semibold text-gray-500 mb-2 flex items-center gap-1.5"><svg class="w-3 h-3" viewBox="0 0 24 24" fill="none"><path d="M13.9 9.7C13.5 9.3 13.5 8.7 13.5 7.6V7.2C13.5 4 13.5 2.3 12.6 2C11.7 1.8 10.7 3.1 8.7 5.8L5.7 9.9C4.4 11.7 3.7 12.5 4.1 13.2C4.1 13.2 4.1 13.2 4.1 13.2C4.5 13.9 5.6 13.9 7.8 13.9C9.1 13.9 9.7 13.9 10.1 14.3" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M13.9 9.7L13.9 9.7C14.3 10.1 14.9 10.1 16.2 10.1C18.4 10.1 19.5 10.1 19.9 10.8C19.9 10.8 19.9 10.8 19.9 10.8C20.3 11.5 19.6 12.3 18.3 14.1L15.3 18.2C13.3 20.9 12.3 22.2 11.4 22C10.5 21.7 10.5 20 10.5 16.8V16.4C10.5 15.3 10.5 14.7 10.1 14.3" stroke="currentColor" stroke-width="1.5"/></svg> Velocità</div>
                                <div class="grid grid-cols-4 gap-1.5">
                                    <button type="button" data-boomerang-speed="0.5" class="rounded-lg border border-gray-200 dark:border-gray-700 py-1.5 text-[11px] font-semibold text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:border-cyan-300 transition">0.5×</button>
                                    <button type="button" data-boomerang-speed="1" class="rounded-lg border border-gray-200 dark:border-gray-700 py-1.5 text-[11px] font-semibold text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 ring-2 ring-cyan-500 bg-cyan-50 dark:bg-cyan-950/30 transition">1×</button>
                                    <button type="button" data-boomerang-speed="1.5" class="rounded-lg border border-gray-200 dark:border-gray-700 py-1.5 text-[11px] font-semibold text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:border-cyan-300 transition">1.5×</button>
                                    <button type="button" data-boomerang-speed="2" class="rounded-lg border border-gray-200 dark:border-gray-700 py-1.5 text-[11px] font-semibold text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:border-cyan-300 transition">2×</button>
                                </div>
                            </div>
                        </div>
                        <div id="panel-music" class="mode-panel hidden">
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-pink-500" viewBox="0 0 24 24" fill="none"><path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19C3 17.3 4.3 16 6 16C7.7 16 9 17.3 9 19Z" stroke="currentColor" stroke-width="1.5"/><path d="M21 17C21 18.7 19.7 20 18 20C16.3 20 15 18.7 15 17C15 15.3 16.3 14 18 14C19.7 14 21 15.3 21 17Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5"/><path d="M15.7 3.8L11.7 5.1C10.4 5.5 9.8 5.7 9.4 6.3C9 6.8 9 7.5 9 8.9V12L21 8V7.5C21 5 21 3.8 20.2 3.2C19.3 2.6 18.1 3 15.7 3.8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Musica</div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3 leading-relaxed">Aggiungi musica dalla libreria per creare una storia musicale.</p>
                            <button type="button" id="openMusicModalBtn"
                                class="w-full rounded-xl border border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 px-4 py-3 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 hover:border-pink-400 transition flex items-center justify-center gap-3"><svg class="w-4 h-4 text-pink-400" viewBox="0 0 24 24" fill="none"><path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19C3 17.3 4.3 16 6 16C7.7 16 9 17.3 9 19Z" stroke="currentColor" stroke-width="1.5"/><path d="M21 17C21 18.7 19.7 20 18 20C16.3 20 15 18.7 15 17C15 15.3 16.3 14 18 14C19.7 14 21 15.3 21 17Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5"/><path d="M15.7 3.8L11.7 5.1C10.4 5.5 9.8 5.7 9.4 6.3C9 6.8 9 7.5 9 8.9V12L21 8V7.5C21 5 21 3.8 20.2 3.2C19.3 2.6 18.1 3 15.7 3.8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Sfoglia brani</button>
                        </div>
                        <div id="panel-tocca_a_te" class="mode-panel hidden">
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2"><svg class="w-4 h-4 text-amber-500" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M5 3V7M3 5H7M17.8 7.4L19.9 9.5M17 3L19.2 5.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M10.4 14.3L5.3 19.4C4.5 20.2 4.5 21.5 5.3 22.3C6.1 23.1 7.4 23.1 8.2 22.3L13.3 17.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M18.6 15.8L20.8 13.6C21.6 12.8 21.6 11.5 20.8 10.7C20 9.9 18.7 9.9 17.9 10.7L15.7 12.9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M15.4 16.2L7.4 8.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M18.2 19L19 21.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Tocca a te</div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3 leading-relaxed">Crea un template che altri possono personalizzare con il loro contenuto.</p>
                            <textarea id="toccaATePrompt" rows="2"
                                class="w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2.5 mb-3 focus:ring-2 focus:ring-amber-500 focus:border-transparent transition"
                                placeholder="Scrivi un prompt... (es. 'Mostra il tuo outfit preferito')"></textarea>
                            <div class="flex items-center gap-2.5 px-1">
                                <div class="relative flex items-center">
                                    <input type="checkbox" id="lockElementsCheck" class="w-4 h-4 rounded border-gray-300 text-amber-500 focus:ring-amber-500 transition">
                                </div>
                                <label for="lockElementsCheck" class="text-xs text-gray-600 dark:text-gray-400 select-none">Blocca elementi come template</label>
                            </div>
                        </div>
                        <div id="panel-templates" class="mode-panel hidden">
                            <div class="text-xs font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-indigo-500"><path d="M2 6C2 3.79086 3.79086 2 6 2C8.20914 2 10 3.79086 10 6V18C10 20.2091 8.20914 22 6 22C3.79086 22 2 20.2091 2 18V6Z" stroke="currentColor" stroke-width="1.5"/><path d="M10 8.24256L13.3137 4.9289C14.8758 3.3668 17.4084 3.3668 18.9705 4.9289C20.5326 6.49099 20.5326 9.02365 18.9705 10.5858L9.3064 20.2499" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M6 22L18 22C20.2091 22 22 20.2091 22 18C22 15.7909 20.2091 14 18 14L15.5 14" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M7 18C7 18.5523 6.55228 19 6 19C5.44772 19 5 18.5523 5 18C5 17.4477 5.44772 17 6 17C6.55228 17 7 17.4477 7 18Z" stroke="currentColor" stroke-width="1.5"/></svg> Modelli</div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3 leading-relaxed">Scegli un modello preimpostato per creare storie moderne e professionali.</p>
                            <div id="templateCategoryTabs" class="flex gap-1.5 mb-3 overflow-x-auto pb-1 scrollbar-none"></div>
                            <div id="templateGrid" class="grid grid-cols-2 gap-2 max-h-72 overflow-y-auto pr-1"></div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 border-b border-gray-100 dark:border-gray-800">
                        <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3 flex items-center gap-2"><svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"><path opacity="0.5" d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12Z" stroke="currentColor" stroke-width="1.5"/><path d="M12 8V16M8 12H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg> Aggiungi alla storia</div>
                        <div class="grid grid-cols-4 gap-1.5">
                            <button type="button" id="openTextModalBtn"
                                class="h-14 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-gray-600 dark:text-gray-400 flex flex-col items-center justify-center gap-1 hover:bg-purple-50 dark:hover:bg-purple-950/20 hover:border-purple-300 dark:hover:border-purple-700 transition group">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-purple-500 transition" viewBox="0 0 24 24" fill="none"><path d="M20 8V7C20 5.1 20 4.2 19.4 3.6C18.8 3 17.9 3 16 3H12H8C6.1 3 5.2 3 4.6 3.6C4 4.2 4 5.1 4 7V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path opacity="0.5" d="M12 3V21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 21H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <span class="text-[10px] font-semibold">Testo</span>
                            </button>
                            <button type="button" id="openTagModalBtn"
                                class="h-14 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-gray-600 dark:text-gray-400 flex flex-col items-center justify-center gap-1 hover:bg-blue-50 dark:hover:bg-blue-950/20 hover:border-blue-300 dark:hover:border-blue-700 transition group">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500 transition" viewBox="0 0 24 24" fill="none"><path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke="currentColor" stroke-width="1.5"/><path d="M11 7L8 17M16 7L13 17M18 10H7M17 14H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <span class="text-[10px] font-semibold">Tag</span>
                            </button>
                            <button type="button" id="openEmojiModalBtn"
                                class="h-14 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-gray-600 dark:text-gray-400 flex flex-col items-center justify-center gap-1 hover:bg-amber-50 dark:hover:bg-amber-950/20 hover:border-amber-300 dark:hover:border-amber-700 transition group">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-amber-500 transition" viewBox="0 0 24 24" fill="none"><circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"/><path d="M9 16C9.9 16.6 10.9 17 12 17C13.1 17 14.1 16.6 15 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M16 10.5C16 11.3 15.6 12 15 12C14.4 12 14 11.3 14 10.5C14 9.7 14.4 9 15 9C15.6 9 16 9.7 16 10.5Z" fill="currentColor"/><ellipse cx="9" cy="10.5" rx="1" ry="1.5" fill="currentColor"/></svg>
                                <span class="text-[10px] font-semibold">Emoji</span>
                            </button>
                            <button type="button" id="openMusicModalBtn2"
                                class="h-14 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-gray-600 dark:text-gray-400 flex flex-col items-center justify-center gap-1 hover:bg-pink-50 dark:hover:bg-pink-950/20 hover:border-pink-300 dark:hover:border-pink-700 transition group">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-pink-500 transition" viewBox="0 0 24 24" fill="none"><path d="M9 19C9 20.7 7.7 22 6 22C4.3 22 3 20.7 3 19C3 17.3 4.3 16 6 16C7.7 16 9 17.3 9 19Z" stroke="currentColor" stroke-width="1.5"/><path d="M21 17C21 18.7 19.7 20 18 20C16.3 20 15 18.7 15 17C15 15.3 16.3 14 18 14C19.7 14 21 15.3 21 17Z" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M9 19V8" stroke="currentColor" stroke-width="1.5"/><path opacity="0.5" d="M21 17V6" stroke="currentColor" stroke-width="1.5"/><path d="M15.7 3.8L11.7 5.1C10.4 5.5 9.8 5.7 9.4 6.3C9 6.8 9 7.5 9 8.9V12L21 8V7.5C21 5 21 3.8 20.2 3.2C19.3 2.6 18.1 3 15.7 3.8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                <span class="text-[10px] font-semibold">Musica</span>
                            </button>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 border-b border-gray-100 dark:border-gray-800">
                        <div class="flex items-center justify-between mb-3">
                            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Elementi</div>
                            <span id="elementsCount" class="text-xs text-gray-400 font-medium">0</span>
                        </div>
                        <div id="elementsList" class="max-h-32 overflow-y-auto space-y-1.5 pr-1 scrollbar-thin mb-3">
                            <div class="text-xs text-gray-400 text-center py-3">Nessun elemento ancora</div>
                        </div>
                        <div class="flex items-center gap-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                            <button type="button" id="loadDraftBtn"
                                class="flex-1 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-gray-600 dark:text-gray-400 text-xs font-semibold px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 transition">Carica bozza</button>
                            <button type="button" id="clearDraftBtn"
                                class="flex-1 rounded-lg border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-xs font-semibold px-3 py-2 hover:bg-red-100 dark:hover:bg-red-900/30 transition">Cancella</button>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="flex items-center justify-between mb-3">
                            <div class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Amici Stretti</div>
                            <div class="flex gap-2">
                                <button type="button" id="selectAllFriends" class="text-xs text-orange-600 hover:underline font-medium">{{ __('ui.select_all') }}</button>
                                <button type="button" id="clearAllFriends" class="text-xs text-gray-500 hover:underline font-medium">{{ __('ui.reset') }}</button>
                            </div>
                        </div>
                        <div class="max-h-40 overflow-y-auto rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                            @forelse ($closeFriendsOptions as $friend)
                                <label class="flex items-center gap-3 px-3 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer border-b border-gray-100 dark:border-gray-700 last:border-0">
                                    <input type="checkbox" name="close_friends[]" value="{{ $friend->id }}"
                                        class="close-friend-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                                    <img src="{{ asset('storage/' . $friend->avatar) }}" alt="{{ $friend->username ?? $friend->name }}"
                                        class="w-7 h-7 rounded-full object-cover border border-gray-200">
                                    <span class="text-xs text-gray-800 dark:text-gray-200 truncate inline-flex items-center gap-1">
                                        {{ $friend->username ?? $friend->name }}
                                        <x-verified-badge :user="$friend" size="xs" />
                                    </span>
                                </label>
                            @empty
                                <div class="px-3 py-3 text-xs text-gray-500 text-center">{{ __('ui.no_followers_close_friends') }}</div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>

    <div id="textModal" class="hidden fixed inset-0 z-[70] flex items-end sm:items-center justify-center"
        data-editor-modal="1">
        <div class="w-full sm:max-w-lg rounded-t-3xl sm:rounded-2xl bg-white dark:bg-gray-900 shadow-2xl border border-gray-200 dark:border-gray-700 p-5 sm:m-4 max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('ui.new_text') }}</h3>
                <button type="button" class="h-8 w-8 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition" data-close-modal="textModal"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>
            </div>
            <div class="space-y-3">
                <textarea id="textModalValue" rows="3"
                    class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition"
                    placeholder="{{ __('ui.write_something') }}"></textarea>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Font</label>
                        <select id="textFont"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="font-inter">Strong (Inter)</option>
                            <option value="font-playfair">Modern (Playfair)</option>
                            <option value="font-courier">Typewriter</option>
                            <option value="font-caveat">Handwritten</option>
                            <option value="font-classic">Classic</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">{{ __('ui.alignment') }}</label>
                        <select id="textAlign"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="left">{{ __('ui.left') }}</option>
                            <option value="center">Centro</option>
                            <option value="right">Destra</option>
                        </select>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Preset stile</label>
                        <select id="textPreset"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="custom">Personalizzato</option>
                            <option value="minimal">Minimal</option>
                            <option value="headline">Headline</option>
                            <option value="neon">Neon</option>
                            <option value="editorial">Editorial</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Peso font</label>
                        <select id="textWeight"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="500">Medium</option>
                            <option value="600">SemiBold</option>
                            <option value="700" selected>Bold</option>
                            <option value="800">ExtraBold</option>
                            <option value="900">Black</option>
                        </select>
                    </div>
                </div>
                <div class="grid sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Dimensione</label>
                        <input type="range" id="textSize" min="16" max="48" value="28"
                            class="w-full accent-orange-500">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Colore testo</label>
                        <input type="color" id="textColor" value="#ffffff"
                            class="w-full h-10 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 p-1 cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Sfondo</label>
                        <input type="color" id="textBg" value="#111827"
                            class="w-full h-10 rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 p-1 cursor-pointer">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Spaziatura lettere</label>
                        <input type="range" id="textTracking" min="-2" max="8" step="0.5" value="0"
                            class="w-full accent-orange-500">
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Opacità sfondo</label>
                        <input type="range" id="textBgOpacity" min="0" max="100" step="5" value="80"
                            class="w-full accent-orange-500">
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Effetto</label>
                        <select id="textEffect"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="none">Nessuno</option>
                            <option value="shadow">Shadow</option>
                            <option value="glow">Glow</option>
                            <option value="outline">Outline</option>
                            <option value="neon">Neon</option>
                            <option value="retro">Retro</option>
                            <option value="soft3d">Soft 3D</option>
                            <option value="cinema">Cinema</option>
                            <option value="blur">Blur Glow</option>
                            <option value="metal">Metal</option>
                            <option value="sticker">Sticker</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Stile testo</label>
                        <select id="textCase"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="none">Normale</option>
                            <option value="uppercase">Maiuscolo</option>
                            <option value="capitalize">Capitalize</option>
                        </select>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Animazione entrata</label>
                        <select id="textAnimation"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="none">Nessuna</option>
                            <option value="fadeIn">Dissolvenza</option>
                            <option value="slideUp">Scorri su</option>
                            <option value="scaleIn">Ingrandisci</option>
                            <option value="bounce">Rimbalzo</option>
                            <option value="typewriter">Macchina da scrivere</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-1">Durata</label>
                        <select id="textAnimDuration"
                            class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                            <option value="300">Veloce (0.3s)</option>
                            <option value="500" selected>Normale (0.5s)</option>
                            <option value="800">Lento (0.8s)</option>
                            <option value="1200">Molto lento (1.2s)</option>
                        </select>
                    </div>
                </div>
                <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/40 p-3">
                    <div class="text-[11px] uppercase tracking-wider font-semibold text-gray-500 mb-2">{{ __('ui.text_preview') }}</div>
                    <div class="h-20 rounded-lg bg-gradient-to-r from-slate-800 via-slate-700 to-slate-900 flex items-center justify-center px-3">
                        <span id="textModalPreview" class="max-w-full text-center font-bold break-words text-white">{{ __('ui.preview') }}</span>
                    </div>
                </div>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="rounded-xl px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition" data-close-modal="textModal">{{ __('ui.cancel') }}</button>
                <button type="button" id="addTextConfirmBtn" class="rounded-xl px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition shadow-lg shadow-orange-500/25">{{ __('ui.add') }}</button>
            </div>
        </div>
    </div>

    <div id="tagModal" class="hidden fixed inset-0 z-[70] flex items-end sm:items-center justify-center"
        data-editor-modal="1">
        <div class="w-full sm:max-w-lg rounded-t-3xl sm:rounded-2xl bg-white dark:bg-gray-900 shadow-2xl border border-gray-200 dark:border-gray-700 p-5 sm:m-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('ui.add_tag') }}</h3>
                <button type="button" class="h-8 w-8 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition" data-close-modal="tagModal"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>
            </div>
            <div class="space-y-3">
                <div class="relative">
                    <input id="tagUsername" type="text" autocomplete="off"
                        class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition"
                        placeholder="{{ __('ui.username_without_at') }}">
                    <div id="tagSuggestions"
                        class="hidden absolute left-0 right-0 mt-1 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-lg max-h-44 overflow-y-auto z-20">
                    </div>
                </div>
                <select id="tagStyle"
                    class="w-full rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 text-sm px-3 py-2 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                    <option value="solid">{{ __('ui.tag_filled') }}</option>
                    <option value="glass">{{ __('ui.tag_glass') }}</option>
                    <option value="outline">{{ __('ui.tag_outline') }}</option>
                </select>
            </div>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="rounded-xl px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                    data-close-modal="tagModal">{{ __('ui.cancel') }}</button>
                <button type="button" id="addTagConfirmBtn"
                    class="rounded-xl px-4 py-2 bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition shadow-lg shadow-orange-500/25">{{ __('ui.add') }}</button>
            </div>
        </div>
    </div>

    <div id="emojiModal" class="hidden fixed inset-0 z-[70] flex items-end sm:items-center justify-center"
        data-editor-modal="1">
        <div class="w-full sm:max-w-lg rounded-t-3xl sm:rounded-2xl bg-white dark:bg-gray-900 shadow-2xl border border-gray-200 dark:border-gray-700 p-5 sm:m-4">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ __('ui.emoji_picker') }}</h3>
                <button type="button" class="h-8 w-8 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition" data-close-modal="emojiModal"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>
            </div>
            <div id="emojiPickerGrid" class="max-h-[420px] overflow-y-auto"></div>
        </div>
    </div>

    <div id="musicModal" class="hidden fixed inset-0 z-[70] flex items-end sm:items-center justify-center"
        data-editor-modal="1">
        <div class="w-full sm:max-w-lg rounded-t-3xl sm:rounded-2xl bg-white dark:bg-gray-900 shadow-2xl border border-gray-200 dark:border-gray-700 p-5 sm:m-4 max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Musica</h3>
                <button type="button" class="h-8 w-8 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 flex items-center justify-center hover:bg-gray-200 dark:hover:bg-gray-700 transition" data-close-modal="musicModal"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>
            </div>

            <div class="flex gap-2 mb-3">
                <input type="text" id="musicSearch" autocomplete="off"
                    class="flex-1 rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition"
                    placeholder="{{ __('ui.search_song_or_artist') }}">
                <button type="button" id="musicSearchBtn"
                    class="px-4 py-3 rounded-xl bg-gradient-to-r from-orange-500 to-pink-500 text-white text-sm font-semibold hover:from-orange-600 hover:to-pink-600 transition shadow-lg shadow-orange-500/25">Cerca</button>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-3">
                <div>
                    <label for="musicStyleSelect" class="text-xs font-semibold text-gray-500">{{ __('ui.card_model') }}</label>
                    <select id="musicStyleSelect"
                        class="mt-1 w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-xs px-3 py-2.5 text-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                        <option value="wave-inline">Card 1 - Wave Inline</option>
                        <option value="hero-cover">Card 2 - Hero Cover</option>
                        <option value="vinyl-spin">Card 3 - Vinyl Spin</option>
                        <option value="fullscreen-blur">Card 4 - Fullscreen Blur</option>
                    </select>
                </div>
                <div>
                    <label for="musicPositionSelect" class="text-xs font-semibold text-gray-500">{{ __('ui.position') }}</label>
                    <select id="musicPositionSelect"
                        class="mt-1 w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50 text-xs px-3 py-2.5 text-gray-700 dark:text-gray-200 focus:ring-2 focus:ring-orange-500 focus:border-transparent transition">
                        <option value="auto">Auto</option>
                        <option value="top-left">{{ __('ui.top_left') }}</option>
                        <option value="top-right">{{ __('ui.top_right') }}</option>
                        <option value="bottom-left">{{ __('ui.bottom_left') }}</option>
                        <option value="bottom-right">{{ __('ui.bottom_right') }}</option>
                        <option value="custom">{{ __('ui.custom') }}</option>
                    </select>
                </div>
            </div>

            <div id="musicSelected"
                class="hidden mb-3 flex items-center justify-between gap-2 rounded-xl border border-green-200/80 bg-green-50/90 dark:bg-green-900/20 dark:border-green-700/50 text-green-800 dark:text-green-300 px-3 py-2.5 text-sm backdrop-blur">
                <div class="flex items-center gap-2.5 truncate">
                    <div class="flex items-end gap-[2px] h-4 shrink-0" aria-hidden="true">
                        <span class="w-[3px] rounded-full bg-green-500 dark:bg-green-400" style="animation:selWave 1.1s ease-in-out infinite;height:55%"></span>
                        <span class="w-[3px] rounded-full bg-green-500 dark:bg-green-400" style="animation:selWave 1.1s ease-in-out 0.15s infinite;height:100%"></span>
                        <span class="w-[3px] rounded-full bg-green-500 dark:bg-green-400" style="animation:selWave 1.1s ease-in-out 0.3s infinite;height:40%"></span>
                        <span class="w-[3px] rounded-full bg-green-500 dark:bg-green-400" style="animation:selWave 1.1s ease-in-out 0.45s infinite;height:80%"></span>
                        <span class="w-[3px] rounded-full bg-green-500 dark:bg-green-400" style="animation:selWave 1.1s ease-in-out 0.6s infinite;height:50%"></span>
                    </div>
                    <span id="musicSelectedLabel" class="truncate font-medium"></span>
                </div>
                <button type="button" id="musicClear"
                    class="text-green-700 dark:text-green-400 hover:text-green-900 dark:hover:text-green-200 text-xs font-semibold">{{ __('ui.remove') }}</button>
            </div>

            <div id="musicResults" class="space-y-2 max-h-56 overflow-y-auto pr-1"></div>

            <div id="musicPreviewControls" class="hidden mt-3 space-y-3 bg-gray-50 dark:bg-gray-800/40 rounded-xl p-3 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    <button type="button" id="musicPreviewToggle"
                        class="h-10 w-10 rounded-full bg-gradient-to-r from-orange-500 to-pink-500 text-white flex items-center justify-center hover:shadow-lg hover:shadow-orange-500/30 transition shadow">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"><path d="M7 5.5v13l11-6.5L7 5.5Z" fill="currentColor"/></svg>
                    </button>
                    <div class="flex-1 min-w-0">
                        <div class="text-[11px] text-gray-500 font-medium"><span id="musicPreviewTime">00:00</span> / <span id="musicPreviewTotal">00:30</span></div>
                    </div>
                </div>

                <div id="waveformScrubber" class="relative h-14 rounded-xl overflow-hidden cursor-pointer select-none touch-none">
                    <div id="waveformBg" class="absolute inset-0 bg-gray-200 dark:bg-gray-700/50 rounded-xl"></div>
                    <canvas id="waveformCanvas" class="absolute inset-0 w-full h-full rounded-xl"></canvas>
                    <div id="waveformProgress" class="absolute top-0 bottom-0 left-0 rounded-xl pointer-events-none z-[1] transition-[width] duration-75" style="background:linear-gradient(90deg,rgba(249,115,22,0.08),rgba(236,72,153,0.08));"></div>
                    <div id="waveformPlayhead" class="absolute top-0 bottom-0 w-[2px] rounded-full z-10 pointer-events-none" style="background:linear-gradient(180deg,rgba(249,115,22,1),rgba(236,72,153,1));box-shadow:0 0 8px rgba(249,115,22,0.5);transition:left 50ms linear;"></div>
                    <div id="waveformScrubHandle" class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-5 h-5 rounded-full bg-white shadow-[0_2px_8px_rgba(0,0,0,0.3)] z-20 pointer-events-none opacity-0 transition-all duration-150" style="border:2px solid rgba(249,115,22,0.8);"></div>
                </div>

                <div class="flex justify-between items-center text-[11px] text-gray-500">
                    <span>{{ __('ui.start') }}</span>
                    <span id="musicStartLabel" class="font-semibold text-gray-700 dark:text-gray-300">00:00</span>
                </div>

                <input type="hidden" id="musicStartSlider" min="0" max="30" step="0.1" value="0">
            </div>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="rounded-xl px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition" data-close-modal="musicModal">{{ __('ui.close') }}</button>
            </div>
        </div>
    </div>

        <script>
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                showToast(@json($error), 'error');
            @endforeach
        @endif

        @if (session('success'))
            showToast(@json(session('success')), 'success');
        @endif

        window.__storyCreateConfig = {
            tagSuggestions: @js($closeFriendsOptions ?? []),
            track_title: @json(__('ui.track_title')),
            artist: @json(__('ui.artist')),
            add: @json(__('ui.add')),
            change: @json(__('ui.change')),
            loading: @json(__('ui.loading')),
            emoji_picker_unavailable: @json(__('ui.emoji_picker_unavailable')),
            preview: @json(__('ui.preview')),
            no_results: @json(__('ui.no_results')),
            search_in_progress: @json(__('ui.search_in_progress')),
            music_preview_url: @json(route('stories.music.preview')),
            music_search_url: @json(route('stories.music.recordings')),
        };
    </script>
</x-layout>

