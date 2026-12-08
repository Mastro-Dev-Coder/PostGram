<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileInsight extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_visits',
        'post_impressions',
        'post_reach',
        'follower_count',
        'following_count',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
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
