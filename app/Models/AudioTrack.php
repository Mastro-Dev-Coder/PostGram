<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AudioTrack extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'artist',
        'album',
        'duration',
        'cover_url',
        'preview_url',
        'source',
        'source_id',
        'genre',
        'is_active',
    ];

    protected $casts = [
        'duration' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByGenre($query, $genre)
    {
        return $query->where('genre', $genre);
    }

    public function getFormattedDurationAttribute(): string
    {
        if (!$this->duration) return '--:--';
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return sprintf('%d:%02d', $minutes, $seconds);
    }
}
