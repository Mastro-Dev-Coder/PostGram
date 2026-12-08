<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Post;
use App\Models\User;
use App\Services\AiService;
use App\Services\PersonalizationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GeneralController extends Controller
{
    public function home()
    {
        if (auth()->check()) {
            return redirect()->route('feed');
        }
        return redirect()->route('login');
    }

    public function banned()
    {
        return view('errors.banned');
    }

    public function explore()
    {
        $allPosts = Post::whereHas('user', fn($q) => $q->where('is_banned', false))
            ->with(['user', 'likes'])
            ->orderBy('created_at', 'desc')
            ->take(25)
            ->get();

        $hasMore = $allPosts->count() > 24;
        $posts = $hasMore ? $allPosts->take(24) : $allPosts;

        $followingIds = Auth::check() ? Auth::user()->following()->pluck('users.id')->toArray() : [];
        $suggestions = Auth::check()
            ? app(PersonalizationService::class)->suggestedUsers(Auth::user(), 6)
            : User::whereNotIn('id', array_merge([Auth::id()], $followingIds))
                ->with('user')
                ->limit(6)
                ->get();

        return view('explore.index', compact('posts', 'suggestions', 'hasMore'));
    }

    public function exploreLoadMore(Request $request)
    {
        $lastId = $request->get('last_id');

        $query = Post::whereHas('user', fn($q) => $q->where('is_banned', false))
            ->with(['user', 'likes'])
            ->orderBy('created_at', 'desc');

        if ($lastId) {
            $query->where('id', '<', $lastId);
        }

        $posts = $query->limit(12)->get();

        $html = '';
        foreach ($posts as $post) {
            $allImages = [];
            if (!empty($post->carousel_images) && is_array($post->carousel_images)) {
                $allImages = array_merge([$post->image_path], $post->carousel_images);
            } elseif ($post->image_path) {
                $allImages = [$post->image_path];
            }
            $isCarousel = count($allImages) > 1;
            $isLiked = auth()->check()
                ? $post->likes->where('user_id', auth()->id())->isNotEmpty()
                : false;
            $avatarSrc = $post->user->avatar
                ? asset('storage/' . $post->user->avatar)
                : asset('storage/images/def-avatar.png');

            $html .= view('posts.partials.explore-post-item', compact('post', 'isCarousel', 'isLiked', 'avatarSrc'))->render();
        }

        return response()->json([
            'html' => $html,
            'next_last_id' => $posts->last()?->id,
            'has_more' => $posts->count() === 12,
        ]);
    }

    public function exploreSearch()
    {
        $query = request()->get('q');
        $expanded = app(AiService::class)->expandSearchQuery($query ?? '', Auth::user());
        $terms = array_unique(array_filter(array_merge(explode(' ', (string) $query), $expanded)));

        $posts = Post::where(function ($q) use ($terms, $query) {
            $q->whereHas('user', function ($u) use ($query, $terms) {
                if ($query) {
                    $u->where('username', 'like', "%{$query}%")
                        ->orWhere('name', 'like', "%{$query}%");
                }
                foreach ($terms as $term) {
                    if (strlen($term) >= 2) {
                        $u->orWhere('username', 'like', "%{$term}%")
                            ->orWhere('name', 'like', "%{$term}%");
                    }
                }
            });

            if ($query) {
                $q->orWhere('caption', 'like', "%{$query}%");
            }
            foreach ($terms as $term) {
                if (strlen($term) >= 2) {
                    $q->orWhere('caption', 'like', "%{$term}%");
                }
            }
        })
            ->with(['user', 'likes'])
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        $users = User::where(function ($q) use ($query, $terms) {
            if ($query) {
                $q->where('username', 'like', "%{$query}%")
                    ->orWhere('name', 'like', "%{$query}%");
            }
            foreach ($terms as $term) {
                if (strlen($term) >= 2) {
                    $q->orWhere('username', 'like', "%{$term}%")
                        ->orWhere('name', 'like', "%{$term}%");
                }
            }
        })->paginate(20);

        return view('explore.index', compact('query', 'posts', 'users'));
    }

    public function contact()
    {
        return view('contact.index');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $admins = User::where('is_admin', true)->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'contact_form',
                'from_user_id' => auth()->id() ?? null,
                'post_id' => null,
                'message' => 'Nuovo messaggio dal form contatti da ' . $request->name . ': ' . $request->subject,
                'link' => route('admin.contacts'),
                'is_read' => false,
            ]);
        }

        return back()->with('success', __('ui.contact_message_sent'));
    }

    public function hashtag($slug)
    {
        $tag = ltrim($slug, '#');
        $posts = Post::where('caption', 'like', '%#' . $tag . '%')
            ->where('is_archived', false)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('hashtag.show', compact('posts', 'tag'));
    }

    public function switchLanguage($locale)
    {
        if (!in_array($locale, ['it', 'en'])) {
            $locale = 'it';
        }

        session(['locale' => $locale]);
        app()->setLocale($locale);

        if (auth()->check()) {
            auth()->user()->update(['locale' => $locale]);
        }

        return redirect()->back()->cookie('locale', $locale, 60 * 24 * 365);
    }

    public function settings()
    {
        return view('settings.index');
    }
}
