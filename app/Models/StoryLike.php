<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'user_id',
    ];

    public function story()
    {
        return $this->belongsTo(Story::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function hasLiked(int $storyId, int $userId): bool
    {
        return static::where('story_id', $storyId)
            ->where('user_id', $userId)
            ->exists();
    }

    public static function toggle(int $storyId, int $userId): bool
    {
        $existing = static::where('story_id', $storyId)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            $existing->delete();
            return false;
        }

        static::create([
            'story_id' => $storyId,
            'user_id' => $userId,
        ]);

        return true;
    }
}
