<?php

namespace App\Console\Commands;

use App\Models\Story;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ArchiveExpiredStories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stories:archive-expired 
                           {--dry-run : Run without making changes}
                           {--limit=100 : Maximum number of stories to archive}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Archive expired stories and automatically archive stories when they expire';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $limit = (int) $this->option('limit');

        $expiredStories = Story::where('expires_at', '<', now())
            ->where('is_archived', false)
            ->limit($limit)
            ->get();

        $count = $expiredStories->count();

        if ($count === 0) {
            $this->info('No expired stories to archive.');
            return Command::SUCCESS;
        }

        if ($dryRun) {
            $this->info("Dry run: Would archive {$count} expired stories:");
            foreach ($expiredStories->take(10) as $story) {
                $this->line("  - Story #{$story->id} by User #{$story->user_id} (expired: {$story->expires_at})");
            }
            if ($count > 10) {
                $this->line("  ... and " . ($count - 10) . " more");
            }
            return Command::SUCCESS;
        }

        // Archive the expired stories
        $archived = 0;
        foreach ($expiredStories as $story) {
            $story->update(['is_archived' => true]);
            $archived++;
        }

        $this->info("Successfully archived {$archived} expired stories.");

        // Also clean up old archived stories (older than 30 days)
        $this->cleanupOldArchives();

        return Command::SUCCESS;
    }

    /**
     * Cleanup old archived stories
     */
    protected function cleanupOldArchives(): void
    {
        $oldStories = Story::where('is_archived', true)
            ->where('expires_at', '<', now()->subDays(30))
            ->limit(50)
            ->get();

        if ($oldStories->count() > 0) {
            foreach ($oldStories as $story) {
                // Delete associated views
                $story->views()->delete();
                // Delete the story image file if exists
                if ($story->image && \Storage::disk('public')->exists($story->image)) {
                    \Storage::disk('public')->delete($story->image);
                }
                // Delete the story
                $story->delete();
            }
            $this->info("Cleaned up {$oldStories->count()} old archived stories (older than 30 days).");
        }
    }
}
