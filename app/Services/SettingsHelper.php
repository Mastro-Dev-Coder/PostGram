<?php

namespace App\Services;

use App\Models\Setting;

class SettingsHelper
{
    /**
     * Get a setting value with fallback
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }

    /**
     * Check if a boolean setting is enabled
     */
    public static function enabled(string $key): bool
    {
        return Setting::get($key, '0') === '1';
    }

    // ==================== MEDIA SETTINGS ====================

    public static function maxImageSize(): int
    {
        return (int) self::get('media_max_image_size', 10);
    }

    public static function maxVideoSize(): int
    {
        return (int) self::get('media_max_video_size', 100);
    }

    public static function allowedImageFormats(): array
    {
        return explode(',', self::get('media_allowed_images', 'jpg,jpeg,png,gif,webp'));
    }

    public static function allowedVideoFormats(): array
    {
        return explode(',', self::get('media_allowed_videos', 'mp4,mov,avi,webm'));
    }

    public static function storyDuration(): int
    {
        return (int) self::get('media_story_duration', 15);
    }

    public static function carouselLimit(): int
    {
        return (int) self::get('media_carousel_limit', 10);
    }

    public static function compressionEnabled(): bool
    {
        return self::enabled('media_compression_enabled');
    }

    public static function thumbnailSize(): int
    {
        return (int) self::get('media_thumbnail_size', 300);
    }

    public static function videoProcessingEnabled(): bool
    {
        return self::enabled('media_video_processing_enabled');
    }

    public static function ffmpegPath(): string
    {
        return (string) self::get('media_ffmpeg_path', 'ffmpeg');
    }

    public static function ffprobePath(): string
    {
        return (string) self::get('media_ffprobe_path', 'ffprobe');
    }

    public static function videoThumbnailWidth(): int
    {
        return (int) self::get('media_video_thumbnail_width', 640);
    }

    public static function videoThumbnailSecond(): int
    {
        return (int) self::get('media_video_thumbnail_second', 1);
    }

    /**
     * Massima dimensione file in KB (combina immagini e video)
     */
    public static function getMediaMaxFileSize(): int
    {
        return (int) self::get('media_max_file_size', 51200);
    }

    /**
     * Numero massimo di elementi nel carousel
     */
    public static function getMediaMaxCarouselItems(): int
    {
        return (int) self::get('media_max_carousel_items', 30);
    }

    /**
     * Formati consentiti per i media (ritorna array)
     */
    public static function getMediaAllowedFormats(): array
    {
        $formats = self::get('media_allowed_formats', 'jpg,jpeg,png,gif,mp4,mov,m4v,webm');
        return array_map('trim', explode(',', $formats));
    }

    /**
     * Lunghezza massima didascalia post
     */
    public static function getMaxCaptionLength(): int
    {
        return (int) self::get('media_max_caption_length', 2200);
    }

    // ==================== ENGAGEMENT SETTINGS ====================

    public static function likesEnabled(): bool
    {
        return self::enabled('engagement_like_enabled');
    }

    public static function commentsEnabled(): bool
    {
        return self::enabled('engagement_comment_enabled');
    }

    public static function shareEnabled(): bool
    {
        return self::enabled('engagement_share_enabled');
    }

    public static function saveEnabled(): bool
    {
        return self::enabled('engagement_save_enabled');
    }

    public static function dmEnabled(): bool
    {
        return self::enabled('engagement_dm_enabled');
    }

    public static function followEnabled(): bool
    {
        return self::enabled('engagement_follow_enabled');
    }

    public static function storyReplyEnabled(): bool
    {
        return self::enabled('engagement_story_reply_enabled');
    }

    public static function storyReactionEnabled(): bool
    {
        return self::enabled('engagement_story_reaction_enabled');
    }

    // ==================== PROFILE SETTINGS ====================

    public static function allowPrivateAccounts(): bool
    {
        return self::enabled('profile_allow_private');
    }

    public static function showOnlineStatus(): bool
    {
        return self::enabled('profile_show_online');
    }

    public static function showStoriesToNonFollowers(): bool
    {
        return self::enabled('profile_show_stories_to_non_followers');
    }

    public static function showActivityStatus(): bool
    {
        return self::enabled('profile_show_activity_status');
    }

    public static function maxBioLength(): int
    {
        return (int) self::get('profile_max_bio_length', 150);
    }

    public static function maxUsernameLength(): int
    {
        return (int) self::get('profile_max_username_length', 30);
    }

