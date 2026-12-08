<?php

namespace App\Livewire\Admin;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Notifications extends Component
{
    use WithPagination;

    public $notifications = [];
    public $unreadCount = 0;
    public $showDropdown = false;
    protected $paginationTheme = 'simple-bootstrap';

    protected $listeners = [
        'notificationReceived' => 'refreshNotifications',
        'refreshComponent' => 'refreshNotifications',
        'polling' => 'pollNotifications',
    ];

    protected $queryString = [
        'showDropdown' => ['except' => false],
    ];

    public function mount()
    {
        $this->refreshNotifications();
    }

    public function pollNotifications()
    {
        $this->refreshNotifications();
    }

    public function refreshNotifications()
    {
        if (!Auth::check()) {
            return;
        }

        $this->notifications = Notification::where('user_id', Auth::id())
            ->with(['fromUser'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $this->unreadCount = (new NotificationService())->unreadCount(Auth::user());
    }

    public function markAsRead($notificationId)
    {
        $notification = Notification::find($notificationId);

        if ($notification && $notification->user_id === Auth::id()) {
            $notification->update(['is_read' => true]);
            $this->refreshNotifications();
            $this->dispatch('notificationsUpdated');
        }
    }

    public function markAllAsRead()
    {
        (new NotificationService())->markAllAsRead(Auth::user());
        $this->refreshNotifications();
        $this->dispatch('notificationsUpdated');
    }

    public function toggleDropdown()
    {
        $this->showDropdown = !$this->showDropdown;
    }

    public function closeDropdown()
    {
        $this->showDropdown = false;
    }

    public function getIcon($type): string
    {
        return match ($type) {
            'like' => 'fa-heart text-pink-500',
            'comment' => 'fa-comment text-blue-500',
            'follow' => 'fa-user-plus text-green-500',
            'mention' => 'fa-at text-purple-500',
            'share' => 'fa-retweet text-orange-500',
            'report' => 'fa-flag text-red-500',
            default => 'fa-bell text-gray-500',
        };
    }

    public function render()
    {
        return view('livewire.admin.notifications');
    }
}
