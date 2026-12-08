<?php

namespace App\Jobs;

use App\Models\Post;
use App\Services\SettingsHelper;
use App\Services\VideoProcessingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ProcessPostVideoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;

    public int $tries = 2;

    public function __construct(private int $postId, private bool $force = false)
    {
    }

    public function handle(VideoProcessingService $videoProcessor): void
    {
        if (!SettingsHelper::videoProcessingEnabled()) {
            return;
        }

        $post = Post::find($this->postId);
        if (!$post || $post->image_type !== 'video') {
            return;
        }

        if (!$post->image_path || !Storage::disk('public')->exists($post->image_path)) {
            return;
        }

        $absolutePath = Storage::disk('public')->path($post->image_path);
        $updates = [];

        if ($this->force || empty($post->video_duration)) {
            $duration = $videoProcessor->getDurationSeconds($absolutePath);
            if ($duration !== null) {
                $updates['video_duration'] = $duration;
            }
        }

        if ($this->force || empty($post->video_thumbnail)) {
            $filename = pathinfo($post->image_path, PATHINFO_FILENAME) . '.jpg';
            $thumb = $videoProcessor->createThumbnail($absolutePath, 'video_thumbs/posts/' . $filename);
            if ($thumb) {
                $updates['video_thumbnail'] = $thumb;
            }
        }

        if (!empty($updates)) {
            $post->update($updates);
        }
    }
}
