<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'is_private',
    ];

    protected $casts = [
        'is_private' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'collection_post')
            ->withTimestamps()
            ->orderByPivot('created_at', 'desc');
    }

    public function getCoverImageAttribute()
    {
        $first = $this->posts()->first();
        return $first ? $first->image_url : null;
    }

    public function getPostsCountAttribute()
    {
        return $this->posts()->count();
    }
}
