<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Models\Post;
use App\Models\Story;
use App\Models\User;
use App\Services\PersonalizationService;
use App\Services\MentionService;
use App\Services\SettingsHelper;
use App\Services\VideoProcessingService;
use App\Jobs\ProcessPostVideoJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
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

        $posts = Post::whereIn('user_id', $followingIds)
            ->where(function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('is_banned', false);
                });
            })
            ->with(['user', 'likes', 'comments'])
            ->latest()
            ->limit(200)
            ->get();

        $posts = app(PersonalizationService::class)->rankPosts($posts, $user);

        $suggestedUsers = app(PersonalizationService::class)->suggestedUsers($user, 6);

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
            ->groupBy('user_id')
            ->map(function ($userStories) {
                return $userStories->each(function ($story) {
                    $story->is_viewed = $story->isViewedBy(auth()->id());
                });
            });

        $feedAds = Advertisement::active()->forPlacement('feed')->orderBy('sort_order')->get();

        return view('posts.feed', compact('posts', 'stories', 'suggestedUsers', 'feedAds'));
    }

    /**
     * API endpoint per scroll infinito - restituisce post in formato JSON
     */
    public function loadMore(Request $request)
    {
        $page = $request->get('page', 1);
        $lastId = $request->get('last_id', null);
        $filter = $request->get('filter', 'for_you');

        $user = auth()->user();
        $followingIds = $user->following()->pluck('users.id');
        $followingIds[] = $user->id;

        $query = Post::whereIn('user_id', $followingIds)
            ->whereHas('user', function ($q) {
                $q->where('is_banned', false);
            })
            ->with(['user', 'likes', 'comments.user']);

        // Apply filter - order before pagination
        if ($filter === 'popular') {
            // Popular: Order by engagement (likes + comments × 2) descending
            $query->orderByDesc('likes_count')
                ->orderByDesc('comments_count');
        } elseif ($filter === 'latest') {
            // Latest: Order by creation date descending
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        if ($lastId) {
            $query->where('id', '<', $lastId);
        }

        $posts = $query->limit(36)->get();
        if ($filter === 'for_you') {
            $posts = app(PersonalizationService::class)->rankPosts($posts, $user)->take(12);
        } else {
            $posts = $posts->take(12);
        }

        $feedAds = Advertisement::active()->forPlacement('feed')->orderBy('sort_order')->get();
        $adIndex = 0;

        $postsArray = $posts->map(function ($post) use ($feedAds, &$adIndex) {
            $items = [
                [
                    'type' => 'post',
                    'id' => $post->id,
                    'caption' => $post->caption,
                    'image_path' => $post->image_path,
                    'image_type' => $post->image_type,
                    'carousel_images' => $post->carousel_images,
                    'video_duration' => $post->video_duration,
                    'formatted_video_duration' => $post->formatted_video_duration,
                    'is_carousel' => $post->is_carousel,
                    'carousel_count' => $post->carousel_count,
                    'created_at' => $post->created_at->toIso8601String(),
                    'likes_count' => $post->likes->count(),
                    'comments_count' => $post->comments->count(),
                    'user' => [
                        'id' => $post->user->id,
                        'username' => $post->user->username,
                        'name' => $post->user->name,
                        'avatar' => $post->user->avatar,
                    ],
                    'likes' => $post->likes->pluck('user_id')->toArray(),
                    'card_html' => view('posts.partials.feed-post-item', ['post' => $post])->render(),
                ],
            ];

            $adIndex++;
            if ($adIndex % 3 === 0 && $feedAds->isNotEmpty()) {
                $ad = $feedAds->get(($adIndex / 3) - 1);
                if ($ad) {
                    $items[] = [
                        'type' => 'ad',
                        'card_html' => view('components.feed-ad-item', ['ad' => $ad])->render(),
                    ];
                }
            }

            return $items;
        })->flatten(1);

        $nextPage = $posts->count() > 0 ? $page + 1 : null;
        $nextLastId = $posts->last()?->id;

        return response()->json([
            'posts' => $postsArray,
            'next_page' => $nextPage,
            'next_last_id' => $nextLastId,
            'has_more' => $posts->count() === 12,
            'filter' => $filter,
        ]);
    }

    /**
     * Algoritmo simile a Instagram per ordinare i post
     * Combina recency, engagement, diversità e rilevanza basata sulle interazioni dell'utente
     */
    private function applyInstagramAlgorithm($posts)
    {
        $userId = auth()->id();

        // Get user's interaction history for content-based filtering
        $userLikedPosts = \App\Models\Like::where('user_id', $userId)->pluck('post_id')->toArray();
        $userCommentedPosts = \App\Models\Comment::where('user_id', $userId)->pluck('post_id')->toArray();
        $userViewedPosts = array_merge($userLikedPosts, $userCommentedPosts);

        // Get user's following for social weight
        $followingIds = auth()->user()->following()->pluck('users.id')->toArray();

        return $posts->sortByDesc(function ($post) use ($userId, $followingIds, $userViewedPosts) {
            // Recency Score (more recent = higher score)
            $hoursAgo = now()->diffInHours($post->created_at);
            $recencyScore = max(0, 100 - $hoursAgo);
            $recencyWeight = 0.35;

            // Engagement Score (likes + comments * 2)
            $engagementScore = $post->likes->count() + ($post->comments->count() * 2);
            $engagementWeight = 0.25;

            // Social Score (posts from followed users get boost)
            $socialScore = in_array($post->user_id, $followingIds) ? 20 : 0;
            $socialWeight = 0.15;

            // Content Relevance (based on user's interaction history)
            $relevanceScore = 0;
            if (in_array($post->id, $userViewedPosts)) {
                // Boost posts similar to what user interacted with
                $relevanceScore = 10;
            }
            // Check if post author has similar engagement patterns with user
            $authorInteractions = \App\Models\Like::where('user_id', $userId)
                ->whereIn('post_id', function ($query) use ($post) {
                    $query->select('id')->from('posts')->where('user_id', $post->user_id);
                })->count();
            $relevanceScore += min($authorInteractions * 2, 15); // Max 15 bonus
            $relevanceWeight = 0.15;

            // Self Score (user's own posts get priority)
            $selfScore = $post->user_id === $userId ? 25 : 0;
            $selfWeight = 0.10;

            return (
                ($recencyScore * $recencyWeight) +
                (log($engagementScore + 1) * 10 * $engagementWeight) +
                ($socialScore * $socialWeight) +
                ($relevanceScore * $relevanceWeight) +
                ($selfScore * $selfWeight)
            );
        })->values();
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        // Recupera limiti dalle impostazioni
        $maxFileSize = SettingsHelper::getMediaMaxFileSize() * 1024; // Converti da KB
        $maxCarouselItems = SettingsHelper::getMediaMaxCarouselItems() ?? 10;
        $allowedFormats = SettingsHelper::getMediaAllowedFormats() ?? ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'mov', 'm4v', 'webm'];
        $maxCaptionLength = SettingsHelper::getMaxCaptionLength() ?? 2200;

        $request->validate([
            'images.*' => ['file', 'max:' . $maxFileSize],
            'caption' => ['nullable', 'string', 'max:' . $maxCaptionLength],
            'location_id' => ['nullable', 'exists:locations,id'],
        ]);

        $files = $request->file('images');

        // Se non ci sono file, restituisci errore
        if (!$files || (is_array($files) && count($files) === 0)) {
            return back()->withErrors(['images' => 'Devi caricare almeno un file.']);
        }

        // Verifica limite carousel
        if (count($files) > $maxCarouselItems) {
            return back()->withErrors(['images' => 'Puoi caricare massimo ' . $maxCarouselItems . ' file per post.']);
        }

        // Normalizza a array
        if (!is_array($files)) {
            $files = [$files];
        }

        $carouselImages = [];
        $videoDuration = null;
        $videoThumbnail = null;
        $videoProcessor = app(VideoProcessingService::class);

        foreach ($files as $index => $file) {
            $extension = strtolower($file->getClientOriginalExtension());

            // Verifica formato consentito
            if (!in_array($extension, $allowedFormats)) {
                return back()->withErrors(['images' => 'Formato ' . $extension . ' non consentito. Formati consentiti: ' . implode(', ', $allowedFormats)]);
            }

            $isVideo = in_array($extension, ['mp4', 'mov', 'm4v', 'webm']);
            $folder = $isVideo ? 'videos' : 'posts';
            $fileName = time() . '_' . uniqid() . '.' . $extension;

            $file->storeAs($folder, $fileName, 'public');

            // Per video principale, calcola durata e thumbnail
            if ($isVideo && $index === 0) {
                $videoPath = Storage::disk('public')->path($folder . '/' . $fileName);
                $videoDuration = $videoProcessor->getDurationSeconds($videoPath);
                $thumbnailName = pathinfo($fileName, PATHINFO_FILENAME) . '.jpg';
                $videoThumbnail = $videoProcessor->createThumbnail($videoPath, 'video_thumbs/posts/' . $thumbnailName);
            }

            // La prima immagine/video diventa l'immagine principale
            if ($index === 0) {
                $mainImagePath = $folder . '/' . $fileName;
                $mainImageType = $isVideo ? 'video' : 'image';
            } else {
                // Le immagini successive vanno nel carousel
                $carouselImages[] = $folder . '/' . $fileName;
            }
        }

        $postData = [
            'user_id' => auth()->id(),
            'caption' => $request->caption,
            'image_path' => $mainImagePath ?? '',
            'image_type' => $mainImageType ?? 'image',
            'carousel_images' => !empty($carouselImages) ? $carouselImages : null,
            'video_duration' => $videoDuration,
            'location_id' => $request->location_id,
        ];
        if (Schema::hasColumn('posts', 'video_thumbnail')) {
            $postData['video_thumbnail'] = $videoThumbnail;
        }

        $post = Post::create($postData);

        // Processa le menzioni nella caption
        if ($request->caption) {
            $postType = $post->image_type === 'video' ? 'reel' : 'post';
            MentionService::processMentions($request->caption, auth()->user(), $post, $postType);
        }

        // Processa tag persone
        if ($request->tagged_users) {
            foreach ($request->tagged_users as $tag) {
                $post->tags()->create([
                    'user_id' => $tag['user_id'],
                    'x_position' => $tag['x_position'] ?? 50,
                    'y_position' => $tag['y_position'] ?? 50,
                ]);
            }
        }

        return redirect()->route('profile.show', auth()->user()->username)
            ->with('success', 'Post creato con successo!');
    }

    public function show($id)
    {
        $post = Post::with(['user', 'likes', 'comments.user', 'tags', 'location'])
            ->findOrFail($id);

        $isBanned = $post->user->is_banned ?? false;
        $followers = auth()->user()->followers()->get();

        if (auth()->check()) {
            app(\App\Services\InsightService::class)->trackPostView($post, auth()->id());
            app(\App\Services\InsightService::class)->trackReach($post, auth()->id());
        }

        return view('posts.show', compact('post', 'isBanned', 'followers'));
    }

    public function edit($id)
    {
        $post = Post::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $request->validate([
            'caption' => 'nullable|string|max:2200',
        ]);

        $post->update([
            'caption' => $request->caption,
        ]);

        // Processa le menzioni nella caption
        if ($request->caption) {
            MentionService::processMentions($request->caption, auth()->user(), $post, $post->image_type === 'video' ? 'reel' : 'post');
        }

        return redirect()->route('posts.show', $post->id)->with('success', 'Post modificato con successo!');
    }

    public function destroy($id)
    {
        $post = Post::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        Storage::disk('public')->delete($post->image_path);
        if ($post->video_thumbnail) {
            Storage::disk('public')->delete($post->video_thumbnail);
        }

        $post->delete();

        return redirect()->back()->with('success', $post->image_type === 'video' ? 'Video eliminato.' : 'Post eliminato.');
    }

    public function reprocessVideo(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        if ($post->image_type !== 'video') {
            return redirect()->back()->with('error', 'Questo contenuto non è un video.');
        }

        ProcessPostVideoJob::dispatch($post->id, true);

        return redirect()->back()->with('success', 'Rielaborazione avviata.');
    }

    public function toggleArchive($id)
    {
        $post = Post::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $post->toggleArchive();

        $action = $post->is_archived ? 'archiviato' : 'ripristinato';
        return redirect()->back()->with('success', 'Post ' . $action . ' con successo!');
    }

    public function report(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        // Can't report your own post
        if ($post->user_id === auth()->id()) {
            return redirect()->back()->with('error', 'Non puoi segnalare il tuo stesso post.');
        }

        $request->validate([
            'reason' => 'required|string|in:spam,inappropriate,harassment,other',
        ]);

        $report = \App\Models\Report::create([
            'user_id' => auth()->id(),
            'reporter_id' => auth()->id(),
            'post_id' => $id,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Post segnalato. Grazie per la tua segnalazione!');
    }
}
