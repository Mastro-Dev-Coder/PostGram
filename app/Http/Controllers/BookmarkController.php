<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Post;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{

    public function index()
    {
        $bookmarks = auth()->user()->bookmarks()
            ->with('post.user')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('profile.bookmarks', compact('bookmarks'));
    }

    public function store($postId)
    {
        $post = Post::findOrFail($postId);

        if (!auth()->user()->bookmarks()->where('post_id', $postId)->exists()) {
            auth()->user()->bookmarks()->create([
                'post_id' => $postId,
            ]);
        }

        if (request()->ajax()) {
            return response()->json(['saved' => true]);
        }

        return redirect()->back();
    }

    public function destroy($postId)
    {
        auth()->user()->bookmarks()->where('post_id', $postId)->delete();

        if (request()->ajax()) {
            return response()->json(['saved' => false]);
        }

        return redirect()->back();
    }

    public function toggle($postId)
    {
        $bookmark = auth()->user()->bookmarks()->where('post_id', $postId)->first();

        if ($bookmark) {
            $bookmark->delete();
            return response()->json(['saved' => false]);
        }

        auth()->user()->bookmarks()->create([
            'post_id' => $postId,
        ]);

        app(\App\Services\InsightService::class)->trackPostInteraction(Post::find($postId), 'bookmark');

        return response()->json(['saved' => true]);
    }
}
