<?php

namespace App\Jobs;

use App\Models\Post;
use App\Models\Story;
use App\Services\SettingsHelper;
use App\Services\VideoProcessingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProcessVideosJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600;

    public int $tries = 2;

    public function __construct(private int $limit = 0)
    {
    }

    public function handle(VideoProcessingService $videoProcessor): void
    {
        if (!SettingsHelper::videoProcessingEnabled()) {
            return;
        }

        $processed = 0;

        if (Schema::hasColumn('posts', 'video_thumbnail')) {
            $processed += $this->processPosts($videoProcessor, $this->limit);
        }
        if (Schema::hasColumn('stories', 'video_thumbnail') && Schema::hasColumn('stories', 'video_duration')) {
            $remaining = $this->limit > 0 ? max(0, $this->limit - $processed) : 0;
            $processed += $this->processStories($videoProcessor, $remaining);
        }
    }

    private function processPosts(VideoProcessingService $videoProcessor, int $limit): int
    {
        $count = 0;
        $query = Post::query()
            ->where('image_type', 'video')
            ->where(function ($q) {
                $q->whereNull('video_duration')
                    ->orWhereNull('video_thumbnail');
            })
            ->orderBy('id');

        if ($limit > 0) {
            $query->limit($limit);
        }

        $query->chunkById(50, function ($posts) use (&$count, $videoProcessor, $limit) {
            foreach ($posts as $post) {
                if ($limit > 0 && $count >= $limit) {
                    break;
                }

                $videoPath = $post->image_path;
                if (!$videoPath || !Storage::disk('public')->exists($videoPath)) {
                    continue;
                }

                $absolutePath = Storage::disk('public')->path($videoPath);
                $updates = [];

                if (empty($post->video_duration)) {
                    $duration = $videoProcessor->getDurationSeconds($absolutePath);
                    if ($duration !== null) {
                        $updates['video_duration'] = $duration;
                    }
                }

                if (empty($post->video_thumbnail)) {
                    $filename = pathinfo($videoPath, PATHINFO_FILENAME) . '.jpg';
                    $thumb = $videoProcessor->createThumbnail($absolutePath, 'video_thumbs/posts/' . $filename);
                    if ($thumb) {
                        $updates['video_thumbnail'] = $thumb;
                    }
                }

                if (!empty($updates)) {
                    $post->update($updates);
                    $count++;
                }
            }
        });

        return $count;
    }

    private function processStories(VideoProcessingService $videoProcessor, int $limit): int
    {
        $count = 0;
        $query = Story::query()
            ->where('media_type', 'video')
            ->where(function ($q) {
                $q->whereNull('video_duration')
                    ->orWhereNull('video_thumbnail');
            })
            ->orderBy('id');

        if ($limit > 0) {
            $query->limit($limit);
        }

        $query->chunkById(50, function ($stories) use (&$count, $videoProcessor, $limit) {
            foreach ($stories as $story) {
                if ($limit > 0 && $count >= $limit) {
                    break;
                }

                $videoPath = $story->video;
                if (!$videoPath || !Storage::disk('public')->exists($videoPath)) {
                    continue;
                }

                $absolutePath = Storage::disk('public')->path($videoPath);
                $updates = [];

                if (empty($story->video_duration)) {
                    $duration = $videoProcessor->getDurationSeconds($absolutePath);
                    if ($duration !== null) {
                        $updates['video_duration'] = $duration;
                    }
                }

                if (empty($story->video_thumbnail)) {
                    $filename = pathinfo($videoPath, PATHINFO_FILENAME) . '.jpg';
                    $thumb = $videoProcessor->createThumbnail($absolutePath, 'video_thumbs/stories/' . $filename);
                    if ($thumb) {
                        $updates['video_thumbnail'] = $thumb;
                    }
                }

                if (!empty($updates)) {
                    $story->update($updates);
                    $count++;
                }
            }
        });

        return $count;
    }
}
