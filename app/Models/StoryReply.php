<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'user_id',
        'message',
        'image_path',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function story()
    {
        return $this->belongsTo(Story::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isRead(): bool
    {
        return $this->is_read;
    }
}
