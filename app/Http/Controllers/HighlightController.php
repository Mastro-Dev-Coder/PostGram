<?php

namespace App\Http\Controllers;

use App\Models\Highlight;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HighlightController extends Controller
{
    /**
     * Display the user's highlights.
     */
    public function index()
    {
        $highlights = Highlight::where('user_id', auth()->id())
            ->with('stories')
            ->get();

        return view('highlights.index', compact('highlights'));
    }

    /**
     * Show the form for creating a new highlight.
     */
    public function create(Request $request)
    {
        $storyId = $request->get('story_id');
        $story = null;

        if ($storyId) {
            $story = Story::where('user_id', auth()->id())->findOrFail($storyId);
        }

        $stories = Story::where('user_id', auth()->id())
            ->where('expires_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('highlights.create', compact('story', 'stories'));
    }

    /**
     * Show the form for editing a highlight.
     */
    public function edit($id)
    {
        $highlight = Highlight::where('id', $id)
            ->where('user_id', auth()->id())
            ->with('stories')
            ->firstOrFail();

        $allStories = Story::where('user_id', auth()->id())
            ->where('expires_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->get();

        $storiesNotInHighlight = $allStories->whereNotIn('id', $highlight->stories->pluck('id'));

        $highlights = Highlight::where('user_id', auth()->id())->with('stories')->get();

        return view('highlights.edit', compact('highlight', 'allStories', 'storiesNotInHighlight', 'highlights'));
    }

    /**
     * Store a newly created highlight.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'story_id' => 'nullable|exists:stories,id',
            'story_ids' => 'nullable|array',
            'story_ids.*' => 'exists:stories,id',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $highlight = Highlight::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
        ]);

        if ($request->hasFile('cover_image')) {
            $image = $request->file('cover_image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('highlights', $imageName, 'public');
            $highlight->cover_image = 'highlights/' . $imageName;
            $highlight->save();
        }

        $storyIds = [];

        if ($request->story_id) {
            $storyIds[] = $request->story_id;
        }

        if ($request->story_ids) {
            $storyIds = array_merge($storyIds, $request->story_ids);
        }

        $storyIds = array_unique($storyIds);

        if (!empty($storyIds)) {
            $highlight->stories()->attach($storyIds);

            if (!$highlight->cover_image) {
                $firstStory = $highlight->stories->first();
                if ($firstStory) {
                    $highlight->cover_image = $firstStory->image;
                    $highlight->save();
                }
            }
        }

        return redirect()->route('profile.show', auth()->user()->username)
            ->with('success', 'Highlight creata con successo!');
    }

    /**
     * Display the stories in a highlight.
     */
    public function show($id)
    {
        $highlight = Highlight::where('id', $id)
            ->with(['stories.user', 'user'])
            ->firstOrFail();

        if ($highlight->user_id !== auth()->id() && $highlight->user->is_private) {
            if (!auth()->user()->isFollowing($highlight->user_id)) {
                abort(403);
            }
        }

        $stories = $highlight->stories->map(function ($story) {
            return [
                'id' => $story->id,
                'image' => $story->image,
                'created_at' => $story->created_at->toIso8601String(),
                'user' => [
                    'id' => $story->user->id,
                    'name' => $story->user->name,
                    'username' => $story->user->username,
                    'avatar' => $story->user->avatar,
                    'avatar_url' => $story->user->avatar ? '/storage/' . $story->user->avatar : null,
                ],
                'is_own_story' => $story->user_id === auth()->id(),
            ];
        })->toArray();

        return view('highlights.show', compact('highlight', 'stories'));
    }

    /**
     * Add a story to an existing highlight.
     */
    public function addStory(Request $request)
    {
        $request->validate([
            'highlight_id' => 'required|exists:highlights,id',
            'story_id' => 'required|exists:stories,id',
        ]);

        $highlight = Highlight::where('id', $request->highlight_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $story = Story::where('id', $request->story_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (!$highlight->stories()->where('story_id', $story->id)->exists()) {
            $highlight->stories()->attach($story->id);

            if (!$highlight->cover_image) {
                $highlight->cover_image = $story->image;
                $highlight->save();
            }
        }

        return back()->with('success', 'Story aggiunta alla highlight!');
    }

    /**
     * Remove a story from a highlight.
     */
    public function removeStory(Highlight $highlight, Request $request)
    {
        $request->validate([
            'story_id' => 'required|exists:stories,id',
        ]);

        $highlight = Highlight::where('id', $highlight->id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $highlight->stories()->detach($request->story_id);

        $firstStory = $highlight->stories->first();
        $highlight->cover_image = $firstStory ? $firstStory->image : null;
        $highlight->save();

        return back()->with('success', 'Story rimossa dalla highlight.');
    }

    /**
     * Update the highlight.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'cover_image' => 'nullable|image|max:2048',
            'is_visible' => 'nullable|boolean',
        ]);

        $highlight = Highlight::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $data['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('cover_image')) {

            if ($highlight->cover_image && !str_starts_with($highlight->cover_image, 'stories/')) {
                Storage::disk('public')->delete($highlight->cover_image);
            }

            $image = $request->file('cover_image');

            $path = $image->store('highlights', 'public');

            $data['cover_image'] = $path;
        }

        $highlight->update($data);


        return back()->with('success', 'Highlight aggiornata!');
    }

    /**
     * Add multiple stories to a highlight.
     */
    public function updateStories(Request $request, $id)
    {
        $request->validate([
            'story_ids' => 'required|array',
            'story_ids.*' => 'exists:stories,id',
        ]);

        $highlight = Highlight::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        foreach ($request->story_ids as $storyId) {
            if (!$highlight->stories()->where('story_id', $storyId)->exists()) {
                $highlight->stories()->attach($storyId);
            }
        }

        if (!$highlight->cover_image) {
            $firstStory = $highlight->stories->first();
            if ($firstStory) {
                $highlight->cover_image = $firstStory->image;
                $highlight->save();
            }
        }

        return back()->with('success', 'Storie aggiunte alla highlight!');
    }

    /**
     * Delete the highlight.
     */
    public function destroy($id)
    {
        $highlight = Highlight::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $highlight->stories()->detach();
        $highlight->delete();

        return redirect()->view('highlights.index')->with('success', 'Highlight eliminata.');
    }

    /**
     * Toggle highlight visibility.
     */
    public function toggleVisibility($id)
    {
        $highlight = Highlight::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $highlight->is_visible = !$highlight->is_visible;
        $highlight->save();

        $message = $highlight->is_visible ? 'Highlight ora visibile!' : 'Highlight nascosta.';
        return back()->with('success', $message);
    }
}
