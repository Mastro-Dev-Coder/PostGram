<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShareController extends Controller
{
    /**
     * Condividi un post come messaggio
     */
    public function send(Post $post, Request $request)
    {
        $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'content' => 'nullable|string|max:1000',
        ]);

        $sender = Auth::user();
        $recipientId = $request->recipient_id;

        if ($sender->id == $recipientId) {
            return redirect()->back()->with('error', 'Non puoi condividere un post con te stesso.');
        }

        $conversation = Conversation::whereHas('participants', function ($q) use ($sender) {
            $q->where('user_id', $sender->id);
        })
            ->whereHas('participants', function ($q) use ($recipientId) {
                $q->where('user_id', $recipientId);
            })
            ->first();

        if (!$conversation) {
            $conversation = Conversation::create();
            $conversation->participants()->attach([$sender->id, $recipientId]);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'receiver_id' => $recipientId,
            'content' => $request->content,
            'post_id' => $post->id,
            'is_read' => false,
        ]);

        $conversation->touch();

        return redirect()->route('messages.show', $recipientId)
            ->with('success', 'Post condiviso con successo!');
    }
}
