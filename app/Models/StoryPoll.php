<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryPoll extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'user_id',
        'question',
        'options',
        'votes',
    ];

    protected $casts = [
        'options' => 'array',
        'votes' => 'array',
    ];

    public function story()
    {
        return $this->belongsTo(Story::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vote(int $optionIndex, int $userId)
    {
        $votes = $this->votes ?? [];
        $votes[$userId] = $optionIndex;
        $this->update(['votes' => $votes]);
    }

    public function getResultsAttribute()
    {
        $votes = $this->votes ?? [];
        $options = $this->options ?? [];
        $total = count($votes);

        return array_map(function ($option, $index) use ($votes, $total) {
            $count = count(array_filter($votes, fn($v) => $v === $index));
            return [
                'option' => $option,
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100) : 0,
            ];
        }, $options, array_keys($options));
    }

    public function hasVoted(int $userId): bool
    {
        return isset(($this->votes ?? [])[$userId]);
    }
}
