<?php

namespace App\Services;

use App\Models\Post;
use App\Models\PostInsight;
use App\Models\ProfileInsight;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class InsightService
{
    public function trackPostView(Post $post, ?int $userId = null): void
    {
        $today = Carbon::today();
        $insight = PostInsight::firstOrNew(['post_id' => $post->id, 'date' => $today]);
        $insight->impressions = ($insight->impressions ?? 0) + 1;
        $insight->save();

        $profileInsight = ProfileInsight::firstOrNew([
            'user_id' => $post->user_id,
            'date' => $today,
        ]);
        $profileInsight->post_impressions = ($profileInsight->post_impressions ?? 0) + 1;
        $profileInsight->save();
    }

    public function trackProfileVisit(int $userId, int $visitorId): void
    {
        if ($userId === $visitorId) return;

        $today = Carbon::today();
        $insight = ProfileInsight::firstOrNew(['user_id' => $userId, 'date' => $today]);
        $insight->profile_visits = ($insight->profile_visits ?? 0) + 1;
        $insight->follower_count = \App\Models\User::find($userId)?->followers()->count() ?? 0;
        $insight->following_count = \App\Models\User::find($userId)?->following()->count() ?? 0;
        $insight->save();

        \App\Models\ProfileVisitor::create([
            'profile_id' => $userId,
            'visitor_id' => $visitorId,
            'visited_at' => now(),
        ]);
    }

    public function trackPostInteraction(Post $post, string $type): void
    {
        $today = Carbon::today();
        $insight = PostInsight::firstOrNew(['post_id' => $post->id, 'date' => $today]);

        match ($type) {
            'like' => $insight->likes = ($insight->likes ?? 0) + 1,
            'comment' => $insight->comments = ($insight->comments ?? 0) + 1,
            'bookmark' => $insight->bookmarks = ($insight->bookmarks ?? 0) + 1,
            'share' => $insight->shares = ($insight->shares ?? 0) + 1,
            default => null,
        };

        $insight->save();
    }

    public function getPostInsights(int $postId, int $days = 30): array
    {
        return PostInsight::where('post_id', $postId)
            ->where('date', '>=', Carbon::now()->subDays($days))
            ->get()
            ->toArray();
    }

    public function getProfileInsights(int $userId, int $days = 30): array
    {
        return ProfileInsight::where('user_id', $userId)
            ->where('date', '>=', Carbon::now()->subDays($days))
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    public function trackReach(Post $post, int $userId): void
    {
        $today = Carbon::today();

        DB::table('post_unique_viewers')
            ->upsert([
                'post_id' => $post->id,
                'user_id' => $userId,
                'date' => $today,
                'created_at' => now(),
                'updated_at' => now(),
            ], ['post_id', 'user_id', 'date'], ['updated_at' => now()]);
    }
}
