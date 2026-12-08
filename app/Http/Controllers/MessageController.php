<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $conversations = Auth::user()->conversations()
            ->with(['participants', 'messages' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->orderBy('updated_at', 'desc')
            ->paginate(20);

        $followingIds = $user->following()->pluck('users.id');
        $followingIds[] = $user->id;

        $noteStory = Note::whereIn('user_id', $followingIds)
            ->where('expires_at', '>', now())
            ->whereHas('user', function ($query) {
                $query->where('is_banned', false);
            })
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->first();

        $followingUsers = $user->following()
            ->where('users.is_banned', false)
            ->orderBy('users.username')
            ->get(['users.id', 'users.name', 'users.username', 'users.avatar']);

        return view('messages.index', compact('conversations', 'noteStory', 'followingUsers'));
    }

    public function show($userId)
    {
        $otherUser = User::findOrFail($userId);

        $conversation = Conversation::whereHas('participants', function ($q) use ($userId) {
            $q->where('user_id', Auth::id());
        })->whereHas('participants', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->first();

        if (!$conversation) {
            $conversation = Conversation::create();
            $conversation->participants()->attach([Auth::id(), $userId]);
        }

        $messages = $conversation->messages()->with('sender')->orderBy('created_at', 'asc')->paginate(50);

        return view('messages.show', compact('conversation', 'otherUser', 'messages'));
    }

    public function send(Request $request, $userId)
    {
        $request->validate([
            'content' => 'nullable|string|max:1000',
            'image' => 'nullable|image|max:5120',
        ]);

        if (empty($request->content) && !$request->hasFile('image')) {
            return redirect()->back()->with('error', 'Scrivi un messaggio o aggiungi un immagine.');
        }

        $otherUser = User::findOrFail($userId);

        $conversation = Conversation::whereHas('participants', function ($q) use ($userId) {
            $q->where('user_id', Auth::id());
        })->whereHas('participants', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->first();

        if (!$conversation) {
            $conversation = Conversation::create();
            $conversation->participants()->attach([Auth::id(), $userId]);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('storage/messages'), $filename);
            $imagePath = 'messages/' . $filename;
        }

        $conversation->messages()->create([
            'sender_id' => Auth::id(),
            'receiver_id' => $userId,
            'content' => $request->content,
            'image_path' => $imagePath,
            'is_read' => false,
        ]);

        $conversation->touch();

        return redirect()->route('messages.show', $userId)->with('success', 'Messaggio inviato!');
    }
}
