<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class VideoProcessingService
{
    public function isEnabled(): bool
    {
        return SettingsHelper::videoProcessingEnabled();
    }

    public function getDurationSeconds(string $videoPath): ?int
    {
        $duration = $this->getDurationWithFfprobe($videoPath);
        if ($duration !== null) {
            return $duration;
        }

        return $this->getDurationWithGetId3($videoPath);
    }

    public function createThumbnail(string $videoPath, string $relativeOutputPath): ?string
    {
        if (!$this->isEnabled()) {
            return null;
        }

        $width = SettingsHelper::videoThumbnailWidth();
        $second = SettingsHelper::videoThumbnailSecond();

        if ($width <= 0) {
            return null;
        }

        $disk = Storage::disk('public');
        $disk->makeDirectory(dirname($relativeOutputPath));
        $absoluteOutputPath = $disk->path($relativeOutputPath);

        $ffmpeg = $this->ffmpegPath();
        $timestamp = $this->formatSeconds($second);

        $process = new Process([
            $ffmpeg,
            '-y',
            '-ss',
            $timestamp,
            '-i',
            $videoPath,
            '-frames:v',
            '1',
            '-vf',
            'scale=' . $width . ':-2',
            '-q:v',
            '3',
            $absoluteOutputPath,
        ]);
        $process->setTimeout(20);
        $process->run();

        if (!$process->isSuccessful()) {
            Log::warning('FFmpeg thumbnail generation failed: ' . $process->getErrorOutput());
            return null;
        }

        return $disk->exists($relativeOutputPath) ? $relativeOutputPath : null;
    }

    private function getDurationWithFfprobe(string $videoPath): ?int
    {
        if (!$this->isEnabled()) {
            return null;
        }

        $ffprobe = $this->ffprobePath();
        $process = new Process([
            $ffprobe,
            '-v',
            'error',
            '-show_entries',
            'format=duration',
            '-of',
            'default=noprint_wrappers=1:nokey=1',
            $videoPath,
        ]);
        $process->setTimeout(10);
        $process->run();

        if (!$process->isSuccessful()) {
            Log::warning('FFprobe duration check failed: ' . $process->getErrorOutput());
            return null;
        }

        $output = trim($process->getOutput());
        if ($output === '') {
            return null;
        }

        $duration = (float) $output;
        if ($duration <= 0) {
            return null;
        }

        return (int) round($duration);
    }

    private function getDurationWithGetId3(string $videoPath): ?int
    {
        if (!class_exists('\getID3')) {
            return null;
        }

        try {
            $getID3 = new \getID3();
            $fileInfo = $getID3->analyze($videoPath);
            if (isset($fileInfo['playtime_seconds'])) {
                return (int) round($fileInfo['playtime_seconds']);
            }
        } catch (\Throwable $e) {
            Log::warning('getID3 duration check failed: ' . $e->getMessage());
        }

        return null;
    }

    private function ffmpegPath(): string
    {
        $path = trim((string) SettingsHelper::ffmpegPath());
        return $path !== '' ? $path : 'ffmpeg';
    }

    private function ffprobePath(): string
    {
        $path = trim((string) SettingsHelper::ffprobePath());
        return $path !== '' ? $path : 'ffprobe';
    }

    private function formatSeconds(int $seconds): string
    {
        if ($seconds < 0) {
            $seconds = 0;
        }

        return (string) $seconds;
    }
}
