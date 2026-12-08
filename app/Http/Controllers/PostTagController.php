<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostTagController extends Controller
{
    public function store(Request $request, Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'x_position' => 'required|numeric|min:0|max:100',
            'y_position' => 'required|numeric|min:0|max:100',
        ]);

        if ($post->tags()->where('user_id', $data['user_id'])->exists()) {
            return back()->with('error', 'Utente già taggato in questo post.');
        }

        $post->tags()->create($data);

        return back()->with('success', 'Tag aggiunto.');
    }

    public function destroy(Post $post, \App\Models\PostTag $tag)
    {
        if ($post->user_id !== auth()->id()) {
            abort(403);
        }

        $tag->delete();

        return back()->with('success', 'Tag rimosso.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $exclude = $request->get('exclude', []);

        $users = User::where(function ($q) use ($query) {
            $q->where('username', 'like', "%{$query}%")
                ->orWhere('name', 'like', "%{$query}%");
        })
            ->whereNotIn('id', $exclude)
            ->where('is_banned', false)
            ->limit(10)
            ->get(['id', 'username', 'name', 'avatar']);

        return response()->json($users);
    }
}
