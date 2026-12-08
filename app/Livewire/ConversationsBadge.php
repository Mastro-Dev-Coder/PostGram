<?php

namespace App\Livewire;

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ConversationsBadge extends Component
{
    public $unreadCount = 0;

    protected $listeners = [
        'messageSent' => 'refreshBadge',
        'refreshBadges' => 'loadUnreadCount',
    ];

    public function mount()
    {
        $this->loadUnreadCount();
    }

    public function loadUnreadCount()
    {
        $this->unreadCount = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();
    }

    public function refreshBadge()
    {
        $this->loadUnreadCount();
    }

    public function render()
    {
        return view('livewire.conversations-badge');
    }
}
