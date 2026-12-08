<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\StoryReply;
use App\Models\StoryLike;
use Illuminate\Http\Request;

class StoryInteractionController extends Controller
{
    /**
     * Rispondi a una storia con un messaggio
     */
    public function reply(Request $request, Story $story)
    {
        $request->validate([
            'message' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'max:10240'],
        ]);

        $userId = auth()->id();

        if (!$story->isVisibleTo($userId)) {
            return response()->json([
                'error' => 'Non hai permesso di vedere questa storia.',
            ], 403);
        }

        if (!$story->canUserReply($userId)) {
            return response()->json([
                'error' => 'Non puoi rispondere a questa storia. Segui prima l\'utente per account privati.',
                'requires_follow' => true,
            ], 403);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . uniqid() . '.' . $request->image->getClientOriginalExtension();
            $request->image->storeAs('story_replies', $imageName, 'public');
            $imagePath = 'story_replies/' . $imageName;
        }

        $reply = $story->replies()->create([
            'user_id' => $userId,
            'message' => $request->message,
            'image_path' => $imagePath,
        ]);

        $story->notifyReply($reply);

        return response()->json([
            'success' => true,
            'reply' => [
                'id' => $reply->id,
                'message' => $reply->message,
                'image_path' => $reply->image_path,
                'created_at' => $reply->created_at->toIso8601String(),
                'user' => [
                    'id' => auth()->id(),
                    'username' => auth()->user()->username,
                    'avatar' => auth()->user()->avatar,
                ],
            ],
        ]);
    }

    /**
     * Toglie il mi piace a una storia
     */
    public function like(Request $request, Story $story)
    {
        $userId = auth()->id();

        if (!$story->isVisibleTo($userId)) {
            return response()->json([
                'error' => 'Non hai permesso di vedere questa storia.',
            ], 403);
        }

        if (!$story->canUserReply($userId)) {
            return response()->json([
                'error' => 'Non puoi mettere like a questa storia. Segui prima l\'utente per account privati.',
                'requires_follow' => true,
            ], 403);
        }

        $isLiked = $story->toggleLike($userId);

        if ($isLiked) {
            $story->notifyLike($userId);
        }

        return response()->json([
            'success' => true,
            'liked' => $isLiked,
            'likes_count' => $story->likes_count,
        ]);
    }

    /**
     * Elimina la propria risposta a una storia
     */
    public function deleteReply(Story $story, StoryReply $reply)
    {
        if ($reply->user_id !== auth()->id()) {
            return response()->json(['error' => 'Non autorizzato'], 403);
        }

        if ($reply->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($reply->image_path);
        }

        $reply->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Ottieni le risposte a una storia (solo proprietario)
     */
    public function getReplies(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            return response()->json(['error' => 'Non autorizzato'], 403);
        }

        $replies = $story->replies()->with('user')->orderBy('created_at', 'desc')->get();

        $story->replies()->where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            'replies' => $replies->map(function ($reply) {
                return [
                    'id' => $reply->id,
                    'message' => $reply->message,
                    'image_path' => $reply->image_path,
                    'is_read' => $reply->is_read,
                    'created_at' => $reply->created_at->toIso8601String(),
                    'user' => [
                        'id' => $reply->user->id,
                        'username' => $reply->user->username,
                        'avatar' => $reply->user->avatar,
                    ],
                ];
            }),
        ]);
    }

    /**
     * Ottieni i visualizzatori della storia ordinati per chi ha messo like (solo proprietario)
     */
    public function getViewers(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            return response()->json(['error' => 'Non autorizzato'], 403);
        }

        $viewers = $story->getViewersWithLikes();

        // Get the first liker (who liked first)
        $firstLiker = $story->likes()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->first();

        $firstLikerData = null;
        if ($firstLiker) {
            $firstLikerData = [
                'id' => $firstLiker->user->id,
                'username' => $firstLiker->user->username,
                'avatar' => $firstLiker->user->avatar,
                'liked_at' => $firstLiker->created_at->toIso8601String(),
            ];
        }

        return response()->json([
            'viewers' => $viewers->map(function ($view) use ($story) {
                $hasLiked = $story->likes()->where('user_id', $view->user_id)->exists();
                return [
                    'id' => $view->user->id,
                    'name' => $view->user->name,
                    'username' => $view->user->username,
                    'avatar' => $view->user->avatar,
                    'has_liked' => $hasLiked,
                    'viewed_at' => $view->created_at->toIso8601String(),
                    'profile' => [
                        'username' => $view->user->username,
                        'avatar' => $view->user->avatar,
                    ],
                ];
            }),
            'first_liker' => $firstLikerData,
            'total_views' => $story->views()->count(),
            'total_likes' => $story->likes()->count(),
        ]);
    }
}
