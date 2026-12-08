<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoryQuiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'story_id',
        'user_id',
        'question',
        'options',
        'correct_option',
        'answers',
    ];

    protected $casts = [
        'options' => 'array',
        'answers' => 'array',
        'correct_option' => 'integer',
    ];

    public function story()
    {
        return $this->belongsTo(Story::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answer(int $optionIndex, int $userId)
    {
        $answers = $this->answers ?? [];
        $answers[$userId] = $optionIndex;
        $this->update(['answers' => $answers]);
    }

    public function isCorrect(int $optionIndex): bool
    {
        return $optionIndex === $this->correct_option;
    }

    public function getResultsAttribute()
    {
        $answers = $this->answers ?? [];
        $options = $this->options ?? [];
        $total = count($answers);

        return array_map(function ($option, $index) use ($answers, $total) {
            $count = count(array_filter($answers, fn($a) => $a === $index));
            return [
                'option' => $option,
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100) : 0,
                'is_correct' => $index === $this->correct_option,
            ];
        }, $options, array_keys($options));
    }

    public function hasAnswered(int $userId): bool
    {
        return isset(($this->answers ?? [])[$userId]);
    }
}
