<?php

namespace App\Services;

use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PersonalizationService
{
    public function getUserInterestTags(User $user, int $limit = 25): array
    {
        $postIds = Like::where('user_id', $user->id)->pluck('post_id')
            ->merge(Comment::where('user_id', $user->id)->pluck('post_id'))
            ->merge(Bookmark::where('user_id', $user->id)->pluck('post_id'))
            ->unique()
            ->values();

        if ($postIds->isEmpty()) {
            return [];
        }

        $captions = Post::whereIn('id', $postIds)
            ->pluck('caption')
            ->filter()
            ->toArray();

        $counts = [];
        foreach ($captions as $caption) {
            preg_match_all('/#(\w+)/u', $caption, $matches);
            foreach ($matches[1] ?? [] as $tag) {
                $key = Str::lower($tag);
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }

        arsort($counts);
        return array_slice(array_keys($counts), 0, $limit);
    }

    public function rankPosts(Collection $posts, User $user): Collection
    {
        $userId = $user->id;
        $followingIds = $user->following()->pluck('users.id')->toArray();
        $interestTags = $this->getUserInterestTags($user, 20);

        return $posts->sortByDesc(function (Post $post) use ($userId, $followingIds, $interestTags) {
            $hoursAgo = max(1, now()->diffInHours($post->created_at));
            $recencyScore = 100 / $hoursAgo;
            $recencyWeight = 0.35;

            $engagementScore = ($post->likes->count() * 1.0) + ($post->comments->count() * 2.0);
            $engagementWeight = 0.25;

            $socialScore = in_array($post->user_id, $followingIds) ? 20 : 0;
            $socialWeight = 0.15;

            $interestScore = 0;
            if (!empty($interestTags) && !empty($post->caption)) {
                preg_match_all('/#(\w+)/u', $post->caption, $matches);
                $postTags = array_map('strtolower', $matches[1] ?? []);
                $overlap = array_intersect($interestTags, $postTags);
                $interestScore = min(count($overlap) * 6, 24);
            }
            $interestWeight = 0.15;

            $selfScore = $post->user_id === $userId ? 15 : 0;
            $selfWeight = 0.10;

            return (
                ($recencyScore * $recencyWeight) +
                (log($engagementScore + 1) * 10 * $engagementWeight) +
                ($socialScore * $socialWeight) +
                ($interestScore * $interestWeight) +
                ($selfScore * $selfWeight)
            );
        })->values();
    }

    public function suggestedUsers(User $user, int $limit = 6): Collection
    {
        $followingIds = $user->following()->pluck('users.id')->toArray();
        $interestTags = $this->getUserInterestTags($user, 20);

        $candidates = User::whereNotIn('id', array_merge([$user->id], $followingIds))
            ->where('is_banned', false)
            ->limit(200)
            ->get();

        return $candidates->sortByDesc(function (User $candidate) use ($user, $interestTags) {
            $mutualCount = $candidate->followers()
                ->whereIn('follower_id', $user->following()->pluck('users.id'))
                ->count();

            $candidateTags = $this->getUserInterestTags($candidate, 10);
            $tagOverlap = count(array_intersect($interestTags, $candidateTags));

            return ($mutualCount * 3) + ($tagOverlap * 2);
        })->take($limit)->values();
    }
}

