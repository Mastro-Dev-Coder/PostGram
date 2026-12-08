<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Story extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::deleting(function (Story $story) {
            if ($story->image && Storage::disk('public')->exists($story->image)) {
                Storage::disk('public')->delete($story->image);
            }
            if ($story->video && Storage::disk('public')->exists($story->video)) {
                Storage::disk('public')->delete($story->video);
            }
            if ($story->video_thumbnail && Storage::disk('public')->exists($story->video_thumbnail)) {
                Storage::disk('public')->delete($story->video_thumbnail);
            }
        });
    }

    protected $fillable = [
        'user_id',
        'image',
        'video',
        'video_duration',
        'video_thumbnail',
        'media_type',
        'note',
        'close_friends_only',
        'music_title',
        'music_artist',
        'music_recording_id',
        'music_artist_id',
        'music_preview_url',
        'music_cover_url',
        'music_start_ms',
        'music_position',
        'note_background',
        'note_emoji',
        'text_overlay',
        'effect',
        'stickers',
        'draw_data',
        'mentions',
        'volume_muted',
        'allow_replies',
        'story_template',
        'music_style',
        'expires_at',
        'is_archived',
        'is_template',
        'template_prompt',
        'locked_elements',
        'is_remix',
        'template_id',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'close_friends_only' => 'boolean',
        'music_start_ms' => 'integer',
        'music_position' => 'array',
        'volume_muted' => 'boolean',
        'allow_replies' => 'boolean',
        'stickers' => 'array',
        'draw_data' => 'array',
        'mentions' => 'array',
        'video_duration' => 'integer',
        'is_template' => 'boolean',
        'is_remix' => 'boolean',
        'locked_elements' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function poll()
    {
        return $this->hasOne(StoryPoll::class);
    }

    public function quiz()
    {
        return $this->hasOne(StoryQuiz::class);
    }

    public function countdown()
    {
        return $this->hasOne(StoryCountdown::class);
    }

    public function template()
    {
        return $this->belongsTo(Story::class, 'template_id');
    }

    public function templateResponses()
    {
        return $this->hasMany(StoryTemplateResponse::class, 'story_id');
    }

    public function scopeNotExpired($query)
    {
        return $query->where('expires_at', '>', now());
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeArchived($query)
    {
        return $query->where('is_archived', true);
    }

    public function scopeNotArchived($query)
    {
        return $query->where('is_archived', false);
    }

    public function isExpired()
    {
        return now()->gt($this->expires_at);
    }

    public static function archiveExpired(): int
    {
        return static::where('expires_at', '<=', now())
            ->where('is_archived', false)
            ->update(['is_archived' => true]);
    }

    public function views()
    {
        return $this->hasMany(StoryView::class);
    }

    public function isViewedBy($userId)
    {
        return $this->views()->where('user_id', $userId)->exists();
    }

    public function markAsViewed($userId)
    {
        if (!$this->isViewedBy($userId) && $userId != $this->user_id) {
            return $this->views()->create(['user_id' => $userId]);
        }
        return null;
    }

    public function likes()
    {
        return $this->hasMany(StoryLike::class);
    }

    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    public function toggleLike($userId)
    {
        $like = $this->likes()->where('user_id', $userId)->first();

        if ($like) {
            $like->delete();
            return false;
        }

        $this->likes()->create(['user_id' => $userId]);
        return true;
    }

    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    public function replies()
    {
        return $this->hasMany(StoryReply::class);
    }

    public function closeFriends()
    {
        return $this->belongsToMany(User::class, 'story_close_friends', 'story_id', 'user_id');
    }

    public function replyFromUser($userId)
    {
        return $this->replies()->where('user_id', $userId)->first();
    }

    public function canUserReply($userId)
    {
        if ($userId == $this->user_id) {
            return true;
        }

        if (!$this->user->is_private) {
            return true;
        }

        return $this->user->followers()->where('follower_id', $userId)->exists();
    }

    public function isVisibleTo($userId): bool
    {
        if ($this->user_id === $userId) {
            return true;
        }

        if (!$this->close_friends_only) {
            return true;
        }

        if ($this->relationLoaded('closeFriends')) {
            return $this->closeFriends->contains('id', $userId);
        }

        return $this->closeFriends()->where('users.id', $userId)->exists();
    }

    public function scopeVisibleTo($query, $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('close_friends_only', false)
                ->orWhere('user_id', $userId)
                ->orWhereHas('closeFriends', function ($sub) use ($userId) {
                    $sub->where('users.id', $userId);
                });
        });
    }

    public function notifyReply($reply)
    {
        Notification::create([
            'user_id' => $this->user_id,
            'type' => 'story_reply',
            'from_user_id' => $reply->user_id,
            'post_id' => null,
            'message' => $reply->user->username . ' ha risposto alla tua storia',
            'is_read' => false,
        ]);
    }

    public function notifyLike($userId)
    {
        if ($userId != $this->user_id) {
            Notification::create([
                'user_id' => $this->user_id,
                'type' => 'story_like',
                'from_user_id' => $userId,
                'post_id' => null,
                'message' => $this->user->username . ' ha messo like alla tua storia',
                'is_read' => false,
            ]);
        }
    }

    /**
     * Ottieni i visualizzatori ordinati prima chi ha messo like
     */
    public function getViewersWithLikes()
    {
        return $this->views()
            ->with('user')
            ->leftJoin('story_likes', function ($join) {
                $join->on('story_views.user_id', '=', 'story_likes.user_id')
                    ->where('story_likes.story_id', '=', $this->id);
            })
            ->orderBy('story_likes.id', 'desc')
            ->orderBy('story_views.created_at', 'desc')
            ->select('story_views.*')
            ->get();
    }
}
