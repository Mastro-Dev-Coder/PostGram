<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mention extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mentioner_id',
        'mentionable_type',
        'mentionable_id',
        'type',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    const TYPE_POST = 'post';
    const TYPE_STORY = 'story';
    const TYPE_COMMENT = 'comment';
    const TYPE_REEL = 'reel';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mentioner()
    {
        return $this->belongsTo(User::class, 'mentioner_id');
    }

    public function mentionable()
    {
        return $this->morphTo();
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public function getLinkAttribute()
    {
        return match ($this->type) {
            'post', 'reel' => $this->mentionable_type === 'App\Models\Post' 
                ? route('posts.show', $this->mentionable_id) 
                : '#',
            'story' => $this->mentionable_type === 'App\Models\Story' 
                ? route('profile.show', $this->mentionable?->user?->username ?? $this->mentioner_id) 
                : '#',
            'comment' => $this->mentionable_type === 'App\Models\Comment' 
                ? route('posts.show', $this->mentionable?->post_id) 
                : '#',
            default => '#',
        };
    }
}
