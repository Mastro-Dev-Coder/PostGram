<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (strlen($query) < 2) {
            return redirect()->route('feed');
        }

        $searchTerm = $query;
        $searchTerms = explode(' ', $query);
        $expandedTerms = app(AiService::class)->expandSearchQuery($query, Auth::user());
        $searchTerms = array_unique(array_merge($searchTerms, $expandedTerms));

        $users = User::where(function ($q) use ($searchTerm, $searchTerms) {
            $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('username', 'like', "%{$searchTerm}%")
                ->orWhere('bio', 'like', "%{$searchTerm}%");

            foreach ($searchTerms as $term) {
                if (strlen($term) >= 2) {
                    $q->orWhere('name', 'like', "%{$term}%")
                        ->orWhere('username', 'like', "%{$term}%")
                        ->orWhere('bio', 'like', "%{$term}%");
                }
            }
        })->paginate(20);

        $posts = Post::where(function ($q) use ($searchTerm, $searchTerms) {
            $q->where('caption', 'like', "%{$searchTerm}%");

            foreach ($searchTerms as $term) {
                if (strlen($term) >= 2) {
                    $q->orWhere('caption', 'like', "%{$term}%");
                }
            }
        })
            ->where(function ($q) {
                $q->where('image_type', '!=', 'video')
                    ->orWhereNull('video_duration');
            })
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $reels = Post::where(function ($q) use ($searchTerm, $searchTerms) {
            $q->where('caption', 'like', "%{$searchTerm}%");

            foreach ($searchTerms as $term) {
                if (strlen($term) >= 2) {
                    $q->orWhere('caption', 'like', "%{$term}%");
                }
            }
        })
            ->where(function ($q) {
                $q->where('image_type', 'video')
                    ->orWhereNotNull('video_duration');
            })
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $hashtagPosts = Post::where('caption', 'like', '%#%')
            ->get()
            ->flatMap(function ($post) {
                preg_match_all('/#(\w+)/', $post->caption, $matches);
                return array_map(function ($tag) {
                    return [
                        'name' => '#' . $tag,
                        'slug' => strtolower($tag),
                        'count' => 1,
                    ];
                }, $matches[1] ?? []);
            })
            ->unique('slug')
            ->filter(function ($tag) use ($searchTerm, $searchTerms) {
                $name = strtolower($tag['name']);
                $searchLower = strtolower($searchTerm);

                if (stripos($name, $searchLower) !== false) {
                    return true;
                }

                foreach ($searchTerms as $term) {
                    if (strlen($term) >= 2 && stripos($name, strtolower($term)) !== false) {
                        return true;
                    }
                }
                return false;
            })
            ->values();

        return view('search.index', compact('query', 'users', 'posts', 'reels', 'hashtagPosts'));
    }
}
