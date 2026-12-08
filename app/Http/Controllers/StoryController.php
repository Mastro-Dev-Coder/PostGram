<?php

namespace App\Http\Controllers;

use App\Models\Mention;
use App\Models\Notification;
use App\Models\Story;
use App\Models\StoryTemplateResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Services\VideoProcessingService;
use App\Services\SettingsHelper;

class StoryController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        Story::archiveExpired();

        $followingIds = $user->following()->pluck('users.id')
            ->push($user->id)
            ->unique()
            ->values();
        $hiddenStoryUserIds = $user->hiddenStories()->pluck('users.id');

        $storiesQuery = Story::query()
            ->where('is_archived', false)
            ->where(function ($query) {
                $query->where('expires_at', '>', now())
                    ->orWhere(function ($fallbackQuery) {
                        $fallbackQuery->whereNull('expires_at')
                            ->where('created_at', '>', now()->subDay());
                    });
            })
            ->visibleTo(auth()->id())
            ->when($hiddenStoryUserIds->isNotEmpty(), function ($query) use ($hiddenStoryUserIds) {
                $query->whereNotIn('user_id', $hiddenStoryUserIds);
            })
            ->whereHas('user', function ($query) {
                $query->where('is_banned', false);
            })
            ->with('user')
            ->orderBy('created_at', 'desc');

        if (SettingsHelper::showStoriesToNonFollowers()) {
            $storiesQuery->whereHas('user', function ($query) use ($followingIds) {
                $query->where(function ($visibilityQuery) use ($followingIds) {
                    $visibilityQuery->where('is_private', false)
                        ->orWhereIn('users.id', $followingIds);
                });
            });
        } else {
            $storiesQuery->whereIn('user_id', $followingIds);
        }

        $stories = $storiesQuery->get()
            ->groupBy('user_id');

        return view('stories.index', compact('stories'));
    }

    public function create()
    {
        $closeFriendsOptions = auth()->user()
            ->followers()
            ->select('users.id', 'users.username', 'users.name', 'users.avatar')
            ->orderBy('users.username')
            ->get();

        return view('stories.create', compact('closeFriendsOptions'));
    }

    public function createSimple()
    {
        $closeFriendsOptions = auth()->user()
            ->followers()
            ->select('users.id', 'users.username', 'users.name', 'users.avatar')
            ->orderBy('users.username')
            ->get();

        return view('stories.create', compact('closeFriendsOptions'));
    }

    public function store(Request $request)
    {
        try {
            $request->merge([
                'note' => $request->filled('note') ? trim($request->note) : null,
                'note_background' => $request->filled('note_background') ? trim($request->note_background) : null,
                'note_emoji' => $request->filled('note_emoji') ? trim($request->note_emoji) : null,
                'music_title' => $request->filled('music_title') ? trim($request->music_title) : null,
                'music_artist' => $request->filled('music_artist') ? trim($request->music_artist) : null,
                'music_recording_id' => $request->filled('music_recording_id') ? trim($request->music_recording_id) : null,
                'music_artist_id' => $request->filled('music_artist_id') ? trim($request->music_artist_id) : null,
                'music_preview_url' => $request->filled('music_preview_url') ? trim($request->music_preview_url) : null,
                'music_cover_url' => $request->filled('music_cover_url') ? trim($request->music_cover_url) : null,
                'music_position' => $request->filled('music_position') ? $request->music_position : null,
                'music_start_ms' => $request->filled('music_start_ms') ? $request->music_start_ms : null,
                'text_overlay' => $request->filled('text_overlay') ? trim($request->text_overlay) : null,
                'effect' => $request->filled('effect') ? trim($request->effect) : null,
                'stickers' => $request->filled('stickers') ? $request->stickers : null,
                'draw_data' => $request->filled('draw_data') ? $request->draw_data : null,
                'mentions' => $request->filled('mentions') ? $request->mentions : null,
                'story_template' => $request->filled('story_template') ? trim($request->story_template) : null,
                'music_style' => $request->filled('music_style') ? trim($request->music_style) : null,
            ]);

            $request->validate([
                'image' => ['nullable', 'image', 'max:10240'],
                'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:51200'],
                'collage_media' => ['nullable', 'array', 'max:6'],
                'collage_media.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,mov,webm', 'max:51200'],
                'media_type' => ['nullable', 'in:image,video,note,text,collage,boomerang,music,tocca_a_te'],
                'note' => ['nullable', 'string', 'max:160'],
                'note_background' => ['nullable', 'string', 'max:255'],
                'note_emoji' => ['nullable', 'string', 'max:32'],
                'text_overlay' => ['nullable', 'string', 'max:500'],
                'effect' => ['nullable', 'string', 'max:64'],
                'stickers' => ['nullable', 'json'],
                'draw_data' => ['nullable', 'json'],
                'mentions' => ['nullable', 'json'],
                'story_template' => ['nullable', 'string', 'max:32'],
                'music_style' => ['nullable', 'string', 'max:32'],
                'music_title' => ['nullable', 'string', 'max:190'],
                'music_artist' => ['nullable', 'string', 'max:190'],
                'music_recording_id' => ['nullable', 'string', 'max:64'],
                'music_artist_id' => ['nullable', 'string', 'max:64'],
                'music_preview_url' => ['nullable', 'url', 'max:2048'],
                'music_cover_url' => ['nullable', 'url', 'max:2048'],
                'music_position' => ['nullable', 'json'],
                'music_start_ms' => ['nullable', 'integer', 'min:0', 'max:30000'],
                'volume_muted' => ['nullable', 'boolean'],
                'allow_replies' => ['nullable', 'boolean'],
                'close_friends' => ['nullable', 'array'],
                'close_friends.*' => ['integer'],
            ]);

            $hasCollageMedia = collect($request->file('collage_media', []))->filter()->isNotEmpty();
            $hasContent = $request->hasFile('image') || $request->hasFile('video') || $hasCollageMedia || $request->filled('note') || $request->filled('music_title');
            if (!$hasContent) {
                return back()->withErrors(['image' => 'Aggiungi almeno un contenuto (immagine, nota o musica).'])->withInput();
            }

            $isNoteOnly = $request->filled('note')
                && !$request->hasFile('image')
                && !$request->hasFile('video')
                && (!$request->filled('media_type') || $request->media_type === 'note');

            $imagePath = '';
            $videoPath = '';
            $videoDuration = null;
            $videoThumbnail = null;
            $mediaType = 'image';

            if ($request->hasFile('video')) {
                $video = $request->file('video');
                $videoName = time() . '_' . uniqid() . '.' . $video->getClientOriginalExtension();
                $video->storeAs('stories', $videoName, 'public');
                $videoPath = 'stories/' . $videoName;
                $mediaType = 'video';
                $videoAbsolutePath = Storage::disk('public')->path($videoPath);
                $videoProcessor = app(VideoProcessingService::class);
                $videoDuration = $videoProcessor->getDurationSeconds($videoAbsolutePath);
                $videoThumbnail = $videoProcessor->createThumbnail(
                    $videoAbsolutePath,
                    'video_thumbs/stories/' . pathinfo($videoName, PATHINFO_FILENAME) . '.jpg'
                );
            } elseif ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('stories', $imageName, 'public');
                $imagePath = 'stories/' . $imageName;
                $mediaType = 'image';
            }
            if ($isNoteOnly) {
                $mediaType = 'note';
            }
            if ($request->filled('media_type')) {
                $mediaType = $request->media_type;
            }

            $selectedCloseFriends = collect($request->input('close_friends', []))
                ->filter()
                ->map(fn($id) => (int) $id)
                ->unique()
                ->values();

            $validCloseFriends = [];
            if ($selectedCloseFriends->isNotEmpty()) {
                $validCloseFriends = auth()->user()
                    ->followers()
                    ->whereIn('users.id', $selectedCloseFriends)
                    ->pluck('users.id')
                    ->toArray();
            }

            $storyData = [
                'user_id' => auth()->id(),
                'image' => $imagePath,
                'video' => $videoPath,
                'media_type' => $mediaType,
                'note' => $request->filled('note') ? $request->note : null,
                'close_friends_only' => !empty($validCloseFriends),
                'note_background' => $request->filled('note_background') ? $request->note_background : null,
                'note_emoji' => $request->filled('note_emoji') ? $request->note_emoji : null,
                'text_overlay' => $request->text_overlay,
                'effect' => $request->effect,
                'stickers' => $request->filled('stickers') ? json_decode($request->stickers, true) : null,
                'draw_data' => $request->filled('draw_data') ? json_decode($request->draw_data, true) : null,
                'mentions' => $request->filled('mentions') ? json_decode($request->mentions, true) : null,
                'music_title' => $request->music_title,
                'music_artist' => $request->music_artist,
                'music_recording_id' => $request->music_recording_id,
                'music_artist_id' => $request->music_artist_id,
                'music_preview_url' => $request->music_preview_url,
                'music_start_ms' => $request->filled('music_start_ms') ? (int) $request->music_start_ms : 0,
                'volume_muted' => $request->boolean('volume_muted', false),
                'allow_replies' => $request->boolean('allow_replies', true),
                'expires_at' => now()->addDay(),
            ];

            $drawData = $request->filled('draw_data') ? json_decode($request->draw_data, true) : null;
            if (!is_array($drawData)) {
                $drawData = [];
            }

            $collageItems = [];
            foreach (($request->file('collage_media', []) ?? []) as $slot => $file) {
                if (!$file) {
                    continue;
                }
                $filename = time() . '_' . uniqid('collage_') . '.' . $file->getClientOriginalExtension();
                $file->storeAs('stories', $filename, 'public');
                $mime = (string) $file->getMimeType();
                $collageItems[] = [
                    'slot' => (int) $slot,
                    'type' => str_starts_with($mime, 'video/') ? 'video' : 'image',
                    'path' => 'stories/' . $filename,
                ];
            }
            if (!empty($collageItems)) {
                $drawData['collageItems'] = $collageItems;
            }
            $storyData['draw_data'] = !empty($drawData) ? $drawData : null;

            if (Schema::hasColumn('stories', 'story_template')) {
                $storyData['story_template'] = $request->story_template;
            }
            if (Schema::hasColumn('stories', 'music_style')) {
                $storyData['music_style'] = $request->music_style;
            }
            if (Schema::hasColumn('stories', 'music_cover_url')) {
                $storyData['music_cover_url'] = $request->music_cover_url;
            }
            if (Schema::hasColumn('stories', 'video_duration')) {
                $storyData['video_duration'] = $videoDuration;
            }
            if (Schema::hasColumn('stories', 'video_thumbnail')) {
                $storyData['video_thumbnail'] = $videoThumbnail;
            }
            if (Schema::hasColumn('stories', 'music_position')) {
                $storyData['music_position'] = $request->filled('music_position')
                    ? json_decode($request->music_position, true)
                    : null;
            }
            if (Schema::hasColumn('stories', 'is_template')) {
                $storyData['is_template'] = $request->boolean('is_template', false);
                $storyData['template_prompt'] = $request->filled('template_prompt') ? $request->template_prompt : null;
            }
            if (Schema::hasColumn('stories', 'locked_elements')) {
                $storyData['locked_elements'] = $request->filled('locked_elements')
                    ? json_decode($request->locked_elements, true)
                    : null;
            }

            $story = Story::create($storyData);

            // Processa le menzioni (tag) dalla storia
            if ($request->filled('mentions')) {
                $mentionsData = json_decode($request->mentions, true);
                if (is_array($mentionsData)) {
                    $usernames = collect($mentionsData)->pluck('username')->filter()->unique()->toArray();
                    if (!empty($usernames)) {
                        $mentionedUsers = User::whereIn('username', $usernames)->get();
                        foreach ($mentionedUsers as $mentionedUser) {
                            if ($mentionedUser->id === auth()->id()) continue;
                            Mention::create([
                                'user_id' => $mentionedUser->id,
                                'mentioner_id' => auth()->id(),
                                'mentionable_type' => get_class($story),
                                'mentionable_id' => $story->id,
                                'type' => 'story',
                                'is_read' => false,
                            ]);
                            Notification::create([
                                'user_id' => $mentionedUser->id,
                                'type' => 'mention',
                                'from_user_id' => auth()->id(),
                                'message' => auth()->user()->username . ' ti ha menzionato in una storia',
                                'link' => route('profile.show', auth()->user()->username),
                                'is_read' => false,
                            ]);
                        }
                    }
                }
            }

            if (!empty($validCloseFriends)) {
                $story->closeFriends()->attach($validCloseFriends);
            }

            if ($request->filled('redirect_to')) {
                $redirectTo = $request->input('redirect_to');
                $appUrl = rtrim(url('/'), '/');
                if (is_string($redirectTo) && Str::startsWith($redirectTo, $appUrl)) {
                    return redirect()->to($redirectTo)->with('success', 'Nota pubblicata!');
                }
            }

            return redirect()->route('feed')->with('success', 'Story pubblicata!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Errore creazione story: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Errore durante la pubblicazione della story. Riprova.'])->withInput();
        }
    }

    public function searchMusicRecordings(Request $request)
    {
        $query = trim((string) $request->get('q', ''));
        if (mb_strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $response = Http::withHeaders([
            'User-Agent' => 'Postgram/1.0 (music-search)',
        ])
            ->timeout(10)
            ->get('https://musicbrainz.org/ws/2/recording/', [
                'query' => $query,
                'fmt' => 'json',
                'limit' => 10,
            ]);

        if (!$response->successful()) {
            return response()->json(['results' => []], $response->status());
        }

        $recordings = collect($response->json('recordings', []))->map(function ($recording) {
            $artistCredit = $recording['artist-credit'][0]['name'] ?? null;
            $artistId = $recording['artist-credit'][0]['artist']['id'] ?? null;
            $releaseTitle = $recording['releases'][0]['title'] ?? null;

            return [
                'id' => $recording['id'] ?? null,
                'title' => $recording['title'] ?? null,
                'artist' => $artistCredit,
                'artist_id' => $artistId,
                'release' => $releaseTitle,
            ];
        })->filter(fn($item) => !empty($item['id']) && !empty($item['title']) && !empty($item['artist']))->values();

        return response()->json(['results' => $recordings]);
    }

    public function searchMusicArtists(Request $request)
    {
        $query = trim((string) $request->get('q', ''));
        if (mb_strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $response = Http::withHeaders([
            'User-Agent' => 'Postgram/1.0 (music-search)',
        ])
            ->timeout(10)
            ->get('https://musicbrainz.org/ws/2/artist/', [
                'query' => $query,
                'fmt' => 'json',
                'limit' => 10,
            ]);

        if (!$response->successful()) {
            return response()->json(['results' => []], $response->status());
        }

        $artists = collect($response->json('artists', []))->map(function ($artist) {
            return [
                'id' => $artist['id'] ?? null,
                'name' => $artist['name'] ?? null,
                'type' => $artist['type'] ?? null,
                'country' => $artist['country'] ?? null,
                'disambiguation' => $artist['disambiguation'] ?? null,
            ];
        })->filter(fn($item) => !empty($item['id']) && !empty($item['name']))->values();

        return response()->json(['results' => $artists]);
    }

    public function fetchMusicPreview(Request $request)
    {
        $title = trim((string) $request->get('title', ''));
        $artist = trim((string) $request->get('artist', ''));

        if (mb_strlen($title) < 2) {
            return response()->json(['preview_url' => null]);
        }

        $query = $title . ($artist ? ' ' . $artist : '');

        $response = Http::withHeaders([
            'User-Agent' => 'Postgram/1.0 (music-preview)',
        ])
            ->timeout(10)
            ->get('https://api.deezer.com/search', [
                'q' => $query,
                'limit' => 5,
            ]);

        if (!$response->successful()) {
            return response()->json(['preview_url' => null], $response->status());
        }

        $track = collect($response->json('data', []))->first();

        return response()->json([
            'preview_url' => $track['preview'] ?? null,
            'duration' => $track['duration'] ?? 30,
            'cover_url' => $track['album']['cover_xl'] ?? $track['album']['cover_big'] ?? $track['album']['cover_medium'] ?? $track['album']['cover'] ?? null,
        ]);
    }

    public function republish(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            abort(403);
        }

        $story->update([
            'expires_at' => now()->addHours(24),
            'is_archived' => false,
        ]);

        return redirect()->route('feed')->with('success', 'Story ripubblicata!');
    }

    public function archive(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            abort(403);
        }

        $story->update(['is_archived' => true]);

        return redirect()->back()->with('success', 'Story archiviata.');
    }

    public function archived()
    {
        Story::archiveExpired();

        $archivedStories = auth()->user()
            ->stories()
            ->where('is_archived', true)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(32);

        $firstStoryAt = auth()->user()
            ->stories()
            ->orderBy('created_at')
            ->value('created_at');

        $calendarStart = $firstStoryAt ? $firstStoryAt->copy()->startOfMonth() : now()->startOfMonth();
        $calendarEnd = now()->startOfMonth();

        $calendarStories = auth()->user()
            ->stories()
            ->whereBetween('created_at', [$calendarStart, now()])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('stories.archived', compact('archivedStories', 'calendarStories', 'calendarStart', 'calendarEnd'));
    }

    public function destroy(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            abort(403);
        }

        if (!empty($story->image)) {
            Storage::disk('public')->delete($story->image);
        }
        $story->delete();

        return redirect()->back()->with('success', 'Story eliminata.');
    }

    public function remix(Story $story)
    {
        if (!$story->is_template) {
            abort(404);
        }

        $audioTracks = \App\Models\AudioTrack::all();
        $recordings = [];
        $closeFriendsOptions = auth()->user()->followers()
            ->select('users.id', 'users.username', 'users.name', 'users.avatar')
            ->orderBy('users.username')
            ->get();

        $boomerang = null;

        return view('stories.create', compact('story', 'audioTracks', 'recordings', 'closeFriendsOptions', 'boomerang'));
    }

    public function storeRemix(Request $request, Story $story)
    {
        if (!$story->is_template) {
            abort(404);
        }

        $request->merge([
            'note' => $request->filled('note') ? trim($request->note) : null,
            'note_background' => $request->filled('note_background') ? trim($request->note_background) : null,
            'note_emoji' => $request->filled('note_emoji') ? trim($request->note_emoji) : null,
        ]);

        $request->validate([
            'image' => ['nullable', 'image', 'max:10240'],
            'video' => ['nullable', 'file', 'mimes:mp4,mov,webm', 'max:51200'],
            'media_type' => ['nullable', 'in:image,video,note'],
            'note' => ['nullable', 'string', 'max:160'],
            'note_background' => ['nullable', 'string', 'max:255'],
            'note_emoji' => ['nullable', 'string', 'max:32'],
        ]);

        $hasContent = $request->hasFile('image') || $request->hasFile('video') || $request->filled('note');
        if (!$hasContent) {
            return back()->withErrors(['image' => 'Aggiungi almeno un contenuto.'])->withInput();
        }

        $imagePath = '';
        $videoPath = '';

        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoName = time() . '_' . uniqid() . '.' . $video->getClientOriginalExtension();
            $video->storeAs('stories', $videoName, 'public');
            $videoPath = 'stories/' . $videoName;
        } elseif ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('stories', $imageName, 'public');
            $imagePath = 'stories/' . $imageName;
        }

        $useLocked = $story->locked_elements ?? [];

        $responseStory = Story::create([
            'user_id' => auth()->id(),
            'image' => $imagePath,
            'video' => $videoPath,
            'media_type' => $request->media_type ?? ($request->hasFile('video') ? 'video' : ($request->hasFile('image') ? 'image' : 'note')),
            'note' => $request->note,
            'template_prompt' => $story->template_prompt,
            'locked_elements' => $useLocked,
            'is_remix' => true,
            'template_id' => $story->id,
            'close_friends_only' => false,
            'allow_replies' => true,
            'expires_at' => now()->addDay(),
        ]);

        StoryTemplateResponse::create([
            'story_id' => $story->id,
            'response_story_id' => $responseStory->id,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('feed')->with('success', 'Risposta pubblicata!');
    }
}
