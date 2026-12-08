<?php

namespace App\Livewire;

use App\Models\Message;
use App\Models\User;
use App\Models\Conversation;
use App\Services\AiService;
use App\Services\SettingsHelper;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class Chat extends Component
{
    use WithFileUploads;

    public $otherUser;
    public $otherUserProfile;
    public $messages;
    public $content = '';
    public $image;
    public $gif;
    public $sending = false;
    public $otherUserId;

    protected $rules = [
        'content' => 'nullable|string|max:1000',
        'image' => 'nullable|image|max:10240',
        'gif' => 'nullable|url|max:500',
    ];

    protected $listeners = [
        'messageSent' => 'refreshChat',
        'setGif' => 'setGif',
        'sendGifMessage' => 'sendGifMessage',
        'deleteMessage' => 'deleteMessage',
        'setEditingMessage' => 'setEditingMessage',
        'setReplyToMessage' => 'setReplyToMessage',
        'reactToMessage' => 'reactToMessage',
        'updateContent' => 'updateContent',
        'setChatBackground' => 'setChatBackground',
        'deleteConversation' => 'deleteConversation',
        'blockUser' => 'blockUser',
    ];

    public $chatBackground = 'default';

    public $editingMessageId = null;
    public $editingContent = '';
    public $replyToMessageId = null;
    public $replyToMessagePreview = '';
    public $isOtherUserOnline = false;
    public $otherUserLastSeenHuman = null;

    public function setGif($url)
    {
        $this->gif = $url;
    }

    public function sendGifMessage()
    {
        if ($this->gif) {
            $this->sendMessage();
        }
    }

    public function mount($userId = null)
    {
        if ($userId) {
            $this->loadUser($userId);
        }
    }

    public function loadUser($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('messages');
        }

        $this->otherUser = $user;
        $this->otherUserId = $user->id;
        $this->otherUserProfile = $user;

        $conversation = $this->getConversation();
        if ($conversation) {
            $this->chatBackground = $conversation->background ?? 'default';
        }

        $this->loadMessages();
        $this->refreshPresence();
    }

    public function loadMessages()
    {
        if (!$this->otherUserId) {
            return;
        }

        $this->messages = Message::where(function ($query) {
            $query->where('sender_id', Auth::id())
                ->where('receiver_id', $this->otherUserId);
        })
            ->orWhere(function ($query) {
                $query->where('sender_id', $this->otherUserId)
                    ->where('receiver_id', Auth::id());
            })
            ->with(['sender', 'receiver', 'post', 'replyTo.sender'])
            ->orderBy('created_at', 'desc')
            ->limit(200)
            ->withTrashed()
            ->get()
            ->sortBy('created_at')
            ->values();

        Message::where('sender_id', $this->otherUserId)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $this->refreshPresence();
    }

    public function refreshChat()
    {
        $this->loadMessages();
        $this->refreshPresence();
    }

    public function updatedContent($value) {}

    public function updateContent($data)
    {
        if (isset($data['content'])) {
            $this->content = $data['content'];
        }
    }

    public function sendMessage()
    {
        if (empty(trim($this->content)) && !$this->image && !$this->gif) {
            return;
        }

        if (!$this->otherUserId) {
            return;
        }

        if (!empty(trim((string) $this->content))) {
            $moderation = app(AiService::class)->moderateText($this->content);
            if ($moderation['flagged']) {
                session()->flash('error', __('ui.error_unsafe_content') ?? 'Contenuto non consentito.');
                return;
            }
        }

        $this->sending = true;

        try {
            $imagePath = null;

            if ($this->image) {
                $imagePath = $this->image->store('messages', 'public');
            }

            $gifPath = null;
            if ($this->gif) {
                $gifPath = $this->gif;
            }

            $conversation = Conversation::whereHas('participants', function ($q) {
                $q->where('user_id', Auth::id());
            })->whereHas('participants', function ($q) {
                $q->where('user_id', $this->otherUserId);
            })->first();

            if (!$conversation) {
                $conversation = Conversation::create();
                $conversation->participants()->attach([Auth::id(), $this->otherUserId]);
            }

            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => Auth::id(),
                'receiver_id' => $this->otherUserId,
                'content' => trim($this->content),
                'image_path' => $imagePath ?: $gifPath,
                'reply_to_id' => $this->replyToMessageId,
                'is_read' => false,
            ]);

            if ($gifPath && preg_match('/\.gif$/i', $gifPath)) {
                $message->update(['image_path' => $gifPath]);
                $message->is_gif = true;
                $message->save();
            }

            $message->load(['sender', 'receiver', 'post']);

            $this->loadMessages();

            $this->content = '';
            $this->image = null;
            $this->gif = null;
            $this->clearReplyToMessage();

            $this->dispatch('refreshBadges');

            \Illuminate\Support\Facades\Log::info('Message sent successfully', ['message_id' => $message->id]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error sending message: ' . $e->getMessage());
            session()->flash('error', __('ui.error_sending_message'));
        } finally {
            $this->sending = false;
        }
    }

    public function markAsRead()
    {
        if (!$this->otherUserId) {
            return;
        }

        Message::where('sender_id', $this->otherUserId)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $this->loadMessages();
    }

    public function getUnreadCountProperty(): int
    {
        if (!$this->otherUserId) {
            return 0;
        }

        return Message::where('sender_id', $this->otherUserId)
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();
    }

    public function setEditingMessage($messageId, $content = '')
    {
        if (is_array($messageId) && isset($messageId['messageId'])) {
            $content = $messageId['content'] ?? '';
            $messageId = $messageId['messageId'];
        }

        if (!$messageId) {
            return;
        }

        $this->editingMessageId = $messageId;
        $this->editingContent = $content;
        $this->content = $content;
    }

    public function deleteMessage($messageId)
    {
        if (!$messageId) return;

        $message = Message::where('id', $messageId)
            ->where('sender_id', Auth::id())
            ->first();

        if ($message) {
            $message->content = __('ui.deleted_message');
            $message->is_deleted = true;
            $message->save();

            $this->loadMessages();
        }
    }

    public function reactToMessage($messageId)
    {
        if (!$messageId) return;

        $message = Message::where('id', $messageId)
            ->where(function ($query) {
                $query->where(function ($sub) {
                    $sub->where('sender_id', Auth::id())
                        ->where('receiver_id', $this->otherUserId);
                })->orWhere(function ($sub) {
                    $sub->where('sender_id', $this->otherUserId)
                        ->where('receiver_id', Auth::id());
                });
            })
            ->first();

        if ($message) {
            $message->liked = !$message->liked;
            $message->save();
            $this->loadMessages();
        }
    }

    public function saveEditedMessage()
    {
        if (!$this->editingMessageId || !$this->content) {
            return;
        }

        $message = Message::where('id', $this->editingMessageId)
            ->where('sender_id', Auth::id())
            ->first();

        if ($message) {
            $message->content = trim($this->content);
            $message->save();

            $this->editingMessageId = null;
            $this->editingContent = '';
            $this->content = '';

            $this->loadMessages();
        }
    }

    public function cancelEdit()
    {
        $this->editingMessageId = null;
        $this->editingContent = '';
        $this->content = '';
    }

    public function setReplyToMessage($messageId)
    {
        if (is_array($messageId) && isset($messageId['messageId'])) {
            $messageId = $messageId['messageId'];
        }

        $message = Message::where('id', $messageId)
            ->where(function ($query) {
                $query->where(function ($sub) {
                    $sub->where('sender_id', Auth::id())
                        ->where('receiver_id', $this->otherUserId);
                })->orWhere(function ($sub) {
                    $sub->where('sender_id', $this->otherUserId)
                        ->where('receiver_id', Auth::id());
                });
            })
            ->with('sender')
            ->first();

        if (!$message) {
            return;
        }

        $this->replyToMessageId = $message->id;
        $sender = $message->sender?->username ?? __('ui.user');
        $text = trim((string) $message->content);
        $fallback = $message->image_path ? '[Media]' : '[Messaggio]';
        $snippet = mb_substr($text !== '' ? $text : $fallback, 0, 80);
        $this->replyToMessagePreview = $sender . ': ' . $snippet;
    }

    public function clearReplyToMessage()
    {
        $this->replyToMessageId = null;
        $this->replyToMessagePreview = '';
    }

    public function setChatBackground($background = null)
    {
        if (is_array($background) && isset($background['background'])) {
            $background = $background['background'];
        }

        if ($background) {
            $this->chatBackground = $background;
        }

        $conversation = $this->getConversation();
        if ($conversation) {
            $conversation->background = $this->chatBackground;
            $conversation->save();
        }
    }

    protected function getConversation()
    {
        return Conversation::whereHas('participants', function ($q) {
            $q->where('user_id', Auth::id());
        })->whereHas('participants', function ($q) {
            $q->where('user_id', $this->otherUserId);
        })->first();
    }

    protected function refreshPresence(): void
    {
        if (!$this->otherUserId) {
            $this->isOtherUserOnline = false;
            $this->otherUserLastSeenHuman = null;
            return;
        }

        if (!SettingsHelper::showOnlineStatus()) {
            $this->isOtherUserOnline = false;
            $this->otherUserLastSeenHuman = null;
            return;
        }

        $isOnline = false;
        $lastActivity = null;

        if (Schema::hasTable('sessions')) {
            $threshold = now()->subMinutes(5)->timestamp;
            $isOnline = DB::table('sessions')
                ->where('user_id', $this->otherUserId)
                ->where('last_activity', '>=', $threshold)
                ->exists();

            $lastActivity = DB::table('sessions')
                ->where('user_id', $this->otherUserId)
                ->max('last_activity');
        }

        $this->isOtherUserOnline = $isOnline || (bool) optional($this->otherUser)->isOnline();

        if ($this->isOtherUserOnline) {
            $this->otherUserLastSeenHuman = 'Online';
            return;
        }

        if ($lastActivity) {
            $this->otherUserLastSeenHuman = 'Attivo ' . Carbon::createFromTimestamp((int) $lastActivity)->diffForHumans();
            return;
        }

        if ($this->otherUser?->updated_at) {
            $this->otherUserLastSeenHuman = 'Attivo ' . $this->otherUser->updated_at->diffForHumans();
            return;
        }

        $this->otherUserLastSeenHuman = 'Offline';
    }

    public function deleteConversation()
    {
        if (!$this->otherUserId) {
            return;
        }

        try {
            Message::where(function ($query) {
                $query->where('sender_id', Auth::id())
                    ->where('receiver_id', $this->otherUserId);
            })->orWhere(function ($query) {
                $query->where('sender_id', $this->otherUserId)
                    ->where('receiver_id', Auth::id());
            })->delete();

            $conversation = Conversation::whereHas('participants', function ($q) {
                $q->where('user_id', Auth::id());
            })->whereHas('participants', function ($q) {
                $q->where('user_id', $this->otherUserId);
            })->first();

            if ($conversation) {
                $conversation->delete();
            }

            return redirect()->route('messages');
        } catch (\Exception $e) {
            Log::error('Error deleting conversation: ' . $e->getMessage());
            session()->flash('error', __('ui.error_deleting_conversation'));
        }
    }

    public function blockUser()
    {
        if (!$this->otherUserId) {
            return;
        }

        try {
            // Check if already blocked
            $blocked = \App\Models\UserBlock::where('user_id', Auth::id())
                ->where('blocked_id', $this->otherUserId)
                ->first();

            if ($blocked) {
                session()->flash('info', __('ui.user_already_blocked'));
                return;
            }

            \App\Models\UserBlock::create([
                'user_id' => Auth::id(),
                'blocked_id' => $this->otherUserId,
            ]);

            session()->flash('success', __('ui.user_blocked_success'));
        } catch (\Exception $e) {
            Log::error('Error blocking user: ' . $e->getMessage());
            session()->flash('error', __('ui.error_blocking_user'));
        }
    }

    public $searchQuery = '';
    public $searchResults = [];

    public function searchMessages()
    {
        if (!$this->searchQuery || strlen($this->searchQuery) < 2) {
            $this->searchResults = [];
            return;
        }

        $this->searchResults = Message::where(function ($query) {
            $query->where('sender_id', Auth::id())
                ->where('receiver_id', $this->otherUserId);
        })->orWhere(function ($query) {
            $query->where('sender_id', $this->otherUserId)
                ->where('receiver_id', Auth::id());
        })
            ->where('content', 'like', '%' . $this->searchQuery . '%')
            ->where('is_deleted', false)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    public function goToMessage($messageId)
    {
        $this->dispatch('scrollToMessage', messageId: $messageId);
    }

    public function render()
    {
        return view('livewire.chat');
    }
}
