<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Notification;
use App\Models\Post;
use App\Services\SettingsHelper;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    // Toggle like
    public function toggle($postId)
    {
        if (!SettingsHelper::likesEnabled()) {
            return response()->json(['error' => 'I like sono disabilitati'], 403);
        }

        $post = Post::findOrFail($postId);
        $userId = auth()->id();

        $existingLike = Like::where('user_id', $userId)
            ->where('post_id', $post->id)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $post->decrement('likes_count');
            $liked = false;
        } else {
            Like::create([
                'user_id' => $userId,
                'post_id' => $post->id,
            ]);
            $post->increment('likes_count');
            $liked = true;

            app(\App\Services\InsightService::class)->trackPostInteraction($post, 'like');

            if ($userId !== $post->user_id) {
                Notification::create([
                    'user_id' => $post->user_id,
                    'type' => 'like',
                    'from_user_id' => $userId,
                    'post_id' => $post->id,
                    'message' => auth()->user()->username . ' ha messo like al tuo post',
                    'is_read' => false,
                ]);
            }
        }

        return response()->json([
            'liked' => $liked,
            'count' => $post->likes_count
        ]);
    }
}
