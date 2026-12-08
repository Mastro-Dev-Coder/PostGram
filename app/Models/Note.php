<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'note',
        'note_background',
        'note_emoji',
        'gif_url',
        'music_title',
        'music_artist',
        'music_recording_id',
        'music_artist_id',
        'music_preview_url',
        'music_start_ms',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'music_start_ms' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeNotExpired($query)
    {
        return $query->where('expires_at', '>', now());
    }
}
