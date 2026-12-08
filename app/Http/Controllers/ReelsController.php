<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\VideoProcessingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ReelsController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'for-you');

        $query = Post::where('image_type', 'video')
            ->where('is_archived', false)
            ->whereHas('user', function($q) { $q->where('is_banned', false); })
            ->with(['user', 'likes', 'comments.user']);

        if ($filter === 'following') {
            $ids = auth()->user()->following()->pluck('users.id');
            $ids[] = auth()->id();
            $query->whereIn('user_id', $ids);
        } else {
            $query->inRandomOrder();
        }

        $reels = $query->paginate(12);
        return view('reels.index', compact('reels', 'filter'));
    }

    public function loadMore(Request $request)
    {
        $filter = $request->get('filter', 'for-you');
        $page = $request->get('page', 2);

        $query = Post::where('image_type', 'video')
            ->where('is_archived', false)
            ->whereHas('user', function($q) { $q->where('is_banned', false); })
            ->with(['user', 'likes', 'comments.user']);

        if ($filter === 'following') {
            $ids = auth()->user()->following()->pluck('users.id');
            $ids[] = auth()->id();
            $query->whereIn('user_id', $ids);
        } else {
            $query->inRandomOrder();
        }

        $reels = $query->paginate(12, ['*'], 'page', $page);
        $hasMore = $reels->hasMorePages();

        $html = '';
        foreach ($reels as $reel) {
            $reelIndex = $reel->id; // dummy, will be overwritten client-side
            $html .= view('reels.partials.reel-item', compact('reel', 'reelIndex'))->render();
        }

        return response()->json([
            'html' => $html,
            'has_more' => $hasMore,
        ]);
    }

    public function show($id)
    {
        $reel = Post::where('image_type', 'video')
            ->with(['user', 'likes', 'comments.user'])
            ->findOrFail($id);

        return view('reels.show', compact('reel'));
    }

    public function create()
    {
        return view('reels.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'caption' => $request->filled('caption') ? trim((string) $request->caption) : null,
            'music_title' => $request->filled('music_title') ? trim((string) $request->music_title) : null,
            'music_artist' => $request->filled('music_artist') ? trim((string) $request->music_artist) : null,
            'music_recording_id' => $request->filled('music_recording_id') ? trim((string) $request->music_recording_id) : null,
            'music_artist_id' => $request->filled('music_artist_id') ? trim((string) $request->music_artist_id) : null,
            'music_preview_url' => $request->filled('music_preview_url') ? trim((string) $request->music_preview_url) : null,
            'music_cover_url' => $request->filled('music_cover_url') ? trim((string) $request->music_cover_url) : null,
        ]);

        $request->validate([
            'video' => ['required', 'file', 'mimes:mp4,mov,m4v,webm', 'max:102400'],
            'caption' => ['nullable', 'string', 'max:2200'],
            'music_title' => ['nullable', 'string', 'max:190'],
            'music_artist' => ['nullable', 'string', 'max:190'],
            'music_recording_id' => ['nullable', 'string', 'max:64'],
            'music_artist_id' => ['nullable', 'string', 'max:64'],
            'music_preview_url' => ['nullable', 'url', 'max:2048'],
            'music_cover_url' => ['nullable', 'url', 'max:2048'],
            'music_start_ms' => ['nullable', 'integer', 'min:0', 'max:30000'],
            'location_id' => ['nullable', 'exists:locations,id'],
        ]);

        $video = $request->file('video');
        $extension = strtolower($video->getClientOriginalExtension());
        $videoFormats = ['mp4', 'mov', 'm4v', 'webm'];

        if (!in_array($extension, $videoFormats)) {
            return back()->withErrors(['video' => 'Formato non consentito']);
        }

        $fileName = time() . '_' . uniqid() . '.' . $extension;
        $video->storeAs('videos', $fileName, 'public');
        $videoPath = Storage::disk('public')->path('videos/' . $fileName);
        $videoProcessor = app(VideoProcessingService::class);
        $videoDuration = $videoProcessor->getDurationSeconds($videoPath);
        $videoThumbnail = $videoProcessor->createThumbnail(
            $videoPath,
            'video_thumbs/reels/' . pathinfo($fileName, PATHINFO_FILENAME) . '.jpg'
        );

        $reelData = [
            'user_id' => auth()->id(),
            'caption' => $request->caption,
            'image_path' => 'videos/' . $fileName,
            'image_type' => 'video',
            'video_duration' => $videoDuration,
        ];
        if (Schema::hasColumn('posts', 'video_thumbnail')) {
            $reelData['video_thumbnail'] = $videoThumbnail;
        }

        if (Schema::hasColumn('posts', 'music_title')) {
            $reelData['music_title'] = $request->music_title;
        }
        if (Schema::hasColumn('posts', 'music_artist')) {
            $reelData['music_artist'] = $request->music_artist;
        }
        if (Schema::hasColumn('posts', 'music_recording_id')) {
            $reelData['music_recording_id'] = $request->music_recording_id;
        }
        if (Schema::hasColumn('posts', 'music_artist_id')) {
            $reelData['music_artist_id'] = $request->music_artist_id;
        }
        if (Schema::hasColumn('posts', 'music_preview_url')) {
            $reelData['music_preview_url'] = $request->music_preview_url;
        }
        if (Schema::hasColumn('posts', 'music_cover_url')) {
            $reelData['music_cover_url'] = $request->music_cover_url;
        }
        if (Schema::hasColumn('posts', 'music_start_ms')) {
            $reelData['music_start_ms'] = $request->filled('music_start_ms') ? (int) $request->music_start_ms : 0;
        }

        if (Schema::hasColumn('posts', 'location_id') && $request->filled('location_id')) {
            $reelData['location_id'] = $request->location_id;
        }

        $reel = Post::create($reelData);

        return redirect()->route('reels.show', $reel->id)->with('success', 'Reel creato!');
    }

    public function destroy($id)
    {
        $reel = Post::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('image_type', 'video')
            ->firstOrFail();

        Storage::disk('public')->delete($reel->image_path);
        if ($reel->video_thumbnail) {
            Storage::disk('public')->delete($reel->video_thumbnail);
        }
        $reel->delete();

        return redirect()->route('reels.index')->with('success', 'Reel eliminato');
    }
}
