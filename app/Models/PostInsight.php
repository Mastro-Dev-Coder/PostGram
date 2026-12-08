<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostInsight extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'impressions',
        'reach',
        'profile_visits',
        'likes',
        'comments',
        'bookmarks',
        'shares',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeBetween($query, $start, $end)
    {
        return $query->whereBetween('date', [$start, $end]);
    }
}
