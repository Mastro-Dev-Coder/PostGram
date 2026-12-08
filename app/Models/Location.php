<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'slug',
    ];

    protected static function booted()
    {
        static::creating(function ($location) {
            if (empty($location->slug)) {
                $location->slug = Str::slug($location->name) . '-' . Str::random(6);
            }
        });
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
