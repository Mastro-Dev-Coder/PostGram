<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Report;
use App\Models\Notification;
use App\Models\Advertisement;
use App\Models\Subscription;
use App\Jobs\ProcessPostVideoJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Dashboard admin
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_posts' => Post::count(),
            'total_comments' => Comment::count(),
            'total_reports' => Report::where('status', 'pending')->count(),
            'new_users_today' => User::whereDate('created_at', today())->count(),
            'new_posts_today' => Post::whereDate('created_at', today())->count(),
        ];

        $recent_users = User::latest()->limit(10)->get();
        $recent_posts = Post::with('user')->latest()->limit(10)->get();
        $pending_reports = Report::where('status', 'pending')->with(['reporter', 'reportedUser'])->latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_posts', 'pending_reports'));
    }

    /**
     * Gestione utenti
     */
    public function users(Request $request)
    {
        $query = User::withCount('posts');

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('username', 'like', "%$search%");
            });
        }

        if ($request->has('role') && $request->role !== 'all') {
            $query->where('is_admin', $request->role === 'admin');
        }

        // Filtro per status (verified, unverified, banned, active)
        if ($request->has('status') && $request->status !== 'all') {
            switch ($request->status) {
                case 'verified':
                    $query->whereNotNull('email_verified_at');
                    break;
                case 'unverified':
                    $query->whereNull('email_verified_at');
                    break;
                case 'banned':
                    $query->where('is_banned', true);
                    break;
                case 'active':
                    $query->where('is_banned', false);
                    break;
            }
        }

        $users = $query->latest()->paginate(20);

        // Statistiche per le griglie
        $stats = [
            'total' => User::count(),
            'banned' => User::where('is_banned', true)->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
            'unverified' => User::whereNull('email_verified_at')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Mostra dettagli utente
     */
    public function showUser(User $user)
    {
        $user->load(['posts' => function ($q) {
            $q->latest()->limit(20);
        }, 'followers', 'following']);

        return view('admin.users.show', compact('user'));
    }

    /**
     * Promuovi/dempromuovi admin
     */
    public function toggleAdmin(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Non puoi rimuovere i tuoi privilegi admin.');
        }

        $user->update(['is_admin' => !$user->is_admin]);
        $action = $user->is_admin ? 'promosso ad admin' : 'rimosso da admin';

        return back()->with('success', "Utente $action con successo.");
    }

    /**
     * Modifica utente
     */
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Aggiorna utente
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'is_admin' => 'boolean',
            'is_banned' => 'boolean',
            'is_verified' => 'boolean',
            'is_private' => 'boolean',
            'email_verified' => 'nullable|boolean',
            'badge_title' => 'nullable|string|max:100',
            'is_business' => 'boolean',
        ]);

        $shouldVerifyEmail = $request->boolean('email_verified');
        $emailVerifiedAt = $shouldVerifyEmail ? ($user->email_verified_at ?? now()) : null;

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'is_admin' => $request->is_admin ?? false,
            'is_banned' => $request->is_banned ?? false,
            'is_verified' => $request->is_verified ?? false,
            'is_private' => $request->is_private ?? false,
            'is_business' => $request->is_business ?? false,
            'badge_title' => $request->badge_title,
            'email_verified_at' => $emailVerifiedAt,
        ]);

        return redirect()->route('admin.users')->with('success', 'Utente aggiornato con successo.');
    }

    /**
     * Ban/Unban utente
     */
    public function toggleBan(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Non puoi bannare il tuo account.');
        }

        $isCurrentlyBanned = $user->is_banned;

        $user->update(['is_banned' => !$isCurrentlyBanned]);

        // Invia notifica all'utente
        if (!$isCurrentlyBanned) {
            // Utente bannato
            Notification::create([
                'user_id' => $user->id,
                'type' => 'account_banned',
                'from_user_id' => auth()->id(),
                'post_id' => null,
                'message' => 'Il tuo account è stato bannato dal sito. Se pensi che ci sia un errore, contatta gli amministratori.',
                'link' => route('profile.show', $user->username),
                'is_read' => false,
            ]);
            return back()->with('success', "Utente bannato. Gli è stata inviata una notifica.");
        } else {
            // Utente sbannato
            Notification::create([
                'user_id' => $user->id,
                'type' => 'account_unbanned',
                'from_user_id' => auth()->id(),
                'post_id' => null,
                'message' => 'Il tuo account è stato riattivato. Benvenuto di nuovo!',
                'link' => route('feed'),
                'is_read' => false,
            ]);
            return back()->with('success', "Utente sbannato. Gli è stata inviata una notifica.");
        }
    }

    public function updateBadge(Request $request, User $user)
    {
        $request->validate([
            'badge_title' => 'nullable|string|max:100',
            'is_business' => 'boolean',
        ]);

        $user->update([
            'badge_title' => $request->badge_title,
            'is_business' => $request->boolean('is_business'),
        ]);

        return back()->with('success', 'Badge aggiornato con successo.');
    }

    /**
     * Elimina utente
     */
    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Non puoi eliminare il tuo account.');
        }

        $user->posts()->each(function ($post) {
            if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
                Storage::disk('public')->delete($post->image_path);
            }
            $post->comments()->delete();
            $post->likes()->delete();
            $post->bookmarks()->delete();
            $post->delete();
        });

        $user->stories()->each(function ($story) {
            if ($story->image_path && Storage::disk('public')->exists($story->image_path)) {
                Storage::disk('public')->delete($story->image_path);
            }
            $story->delete();
        });

        $user->likes()->delete();
        $user->comments()->delete();
        $user->sentMessages()->delete();
        $user->receivedMessages()->delete();
        $user->bookmarks()->delete();
        $user->following()->detach();
        $user->followers()->detach();
        $user->notifications()->delete();
        $user->blockedUsers()->detach();
        $user->restrictedUsers()->detach();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Utente eliminato con successo.');
    }

    /**
     * Gestione post
     */
    public function posts(Request $request)
    {
        $query = Post::with('user');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('caption', 'like', "%$search%")
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('username', 'like', "%$search%");
                });
        }

        if ($request->has('type') && $request->type !== 'all') {
            $query->where('image_type', $request->type);
        }

        $posts = $query->latest()->paginate(20);

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Elimina post
     */
    public function destroyPost(Post $post)
    {
        if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
            Storage::disk('public')->delete($post->image_path);
        }

        $post->comments()->delete();
        $post->likes()->delete();
        $post->bookmarks()->delete();
        $post->delete();

        return back()->with('success', 'Post eliminato con successo.');
    }

    public function reprocessPost(Post $post)
    {
        if ($post->image_type !== 'video') {
            return back()->with('error', 'Questo contenuto non è un video.');
        }

        ProcessPostVideoJob::dispatch($post->id, true);

        return back()->with('success', 'Rielaborazione avviata.');
    }

    /**
     * Modifica post
     */
    public function editPost(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Aggiorna post
     */
    public function updatePost(Request $request, Post $post)
    {
        $request->validate([
            'caption' => 'nullable|string|max:2200',
            'image' => 'nullable|image|max:10240',
        ]);

        $data = [
            'caption' => $request->caption,
        ];

        // Gestione upload nuova immagine
        if ($request->hasFile('image')) {
            // Elimina vecchia immagine
            if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
                Storage::disk('public')->delete($post->image_path);
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->storeAs('posts', $filename, 'public');
            $data['image_path'] = 'posts/' . $filename;
            $data['image_type'] = 'image';
        }

        // Gestione eliminazione immagine
        if ($request->has('delete_image') && $request->delete_image === '1') {
            if ($post->image_path && Storage::disk('public')->exists($post->image_path)) {
                Storage::disk('public')->delete($post->image_path);
            }
            $data['image_path'] = null;
            $data['image_type'] = null;
        }

        $post->update($data);

        return redirect()->route('admin.posts')->with('success', 'Post aggiornato con successo.');
    }

    /**
     * Gestione segnalazioni
     */
    public function reports(Request $request)
    {
        $query = Report::with(['reporter', 'reportedUser']);

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(20);

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Rispondi a segnalazione
     */
    public function resolveReport(Request $request, Report $report)
    {
        $request->validate([
            'status' => ['required', 'in:resolved,dismissed'],
            'admin_note' => ['nullable', 'string'],
        ]);

        $oldStatus = $report->status;

        $report->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
            'admin_response' => $request->admin_response,
            'resolved_at' => now(),
            'resolved_by' => auth()->id(),
        ]);

        $this->notifyReporterReportStatus($report, $oldStatus);

        return back()->with('success', 'Segnalazione gestita.');
    }

    /**
     * Notifica all'utente lo stato della sua segnalazione
     */
    private function notifyReporterReportStatus(Report $report, string $oldStatus)
    {
        if ($report->reporter_id && $oldStatus === 'pending') {
            $statusMessage = match ($report->status) {
                'resolved' => 'La tua segnalazione è stata esaminata e il problema è stato risolto.',
                'dismissed' => 'La tua segnalazione è stata esaminata ma non sono state riscontrate violazioni.',
                default => 'Lo stato della tua segnalazione è stato aggiornato.',
            };

            $fullMessage = $statusMessage;
            if ($report->admin_response) {
                $fullMessage .= '\n\nRisposta del moderatore: ' . $report->admin_response;
            }

            Notification::create([
                'user_id' => $report->reporter_id,
                'type' => 'report_status',
                'from_user_id' => auth()->id(),
                'post_id' => null,
                'message' => $fullMessage,
                'link' => route('profile.reports'),
                'is_read' => false,
            ]);

            $report->update(['user_notified_at' => now()]);
        }
    }

    /**
     * Elimina segnalazione
     */
    public function destroyReport(Report $report)
    {
        $report->delete();
        return back()->with('success', 'Segnalazione eliminata.');
    }

    /**
     * Statistiche globali
     */
    public function stats()
    {
        $today = today();
        $lastWeek = now()->subWeek();

        $stats = [
            'users_this_week' => User::whereBetween('created_at', [$lastWeek, now()])->count(),
            'posts_this_week' => Post::whereBetween('created_at', [$lastWeek, now()])->count(),
            'comments_this_week' => Comment::whereBetween('created_at', [$lastWeek, now()])->count(),
            'total_likes' => \App\Models\Like::count(),
            'total_stories' => \App\Models\Story::count(),
        ];

        $topPosts = Post::with('user')
            ->withCount('likes')
            ->orderByDesc('likes_count')
            ->limit(10)
            ->get();

        $activeUsers = User::withCount('posts')
            ->orderByDesc('posts_count')
            ->limit(10)
            ->get();

        return view('admin.stats', compact('stats', 'topPosts', 'activeUsers'));
    }

    /**
     * Impostazioni admin - mostra la pagina con tutte le impostazioni
     */
    public function settings(Request $request)
    {
        $activeGroup = $request->get('group', 'site');
        $search = $request->get('search', '');
        $groups = Setting::getGroups()
            ->reject(fn($group) => in_array($group, ['stories', 'ai'], true))
            ->push('payment')
            ->unique()
            ->values();

        if ($activeGroup === 'stories') {
            $activeGroup = 'site';
        }

        if ($search) {
            $settings = Setting::search($search, $activeGroup !== 'all' ? $activeGroup : null);
        } else {
            $settings = Setting::where('group', $activeGroup)
                ->orderBy('name')
                ->get();
        }

        return view('admin.settings', compact('settings', 'groups', 'activeGroup', 'search'));
    }

    /**
     * Impostazioni IA - pagina dedicata
     */
    public function ai()
    {
        $settings = Setting::where('group', 'ai')
            ->orderBy('name')
            ->get();

        return view('admin.ai', compact('settings'));
    }

    public function ia()
    {
        $settings = Setting::where('group', 'ai')
            ->orderBy('name')
            ->get();

        return view('admin.ia', compact('settings'));
    }

    /**
     * Aggiorna impostazioni con supporto upload immagini
     */
    public function updateSettings(Request $request)
    {
        Setting::clearCache();

        $activeGroup = $request->get('group', 'site');

        $sections = $this->getSettingsSections();
        $groupSections = $sections[$activeGroup] ?? [];

        $imageFields = ['site_logo', 'site_favicon'];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $field . '_' . $file->getClientOriginalName();
                $folder = str_contains($field, 'favicon') ? 'favicons' : 'logos';

                $oldValue = Setting::get($field);
                if ($oldValue && Storage::disk('public')->exists($oldValue)) {
                    Storage::disk('public')->delete($oldValue);
                }

                $file->storeAs($folder, $filename, 'public');
                Setting::set($field, $folder . '/' . $filename);
            }
        }

        $checkboxFields = [];
        foreach ($groupSections as $section) {
            if ($section['type'] === 'checkbox') {
                $checkboxFields[] = $section['key'];
            }
        }

        foreach ($checkboxFields as $checkboxKey) {
            $value = $request->input('settings.' . $checkboxKey, '0');
            Setting::set($checkboxKey, $value);
        }

        foreach ($groupSections as $section) {
            if (in_array($section['type'], ['text', 'email', 'textarea', 'select', 'password'])) {
                $key = $section['key'];
                $value = $request->input('settings.' . $key, '');
                Setting::set($key, $value);
            }
        }

        Setting::clearCache();

        return back()->with('success', 'Impostazioni aggiornate con successo.');
    }

    /**
     * Get settings sections array
     */
    private function getSettingsSections(): array
    {
        return [
            'site' => [
                ['key' => 'site_logo', 'type' => 'image'],
                ['key' => 'site_name', 'type' => 'text'],
                ['key' => 'site_description', 'type' => 'textarea'],
                ['key' => 'site_favicon', 'type' => 'image'],
                ['key' => 'site_keywords', 'type' => 'textarea'],
                ['key' => 'site_maintenance_mode', 'type' => 'checkbox'],
                ['key' => 'site_maintenance_message', 'type' => 'textarea'],
            ],
            'admin' => [
                ['key' => 'admin_email', 'type' => 'email'],
                ['key' => 'admin_notify_new_user', 'type' => 'checkbox'],
                ['key' => 'admin_notify_new_report', 'type' => 'checkbox'],
                ['key' => 'admin_notify_new_post', 'type' => 'checkbox'],
                ['key' => 'admin_notify_new_story', 'type' => 'checkbox'],
                ['key' => 'admin_notify_daily_summary', 'type' => 'checkbox'],
                ['key' => 'admin_notify_weekly_summary', 'type' => 'checkbox'],
                ['key' => 'admin_notify_suspicious_activity', 'type' => 'checkbox'],
                ['key' => 'admin_notify_system_alerts', 'type' => 'checkbox'],
                ['key' => 'admin_summary_day', 'type' => 'select'],
                ['key' => 'admin_summary_time', 'type' => 'text'],
            ],
            'email' => [
                ['key' => 'mail_mailer', 'type' => 'select'],
                ['key' => 'mail_host', 'type' => 'text'],
                ['key' => 'mail_port', 'type' => 'text'],
                ['key' => 'mail_username', 'type' => 'text'],
                ['key' => 'mail_password', 'type' => 'text'],
                ['key' => 'mail_encryption', 'type' => 'select'],
                ['key' => 'mail_from_address', 'type' => 'email'],
                ['key' => 'mail_from_name', 'type' => 'text'],
            ],
            'notifications' => [
                ['key' => 'notifications_push_enabled', 'type' => 'checkbox'],
                ['key' => 'notifications_like', 'type' => 'checkbox'],
                ['key' => 'notifications_comment', 'type' => 'checkbox'],
                ['key' => 'notifications_follow', 'type' => 'checkbox'],
                ['key' => 'notifications_message', 'type' => 'checkbox'],
                ['key' => 'notifications_mention', 'type' => 'checkbox'],
                ['key' => 'notifications_save', 'type' => 'checkbox'],
                ['key' => 'notifications_share', 'type' => 'checkbox'],
            ],
            'security' => [
                ['key' => 'security_max_login_attempts', 'type' => 'text'],
                ['key' => 'security_lockout_minutes', 'type' => 'text'],
                ['key' => 'security_password_min_length', 'type' => 'text'],
                ['key' => 'security_require_uppercase', 'type' => 'checkbox'],
                ['key' => 'security_require_number', 'type' => 'checkbox'],
                ['key' => 'security_require_special', 'type' => 'checkbox'],
                ['key' => 'security_session_timeout', 'type' => 'text'],
                ['key' => 'security_2fa_enabled', 'type' => 'checkbox'],
                ['key' => 'security_captcha_enabled', 'type' => 'checkbox'],
            ],
            'login' => [
                ['key' => 'login_registration_enabled', 'type' => 'checkbox'],
                ['key' => 'login_remember_me', 'type' => 'checkbox'],
                ['key' => 'login_social_google', 'type' => 'checkbox'],
                ['key' => 'login_google_client_id', 'type' => 'text'],
                ['key' => 'login_google_client_secret', 'type' => 'password'],
                ['key' => 'login_google_redirect', 'type' => 'text'],
                ['key' => 'login_social_facebook', 'type' => 'checkbox'],
                ['key' => 'login_facebook_client_id', 'type' => 'text'],
                ['key' => 'login_facebook_client_secret', 'type' => 'password'],
                ['key' => 'login_facebook_redirect', 'type' => 'text'],
                ['key' => 'login_social_apple', 'type' => 'checkbox'],
                ['key' => 'login_apple_client_id', 'type' => 'text'],
                ['key' => 'login_apple_client_secret', 'type' => 'password'],
                ['key' => 'login_apple_redirect', 'type' => 'text'],
                ['key' => 'login_email_verification', 'type' => 'checkbox'],
                ['key' => 'login_max_sessions', 'type' => 'text'],
                ['key' => 'login_force_password_reset', 'type' => 'checkbox'],
                ['key' => 'login_password_reset_days', 'type' => 'text'],
            ],
            'external_apis' => [
                ['key' => 'api_giphy_enabled', 'type' => 'checkbox'],
                ['key' => 'api_giphy_key', 'type' => 'text'],
                ['key' => 'api_giphy_rating', 'type' => 'select'],
                ['key' => 'api_tenor_enabled', 'type' => 'checkbox'],
                ['key' => 'api_tenor_key', 'type' => 'text'],
                ['key' => 'api_unsplash_enabled', 'type' => 'checkbox'],
                ['key' => 'api_unsplash_key', 'type' => 'text'],
                ['key' => 'api_cloudinary_enabled', 'type' => 'checkbox'],
                ['key' => 'api_cloudinary_name', 'type' => 'text'],
                ['key' => 'api_cloudinary_key', 'type' => 'text'],
                ['key' => 'api_cloudinary_secret', 'type' => 'password'],
            ],
            'ai' => [
                ['key' => 'ai_enabled', 'type' => 'checkbox'],
                ['key' => 'ai_provider', 'type' => 'select'],
                ['key' => 'ai_api_key', 'type' => 'password'],
                ['key' => 'ai_base_url', 'type' => 'text'],
                ['key' => 'ai_model', 'type' => 'text'],
                ['key' => 'ai_search_enabled', 'type' => 'checkbox'],
                ['key' => 'ai_moderation_enabled', 'type' => 'checkbox'],
            ],
            'media' => [
                ['key' => 'media_max_image_size', 'type' => 'text'],
                ['key' => 'media_max_video_size', 'type' => 'text'],
                ['key' => 'media_allowed_images', 'type' => 'text'],
                ['key' => 'media_allowed_videos', 'type' => 'text'],
                ['key' => 'media_story_duration', 'type' => 'text'],
                ['key' => 'media_max_carousel_items', 'type' => 'text'],
                ['key' => 'media_compression_enabled', 'type' => 'checkbox'],
                ['key' => 'media_thumbnail_size', 'type' => 'text'],
                ['key' => 'media_video_processing_enabled', 'type' => 'checkbox'],
                ['key' => 'media_ffmpeg_path', 'type' => 'text'],
                ['key' => 'media_ffprobe_path', 'type' => 'text'],
                ['key' => 'media_video_thumbnail_width', 'type' => 'text'],
                ['key' => 'media_video_thumbnail_second', 'type' => 'text'],
            ],
            'engagement' => [
                ['key' => 'engagement_like_enabled', 'type' => 'checkbox'],
                ['key' => 'engagement_comment_enabled', 'type' => 'checkbox'],
                ['key' => 'engagement_share_enabled', 'type' => 'checkbox'],
                ['key' => 'engagement_save_enabled', 'type' => 'checkbox'],
                ['key' => 'engagement_dm_enabled', 'type' => 'checkbox'],
                ['key' => 'engagement_follow_enabled', 'type' => 'checkbox'],
                ['key' => 'engagement_story_reply_enabled', 'type' => 'checkbox'],
                ['key' => 'engagement_story_reaction_enabled', 'type' => 'checkbox'],
            ],
            'profile' => [
                ['key' => 'profile_allow_private', 'type' => 'checkbox'],
                ['key' => 'profile_show_online', 'type' => 'checkbox'],
                ['key' => 'profile_show_stories_to_non_followers', 'type' => 'checkbox'],
                ['key' => 'profile_show_activity_status', 'type' => 'checkbox'],
                ['key' => 'profile_max_bio_length', 'type' => 'text'],
                ['key' => 'profile_max_username_length', 'type' => 'text'],
                ['key' => 'profile_suggestions_enabled', 'type' => 'checkbox'],
            ],
            'moderation' => [
                ['key' => 'moderation_auto_approve_posts', 'type' => 'checkbox'],
                ['key' => 'moderation_report_cooldown', 'type' => 'text'],
                ['key' => 'moderation_max_reports_to_ban', 'type' => 'text'],
                ['key' => 'moderation_auto_hide_reports', 'type' => 'checkbox'],
                ['key' => 'moderation_spam_detection', 'type' => 'checkbox'],
                ['key' => 'moderation_block_words', 'type' => 'textarea'],
            ],
            'cache' => [
                ['key' => 'cache_feed_enabled', 'type' => 'checkbox'],
                ['key' => 'cache_feed_ttl', 'type' => 'text'],
                ['key' => 'cache_profile_enabled', 'type' => 'checkbox'],
                ['key' => 'cache_profile_ttl', 'type' => 'text'],
                ['key' => 'cache_explore_enabled', 'type' => 'checkbox'],
                ['key' => 'image_optimization_enabled', 'type' => 'checkbox'],
            ],
            'payment' => [
                ['key' => 'stripe_sandbox', 'type' => 'checkbox'],
                ['key' => 'stripe_key', 'type' => 'text'],
                ['key' => 'stripe_secret', 'type' => 'password'],
                ['key' => 'stripe_webhook_secret', 'type' => 'password'],
                ['key' => 'stripe_price_premium', 'type' => 'text'],
                ['key' => 'stripe_price_business', 'type' => 'text'],
            ],
        ];
    }

    /**
     * Test email configuration
     */
    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => ['required', 'email'],
        ]);

        $email = $request->test_email;
        $fromAddress = Setting::get('mail_from_address', 'noreply@example.com');
        $fromName = Setting::get('mail_from_name', 'Postgram');
        $mailer = Setting::get('mail_mailer', 'smtp');

        // Configure mail settings from database
        config([
            'mail.default' => $mailer,
            'mail.mailers.' . $mailer => [
                'transport' => $mailer,
                'host' => Setting::get('mail_host', 'smtp.example.com'),
                'port' => Setting::get('mail_port', 587),
                'encryption' => Setting::get('mail_encryption', 'tls'),
                'username' => Setting::get('mail_username'),
                'password' => Setting::get('mail_password'),
                'timeout' => null,
                'auth_mode' => null,
            ],
            'mail.from' => [
                'address' => $fromAddress,
                'name' => $fromName,
            ],
        ]);

        try {
            \Illuminate\Support\Facades\Mail::raw('Questa è una email di test da Postgram. Se stai leggendo questo messaggio, la configurazione email funziona correttamente!', function ($message) use ($email, $fromAddress, $fromName) {
                $message->from($fromAddress, $fromName);
                $message->to($email);
                $message->subject('Test Email - Postgram');
            });

            return back()->with('success', 'Email di test inviata con successo a ' . $email);
        } catch (\Exception $e) {
            return back()->with('error', 'Errore nell\'invio dell\'email: ' . $e->getMessage());
        }
    }

    /**
     * Reset impostazioni ai valori di default
     */
    public function resetSettings(Request $request)
    {
        $activeGroup = $request->get('group', 'site');

        Setting::where('group', $activeGroup)->delete();
        (new \Database\Seeders\SettingSeeder())->run();

        return back()->with('success', 'Impostazioni ripristinate ai valori di default.');
    }

    /**
     * Visualizza messaggi di contatto
     */
    public function contacts()
    {
        // I messaggi di contatto vengono gestiti tramite notifiche
        // Reindirizza alla pagina delle notifiche filtrata per tipo contatto
        $notifications = Notification::where('type', 'contact_form')
            ->with('fromUser')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.contacts.index', compact('notifications'));
    }

    public function advertisements()
    {
        $ads = Advertisement::orderBy('sort_order')->orderByDesc('created_at')->paginate(20);
        return view('admin.advertisements.index', compact('ads'));
    }

    public function editAdvertisement(Advertisement $advertisement)
    {
        return view('admin.advertisements.edit', compact('advertisement'));
    }

    public function storeAdvertisement(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,webp|max:2048',
            'link' => 'nullable|url|max:500',
            'placement' => 'required|in:feed,stories,sidebar',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $data['image'] = $request->file('image')->store('advertisements', 'public');
        $data['is_active'] = $request->boolean('is_active');

        Advertisement::create($data);

        return redirect()->route('admin.advertisements')->with('success', 'Pubblicità creata con successo.');
    }

    public function updateAdvertisement(Request $request, Advertisement $advertisement)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'link' => 'nullable|url|max:500',
            'placement' => 'required|in:feed,stories,sidebar',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('advertisements', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $advertisement->update($data);

        return redirect()->route('admin.advertisements')->with('success', 'Pubblicità aggiornata con successo.');
    }

    public function destroyAdvertisement(Advertisement $advertisement)
    {
        $advertisement->delete();
        return redirect()->route('admin.advertisements')->with('success', 'Pubblicità eliminata.');
    }

    public function subscriptions()
    {
        $subscriptions = Subscription::with('user')->latest()->paginate(20);
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function cancelSubscription(Subscription $subscription)
    {
        $subscription->update(['status' => 'cancelled', 'ends_at' => now()]);
        return back()->with('success', 'Abbonamento cancellato.');
    }
}
