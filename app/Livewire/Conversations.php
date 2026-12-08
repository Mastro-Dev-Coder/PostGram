<?php

namespace App\Livewire;

use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Conversations extends Component
{
    public $conversations;
    public $totalUnread = 0;

    protected $listeners = [
        'messageSent' => 'refreshConversations',
        'refreshBadges' => 'loadConversations',
    ];

    public function mount()
    {
        $this->loadConversations();
    }

    public function loadConversations()
    {
        $authId = Auth::id();
        $conversations = collect();

        $latestMessageIds = Message::query()
            ->where(function ($query) use ($authId) {
                $query->where('sender_id', $authId)
                    ->orWhere('receiver_id', $authId);
            })
            ->selectRaw('MAX(id) as id')
            ->selectRaw("CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as other_user_id", [$authId])
            ->whereNotNull('sender_id')
            ->whereNotNull('receiver_id')
            ->groupBy('other_user_id')
            ->pluck('id');

        if ($latestMessageIds->isEmpty()) {
            $this->conversations = collect();
            $this->totalUnread = 0;
            return;
        }

        $messages = Message::with(['sender', 'receiver'])
            ->whereIn('id', $latestMessageIds)
            ->orderBy('created_at', 'desc')
            ->get();

        $otherUserIds = $messages->map(function ($message) use ($authId) {
            return $message->sender_id === $authId ? $message->receiver_id : $message->sender_id;
        })->filter()->unique()->values();

        $users = User::whereIn('id', $otherUserIds)->get()->keyBy('id');

        $unreadMap = Message::query()
            ->where('receiver_id', $authId)
            ->where('is_read', false)
            ->whereIn('sender_id', $otherUserIds)
            ->selectRaw('sender_id, COUNT(*) as unread_count')
            ->groupBy('sender_id')
            ->pluck('unread_count', 'sender_id');

        foreach ($messages as $message) {
            $otherUserId = $message->sender_id === $authId ? $message->receiver_id : $message->sender_id;
            if (!$otherUserId || !isset($users[$otherUserId])) {
                continue;
            }

            $conversations->push([
                'user' => $users[$otherUserId],
                'last_message' => $message,
                'unread_count' => (int) ($unreadMap[$otherUserId] ?? 0),
            ]);
        }

        $userIds = $conversations->pluck('user.id')->unique()->filter()->values();
        $onlineMap = [];

        if ($userIds->isNotEmpty() && Schema::hasTable('sessions')) {
            $threshold = now()->subMinutes(5)->timestamp;
            $onlineIds = DB::table('sessions')
                ->whereIn('user_id', $userIds)
                ->where('last_activity', '>=', $threshold)
                ->pluck('user_id')
                ->all();

            $onlineIdMap = array_fill_keys($onlineIds, true);
            foreach ($userIds as $id) {
                $onlineMap[$id] = isset($onlineIdMap[$id]);
            }
        }

        $this->conversations = $conversations->map(function ($conv) use ($onlineMap) {
            $userId = $conv['user']->id;
            $conv['is_online'] = (bool) ($onlineMap[$userId] ?? $conv['user']->isOnline());
            $conv['last_seen_at'] = $conv['user']->lastSeenAt();
            return $conv;
        });

        $this->totalUnread = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();
    }

    public function refreshConversations()
    {
        $this->loadConversations();
    }

    public function render()
    {
        return view('livewire.conversations');
    }
}
