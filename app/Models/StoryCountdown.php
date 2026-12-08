<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryCountdown extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'user_id',
        'label',
        'end_time',
    ];

    protected $casts = [
        'end_time' => 'datetime',
    ];

    public function story()
    {
        return $this->belongsTo(Story::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return now()->gt($this->end_time);
    }

    public function getRemainingSecondsAttribute(): int
    {
        return max(0, now()->diffInSeconds($this->end_time, false));
    }
}
