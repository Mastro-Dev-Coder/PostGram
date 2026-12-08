<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\TwoFactorCode;
use App\Models\Comment;
use App\Models\Highlight;
use App\Models\Like;
use App\Models\Notification;
use App\Models\Post;
use App\Models\ProfileVisitor;
use App\Models\Report;
use App\Models\User;
use App\Services\InsightService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show($username)
    {
        $tab = request()->get('tab', 'posts');

        $user = User::where('username', $username)
            ->with(['followers', 'following'])
            ->firstOrFail();

        $isBlocked = false;
        $isBlockedBy = false;

        if (Auth::check()) {
            $isBlocked = Auth::user()->isBlocked($user->id);
            $isBlockedBy = $user->isBlocked(Auth::id());

            if ($isBlockedBy) {
                return view('profile.blocked', compact('user'));
            }

            app(\App\Services\InsightService::class)->trackProfileVisit($user->id, Auth::id());
        }

        // Check if user is banned
        $isBanned = $user->is_banned ?? false;

        $savedPosts = collect();
        if (Auth::check()) {
            $savedPosts = Auth::user()->bookmarks()
                ->with('post')
                ->get();
        }

        $posts = collect();
        $videoPosts = collect();

        if ($tab === 'posts' || $tab === 'video') {
            $postsQuery = $user->posts()->with(['user', 'likes']);

            if ($tab === 'video') {
                $posts = $postsQuery->where('image_type', 'video')->orderBy('created_at', 'desc')->get();
            } else {
                $posts = $postsQuery->orderBy('created_at', 'desc')->get();
            }

            $videoPosts = $user->posts()->where('image_type', 'video')->count();
        }

        $highlights = Highlight::where('user_id', $user->id)
            ->with('stories')
            ->where('is_visible', true)
            ->get();

        $archivedStoriesCount = 0;
        if (Auth::check() && Auth::id() === $user->id) {
            $archivedStoriesCount = Auth::user()->stories()->where('is_archived', true)->count();
        }

        $isFollowing = false;
        $isPrivate = $user->is_private;
        $hasRequested = false;

        if (Auth::check()) {
            $isFollowing = Auth::user()->isFollowing($user->id);
            $hasRequested = $user->followRequests()->where('follower_id', Auth::id())->exists();
        }

        if ($isPrivate && !$isFollowing && Auth::id() !== $user->id) {
            return view('profile.show', compact('user', 'tab', 'posts', 'videoPosts', 'savedPosts', 'isFollowing', 'isPrivate', 'hasRequested', 'highlights', 'isBlocked', 'archivedStoriesCount', 'isBanned'));
        }

        return view('profile.show', compact('user', 'tab', 'posts', 'videoPosts', 'savedPosts', 'isFollowing', 'isPrivate', 'hasRequested', 'highlights', 'isBlocked', 'archivedStoriesCount', 'isBanned'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'bio' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'url', 'max:255'],
            'gender' => ['nullable'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'bio' => $request->bio,
            'website' => $request->website,
            'gender' => $request->gender,
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete('avatars/' . $user->avatar);
            }

            $image = $request->file('avatar');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('avatar', $imageName, 'public');

            $user->update(['avatar' => 'avatar/' . $imageName]);
        }

        return redirect()->route('profile.edit')->with('success', 'Profilo aggiornato!');
    }

    public function settings()
    {
        return view('settings.index');
    }

    public function stats(Request $request)
    {
        $period = (int) $request->get('period', '7');
        $startDate = now()->subDays($period);
        $user = auth()->user();

        $totalPosts = $user->posts()->notArchived()->count();
        $totalFollowers = $user->followers()->count();
        $totalFollowing = $user->following()->count();
        $postIds = $user->posts()->notArchived()->pluck('id');
        $totalLikes = Like::whereIn('post_id', $postIds)->count();
        $totalComments = Comment::whereIn('post_id', $postIds)->count();

        $topPosts = $user->posts()
            ->notArchived()
            ->withCount('likes')
            ->withCount('comments')
            ->orderByDesc('likes_count')
            ->limit(5)
            ->get();

        $dailyData = collect();
        for ($i = $period - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayLikes = Like::whereIn('post_id', $postIds)->whereDate('created_at', $date)->count();
            $dayComments = Comment::whereIn('post_id', $postIds)->whereDate('created_at', $date)->count();
            $visits = ProfileVisitor::where('profile_id', $user->id)->whereDate('visited_at', $date)->count();
            $dailyData->put($date, ['likes' => $dayLikes, 'comments' => $dayComments, 'visits' => $visits]);
        }

        $profileVisitsTotal = ProfileVisitor::where('profile_id', $user->id)->count();
        $profileVisitsPeriod = ProfileVisitor::where('profile_id', $user->id)->where('visited_at', '>=', $startDate)->count();

        $previousStart = now()->subDays($period * 2);
        $prevLikes = Like::whereIn('post_id', $postIds)->whereBetween('created_at', [$previousStart, $startDate])->count();
        $currLikes = Like::whereIn('post_id', $postIds)->whereBetween('created_at', [$startDate, now()])->count();
        $likesChange = $prevLikes > 0 ? round((($currLikes - $prevLikes) / $prevLikes) * 100) : ($currLikes > 0 ? 100 : 0);

        $isPremium = $user->isPremium();

        $visitors = $isPremium
            ? ProfileVisitor::where('profile_id', $user->id)->with('visitor')->latest('visited_at')->limit(50)->get()
            : collect();

        $subscription = $user->activeSubscription;

        return view('stats.index', compact(
            'totalPosts',
            'totalFollowers',
            'totalFollowing',
            'totalLikes',
            'totalComments',
            'topPosts',
            'dailyData',
            'period',
            'likesChange',
            'profileVisitsTotal',
            'profileVisitsPeriod',
            'isPremium',
            'visitors',
            'subscription'
        ));
    }

    public function saved()
    {
        $posts = Auth::user()->bookmarks()
            ->with('post.user')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('profile.saved', compact('posts'));
    }

    public function notifications()
    {
        $type = request()->get('type');

        $query = Auth::user()->notifications()
            ->with(['fromUser', 'post'])
            ->orderBy('created_at', 'desc');

        if ($type && in_array($type, ['like', 'comment', 'follow', 'mention', 'share'])) {
            $query->where('type', $type);
        }

        $notifications = $query->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    // ========== PRIVACY ==========
    public function updatePrivacy(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'is_private' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'is_private' => $request->boolean('is_private'),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Impostazioni privacy aggiornate!');
    }

    // ========== NOTIFICHE ==========
    public function updateNotifications(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'email_notifications' => ['nullable', 'boolean'],
            'like_notifications' => ['nullable', 'boolean'],
            'comment_notifications' => ['nullable', 'boolean'],
            'follow_notifications' => ['nullable', 'boolean'],
            'message_notifications' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'email_notifications' => $request->boolean('email_notifications'),
            'like_notifications' => $request->boolean('like_notifications'),
            'comment_notifications' => $request->boolean('comment_notifications'),
            'follow_notifications' => $request->boolean('follow_notifications'),
            'message_notifications' => $request->boolean('message_notifications'),
        ]);

        return redirect()->route('profile.edit')->with('success', 'Impostazioni notifiche aggiornate!');
    }

    // ========== SICUREZZA ==========
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->route('profile.edit')
                ->withErrors(['current_password' => 'La password attuale non è corretta.'])
                ->with('tab', 'security');
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return redirect()->route('profile.edit')->with('success', 'Password cambiata con successo!')->with('tab', 'security');
    }

    public function toggleTwoFactor(Request $request)
    {
        $user = Auth::user();

        if ($user->two_factor_enabled) {
            $user->update([
                'two_factor_enabled' => false,
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
            ]);
            return redirect()->route('profile.edit')->with('success', 'Autenticazione a due fattori disabilitata!')->with('tab', 'security');
        }

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        $user->update([
            'two_factor_code' => $code,
            'two_factor_expires_at' => $expiresAt,
        ]);

        // Invia email con il codice
        try {
            Mail::to($user->email)->send(new TwoFactorCode($code, $user));
        } catch (\Exception $e) {
            // Se l'email fallisce, continua comunque (l'utente può ricevere il codice in altro modo)
            // Registra l'errore ma non bloccare il processo
            \Illuminate\Support\Facades\Log::warning('Email 2FA fallita: ' . $e->getMessage());
        }

        // Usa redirect con with() che crea flash data
        return redirect()->route('profile.edit', ['tab' => 'security', 'verify_2fa' => '1']);
    }

    public function verifyTwoFactor(Request $request)
    {
        $request->validate([
            'two_factor_code' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();

        // Converte la stringa in oggetto Carbon se necessario
        $expiresAt = $user->two_factor_expires_at;
        if (is_string($expiresAt)) {
            $expiresAt = \Carbon\Carbon::parse($expiresAt);
        }

        if (
            $user->two_factor_code === $request->two_factor_code &&
            $expiresAt->isFuture()
        ) {
            $user->update([
                'two_factor_enabled' => true,
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
            ]);

            return redirect()->route('profile.edit')->with('success', 'Autenticazione a due fattori attivata!')->with('tab', 'security');
        }

        return redirect()->route('profile.edit', ['tab' => 'security', 'verify_2fa' => '1'])
            ->withErrors(['two_factor_code' => 'Codice non valido o scaduto.']);
    }

    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => ['required'],
            'confirm_delete' => ['required', 'accepted'],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return redirect()->route('profile.edit')
                ->withErrors(['password' => 'Password non corretta.'])
                ->with('tab', 'security');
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

        // Delete highlights and pivot table
        $user->highlights()->each(function ($highlight) {
            $highlight->stories()->detach();
            if ($highlight->cover_image && Storage::disk('public')->exists($highlight->cover_image)) {
                Storage::disk('public')->delete($highlight->cover_image);
            }
            $highlight->delete();
        });

        $user->likes()->delete();
        $user->comments()->delete();

        $user->sentMessages()->delete();

        $user->bookmarks()->delete();

        $user->following()->detach();
        $user->followers()->detach();

        $user->notifications()->delete();

        if ($user->avatar) {
            Storage::disk('public')->delete('avatars/' . $user->avatar);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect('/')->with('success', 'Il tuo account è stato eliminato.');
    }

    public function resendTwoFactorCode()
    {
        $user = Auth::user();

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        $user->update([
            'two_factor_code' => $code,
            'two_factor_expires_at' => $expiresAt,
        ]);

        // Invia email con il nuovo codice
        Mail::to($user->email)->send(new TwoFactorCode($code, $user));

        return redirect()->route('profile.edit', ['tab' => 'security', 'verify_2fa' => '1'])
            ->with('success', 'Nuovo codice inviato!');
    }

    public function cancelTwoFactor()
    {
        $user = Auth::user();

        // Cancella il codice e non attiva il 2FA
        $user->update([
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Attivazione 2FA annullata.')
            ->with('tab', 'security');
    }

    // ========== USER ACTIONS ==========
    public function blockUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Non puoi bloccare te stesso.');
        }

        $blocker = Auth::user();

        if ($blocker->blockedUsers()->where('blocked_id', $user->id)->exists()) {
            // Rimuovi blocco
            $blocker->blockedUsers()->detach($user->id);
            return back()->with('success', 'Utente sbloccato.');
        } else {
            // Rimuovi follow prima di bloccare
            $blocker->following()->detach($user->id);
            $user->followers()->detach($blocker->id);

            // Blocca l'utente
            $blocker->blockedUsers()->attach($user->id);
            return back()->with('success', 'Utente bloccato.');
        }
    }

    public function restrictUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Non puoi limitare te stesso.');
        }

        $blocker = Auth::user();

        if ($blocker->restrictedUsers()->where('restricted_user_id', $user->id)->exists()) {
            $blocker->restrictedUsers()->detach($user->id);
            return back()->with('success', 'Restrizione rimossa.');
        } else {
            $blocker->restrictedUsers()->attach($user->id);
            return back()->with('success', 'Restrizioni applicate.');
        }
    }

    /**
     * Segnala un utente
     */
    public function reportUser(Request $request, User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Non puoi segnalare te stesso.');
        }

        $reason = $request->get('report_reason', '');
        $customReason = $request->get('report_custom_reason', '');
        $fullReason = $reason . ($customReason ? '. Dettagli: ' . $customReason : '');

        $report = Report::create([
            'reporter_id' => Auth::id(),
            'reported_user_id' => $user->id,
            'reason' => $fullReason ?: 'Segnalazione generica',
            'custom_message' => $request->get('report_details', ''),
            'status' => Report::STATUS_PENDING
        ]);

        // Notifica agli amministratori
        $this->notifyAdminsNewReport($report);

        return back()->with('success', 'Segnalazione inviata. Grazie per la segnalazione.');
    }

    /**
     * Notifica agli amministratori una nuova segnalazione
     */
    private function notifyAdminsNewReport(Report $report)
    {
        $admins = User::where('is_admin', true)->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'admin_new_report',
                'from_user_id' => Auth::id(),
                'post_id' => null,
                'message' => 'Nuova segnalazione da ' . (Auth::user()->username ?? Auth::user()->name) . ' per ' . ($report->reportedUser->username ?? $report->reportedUser->name),
                'link' => route('admin.reports'),
                'is_read' => false,
            ]);
        }
    }

    /**
     * Nascondi storia per un utente specifico
     */
    public function hideStory(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Non puoi nascondere la tua storia a te stesso.');
        }

        $authUser = Auth::user();

        if ($authUser->hiddenStories()->where('hidden_user_id', $user->id)->exists()) {
            $authUser->hiddenStories()->detach($user->id);
            return back()->with('success', 'La storia sarà di nuovo visibile per questo utente.');
        } else {
            $authUser->hiddenStories()->attach($user->id);
            return back()->with('success', 'La tua storia è ora nascosta per questo utente.');
        }
    }

    /**
     * Visualizza informazioni account
     */
    public function userInfo($username)
    {
        $user = User::where('username', $username)
            ->firstOrFail();

        $joinDate = $user->created_at->format('d F Y');

        return view('profile.user-info', compact('user', 'joinDate'));
    }

    /**
     * Mostra il QR code del profilo
     */
    public function qrCode($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $profileUrl = route('profile.show', $user->username);

        return view('profile.qrcode', compact('user', 'profileUrl'));
    }

    /**
     * Mostra l'archivio dei post archiviati
     */
    public function archive()
    {
        \App\Models\Story::archiveExpired();

        $archivedStories = auth()->user()
            ->stories()
            ->where(function ($query) {
                $query->where('is_archived', true)
                    ->orWhere('expires_at', '<=', now());
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $archivedPosts = auth()->user()->posts()
            ->archived()
            ->with(['user', 'likes'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('archive.index', compact('archivedPosts', 'archivedStories'));
    }

    /**
     * Mostra le segnalazioni inviate dall'utente
     */
    public function myReports()
    {
        $reports = auth()->user()
            ->reports()
            ->with(['reportedUser'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('profile.reports', compact('reports'));
    }
}
