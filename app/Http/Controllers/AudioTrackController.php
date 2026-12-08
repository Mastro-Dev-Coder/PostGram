<?php

namespace App\Http\Controllers;

use App\Models\AudioTrack;
use Illuminate\Http\Request;

class AudioTrackController extends Controller
{
    public function index()
    {
        $tracks = AudioTrack::active()
            ->orderBy('title')
            ->paginate(50);

        $genres = AudioTrack::active()
            ->whereNotNull('genre')
            ->distinct('genre')
            ->pluck('genre');

        return view('audio.index', compact('tracks', 'genres'));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $genre = $request->get('genre');

        $tracks = AudioTrack::active()
            ->when($query, function ($q) use ($query) {
                $q->where(function ($sub) use ($query) {
                    $sub->where('title', 'like', "%{$query}%")
                        ->orWhere('artist', 'like', "%{$query}%")
                        ->orWhere('album', 'like', "%{$query}%");
                });
            })
            ->when($genre, fn($q) => $q->where('genre', $genre))
            ->orderBy('title')
            ->limit(20)
            ->get();

        return response()->json($tracks);
    }

    public function show(AudioTrack $audioTrack)
    {
        return response()->json($audioTrack);
    }

    public function trending()
    {
        $tracks = AudioTrack::active()
            ->inRandomOrder()
            ->limit(20)
            ->get();

        return response()->json($tracks);
    }
}
