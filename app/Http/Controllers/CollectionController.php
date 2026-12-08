<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Post;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index()
    {
        $collections = auth()->user()->collections()
            ->withCount('posts')
            ->latest()
            ->get();

        return view('collections.index', compact('collections'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'is_private' => 'boolean',
        ]);

        $collection = auth()->user()->collections()->create([
            'name' => $data['name'],
            'is_private' => $data['is_private'] ?? false,
        ]);

        if ($request->wantsJson()) {
            return response()->json($collection);
        }

        return redirect()->route('collections.index')->with('success', 'Collezione creata.');
    }

    public function show(Collection $collection)
    {
        if ($collection->user_id !== auth()->id()) {
            abort(403);
        }

        $posts = $collection->posts()
            ->with(['user', 'likes'])
            ->paginate(30);

        return view('collections.show', compact('collection', 'posts'));
    }

    public function update(Request $request, Collection $collection)
    {
        if ($collection->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'is_private' => 'boolean',
        ]);

        $collection->update($data);

        return redirect()->route('collections.index')->with('success', 'Collezione aggiornata.');
    }

    public function destroy(Collection $collection)
    {
        if ($collection->user_id !== auth()->id()) {
            abort(403);
        }

        $collection->delete();

        return redirect()->route('collections.index')->with('success', 'Collezione eliminata.');
    }

    public function addPost(Request $request, Post $post)
    {
        $collectionIds = $request->validate([
            'collection_ids' => 'required|array',
            'collection_ids.*' => 'exists:collections,id',
        ]);

        foreach ($collectionIds['collection_ids'] as $id) {
            $collection = Collection::find($id);
            if ($collection && $collection->user_id === auth()->id()) {
                $collection->posts()->syncWithoutDetaching([$post->id]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function removePost(Collection $collection, Post $post)
    {
        if ($collection->user_id !== auth()->id()) {
            abort(403);
        }

        $collection->posts()->detach($post->id);

        return redirect()->back()->with('success', 'Post rimosso dalla collezione.');
    }
}
