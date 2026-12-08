<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoryTemplateResponse extends Model
{
    protected $fillable = [
        'story_id',
        'response_story_id',
        'user_id',
    ];

    public function story()
    {
        return $this->belongsTo(Story::class, 'story_id');
    }

    public function responseStory()
    {
        return $this->belongsTo(Story::class, 'response_story_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
