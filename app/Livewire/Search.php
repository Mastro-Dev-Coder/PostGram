<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\User;
use App\Models\RecentSearch;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Search extends Component
{
    public $query = '';
    public $isOpen = false;
    public $results = [];
    public $recentSearches = [];
    public $selectedType = 'all';

    protected $listeners = ['openSearch' => 'open', 'closeSearch' => 'close'];

    public function mount()
    {
        $this->loadRecentSearches();
    }

    public function loadRecentSearches()
    {
        if (Auth::check()) {
            $this->recentSearches = RecentSearch::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
        }
    }

    public function open()
    {
        $this->isOpen = true;
        $this->loadRecentSearches();
        $this->dispatch('search-opened');
    }

    public function close()
    {
        $this->isOpen = false;
        $this->query = '';
        $this->results = [];
        $this->dispatch('search-closed');
    }

    public function updatedQuery()
    {
        if (strlen($this->query) >= 2) {
            $this->search();
        } else {
            $this->results = [];
        }
    }

    public function search()
    {
        $query = trim($this->query);

        if (strlen($query) < 2) {
            $this->results = [];
            return;
        }

        $searchTerm = $query;
        $searchTerms = explode(' ', $query);

        $usersQuery = User::where(function ($q) use ($searchTerm, $searchTerms) {
            $q->where(function ($subQ) use ($searchTerm, $searchTerms) {
                $subQ->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('username', 'like', "%{$searchTerm}%")
                    ->orWhere('bio', 'like', "%{$searchTerm}%");

                foreach ($searchTerms as $term) {
                    if (strlen($term) >= 2) {
                        $subQ->orWhere('name', 'like', "%{$term}%")
                            ->orWhere('username', 'like', "%{$term}%")
                            ->orWhere('bio', 'like', "%{$term}%");
                    }
                }
            });
        });

        $users = $usersQuery->take(5)->get()->map(function ($user) {
            return [
                'type' => 'user',
                'id' => $user->id,
                'username' => $user->username ?? '',
                'name' => $user->name ?? '',
                'avatar' => $user->avatar ?? '',
                'is_verified' => (bool) $user->is_verified,
                'url' => route('profile.show', $user->username ?? $user->id),
            ];
        });

        $postsQuery = Post::where(function ($q) use ($searchTerm, $searchTerms) {
            $q->where('caption', 'like', "%{$searchTerm}%");

            foreach ($searchTerms as $term) {
                if (strlen($term) >= 2) {
                    $q->orWhere('caption', 'like', "%{$term}%");
                }
            }
        });

        $posts = $postsQuery->where(function ($q) {
            $q->where('image_type', '!=', 'video')
                ->orWhereNull('video_duration');
        })
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($post) {
                return [
                    'type' => 'post',
                    'id' => $post->id,
                    'caption' => $post->caption,
                    'image' => $post->image_path,
                    'username' => $post->user->username ?? '',
                    'is_verified' => (bool) ($post->user->is_verified ?? false),
                    'url' => route('posts.show', $post->id),
                ];
            });

        // Search reels
        $reels = $postsQuery->where(function ($q) {
            $q->where('image_type', 'video')
                ->orWhereNotNull('video_duration');
        })
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($post) {
                return [
                    'type' => 'reel',
                    'id' => $post->id,
                    'caption' => $post->caption,
                    'image' => $post->image_path,
                    'username' => $post->user->username ?? '',
                    'is_verified' => (bool) ($post->user->is_verified ?? false),
                    'url' => route('posts.show', $post->id),
                ];
            });

        $hashtagPosts = Post::where('caption', 'like', '%#%')
            ->get()
            ->flatMap(function ($post) {
                preg_match_all('/#(\w+)/', $post->caption, $matches);
                return array_map(function ($tag) {
                    return [
                        'type' => 'hashtag',
                        'id' => md5($tag),
                        'name' => '#' . $tag,
                        'slug' => strtolower($tag),
                        'count' => 1,
                        'url' => route('hashtag.show', strtolower($tag)),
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
            ->take(5)
            ->values();

        $hashtags = $hashtagPosts;

        $this->results = [
            'users' => $users,
            'posts' => $posts,
            'reels' => $reels,
            'hashtags' => $hashtags,
            'total' => $users->count() + $posts->count() + $reels->count() + $hashtags->count(),
        ];
    }

    public function saveSearch($type, $id, $name)
    {
        if (!Auth::check()) {
            return;
        }

        $existing = RecentSearch::where('user_id', Auth::id())
            ->where('search_type', $type)
            ->where('search_id', $id)
            ->first();

        if ($existing) {
            $existing->touch();
        } else {
            RecentSearch::create([
                'user_id' => Auth::id(),
                'search_type' => $type,
                'search_id' => $id,
                'search_term' => $name,
            ]);

            $this->cleanupOldSearches();
        }

        $this->loadRecentSearches();
    }

    public function cleanupOldSearches()
    {
        $ids = RecentSearch::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->skip(10)
            ->take(PHP_INT_MAX)
            ->pluck('id');

        if ($ids->isNotEmpty()) {
            RecentSearch::whereIn('id', $ids)->delete();
        }
    }

    public function deleteRecentSearch($id)
    {
        if (!Auth::check()) {
            return;
        }

        RecentSearch::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        $this->loadRecentSearches();
    }

    public function clearAllRecentSearches()
    {
        if (!Auth::check()) {
            return;
        }

        RecentSearch::where('user_id', Auth::id())->delete();
        $this->loadRecentSearches();
    }

    public function render()
    {
        return view('livewire.search');
    }
}
