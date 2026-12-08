<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\Notification;
use App\Models\User;
use App\Services\SettingsHelper;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function follow($userId)
    {
        if (!SettingsHelper::followEnabled()) {
            return redirect()->back()->with('error', 'Il follow è disabilitato.');
        }

        $user = User::findOrFail($userId);

        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Non puoi seguire te stesso!');
        }

        $existingFollow = Follow::where('follower_id', auth()->id())
            ->where('following_id', $userId)
            ->first();

        if ($existingFollow) {
            if ($existingFollow->status === 'pending') {
                return redirect()->back()->with('info', 'Hai già una richiesta di follow in sospeso.');
            }
            return redirect()->back()->with('info', 'Segui già questo utente.');
        }

        if ($user->is_private) {
            auth()->user()->following()->attach($userId, ['status' => 'pending']);

            Notification::create([
                'user_id' => $user->id,
                'type' => 'follow_request',
                'from_user_id' => auth()->id(),
                'post_id' => null,
                'message' => auth()->user()->username . ' ha richiesto di seguirti',
                'link' => route('profile.show', auth()->user()->username),
                'is_read' => false,
            ]);

            return redirect()->back()->with('success', 'Richiesta di follow inviata! Attendi l\'approvazione.');
        } else {
            auth()->user()->following()->attach($userId, ['status' => 'accepted']);

            Notification::create([
                'user_id' => $user->id,
                'type' => 'follow',
                'from_user_id' => auth()->id(),
                'post_id' => null,
                'message' => auth()->user()->username . ' ha iniziato a seguirti',
                'is_read' => false,
            ]);

            return redirect()->back()->with('success', 'Ora segui ' . $user->username);
        }
    }

    public function unfollow($userId)
    {
        if (!SettingsHelper::followEnabled()) {
            return redirect()->back()->with('error', 'Il follow è disabilitato.');
        }

        $user = User::findOrFail($userId);

        if (auth()->user()->isFollowing($userId)) {
            auth()->user()->following()->detach($userId);
        }

        return redirect()->back()->with('success', 'Non segui più ' . $user->username);
    }

    public function followers($username)
    {
        $user = User::where('username', $username)->firstOrFail();

        $followers = $user->followers()->paginate(20);

        return view('profile.followers', compact('user', 'followers'));
    }

    public function following($username)
    {
        $user = User::where('username', $username)->firstOrFail();

        $following = $user->following()->paginate(20);

        return view('profile.following', compact('user', 'following'));
    }

    public function acceptFollowRequest($userId)
    {
        $user = User::findOrFail($userId);

        // Find the pending follow request
        $follow = Follow::where('follower_id', $userId)
            ->where('following_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if ($follow) {
            $follow->update(['status' => 'accepted']);

            // Find and delete the follow request notification
            \App\Models\Notification::where('from_user_id', $userId)
                ->where('user_id', auth()->id())
                ->where('type', 'follow_request')
                ->delete();

            // Notify the user who requested to follow
            Notification::create([
                'user_id' => $user->id,
                'type' => 'follow_accepted',
                'from_user_id' => auth()->id(),
                'post_id' => null,
                'message' => auth()->user()->username . ' ha accettato la tua richiesta di follow',
                'link' => route('profile.show', auth()->user()->username),
                'is_read' => false,
            ]);

            return redirect()->back()->with('success', 'Hai accettato la richiesta di follow!');
        }

        return redirect()->back()->with('error', 'Richiesta di follow non trovata.');
    }

    public function rejectFollowRequest($userId)
    {
        $user = User::findOrFail($userId);

        // Find and delete the pending follow request
        $follow = Follow::where('follower_id', $userId)
            ->where('following_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if ($follow) {
            $follow->delete();

            // Find and delete the follow request notification
            \App\Models\Notification::where('from_user_id', $userId)
                ->where('user_id', auth()->id())
                ->where('type', 'follow_request')
                ->delete();

            // Notify the user who requested to follow
            Notification::create([
                'user_id' => $user->id,
                'type' => 'follow_rejected',
                'from_user_id' => auth()->id(),
                'post_id' => null,
                'message' => auth()->user()->username . ' ha rifiutato la tua richiesta di follow',
                'is_read' => false,
            ]);

            return redirect()->back()->with('success', 'Hai rifiutato la richiesta di follow.');
        }

        return redirect()->back()->with('error', 'Richiesta di follow non trovata.');
    }
}
