<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'receiver_id',
        'content',
        'image_path',
        'is_gif',
        'is_read',
        'post_id',
        'reply_to_id',
        'liked',
        'is_deleted',
    ];

    protected $casts = [
        'liked' => 'boolean',
        'is_read' => 'boolean',
        'is_deleted' => 'boolean',
        'is_gif' => 'boolean',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function replyTo()
    {
        return $this->belongsTo(self::class, 'reply_to_id')->withTrashed();
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'reply_to_id');
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
