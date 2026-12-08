<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\ProcessVideosJob;

class ProcessVideos extends Command
{
    protected $signature = 'media:process-videos {--limit=0 : Max items to process}';

    protected $description = 'Retry video processing (duration + thumbnails) for posts and stories';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        ProcessVideosJob::dispatch($limit);
        $this->info('Queued video processing job.');

        return Command::SUCCESS;
    }
}
