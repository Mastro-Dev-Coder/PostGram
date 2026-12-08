<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\GifController;
use App\Http\Controllers\HighlightController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReelsController;
use App\Http\Controllers\PostTagController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\StoryInteractiveController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\AudioTrackController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\StoryInteractionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage / Feed
Route::get('/', [GeneralController::class, 'home'])->name('home');

// Ban Page (accessible without auth)
Route::get('/banned', [GeneralController::class, 'banned'])->name('banned');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Password Reset Routes
    Route::get('/forgot-password', [PasswordController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'resetPassword'])->name('password.update');

    // Social Login Routes
    Route::get('/auth/{provider}', [AuthController::class, 'redirectToSocial'])->name('social.login');
    Route::get('/auth/{provider}/callback', [AuthController::class, 'handleSocialCallback'])->name('social.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Feed Route
Route::get('/feed', [PostController::class, 'index'])->name('feed')->middleware(['auth', 'banned']);

// API route per scroll infinito
Route::get('/api/posts/load-more', [PostController::class, 'loadMore'])->name('posts.load-more')->middleware('auth');

// GIF API Routes
Route::prefix('api/gif')->middleware('auth')->group(function () {
    Route::get('/search', [GifController::class, 'search'])->name('gif.search');
    Route::get('/trending', [GifController::class, 'trending'])->name('gif.trending');
    Route::get('/random', [GifController::class, 'random'])->name('gif.random');
    Route::get('/{id}', [GifController::class, 'show'])->name('gif.show');
});

// Settings API Routes
Route::prefix('api/settings')->middleware('auth')->group(function () {
    Route::get('/public', [SettingsController::class, 'publicSettings'])->name('settings.public');
    Route::get('/giphy-status', [SettingsController::class, 'giphyStatus'])->name('settings.giphy');
});

// Stories Routes
Route::prefix('stories')->middleware(['auth', 'banned'])->group(function () {
    Route::get('/', [StoryController::class, 'index'])->name('stories.index');
    Route::get('/create', [StoryController::class, 'create'])->name('stories.create');
    Route::get('/create/simple', [StoryController::class, 'createSimple'])->name('stories.create.simple');
    Route::post('/store', [StoryController::class, 'store'])->name('stories.store');
    Route::get('/musicbrainz/recordings', [StoryController::class, 'searchMusicRecordings'])->name('stories.music.recordings');
    Route::get('/musicbrainz/artists', [StoryController::class, 'searchMusicArtists'])->name('stories.music.artists');
    Route::get('/music/preview', [StoryController::class, 'fetchMusicPreview'])->name('stories.music.preview');
    Route::delete('/{story}/destroy', [StoryController::class, 'destroy'])->name('stories.destroy');
    Route::post('/notes/store', [NoteController::class, 'store'])->name('notes.store');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
    Route::post('/{story}/view', function (\App\Models\Story $story) {
        if (!$story->isVisibleTo(auth()->id())) {
            abort(403);
        }
        $story->markAsViewed(auth()->id());
        return response()->json(['success' => true]);
    })->name('stories.view');

    // Archived Stories Routes
    Route::get('/archived', [StoryController::class, 'archived'])->name('stories.archived');
    Route::post('/{story}/archive', [StoryController::class, 'archive'])->name('stories.archive');
    Route::post('/{story}/republish', [StoryController::class, 'republish'])->name('stories.republish');

    // Highlight Routes
    Route::get('/highlights', [HighlightController::class, 'index'])->name('highlights.index');
    Route::get('/highlights/create', [HighlightController::class, 'create'])->name('highlights.create');
    Route::get('/highlights/{highlight}/edit', [HighlightController::class, 'edit'])->name('highlights.edit');
    Route::put('/highlights/{highlight}', [HighlightController::class, 'update'])->name('highlights.update');
    Route::get('/highlights/{highlight}', [HighlightController::class, 'show'])->name('highlights.show');
    Route::post('/highlights/store', [HighlightController::class, 'store'])->name('highlights.store');
    Route::post('/highlights/add-story', [HighlightController::class, 'addStory'])->name('highlights.add-story');
    Route::post('/highlights/{highlight}/update-stories', [HighlightController::class, 'updateStories'])->name('highlights.update-stories');
    Route::post('/highlights/{highlight}/remove-story', [HighlightController::class, 'removeStory'])->name('highlights.remove-story');
    Route::delete('/highlights/{highlight}', [HighlightController::class, 'destroy'])->name('highlights.destroy');
    Route::post('/highlights/{highlight}/toggle-visibility', [HighlightController::class, 'toggleVisibility'])->name('highlights.toggle-visibility');

    // Story Interactions Routes
    Route::post('/{story}/reply', [StoryInteractionController::class, 'reply'])->name('stories.reply');
    Route::post('/{story}/like', [StoryInteractionController::class, 'like'])->name('stories.like');
    Route::delete('/{story}/replies/{reply}', [StoryInteractionController::class, 'deleteReply'])->name('stories.replies.delete');
    Route::get('/{story}/replies', [StoryInteractionController::class, 'getReplies'])->name('stories.replies');
    Route::get('/{story}/viewers', [StoryInteractionController::class, 'getViewers'])->name('stories.viewers');
    Route::get('/{story}/remix', [StoryController::class, 'remix'])->name('stories.remix');
    Route::post('/{story}/remix/store', [StoryController::class, 'storeRemix'])->name('stories.remix.store');
});

// Explore Route
Route::get('/explore', [GeneralController::class, 'explore'])->name('explore');

Route::get('/explore/search', [GeneralController::class, 'exploreSearch'])->name('explore.search');

Route::get('/api/explore/load-more', [GeneralController::class, 'exploreLoadMore'])->name('explore.load-more');

// Contact Routes
Route::get('/contact', [GeneralController::class, 'contact'])->name('contact');
Route::post('/contact', [GeneralController::class, 'sendContact'])->name('contact.send');

// Search Route
Route::middleware('auth')->get('/search', [\App\Http\Controllers\SearchController::class, 'index'])->name('search.index');

// Hashtag Route
Route::get('/hashtag/{slug}', [GeneralController::class, 'hashtag'])->name('hashtag.show');

// Messages Routes
Route::prefix('messages')->middleware('auth')->group(function () {
    Route::get('/', [MessageController::class, 'index'])->name('messages');
    Route::get('/{userId}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/{userId}/send', [MessageController::class, 'send'])->name('messages.send');
});

// Profile Routes
Route::middleware(['auth', 'banned'])->group(function () {
    // Routes specifiche PRIMA dei parametri
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('profile/saved', [ProfileController::class, 'saved'])->name('profile.saved');
    Route::put('profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Privacy
    Route::put('profile/privacy/update', [ProfileController::class, 'updatePrivacy'])->name('profile.privacy.update');

    // Reports
    Route::get('/profile/reports', [ProfileController::class, 'myReports'])->name('profile.reports');

    // Notifications
    Route::put('profile/notifications/update', [ProfileController::class, 'updateNotifications'])->name('profile.notifications.update');

    // Security
    Route::put('profile/password/update', [ProfileController::class, 'changePassword'])->name('profile.password.update');
    Route::put('profile/two-factor/toggle', [ProfileController::class, 'toggleTwoFactor'])->name('profile.two-factor.toggle');
    Route::post('profile/two-factor/verify', [ProfileController::class, 'verifyTwoFactor'])->name('profile.two-factor.verify');
    Route::get('profile/two-factor/resend', [ProfileController::class, 'resendTwoFactorCode'])->name('profile.two-factor.resend');
    Route::put('profile/two-factor/cancel', [ProfileController::class, 'cancelTwoFactor'])->name('profile.two-factor.cancel');
    Route::delete('profile/delete', [ProfileController::class, 'deleteAccount'])->name('profile.delete');

    // Routes con parametri DOPO
    Route::get('profile/{username}', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/{username}/followers', [FollowController::class, 'followers'])->name('profile.followers');
    Route::get('profile/{username}/following', [FollowController::class, 'following'])->name('profile.following');
});

// Post Routes
    Route::prefix('posts')->middleware(['auth', 'banned'])->group(function () {
        Route::get('/create', [PostController::class, 'create'])->name('posts.create');
        Route::post('/store', [PostController::class, 'store'])->name('posts.store');
        Route::get('/{post}', [PostController::class, 'show'])->name('posts.show');
        Route::get('/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
        Route::put('/{post}/update', [PostController::class, 'update'])->name('posts.update');
        Route::delete('/{post}/destroy', [PostController::class, 'destroy'])->name('posts.destroy');
        Route::patch('/{post}/toggle-archive', [PostController::class, 'toggleArchive'])->name('posts.toggleArchive');
        Route::post('/{post}/report', [PostController::class, 'report'])->name('posts.report');
        Route::post('/{post}/reprocess', [PostController::class, 'reprocessVideo'])->name('posts.reprocess');
    });

// Reels Routes
Route::prefix('reels')->middleware(['auth', 'banned'])->group(function () {
    Route::get('/', [ReelsController::class, 'index'])->name('reels.index');
    Route::get('/create', [ReelsController::class, 'create'])->name('reels.create');
    Route::post('/store', [ReelsController::class, 'store'])->name('reels.store');
    Route::get('/{post}', [ReelsController::class, 'show'])->name('reels.show');
    Route::delete('/{post}/destroy', [ReelsController::class, 'destroy'])->name('reels.destroy');
    Route::post('/{post}/report', [PostController::class, 'report'])->name('reels.report');

    // Reel Comments Routes
    Route::post('/{post}/comments/store', [CommentController::class, 'store'])->name('reels.comments.store');
    Route::delete('/{post}/comments/{comment}/destroy', [CommentController::class, 'destroy'])->name('reels.comments.destroy');
});

// API route per scroll infinito reels
Route::get('/api/reels/load-more', [ReelsController::class, 'loadMore'])->name('reels.load-more')->middleware('auth');

// Like Routes
Route::prefix('posts/{post}/like')->middleware(['auth', 'banned'])->group(function () {
    Route::post('/', [LikeController::class, 'store'])->name('likes.store');
    Route::delete('/', [LikeController::class, 'destroy'])->name('likes.destroy');
    Route::post('/toggle', [LikeController::class, 'toggle'])->name('likes.toggle');
});

// Comment Routes
Route::prefix('posts/{post}/comments')->middleware(['auth', 'banned'])->group(function () {
    Route::post('/store', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/{comment}/destroy', [CommentController::class, 'destroy'])->name('comments.destroy');
});

// Bookmark Routes
Route::prefix('posts/{post}/bookmark')->middleware('auth')->group(function () {
    Route::post('/', [BookmarkController::class, 'store'])->name('bookmarks.store');
    Route::delete('/', [BookmarkController::class, 'destroy'])->name('bookmarks.destroy');
    Route::post('/toggle', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
});

// Share Routes
Route::prefix('share/{post}')->middleware('auth')->group(function () {
    Route::post('/', [ShareController::class, 'send'])->name('share.send');
});

// Saved
Route::middleware('auth')->get('/saved', [ProfileController::class, 'saved'])->name('saved');

// Notifications
Route::middleware('auth')->get('/notifications', [ProfileController::class, 'notifications'])->name('notifications');

// Stats
Route::middleware('auth')->get('stats/', [ProfileController::class, 'stats'])->name('stats');

// Settings
Route::middleware('auth')->get('/settings', [GeneralController::class, 'settings'])->name('settings');

// Archive
Route::middleware('auth')->get('/archive', [ProfileController::class, 'archive'])->name('archive.index');

// Follow Routes
Route::prefix('follow')->middleware('auth')->group(function () {
    Route::post('/{user}', [FollowController::class, 'follow'])->name('follow.store');
    Route::delete('/{user}', [FollowController::class, 'unfollow'])->name('follow.destroy');
    Route::post('/{user}/accept', [FollowController::class, 'acceptFollowRequest'])->name('follow.accept');
    Route::delete('/{user}/reject', [FollowController::class, 'rejectFollowRequest'])->name('follow.reject');
});

// User Action Routes (Block, Restrict, Report, Hide Story)
Route::prefix('users')->middleware('auth')->group(function () {
    Route::post('/{user}/block', [ProfileController::class, 'blockUser'])->name('users.block');
    Route::post('/{user}/restrict', [ProfileController::class, 'restrictUser'])->name('users.restrict');
    Route::post('/{user}/report', [ProfileController::class, 'reportUser'])->name('users.report');
    Route::post('/{user}/hide-story', [ProfileController::class, 'hideStory'])->name('users.hide-story');
    Route::get('/{username}/info', [ProfileController::class, 'userInfo'])->name('users.info');
    Route::get('/{user}/qrcode', [ProfileController::class, 'qrCode'])->name('profile.qrcode');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin', 'demo'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Users Management
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::put('/users/{user}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('admin.users.show');
    Route::post('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('admin.users.toggleAdmin');
    Route::post('/users/{user}/toggle-ban', [AdminController::class, 'toggleBan'])->name('admin.users.toggleBan');
    Route::delete('/users/{user}/destroy', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    // Posts Management
    Route::get('/posts', [AdminController::class, 'posts'])->name('admin.posts');
    Route::get('/posts/{post}/edit', [AdminController::class, 'editPost'])->name('admin.posts.edit');
    Route::put('/posts/{post}/update', [AdminController::class, 'updatePost'])->name('admin.posts.update');
    Route::delete('/posts/{post}/destroy', [AdminController::class, 'destroyPost'])->name('admin.posts.destroy');
    Route::post('/posts/{post}/reprocess', [AdminController::class, 'reprocessPost'])->name('admin.posts.reprocess');

    // Reports Management
    Route::get('/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::patch('/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('admin.reports.resolve');
    Route::delete('/reports/{report}/destroy', [AdminController::class, 'destroyReport'])->name('admin.reports.destroy');

    // Contacts Management
    Route::get('/contacts', [AdminController::class, 'contacts'])->name('admin.contacts');

    // Stats & Settings
    Route::get('/stats', [AdminController::class, 'stats'])->name('admin.stats');
    Route::get('/ai', function () {
        return redirect()->route('admin.ia');
    })->name('admin.ai');
    Route::get('/ia', [AdminController::class, 'ia'])->name('admin.ia');
    Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    Route::put('/settings/reset', [AdminController::class, 'resetSettings'])->name('admin.settings.reset');
    Route::post('/settings/test-email', [AdminController::class, 'testEmail'])->name('admin.settings.test-email');

    // Advertisements Management
    Route::get('/advertisements', [AdminController::class, 'advertisements'])->name('admin.advertisements');
    Route::get('/advertisements/{advertisement}/edit', [AdminController::class, 'editAdvertisement'])->name('admin.advertisements.edit');
    Route::post('/advertisements', [AdminController::class, 'storeAdvertisement'])->name('admin.advertisements.store');
    Route::put('/advertisements/{advertisement}', [AdminController::class, 'updateAdvertisement'])->name('admin.advertisements.update');
    Route::delete('/advertisements/{advertisement}', [AdminController::class, 'destroyAdvertisement'])->name('admin.advertisements.destroy');

    // Badge Management
    Route::post('/users/{user}/badge', [AdminController::class, 'updateBadge'])->name('admin.users.badge');

    // Subscriptions Management
    Route::get('/subscriptions', [AdminController::class, 'subscriptions'])->name('admin.subscriptions');
    Route::post('/subscriptions/{subscription}/cancel', [AdminController::class, 'cancelSubscription'])->name('admin.subscriptions.cancel');
});

// Tag People Routes
Route::prefix('posts/{post}/tags')->middleware('auth')->group(function () {
    Route::post('/', [PostTagController::class, 'store'])->name('posts.tags.store');
    Route::delete('/{tag}', [PostTagController::class, 'destroy'])->name('posts.tags.destroy');
});
Route::get('/api/users/search', [PostTagController::class, 'search'])->name('users.search')->middleware('auth');

// Location Routes
Route::prefix('locations')->group(function () {
    Route::get('/search', [LocationController::class, 'search'])->name('locations.search');
    Route::post('/', [LocationController::class, 'store'])->name('locations.store');
    Route::get('/{slug}', [LocationController::class, 'show'])->name('locations.show');
});

// Collections Routes
Route::prefix('collections')->middleware('auth')->group(function () {
    Route::get('/', [CollectionController::class, 'index'])->name('collections.index');
    Route::post('/', [CollectionController::class, 'store'])->name('collections.store');
    Route::get('/{collection}', [CollectionController::class, 'show'])->name('collections.show');
    Route::put('/{collection}', [CollectionController::class, 'update'])->name('collections.update');
    Route::delete('/{collection}', [CollectionController::class, 'destroy'])->name('collections.destroy');
    Route::post('/add-post/{post}', [CollectionController::class, 'addPost'])->name('collections.add-post');
    Route::post('/{collection}/remove-post/{post}', [CollectionController::class, 'removePost'])->name('collections.remove-post');
});

// Story Interactive Routes (inside stories prefix)
Route::middleware('auth')->group(function () {
    Route::post('/stories/{story}/poll', [StoryInteractiveController::class, 'storePoll'])->name('stories.poll.store');
    Route::post('/stories/{story}/poll/vote', [StoryInteractiveController::class, 'votePoll'])->name('stories.poll.vote');
    Route::get('/stories/{story}/poll/results', [StoryInteractiveController::class, 'pollResults'])->name('stories.poll.results');
    Route::post('/stories/{story}/quiz', [StoryInteractiveController::class, 'storeQuiz'])->name('stories.quiz.store');
    Route::post('/stories/{story}/quiz/answer', [StoryInteractiveController::class, 'answerQuiz'])->name('stories.quiz.answer');
    Route::get('/stories/{story}/quiz/results', [StoryInteractiveController::class, 'quizResults'])->name('stories.quiz.results');
    Route::post('/stories/{story}/countdown', [StoryInteractiveController::class, 'storeCountdown'])->name('stories.countdown.store');
    Route::get('/stories/{story}/countdown/status', [StoryInteractiveController::class, 'countdownStatus'])->name('stories.countdown.status');
});

// Subscriptions Routes
Route::prefix('subscriptions')->middleware('auth')->group(function () {
    Route::get('/', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::post('/subscribe', [\App\Http\Controllers\SubscriptionController::class, 'subscribe'])->name('subscriptions.subscribe');
    Route::get('/success', [\App\Http\Controllers\SubscriptionController::class, 'success'])->name('subscriptions.success');
    Route::post('/cancel', [\App\Http\Controllers\SubscriptionController::class, 'cancel'])->name('subscriptions.cancel');
});

// Stripe Webhook (no CSRF, no auth)
Route::post('/stripe/webhook', [\App\Http\Controllers\StripeWebhookController::class, 'handleWebhook'])->name('stripe.webhook')->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

// Audio Tracks Routes
Route::prefix('audio')->group(function () {
    Route::get('/', [AudioTrackController::class, 'index'])->name('audio.index');
    Route::get('/search', [AudioTrackController::class, 'search'])->name('audio.search');
    Route::get('/trending', [AudioTrackController::class, 'trending'])->name('audio.trending');
    Route::get('/{audioTrack}', [AudioTrackController::class, 'show'])->name('audio.show');
});

Route::fallback(function () {
    return view('errors.404');
});

// Language Routes
Route::get('/language/{locale}', [GeneralController::class, 'switchLanguage'])->name('language.switch');

// Installer Routes (accessible before installation)
Route::get('/install', [InstallerController::class, 'index'])->name('installer.index');
Route::get('/install/{step}', [InstallerController::class, 'step'])
    ->whereIn('step', ['requirements', 'license', 'database', 'site', 'admin', 'install'])
    ->name('installer.step');
Route::post('/install/step', [InstallerController::class, 'postStep'])->name('installer.post-step');
Route::post('/install/test-database', [InstallerController::class, 'testDatabase'])->name('installer.test-database');
Route::post('/install/run', [InstallerController::class, 'install'])->name('installer.install');
Route::get('/install/complete', [InstallerController::class, 'complete'])->name('installer.complete');

// Check if installed (for JS)
Route::get('/install/status', [InstallerController::class, 'status'])->name('installer.status');
