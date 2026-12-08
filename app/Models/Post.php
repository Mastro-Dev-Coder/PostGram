<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'caption',
        'image_path',
        'image_type',
        'likes_count',
        'comments_count',
        'carousel_images',
        'video_duration',
        'video_thumbnail',
        'media_order',
        'is_archived',
        'music_title',
        'music_artist',
        'music_recording_id',
        'music_artist_id',
        'music_preview_url',
        'music_cover_url',
        'music_start_ms',
        'location_id',
    ];

    protected $casts = [
        'carousel_images' => 'array',
        'video_duration' => 'integer',
        'video_thumbnail' => 'string',
        'media_order' => 'integer',
        'likes_count' => 'integer',
        'comments_count' => 'integer',
        'is_archived' => 'boolean',
        'music_start_ms' => 'integer',
    ];

    protected $appends = [
        'image_url',
        'formatted_created_at',
        'is_carousel',
        'carousel_images_with_main',
        'carousel_first_image',
        'formatted_video_duration',
        'is_reel',
        'caption_with_mentions',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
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

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function tags()
    {
        return $this->hasMany(PostTag::class);
    }

    public function taggedUsers()
    {
        return $this->belongsToMany(User::class, 'post_tags')
            ->withPivot('x_position', 'y_position')
            ->withTimestamps();
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'collection_post')
            ->withTimestamps();
    }

    public function insights()
    {
        return $this->hasMany(PostInsight::class);
    }

    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }

    public function isBookmarkedBy($userId)
    {
        return $this->bookmarks()->where('user_id', $userId)->exists();
    }

    public function isSavedBy($userId)
    {
        return $this->bookmarks()->where('user_id', $userId)->exists();
    }

    public function getImageUrlAttribute()
    {
        return asset('storage/posts/' . $this->image_path);
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getIsCarouselAttribute(): bool
    {
        return !empty($this->carousel_images) && count($this->carousel_images) > 1;
    }

    public function getCarouselImagesWithMainAttribute(): array
    {
        $images = $this->carousel_images ?? [];

        if (empty($images)) {
            return [$this->image_path];
        }

        array_unshift($images, $this->image_path);
        return array_unique($images);
    }

    public function getCarouselFirstImageAttribute(): ?string
    {
        $images = $this->carousel_images ?? [];

        if (!empty($images)) {
            return asset('storage/' . $images[0]);
        }

        return $this->image_url;
    }

    public function getFormattedVideoDurationAttribute(): ?string
    {
        if (!$this->video_duration) {
            return null;
        }

        $minutes = floor($this->video_duration / 60);
        $seconds = $this->video_duration % 60;

        return sprintf('%02d:%02d', $minutes, $seconds);
    }

    public function getIsReelAttribute(): bool
    {
        return $this->image_type === 'video' || !empty($this->video_duration);
    }

    public function scopeArchived($query)
    {
        return $query->where('is_archived', true);
    }

    public function scopeNotArchived($query)
    {
        return $query->where('is_archived', false);
    }

    public function isArchived(): bool
    {
        return $this->is_archived;
    }

    public function archive()
    {
        $this->update(['is_archived' => true]);
    }

    public function unarchive()
    {
        $this->update(['is_archived' => false]);
    }

    public function toggleArchive()
    {
        $this->update(['is_archived' => !$this->is_archived]);
    }

    public function getCaptionWithMentionsAttribute()
    {
        if (!$this->caption) {
            return '';
        }

        // Replace @username with clickable links
        $caption = preg_replace_callback('/@([a-zA-Z0-9_]+)/', function ($matches) {
            $username = $matches[1];
            $user = \App\Models\User::where('username', $username)->first();
            if ($user) {
                $url = route('profile.show', $username);
                return '<a href="' . $url . '" class="text-orange-500 font-semibold hover:underline">@' . $username . '</a>';
            }
            return '@' . $username;
        }, $this->caption);

        return $caption;
    }
}
