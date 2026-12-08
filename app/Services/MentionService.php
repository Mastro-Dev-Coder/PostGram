<?php

namespace App\Services;

use App\Models\Mention;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MentionService
{
    /**
     * Estrae tutti gli username menzionati da un testo
     */
    public static function extractMentions(string $text): array
    {
        // Regex per trovare @username (solo lettere, numeri, underscore)
        preg_match_all('/@(\w+)/', $text, $matches);
        return array_unique($matches[1] ?? []);
    }

    /**
     * Processa le menzioni in un testo e crea le relative entry
     */
    public static function processMentions(
        string $text,
        object $mentioner,
        object $mentionable,
        string $type = 'post'
    ): void {
        $usernames = self::extractMentions($text);
        
        if (empty($usernames)) {
            return;
        }

        // Trova gli utenti per username
        $users = User::whereIn('username', $usernames)->get();
        
        DB::transaction(function () use ($users, $mentioner, $mentionable, $type) {
            foreach ($users as $user) {
                // Non notificare se l'utente si menziona da solo
                if ($user->id === $mentioner->id) {
                    continue;
                }

                // Crea la menzione
                Mention::create([
                    'user_id' => $user->id,
                    'mentioner_id' => $mentioner->id,
                    'mentionable_type' => get_class($mentionable),
                    'mentionable_id' => $mentionable->id,
                    'type' => $type,
                    'is_read' => false,
                ]);

                // Crea la notifica
                self::createMentionNotification($user, $mentioner, $mentionable, $type);
            }
        });
    }

    /**
     * Crea una notifica per la menzione
     */
    private static function createMentionNotification(
        User $mentionedUser,
        User $mentioner,
        object $mentionable,
        string $type
    ): void {
        $message = match ($type) {
            'post' => $mentioner->username . ' ti ha menzionato in un post',
            'story' => $mentioner->username . ' ti ha menzionato in una storia',
            'comment' => $mentioner->username . ' ti ha menzionato in un commento',
            'reel' => $mentioner->username . ' ti ha menzionato in un reel',
            default => $mentioner->username . ' ti ha menzionato',
        };

        $link = match ($type) {
            'post', 'reel' => route('posts.show', $mentionable->id),
            'story' => route('profile.show', $mentioner->username),
            'comment' => route('posts.show', $mentionable->post_id),
            default => '#',
        };

        Notification::create([
            'user_id' => $mentionedUser->id,
            'type' => 'mention',
            'from_user_id' => $mentioner->id,
            'post_id' => $type === 'post' || $type === 'reel' ? $mentionable->id : null,
            'message' => $message,
            'link' => $link,
            'is_read' => false,
        ]);
    }

    /**
     * Formatta il testo convertendo @username in link
     */
    public static function formatMentions(string $text): string
    {
        $usernames = self::extractMentions($text);
        
        foreach ($usernames as $username) {
            $url = route('profile.show', $username);
            $text = preg_replace(
                '/@(' . preg_quote($username, '/') . ')/',
                '<a href="' . $url . '" class="text-orange-500 hover:underline font-medium">@$1</a>',
                $text
            );
        }
        
        return $text;
    }

    /**
     * Ottiene le menzioni non lette per un utente
     */
    public static function getUnreadMentions(User $user, int $limit = 20)
    {
        return Mention::where('user_id', $user->id)
            ->where('is_read', false)
            ->with(['mentioner', 'mentionable'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Contrassegna tutte le menzioni come lette per un utente
     */
    public static function markAllAsRead(User $user): int
    {
        return Mention::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
