<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Models\StoryPoll;
use App\Models\StoryQuiz;
use App\Models\StoryCountdown;
use Illuminate\Http\Request;

class StoryInteractiveController extends Controller
{
    public function storePoll(Request $request, Story $story)
    {
        if ($story->user_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2|max:4',
            'options.*' => 'required|string|max:100',
        ]);

        $poll = $story->poll()->create([
            'user_id' => auth()->id(),
            'question' => $data['question'],
            'options' => $data['options'],
        ]);

        return response()->json($poll);
    }

    public function votePoll(Request $request, Story $story)
    {
        $poll = $story->poll;
        if (!$poll) abort(404);
        if ($poll->hasVoted(auth()->id())) {
            return response()->json(['error' => 'Hai già votato.'], 422);
        }

        $data = $request->validate(['option' => 'required|integer|min:0']);
        $poll->vote($data['option'], auth()->id());

        return response()->json($poll->results);
    }

    public function pollResults(Story $story)
    {
        $poll = $story->poll;
        if (!$poll) abort(404);
        return response()->json($poll->results);
    }

    public function storeQuiz(Request $request, Story $story)
    {
        if ($story->user_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2|max:4',
            'options.*' => 'required|string|max:100',
            'correct_option' => 'required|integer|min:0|max:3',
        ]);

        $quiz = $story->quiz()->create([
            'user_id' => auth()->id(),
            'question' => $data['question'],
            'options' => $data['options'],
            'correct_option' => $data['correct_option'],
        ]);

        return response()->json($quiz);
    }

    public function answerQuiz(Request $request, Story $story)
    {
        $quiz = $story->quiz;
        if (!$quiz) abort(404);
        if ($quiz->hasAnswered(auth()->id())) {
            return response()->json(['error' => 'Hai già risposto.'], 422);
        }

        $data = $request->validate(['option' => 'required|integer|min:0']);
        $quiz->answer($data['option'], auth()->id());

        return response()->json([
            'correct' => $quiz->isCorrect($data['option']),
            'correct_option' => $quiz->correct_option,
            'results' => $quiz->results,
        ]);
    }

    public function quizResults(Story $story)
    {
        $quiz = $story->quiz;
        if (!$quiz) abort(404);
        return response()->json($quiz->results);
    }

    public function storeCountdown(Request $request, Story $story)
    {
        if ($story->user_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'label' => 'nullable|string|max:100',
            'end_time' => 'required|date|after:now',
        ]);

        $countdown = $story->countdown()->create([
            'user_id' => auth()->id(),
            'label' => $data['label'],
            'end_time' => $data['end_time'],
        ]);

        return response()->json($countdown);
    }

    public function countdownStatus(Story $story)
    {
        $countdown = $story->countdown;
        if (!$countdown) abort(404);

        return response()->json([
            'remaining' => $countdown->remaining_seconds,
            'expired' => $countdown->isExpired(),
            'end_time' => $countdown->end_time,
        ]);
    }
}
