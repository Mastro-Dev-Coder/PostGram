<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Highlight extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'cover_image',
        'is_visible',
    ];

    protected $with = ['stories'];

    /**
     * Get the user that owns the highlight.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the stories in this highlight.
     */
    public function stories(): BelongsToMany
    {
        return $this->belongsToMany(Story::class, 'highlight_stories')
            ->orderBy('stories.created_at', 'asc');
    }

    /**
     * Get the cover image URL.
     */
    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            return '/storage/' . $this->cover_image;
        }

        $firstStory = $this->stories->first();
        if ($firstStory) {
            return '/storage/' . $firstStory->image;
        }

        return '/storage/images/def-highlight.png';
    }
}
