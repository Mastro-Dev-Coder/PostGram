<?php

namespace App\Models;

use App\Services\SettingsHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'is_verified',
        'username',
        'bio',
        'website',
        'avatar',
        'phone',
        'gender',
        'is_private',
        'email_notifications',
        'like_notifications',
        'comment_notifications',
        'follow_notifications',
        'message_notifications',
        'two_factor_enabled',
        'two_factor_code',
        'two_factor_expires_at',
        'is_banned',
        'is_demo',
        'is_business',
        'badge_title',
        'email_verified_at',
        'locale',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean',
        'is_verified' => 'boolean',
        'is_private' => 'boolean',
        'is_banned' => 'boolean',
        'is_demo' => 'boolean',
        'email_notifications' => 'boolean',
        'like_notifications' => 'boolean',
        'comment_notifications' => 'boolean',
        'follow_notifications' => 'boolean',
        'message_notifications' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'is_business' => 'boolean',
        'two_factor_expires_at' => 'datetime',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function unreadMessages()
    {
        return $this->receivedMessages()->where('is_read', false);
    }

    public function unreadMessagesCount()
    {
        return $this->receivedMessages()->where('is_read', false)->count();
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants');
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
            ->where('status', 'accepted');
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
            ->where('status', 'accepted');
    }

    public function followRequests()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
            ->where('status', 'pending');
    }

    public function pendingFollowRequests()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
            ->where('status', 'pending');
    }

    public function hasPendingFollowRequest($userId)
    {
        return $this->followers()
            ->where('follower_id', $userId)
            ->where('status', 'pending')
            ->exists();
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function stories()
    {
        return $this->hasMany(Story::class);
    }

    /**
     * Profile accessor - returns self to allow $user->profile->field access
     * This allows views to use $user->profile->username instead of $user->username
     */
    public function getProfileAttribute()
    {
        return $this;
    }

    public function isFollowing($userId)
    {
        return $this->following()
            ->where('following_id', $userId)
            ->where('status', 'accepted')
            ->exists();
    }

    public function hasLiked($postId)
    {
        return $this->likes()->where('post_id', $postId)->exists();
    }

    public function hasBookmarked($postId)
    {
        return $this->bookmarks()->where('post_id', $postId)->exists();
    }

    public function blockedUsers()
    {
        return $this->belongsToMany(User::class, 'user_blocks', 'blocker_id', 'blocked_id');
    }

    public function blockedBy()
    {
        return $this->belongsToMany(User::class, 'user_blocks', 'blocked_id', 'blocker_id');
    }

    public function restrictedUsers()
    {
        return $this->belongsToMany(User::class, 'user_restrictions', 'user_id', 'restricted_user_id');
    }

    public function isBlocked($userId)
    {
        return $this->blockedUsers()->where('blocked_id', $userId)->exists();
    }

    public function isRestricted($userId)
    {
        return $this->restrictedUsers()->where('restricted_user_id', $userId)->exists();
    }

    public function hiddenStories()
    {
        return $this->belongsToMany(User::class, 'user_hidden_stories', 'user_id', 'hidden_user_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function collections()
    {
        return $this->hasMany(Collection::class);
    }

    public function profileInsights()
    {
        return $this->hasMany(ProfileInsight::class);
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->active()->latestOfMany();
    }

    public function isPremium(): bool
    {
        return $this->activeSubscription()->where('plan', 'premium')->exists();
    }

    public function isBusiness(): bool
    {
        return $this->is_business || $this->activeSubscription()->where('plan', 'business')->exists();
    }

    public function profileVisitors()
    {
        return $this->hasMany(ProfileVisitor::class, 'profile_id');
    }

    public function profileVisitorRecords()
    {
        return $this->profileVisitors()->with('visitor')->latest('visited_at')->take(100);
    }

    public function taggedInPosts()
    {
        return $this->belongsToMany(Post::class, 'post_tags')
            ->withPivot('x_position', 'y_position')
            ->withTimestamps();
    }

    public function mentions()
    {
        return $this->hasMany(Mention::class, 'user_id');
    }

    public function unreadMentions()
    {
        return $this->hasMany(Mention::class, 'user_id')->where('is_read', false);
    }

    public function taggedPosts()
    {
        return $this->hasManyThrough(
            Post::class,
            Mention::class,
            'user_id',
            'id',
            'id',
            'mentionable_id'
        )->where('mentionable_type', Post::class);
    }

    public function isStoryHiddenFor($userId)
    {
        return $this->hiddenStories()->where('hidden_user_id', $userId)->exists();
    }

    /**
     * Get the user's avatar URL.
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            $avatar = trim((string) $this->avatar);

            if (Str::startsWith($avatar, ['http://', 'https://'])) {
                return $avatar;
            }

            $normalized = ltrim($avatar, '/');

            // Common storage/public/avatar paths used across the project.
            $candidates = [
                ['disk' => public_path($normalized), 'asset' => $normalized],
                ['disk' => public_path('storage/' . $normalized), 'asset' => 'storage/' . $normalized],
                ['disk' => public_path('storage/avatars/' . $normalized), 'asset' => 'storage/avatars/' . $normalized],
            ];

            foreach ($candidates as $candidate) {
                if (file_exists($candidate['disk'])) {
                    return asset($candidate['asset']);
                }
            }
        }

        $name = $this->username ?: $this->name ?: 'User';
        return "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=random&color=fff&size=128&bold=true";
    }

    public function isOnline(int $withinMinutes = 5): bool
    {
        if (!SettingsHelper::showOnlineStatus()) {
            return false;
        }

        if (Schema::hasTable('sessions')) {
            $threshold = now()->subMinutes($withinMinutes)->timestamp;

            $hasSession = DB::table('sessions')
                ->where('user_id', $this->id)
                ->where('last_activity', '>=', $threshold)
                ->exists();

            if ($hasSession) {
                return true;
            }
        }

        return $this->updated_at && $this->updated_at->greaterThan(now()->subMinutes($withinMinutes));
    }

    public function lastSeenAt(): ?Carbon
    {
        if (!SettingsHelper::showOnlineStatus()) {
            return null;
        }

        $lastActivity = null;
        if (Schema::hasTable('sessions')) {
            $lastActivity = DB::table('sessions')
                ->where('user_id', $this->id)
                ->max('last_activity');
        }

        if ($lastActivity) {
            return Carbon::createFromTimestamp((int) $lastActivity);
        }

        return $this->updated_at;
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            // Generate username from email if not provided
            if (empty($user->username)) {
                $user->username = explode('@', $user->email)[0] . '_' . $user->id;
            }
            // Set default avatar
            if (empty($user->avatar)) {
                $user->avatar = 'images/def-avatar.png';
            }
        });
    }
}
