<?php

namespace App\Http\Controllers;

use App\Services\GiphyService;
use Illuminate\Http\Request;

class GifController extends Controller
{
    private GiphyService $giphyService;

    public function __construct(GiphyService $giphyService)
    {
        $this->giphyService = $giphyService;
    }

    /**
     * Search for GIFs
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|min:1|max:100',
            'limit' => 'nullable|integer|min:1|max:50',
            'offset' => 'nullable|integer|min:0',
        ]);

        $query = $request->input('q', '');
        $limit = (int) $request->input('limit', 25);
        $offset = (int) $request->input('offset', 0);

        // If no query, return trending GIFs
        if (empty($query)) {
            return $this->trending($request);
        }

        $result = $this->giphyService->search($query, $limit, $offset);

        return response()->json($result);
    }

    /**
     * Get trending GIFs
     */
    public function trending(Request $request)
    {
        $limit = (int) $request->input('limit', 25);
        $offset = (int) $request->input('offset', 0);

        $result = $this->giphyService->trending($limit, $offset);

        return response()->json($result);
    }

    /**
     * Get random GIF
     */
    public function random(Request $request)
    {
        $tag = $request->input('tag', '');

        $result = $this->giphyService->random($tag);

        return response()->json($result);
    }

    /**
     * Get GIF by ID
     */
    public function show(string $id)
    {
        $result = $this->giphyService->getById($id);

        return response()->json($result);
    }
}
