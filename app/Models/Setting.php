<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'value',
        'type',
        'group',
        'options',
        'description',
        'is_editable',
    ];

    protected $casts = [
        'value' => 'string',
        'options' => 'array',
        'is_editable' => 'boolean',
    ];

    /**
     * Cache key for all settings
     */
    const CACHE_KEY = 'app_settings';
    const CACHE_TTL = 3600; // 1 hour

    /**
     * Get setting by key (with cache)
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::getAllSettingsCached();
        return $settings[$key] ?? $default;
    }

    /**
     * Get all settings from cache
     */
    public static function getAllSettingsCached(): array
    {
        if (!static::canUseConfiguredCacheStore()) {
            return static::loadSettingsSafely();
        }

        try {
            return Cache::remember(static::CACHE_KEY, static::CACHE_TTL, function () {
                return static::loadSettingsSafely();
            });
        } catch (\Throwable $e) {
            return static::loadSettingsSafely();
        }
    }

    /**
     * Clear settings cache
     */
    public static function clearCache(): void
    {
        try {
            if (static::canUseConfiguredCacheStore()) {
                Cache::forget(static::CACHE_KEY);
            }
        } catch (\Throwable $e) {
            // Ignore cache failures during installation/bootstrap.
        }
    }

    protected static function loadSettingsSafely(): array
    {
        try {
            if (!Schema::hasTable((new static)->getTable())) {
                return [];
            }

            return static::query()->pluck('value', 'key')->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected static function canUseConfiguredCacheStore(): bool
    {
        try {
            if (config('cache.default') !== 'database') {
                return true;
            }

            $table = config('cache.stores.database.table', 'cache');
            return Schema::hasTable($table);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Set setting by key
     */
    public static function set(string $key, mixed $value): self
    {
        static::clearCache();
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get settings by group
     */
    public static function getGroup(string $group): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('group', $group)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get all groups
     */
    public static function getGroups(): \Illuminate\Support\Collection
    {
        return static::distinct()->pluck('group');
    }

    /**
     * Search settings by key or name
     */
    public static function search(string $query, ?string $group = null): \Illuminate\Database\Eloquent\Collection
    {
        return static::when($group, function ($q) use ($group) {
                $q->where('group', $group);
            })
            ->where(function ($q) use ($query) {
                $q->where('key', 'like', "%{$query}%")
                  ->orWhere('name', 'like', "%{$query}%");
            })
            ->orderBy('group')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get all settings as key-value array (uncached, use getAllSettingsCached for cached version)
     */
    public static function allSettings(): array
    {
        return static::pluck('value', 'key')->toArray();
    }

    /**
     * Boot the model
     */
    protected static function booted(): void
    {
        static::saved(function () {
            static::clearCache();
        });
        
        static::deleted(function () {
            static::clearCache();
        });
    }

    /**
     * Get the type label
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'text' => 'Testo',
            'textarea' => 'Testo lungo',
            'email' => 'Email',
            'boolean' => 'Sì/No',
            'select' => 'Menu a tendina',
            'json' => 'JSON',
            'password' => 'Password',
            'image' => 'Immagine',
            default => 'Testo',
        };
    }

    /**
     * Get the group label
     */
    public function getGroupLabelAttribute(): string
    {
        return match($this->group) {
            'site' => __('ui.admin_tab_site'),
            'general' => __('ui.settings'),
            'admin' => __('ui.admin_tab_admin'),
            'email' => __('ui.admin_tab_email'),
            'notifications' => __('ui.admin_tab_notifications'),
            'security' => __('ui.admin_tab_security'),
            'login' => __('ui.admin_tab_login'),
            'external_apis' => __('ui.admin_tab_external_apis'),
            'ai' => __('ui.admin_tab_ai'),
            'media' => __('ui.admin_tab_media'),
            'engagement' => __('ui.admin_tab_engagement'),
            'profile' => __('ui.admin_tab_profile'),
            'moderation' => __('ui.admin_tab_moderation'),
            'cache' => __('ui.admin_tab_cache'),
            default => __('ui.settings'),
        };
    }
}
