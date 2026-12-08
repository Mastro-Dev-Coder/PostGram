<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Notification;
use App\Models\Post;
use App\Services\AiService;
use App\Services\SettingsHelper;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Salva un commento
    public function store(Request $request, $postId)
    {
        // Check if comments are enabled
        if (!SettingsHelper::commentsEnabled()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'I commenti sono disabilitati.'], 403);
            }
            return redirect()->back()->with('error', 'I commenti sono disabilitati.');
        }

        $request->validate([
            'content' => ['required', 'string', 'max:500'],
        ]);

        $moderation = app(AiService::class)->moderateText($request->content);
        if ($moderation['flagged']) {
            $message = __('ui.error_unsafe_content') ?? 'Contenuto non consentito.';
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => $message], 422);
            }
            return redirect()->back()->with('error', $message);
        }

        $post = Post::findOrFail($postId);

        $comment = Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $post->id,
            'content' => $request->content,
        ]);

        // Aggiorna contatore commenti
        $post->increment('comments_count');

        app(\App\Services\InsightService::class)->trackPostInteraction($post, 'comment');

        // Crea notifica se l'utente non sta commentando il proprio post
        if (auth()->id() !== $post->user_id) {
            Notification::create([
                'user_id' => $post->user_id,
                'type' => 'comment',
                'from_user_id' => auth()->id(),
                'post_id' => $post->id,
                'message' => auth()->user()->username . ' ha commentato il tuo post',
                'is_read' => false,
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            $comment->load('user');

            return response()->json([
                'message' => 'Commento aggiunto!',
                'comment' => [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'created_at' => optional($comment->created_at)->diffForHumans(),
                    'username' => $comment->user->username ?? ($comment->user->name ?? 'User'),
                    'avatar' => !empty($comment->user->avatar)
                        ? asset('storage/' . $comment->user->avatar)
                        : asset('storage/images/def-avatar.png'),
                ],
                'comments_count' => (int) $post->fresh()->comments_count,
            ]);
        }

        return redirect()->back()->with('success', 'Commento aggiunto!');
    }

    // Elimina un commento
    public function destroy($postId, $commentId)
    {
        $comment = Comment::where('id', $commentId)
            ->where('user_id', auth()->id())
            ->first();

        if (!$comment) {
            return redirect()->back()->with('error', 'Non puoi eliminare questo commento.');
        }

        $post = $comment->post;
        $comment->delete();
        $post->decrement('comments_count');

        return redirect()->back()->with('success', 'Commento eliminato.');
    }
}
