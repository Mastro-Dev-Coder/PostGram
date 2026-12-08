<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'from_user_id',
        'post_id',
        'message',
        'link',
        'is_read',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getLinkAttribute()
    {
        return match ($this->type) {
            'like', 'comment', 'mention' => $this->post_id ? route('posts.show', $this->post_id) : '#',
            'follow' => $this->fromUser ? route('profile.show', $this->fromUser->username) : '#',
            'share' => $this->post_id ? route('posts.show', $this->post_id) : '#',
            'admin_new_report' => route('admin.reports'),
            'report_status' => route('profile.reports'),
            default => '#',
        };
    }
}
