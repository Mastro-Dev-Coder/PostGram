<?php

namespace Database\Seeders;

use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Conversation;
use App\Models\Follow;
use App\Models\Highlight;
use App\Models\Like;
use App\Models\Message;
use App\Models\Note;
use App\Models\Notification;
use App\Models\Post;
use App\Models\Report;
use App\Models\Story;
use App\Models\StoryLike;
use App\Models\StoryReply;
use App\Models\StoryView;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(20260412);

        $usersData = array_merge($this->coreUsers(), $this->extraUsers());
        $emails = collect($usersData)->pluck('email')->all();
        $existingDemoIds = User::query()->whereIn('email', $emails)->pluck('id')->all();
        $this->cleanupDemoData($existingDemoIds);

        $avatars = $this->pickFiles('avatar', count($usersData), ['jpg', 'jpeg', 'png', 'webp']);
        $postImages = $this->pickFiles('posts', 90, ['jpg', 'jpeg', 'png', 'webp']);
        $storiesImages = $this->pickFiles('stories', 70, ['jpg', 'jpeg', 'png', 'webp']);
        $videos = $this->pickFiles('videos', 50, ['mp4', 'mov', 'm4v', 'webm']);
        $videoThumbs = $this->pickFiles('video_thumbs/posts', 50, ['jpg', 'jpeg', 'png', 'webp']);

        $users = collect();
        foreach ($usersData as $i => $data) {
            $users->push(User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => Hash::make('Demo12345!'),
                    'bio' => $data['bio'],
                    'website' => $data['website'],
                    'avatar' => $avatars[$i] ?? 'images/def-avatar.png',
                    'is_admin' => $data['is_admin'],
                    'is_verified' => $data['is_verified'],
                    'is_private' => $data['is_private'],
                    'phone' => $data['phone'],
                    'gender' => $data['gender'],
                    'email_verified_at' => now(),
                ]
            ));
        }

        $this->seedFollows($users);
        $posts = $this->seedPosts($users, $postImages, $videos, $videoThumbs);
        $this->seedEngagement($users, $posts);
        $stories = $this->seedStories($users, $storiesImages);
        $this->seedStoryInteractions($users, $stories);
        $this->seedMessages($users);
        $this->seedAdminData($users, $posts);
        $this->seedRealUserContent($users, $postImages, $videos, $videoThumbs);
    }

    private function seedFollows(Collection $users): void
    {
        $count = $users->count();
        $maxConnections = min(28, max(1, $count - 1));
        for ($i = 0; $i < $count; $i++) {
            $follower = $users[$i];
            for ($step = 1; $step <= $maxConnections; $step++) {
                $following = $users[($i + $step) % $count];
                $status = ($following->is_private && $step % 5 === 0) ? Follow::STATUS_PENDING : Follow::STATUS_ACCEPTED;
                Follow::query()->firstOrCreate(
                    ['follower_id' => $follower->id, 'following_id' => $following->id],
                    ['status' => $status]
                );
            }
        }
    }

    private function seedPosts(Collection $users, array $images, array $videos, array $thumbs): Collection
    {
        $themes = ['travel', 'fashion', 'food', 'tech', 'lifestyle', 'outdoor', 'architecture', 'creator'];
        $posts = collect();

        for ($i = 0; $i < 340; $i++) {
            $theme = $themes[$i % count($themes)];
            $posts->push(Post::query()->create([
                'user_id' => $users[$i % $users->count()]->id,
                'caption' => "Demo {$theme} photo set {$i}.",
                'image_path' => $images[$i % count($images)],
                'image_type' => 'image',
                'likes_count' => 0,
                'comments_count' => 0,
                'created_at' => Carbon::now()->subHours(200 - $i),
                'updated_at' => Carbon::now()->subHours(200 - $i),
            ]));
        }

        for ($i = 0; $i < 160; $i++) {
            $theme = $themes[$i % count($themes)];
            $posts->push(Post::query()->create([
                'user_id' => $users[$i % $users->count()]->id,
                'caption' => "Demo {$theme} reel {$i}.",
                'image_path' => $videos[$i % count($videos)],
                'image_type' => 'video',
                'video_duration' => 12 + ($i % 22),
                'video_thumbnail' => $thumbs[$i % count($thumbs)],
                'likes_count' => 0,
                'comments_count' => 0,
                'created_at' => Carbon::now()->subHours(90 - $i),
                'updated_at' => Carbon::now()->subHours(90 - $i),
            ]));
        }

        return $posts;
    }

    private function seedEngagement(Collection $users, Collection $posts): void
    {
        $comments = [
            'Great composition.',
            'Perfect for product showcase.',
            'Very clean result.',
            'This looks premium.',
            'Excellent pacing.',
            'Nice color grading.',
        ];

        foreach ($posts as $post) {
            $others = $users->where('id', '!=', $post->user_id)->shuffle();
            foreach ($others->take(mt_rand(16, 34)) as $u) {
                Like::query()->firstOrCreate(['user_id' => $u->id, 'post_id' => $post->id]);
            }
            foreach ($others->take(mt_rand(5, 14)) as $idx => $u) {
                Comment::query()->create([
                    'user_id' => $u->id,
                    'post_id' => $post->id,
                    'content' => $comments[($post->id + $idx) % count($comments)],
                ]);
            }
            if (mt_rand(0, 100) < 50) {
                $bookmarkUser = $others->first();
                if ($bookmarkUser) {
                    Bookmark::query()->firstOrCreate(['user_id' => $bookmarkUser->id, 'post_id' => $post->id]);
                }
            }
            $post->update([
                'likes_count' => $post->likes()->count(),
                'comments_count' => $post->comments()->count(),
            ]);
        }
    }

    private function seedStories(Collection $users, array $storyImages): Collection
    {
        $stories = collect();
        foreach ($users as $idx => $user) {
            for ($n = 0; $n < 6; $n++) {
                $stories->push(Story::query()->create([
                    'user_id' => $user->id,
                    'image' => $storyImages[($idx + $n) % count($storyImages)],
                    'media_type' => 'image',
                    'expires_at' => now()->addHours(20 + $n),
                ]));
            }
        }
        foreach ($users->take(30) as $idx => $user) {
            $stories->push(Story::query()->create([
                'user_id' => $user->id,
                'image' => $storyImages[$idx % count($storyImages)],
                'media_type' => 'image',
                'note' => 'Archive story demo.',
                'is_archived' => true,
                'expires_at' => now()->subDay(),
            ]));
        }
        foreach ($users as $idx => $user) {
            Note::query()->create([
                'user_id' => $user->id,
                'note' => 'New demo content is live today.',
                'note_background' => $idx % 2 ? '#2563eb' : '#f97316',
                'note_emoji' => 'FIRE',
                'expires_at' => now()->addHours(16 + $idx),
            ]);
            if ($idx % 3 === 0) {
                Note::query()->create([
                    'user_id' => $user->id,
                    'note' => 'Preparing new stories and reels for this week.',
                    'note_background' => $idx % 2 ? '#7c3aed' : '#0ea5e9',
                    'note_emoji' => 'VIDEO',
                    'expires_at' => now()->addHours(8 + $idx),
                ]);
            }
            if ($idx % 2 === 0) {
                Note::query()->create([
                    'user_id' => $user->id,
                    'note' => 'Queued new reels, posts and stories for demo testing.',
                    'note_background' => $idx % 4 ? '#10b981' : '#f59e0b',
                    'note_emoji' => 'READY',
                    'expires_at' => now()->addHours(10 + $idx),
                ]);
            }
        }
        return $stories;
    }

    private function seedStoryInteractions(Collection $users, Collection $stories): void
    {
        $owner = $users->firstWhere('username', 'sofia_studio') ?? $users->first();
        if (!$owner) {
            return;
        }

        $ownerStories = $stories->where('user_id', $owner->id)->take(16)->values();
        foreach ($ownerStories as $story) {
            $viewers = $users->where('id', '!=', $owner->id)->shuffle()->take(30);
            foreach ($viewers as $viewer) {
                StoryView::query()->firstOrCreate(['story_id' => $story->id, 'user_id' => $viewer->id]);
            }
            foreach ($viewers->take(18) as $liker) {
                StoryLike::query()->firstOrCreate(['story_id' => $story->id, 'user_id' => $liker->id]);
            }
            $replier = $viewers->first();
            if ($replier) {
                StoryReply::query()->updateOrCreate(
                    ['story_id' => $story->id, 'user_id' => $replier->id],
                    ['message' => 'Great story for the demo.', 'is_read' => false]
                );
            }
        }

        $highlight = Highlight::query()->updateOrCreate(
            ['user_id' => $owner->id, 'name' => 'Marketplace Highlights'],
            ['is_visible' => true, 'cover_image' => $ownerStories->first()?->image]
        );
        $highlight->stories()->sync($ownerStories->pluck('id')->all());
    }

    private function seedMessages(Collection $users): void
    {
        $backgrounds = ['sunset', 'ocean', 'classic', 'dream', 'neon'];
        for ($i = 0; $i < min(260, ($users->count() * 5)); $i++) {
            $a = $users[$i % $users->count()];
            $b = $users[($i + 1) % $users->count()];
            $c = Conversation::query()->create(['background' => $backgrounds[$i % count($backgrounds)]]);
            $c->participants()->attach([$a->id, $b->id]);
            $lines = [
                'Sending new previews for the store listing.',
                'Looks great, keep this style.',
                'Perfect, exporting more screenshots now.',
                'Can you also check story layout and highlights?',
                'Yes, I will validate mobile feed and reels too.',
                'Added more demo stories and highlights for testing.',
                'Great, feed performance still looks smooth.',
                'Next pass: admin panel and moderation screenshots.',
            ];
            foreach ($lines as $mIdx => $line) {
                Message::query()->create([
                    'conversation_id' => $c->id,
                    'sender_id' => $mIdx % 2 === 0 ? $a->id : $b->id,
                    'receiver_id' => $mIdx % 2 === 0 ? $b->id : $a->id,
                    'content' => $line,
                    'is_read' => $mIdx < 6,
                ]);
            }
        }
    }

    private function seedAdminData(Collection $users, Collection $posts): void
    {
        $owner = $users->firstWhere('username', 'sofia_studio') ?? $users->first();
        $luca = $users->firstWhere('username', 'luca_frames') ?? $users->get(1);
        $marco = $users->firstWhere('username', 'marco_city') ?? $users->get(2);

        if ($owner && $luca && $posts->isNotEmpty()) {
            Notification::query()->create([
                'user_id' => $owner->id,
                'type' => 'like',
                'from_user_id' => $luca->id,
                'post_id' => $posts->first()->id,
                'message' => '@luca_frames liked your post',
                'is_read' => false,
            ]);
        }

        if ($owner && $luca && $marco) {
            $pending = Report::query()->create([
                'reporter_id' => $luca->id,
                'reported_user_id' => $marco->id,
                'reason' => 'spam',
                'custom_message' => 'Repeated promo links.',
                'status' => Report::STATUS_PENDING,
            ]);
            Notification::query()->create([
                'user_id' => $owner->id,
                'type' => 'admin_new_report',
                'from_user_id' => $pending->reporter_id,
                'message' => 'A new moderation report is waiting for review.',
                'is_read' => false,
            ]);
        }
    }

    private function seedRealUserContent(Collection $demoUsers, array $images, array $videos, array $thumbs): void
    {
        $demoIds = $demoUsers->pluck('id')->all();
        $realUser = User::query()->whereNotIn('id', $demoIds)->whereNotNull('email')->orderByDesc('id')->first();
        $owner = $demoUsers->firstWhere('username', 'sofia_studio') ?? $demoUsers->first();

        if (!$realUser || !$owner) {
            return;
        }

        $myPosts = [
            'Demo by owner: homepage content block.',
            'Demo by owner: profile grid preview.',
            'Demo by owner: explore feed sample.',
            'Demo by owner: product listing visual.',
            'Demo by owner: hero screenshot set.',
            'Demo by owner: mobile feed sample.',
            'Demo by owner: stats page sample.',
            'Demo by owner: reels section sample.',
        ];
        foreach ($myPosts as $i => $caption) {
            Post::query()->updateOrCreate(
                ['user_id' => $realUser->id, 'caption' => $caption],
                ['image_path' => $images[$i % count($images)], 'image_type' => 'image']
            );
        }

        $myReels = [
            'Demo by owner: reel preview 1.',
            'Demo by owner: reel preview 2.',
            'Demo by owner: reel preview 3.',
            'Demo by owner: reel preview 4.',
        ];
        foreach ($myReels as $i => $caption) {
            Post::query()->updateOrCreate(
                ['user_id' => $realUser->id, 'caption' => $caption],
                [
                    'image_path' => $videos[$i % count($videos)],
                    'image_type' => 'video',
                    'video_duration' => 18 + $i,
                    'video_thumbnail' => $thumbs[$i % count($thumbs)],
                ]
            );
        }

        foreach ($demoUsers->take(min(70, $demoUsers->count())) as $u) {
            Follow::query()->firstOrCreate(
                ['follower_id' => $u->id, 'following_id' => $realUser->id],
                ['status' => Follow::STATUS_ACCEPTED]
            );
        }
        Follow::query()->firstOrCreate(
            ['follower_id' => $realUser->id, 'following_id' => $owner->id],
            ['status' => Follow::STATUS_ACCEPTED]
        );
        foreach ($demoUsers->take(min(55, $demoUsers->count())) as $u) {
            Follow::query()->firstOrCreate(
                ['follower_id' => $realUser->id, 'following_id' => $u->id],
                ['status' => Follow::STATUS_ACCEPTED]
            );
        }

        foreach ($demoUsers->take(min(60, $demoUsers->count())) as $idx => $demo) {
            $conv = Conversation::query()->create(['background' => $idx % 2 ? 'ocean' : 'sunset']);
            $conv->participants()->attach([$realUser->id, $demo->id]);
            Message::query()->create([
                'conversation_id' => $conv->id,
                'sender_id' => $realUser->id,
                'receiver_id' => $demo->id,
                'content' => 'Owner demo chat: preparing screenshots for product listing.',
                'is_read' => true,
            ]);
            Message::query()->create([
                'conversation_id' => $conv->id,
                'sender_id' => $demo->id,
                'receiver_id' => $realUser->id,
                'content' => 'Great, sending feedback on posts/reels/stories now.',
                'is_read' => false,
            ]);
            Message::query()->create([
                'conversation_id' => $conv->id,
                'sender_id' => $realUser->id,
                'receiver_id' => $demo->id,
                'content' => 'Perfect, keep publishing content for load testing.',
                'is_read' => false,
            ]);
            Message::query()->create([
                'conversation_id' => $conv->id,
                'sender_id' => $demo->id,
                'receiver_id' => $realUser->id,
                'content' => 'Done, I added more stories, reels and replies.',
                'is_read' => false,
            ]);
        }

        foreach ($demoUsers->take(8) as $idx => $demo) {
            $conv = Conversation::query()->create(['background' => $idx % 2 ? 'ocean' : 'sunset']);
            $conv->participants()->attach([$realUser->id, $demo->id]);
            Message::query()->create([
                'conversation_id' => $conv->id,
                'sender_id' => $realUser->id,
                'receiver_id' => $demo->id,
                'content' => 'Owner demo chat: preparing screenshots for product listing.',
                'is_read' => true,
            ]);
            Message::query()->create([
                'conversation_id' => $conv->id,
                'sender_id' => $demo->id,
                'receiver_id' => $realUser->id,
                'content' => 'Perfect, sending feedback on posts and reels now.',
                'is_read' => false,
            ]);
        }
    }

    /**
     * @return array<int, string>
     */
    private function pickFiles(string $directory, int $take, array $extensions): array
    {
        $files = collect(Storage::disk('public')->files($directory))
            ->filter(function (string $path) use ($extensions) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                return in_array($ext, $extensions, true);
            })
            ->sort()
            ->values();

        if ($files->isEmpty()) {
            throw new RuntimeException("No demo assets in storage/app/public/{$directory}");
        }

        $preferred = $files->filter(fn (string $p) => str_contains(basename($p), 'demo_free_'))->values();
        $fallback = $files->reject(fn (string $p) => str_contains(basename($p), 'demo_free_'))->values();
        $ordered = $preferred->concat($fallback)->values();

        if ($ordered->count() >= $take) {
            return $ordered->take($take)->all();
        }

        $expanded = [];
        while (count($expanded) < $take) {
            foreach ($ordered as $path) {
                $expanded[] = $path;
                if (count($expanded) >= $take) {
                    break;
                }
            }
        }
        return $expanded;
    }

    /**
     * @param array<int, int> $userIds
     */
    private function cleanupDemoData(array $userIds): void
    {
        if (empty($userIds)) {
            return;
        }

        $storyIds = Story::query()->whereIn('user_id', $userIds)->pluck('id')->all();
        $conversationIds = Message::query()
            ->whereIn('sender_id', $userIds)
            ->orWhereIn('receiver_id', $userIds)
            ->pluck('conversation_id')
            ->unique()
            ->filter()
            ->all();

        DB::table('conversation_participants')->whereIn('user_id', $userIds)->delete();
        Message::query()->whereIn('sender_id', $userIds)->orWhereIn('receiver_id', $userIds)->delete();
        if (!empty($conversationIds)) {
            Conversation::query()->whereIn('id', $conversationIds)->delete();
        }

        Follow::query()->whereIn('follower_id', $userIds)->orWhereIn('following_id', $userIds)->delete();
        Report::query()->whereIn('reporter_id', $userIds)->orWhereIn('reported_user_id', $userIds)->orWhereIn('resolved_by', $userIds)->delete();
        StoryReply::query()->whereIn('user_id', $userIds)->orWhereIn('story_id', $storyIds)->delete();
        StoryLike::query()->whereIn('user_id', $userIds)->orWhereIn('story_id', $storyIds)->delete();
        StoryView::query()->whereIn('user_id', $userIds)->orWhereIn('story_id', $storyIds)->delete();
        DB::table('highlight_stories')->whereIn('story_id', $storyIds)->delete();
        Highlight::query()->whereIn('user_id', $userIds)->delete();
        Bookmark::query()->whereIn('user_id', $userIds)->delete();
        Like::query()->whereIn('user_id', $userIds)->delete();
        Comment::query()->whereIn('user_id', $userIds)->delete();
        Post::query()->whereIn('user_id', $userIds)->delete();
        Story::query()->whereIn('user_id', $userIds)->delete();
        Note::query()->whereIn('user_id', $userIds)->delete();
        Notification::query()->whereIn('user_id', $userIds)->orWhereIn('from_user_id', $userIds)->delete();
    }

    private function coreUsers(): array
    {
        return [
            ['name' => 'Sofia Martinelli', 'username' => 'sofia_studio', 'email' => 'sofia@demo.postgram', 'bio' => 'Creative direction and travel campaigns.', 'website' => 'https://postgram.demo/sofia', 'is_admin' => true, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1101', 'gender' => 'female'],
            ['name' => 'Luca Ferri', 'username' => 'luca_frames', 'email' => 'luca@demo.postgram', 'bio' => 'Street photographer and city creator.', 'website' => 'https://postgram.demo/luca', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1102', 'gender' => 'male'],
            ['name' => 'Giulia Neri', 'username' => 'giulia_motion', 'email' => 'giulia@demo.postgram', 'bio' => 'Reels specialist for brand content.', 'website' => 'https://postgram.demo/giulia', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1103', 'gender' => 'female'],
            ['name' => 'Marco Rinaldi', 'username' => 'marco_city', 'email' => 'marco@demo.postgram', 'bio' => 'Architecture and tech creator.', 'website' => 'https://postgram.demo/marco', 'is_admin' => false, 'is_verified' => false, 'is_private' => true, 'phone' => '+39 333 000 1104', 'gender' => 'male'],
            ['name' => 'Elena Conti', 'username' => 'elena_lifestyle', 'email' => 'elena@demo.postgram', 'bio' => 'Lifestyle and food storytelling.', 'website' => 'https://postgram.demo/elena', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1105', 'gender' => 'female'],
            ['name' => 'Davide Serra', 'username' => 'davide_outdoor', 'email' => 'davide@demo.postgram', 'bio' => 'Outdoor filmmaker and drone creator.', 'website' => 'https://postgram.demo/davide', 'is_admin' => false, 'is_verified' => false, 'is_private' => true, 'phone' => '+39 333 000 1106', 'gender' => 'male'],
        ];
    }

    private function extraUsers(): array
    {
        $base = [
            ['name' => 'Arianna Villa', 'username' => 'arianna_style', 'email' => 'arianna@demo.postgram', 'bio' => 'Fashion moodboards and outfit reels.', 'website' => 'https://postgram.demo/arianna', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1107', 'gender' => 'female'],
            ['name' => 'Tommaso Greco', 'username' => 'tommy_foodlab', 'email' => 'tommaso@demo.postgram', 'bio' => 'Food creator and recipe clips.', 'website' => 'https://postgram.demo/tommaso', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1108', 'gender' => 'male'],
            ['name' => 'Marta Leone', 'username' => 'marta_travel', 'email' => 'marta@demo.postgram', 'bio' => 'Travel itinerary creator.', 'website' => 'https://postgram.demo/marta', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1109', 'gender' => 'female'],
            ['name' => 'Riccardo Bassi', 'username' => 'ricky_tech', 'email' => 'riccardo@demo.postgram', 'bio' => 'Tech reviews and product showcases.', 'website' => 'https://postgram.demo/riccardo', 'is_admin' => false, 'is_verified' => false, 'is_private' => false, 'phone' => '+39 333 000 1110', 'gender' => 'male'],
            ['name' => 'Greta Sala', 'username' => 'greta_home', 'email' => 'greta@demo.postgram', 'bio' => 'Home decor and interior reels.', 'website' => 'https://postgram.demo/greta', 'is_admin' => false, 'is_verified' => false, 'is_private' => false, 'phone' => '+39 333 000 1111', 'gender' => 'female'],
            ['name' => 'Nicolo Pini', 'username' => 'nico_drones', 'email' => 'nicolo@demo.postgram', 'bio' => 'Drone and outdoor transitions.', 'website' => 'https://postgram.demo/nicolo', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1112', 'gender' => 'male'],
            ['name' => 'Serena Riva', 'username' => 'serena_beauty', 'email' => 'serena@demo.postgram', 'bio' => 'Beauty UGC for ecommerce.', 'website' => 'https://postgram.demo/serena', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1113', 'gender' => 'female'],
            ['name' => 'Fabio Monti', 'username' => 'fabio_reels', 'email' => 'fabio@demo.postgram', 'bio' => 'Short-form editor.', 'website' => 'https://postgram.demo/fabio', 'is_admin' => false, 'is_verified' => false, 'is_private' => false, 'phone' => '+39 333 000 1114', 'gender' => 'male'],
            ['name' => 'Chiara Valentini', 'username' => 'chiara_daily', 'email' => 'chiara@demo.postgram', 'bio' => 'Daily lifestyle moments.', 'website' => 'https://postgram.demo/chiara', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1115', 'gender' => 'female'],
            ['name' => 'Lorenzo De Luca', 'username' => 'lorenzo_motion', 'email' => 'lorenzo@demo.postgram', 'bio' => 'Motion graphics for social.', 'website' => 'https://postgram.demo/lorenzo', 'is_admin' => false, 'is_verified' => false, 'is_private' => false, 'phone' => '+39 333 000 1116', 'gender' => 'male'],
            ['name' => 'Valentina Rosi', 'username' => 'vale_wellness', 'email' => 'valentina@demo.postgram', 'bio' => 'Wellness and routines.', 'website' => 'https://postgram.demo/valentina', 'is_admin' => false, 'is_verified' => false, 'is_private' => false, 'phone' => '+39 333 000 1117', 'gender' => 'female'],
            ['name' => 'Edoardo Grandi', 'username' => 'edo_cinema', 'email' => 'edoardo@demo.postgram', 'bio' => 'Cinematic launch trailers.', 'website' => 'https://postgram.demo/edoardo', 'is_admin' => false, 'is_verified' => true, 'is_private' => false, 'phone' => '+39 333 000 1118', 'gender' => 'male'],
        ];

        $auto = [];
        $topics = ['travel', 'fashion', 'food', 'tech', 'lifestyle', 'outdoor', 'fitness', 'design'];
        $genders = ['female', 'male'];
        for ($i = 1; $i <= 62; $i++) {
            $topic = $topics[$i % count($topics)];
            $uname = "creator_{$topic}_{$i}";
            $auto[] = [
                'name' => "Creator {$i}",
                'username' => $uname,
                'email' => "{$uname}@demo.postgram",
                'bio' => "Demo {$topic} creator profile.",
                'website' => "https://postgram.demo/{$uname}",
                'is_admin' => false,
                'is_verified' => $i % 4 === 0,
                'is_private' => $i % 7 === 0,
                'phone' => '+39 333 100 ' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'gender' => $genders[$i % 2],
            ];
        }

        return array_merge($base, $auto);
    }
}

