<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    /**
     * Crea una notifica
     */
    public function create(User $toUser, string $type, ?User $fromUser = null, ?string $message = null, ?string $link = null, ?string $postId = null): Notification
    {
        // Non creare notifica per se stessi
        if ($fromUser && $fromUser->id === $toUser->id) {
            return null;
        }

        return Notification::create([
            'user_id' => $toUser->id,
            'from_user_id' => $fromUser?->id,
            'type' => $type,
            'message' => $message ?? $this->getDefaultMessage($type, $fromUser),
            'link' => $link,
            'post_id' => $postId,
            'is_read' => false,
        ]);
    }

    /**
     * Crea notifica per like
     */
    public function like(User $toUser, User $fromUser, $post): ?Notification
    {
        return $this->create(
            $toUser,
            'like',
            $fromUser,
            null,
            route('posts.show', $post),
            $post->id
        );
    }

    /**
     * Crea notifica per commento
     */
    public function comment(User $toUser, User $fromUser, $post, $comment): ?Notification
    {
        return $this->create(
            $toUser,
            'comment',
            $fromUser,
            null,
            route('posts.show', $post) . '#comment-' . $comment->id,
            $post->id
        );
    }

    /**
     * Crea notifica per follow
     */
    public function follow(User $toUser, User $fromUser): ?Notification
    {
        return $this->create(
            $toUser,
            'follow',
            $fromUser,
            null,
            route('profile.show', $fromUser->username)
        );
    }

    /**
     * Crea notifica per menzione
     */
    public function mention(User $toUser, User $fromUser, $post, string $message): ?Notification
    {
        return $this->create(
            $toUser,
            'mention',
            $fromUser,
            $message,
            route('posts.show', $post),
            $post->id
        );
    }

    /**
     * Crea notifica per condivisione
     */
    public function share(User $toUser, User $fromUser, $post): ?Notification
    {
        return $this->create(
            $toUser,
            'share',
            $fromUser,
            null,
            route('posts.show', $post),
            $post->id
        );
    }

    /**
     * Restituisce il messaggio di default in base al tipo
     */
    protected function getDefaultMessage(string $type, ?User $fromUser): string
    {
        $name = $fromUser ? $fromUser->name ?? $fromUser->email : 'Qualcuno';

        return match ($type) {
            'like' => "{$name} ha messo mi piace al tuo post",
            'comment' => "{$name} ha commentato il tuo post",
            'follow' => "{$name} ha iniziato a seguirti",
            'mention' => "{$name} ti ha menzionato",
            'share' => "{$name} ha condiviso il tuo post",
            default => "Nuova notifica",
        };
    }

    /**
     * Segna tutte le notifiche come lette
     */
    public function markAllAsRead(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    /**
     * Segna una notifica come letta
     */
    public function markAsRead(Notification $notification): bool
    {
        if ($notification->is_read) {
            return false;
        }

        return $notification->update(['is_read' => true]);
    }

    /**
     * Elimina tutte le notifiche di un utente
     */
    public function deleteAll(User $user): int
    {
        return Notification::where('user_id', $user->id)->delete();
    }

    /**
     * Ottiene il conteggio delle notifiche non lette
     */
    public function unreadCount(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
    }
}