    public static function profileSuggestionsEnabled(): bool
    {
        return self::enabled('profile_suggestions_enabled');
    }

    // ==================== STORIES SETTINGS ====================

    public static function storiesReplyEnabled(): bool
    {
        return self::enabled('stories_reply_enabled');
    }

    public static function storiesLikeEnabled(): bool
    {
        return self::enabled('stories_like_enabled');
    }

    public static function storiesPrivateRequireFollow(): bool
    {
        return self::enabled('stories_private_require_follow');
    }

    public static function storiesMaxReplyLength(): int
    {
        return (int) self::get('stories_max_reply_length', 500);
    }

    public static function storiesReplyImageEnabled(): bool
    {
        return self::enabled('stories_reply_image_enabled');
    }

    // ==================== MODERATION SETTINGS ====================

    public static function autoApprovePosts(): bool
    {
        return self::enabled('moderation_auto_approve_posts');
    }

    public static function reportCooldown(): int
    {
        return (int) self::get('moderation_report_cooldown', 24);
    }

    public static function maxReportsToBan(): int
    {
        return (int) self::get('moderation_max_reports_to_ban', 5);
    }

    public static function autoHideReports(): bool
    {
        return self::enabled('moderation_auto_hide_reports');
    }

    public static function spamDetectionEnabled(): bool
    {
        return self::enabled('moderation_spam_detection');
    }

    public static function blockedWords(): array
    {
        return explode(',', self::get('moderation_block_words', 'spam,scam'));
    }

    // ==================== CACHE SETTINGS ====================

    public static function feedCacheEnabled(): bool
    {
        return self::enabled('cache_feed_enabled');
    }

    public static function feedCacheTtl(): int
    {
        return (int) self::get('cache_feed_ttl', 5);
    }

    public static function profileCacheEnabled(): bool
    {
        return self::enabled('cache_profile_enabled');
    }

    public static function profileCacheTtl(): int
    {
        return (int) self::get('cache_profile_ttl', 10);
    }

    public static function exploreCacheEnabled(): bool
    {
        return self::enabled('cache_explore_enabled');
    }

    public static function imageOptimizationEnabled(): bool
    {
        return self::enabled('image_optimization_enabled');
    }

    // ==================== API SETTINGS ====================

    public static function giphyEnabled(): bool
    {
        return self::enabled('api_giphy_enabled');
    }

    public static function giphyApiKey(): string
    {
        return self::get('api_giphy_key', '');
    }

    public static function tenorEnabled(): bool
    {
        return self::enabled('api_tenor_enabled');
    }

    public static function unsplashEnabled(): bool
    {
        return self::enabled('api_unsplash_enabled');
    }

    public static function cloudinaryEnabled(): bool
    {
        return self::enabled('api_cloudinary_enabled');
    }

    public static function cloudinaryConfig(): array
    {
        return [
            'cloud_name' => self::get('api_cloudinary_name', ''),
            'api_key' => self::get('api_cloudinary_key', ''),
            'api_secret' => self::get('api_cloudinary_secret', ''),
        ];
    }

    /**
     * Validate if content passes moderation
     */
    public static function passesModeration(string $content): bool
    {
        if (!self::spamDetectionEnabled()) {
            return true;
        }

        $blockedWords = self::blockedWords();
        foreach ($blockedWords as $word) {
            $word = trim(strtolower($word));
            if (!empty($word) && stripos(strtolower($content), $word) !== false) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get all settings as a simple array for frontend
     */
    public static function publicSettings(): array
    {
        return [
            'likes_enabled' => self::likesEnabled(),
            'comments_enabled' => self::commentsEnabled(),
            'share_enabled' => self::shareEnabled(),
            'dm_enabled' => self::dmEnabled(),
            'follow_enabled' => self::followEnabled(),
            'story_reply_enabled' => self::storyReplyEnabled(),
            'story_reaction_enabled' => self::storyReactionEnabled(),
            'allow_private_accounts' => self::allowPrivateAccounts(),
            'show_online_status' => self::showOnlineStatus(),
            'show_stories_to_non_followers' => self::showStoriesToNonFollowers(),
            'max_bio_length' => self::maxBioLength(),
            'max_username_length' => self::maxUsernameLength(),
            'giphy_enabled' => self::giphyEnabled(),
            'max_image_size' => self::maxImageSize(),
            'max_video_size' => self::maxVideoSize(),
            'story_duration' => self::storyDuration(),
            'carousel_limit' => self::carouselLimit(),
        ];
    }
}
