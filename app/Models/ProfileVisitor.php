<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileVisitor extends Model
{
    protected $fillable = ['profile_id', 'visitor_id', 'visited_at'];

    protected function casts(): array
    {
        return ['visited_at' => 'datetime'];
    }

    public $timestamps = false;

    public function profile()
    {
        return $this->belongsTo(User::class, 'profile_id');
    }

    public function visitor()
    {
        return $this->belongsTo(User::class, 'visitor_id');
    }
}
