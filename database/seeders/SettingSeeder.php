<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createOrUpdate('site_name', 'Nome del sito', 'Postgram', 'text', 'site', 'Il nome del tuo social network');
        $this->createOrUpdate('site_description', 'Descrizione del sito', 'Condividi i tuoi momenti migliori', 'textarea', 'site', 'Breve descrizione mostrata nella home page');
        $this->createOrUpdate('site_logo', 'Logo del sito', 'logos/logo.png', 'text', 'site', 'Percorso o URL del logo');
        $this->createOrUpdate('site_favicon', 'Favicon', '', 'text', 'site', 'Percorso o URL della favicon');
        $this->createOrUpdate('site_keywords', 'Parole chiave SEO', 'social, network, photo sharing', 'textarea', 'site', 'Parole chiave separate da virgola');
        $this->createOrUpdate('site_maintenance_mode', 'Modalità manutenzione', '0', 'boolean', 'site', 'Attiva per disabilitare il sito per gli utenti non admin');
        $this->createOrUpdate('site_maintenance_message', 'Messaggio manutenzione', 'Il sito è in manutenzione. Torneremo presto!', 'textarea', 'site', 'Messaggio mostrato durante la manutenzione');

        // === GRUPPO EMAIL ===
        $this->createOrUpdate('mail_mailer', 'Driver email', 'smtp', 'select', 'email', 'Driver per linvio delle email', [
            ['value' => 'smtp', 'label' => 'SMTP'],
            ['value' => 'sendmail', 'label' => 'Sendmail'],
            ['value' => 'log', 'label' => 'Log (solo sviluppo)'],
            ['value' => 'array', 'label' => 'Array (solo test)'],
        ]);
        $this->createOrUpdate('mail_host', 'Host SMTP', 'smtp.example.com', 'text', 'email', 'Indirizzo del server SMTP');
        $this->createOrUpdate('mail_port', 'Porta SMTP', '587', 'text', 'email', 'Porta del server SMTP (587 per TLS, 465 per SSL)');
        $this->createOrUpdate('mail_username', 'Username SMTP', '', 'text', 'email', 'Nome utente per lautenticazione SMTP');
        $this->createOrUpdate('mail_password', 'Password SMTP', '', 'password', 'email', 'Password per lautenticazione SMTP');
        $this->createOrUpdate('mail_encryption', 'Crittografia', 'tls', 'select', 'email', 'Tipo di crittografia', [
            ['value' => 'tls', 'label' => 'TLS'],
            ['value' => 'ssl', 'label' => 'SSL'],
            ['value' => '', 'label' => 'Nessuna'],
        ]);
        $this->createOrUpdate('mail_from_address', 'Email mittente', 'noreply@example.com', 'email', 'email', 'Indirizzo email del mittente');
        $this->createOrUpdate('mail_from_name', 'Nome mittente', 'Postgram', 'text', 'email', 'Nome mostrato come mittente');

        // === GRUPPO NOTIFICHE ADMIN ===
        $this->createOrUpdate('admin_email', 'Email amministratore', '', 'email', 'admin', 'Email dove ricevere le notifiche amministrative');
        $this->createOrUpdate('admin_notify_new_user', 'Notifica nuovo utente', '1', 'boolean', 'admin', 'Invia email quando si registra un nuovo utente');
        $this->createOrUpdate('admin_notify_new_report', 'Notifica nuova segnalazione', '1', 'boolean', 'admin', 'Invia email quando viene effettuata una segnalazione');
        $this->createOrUpdate('admin_notify_new_post', 'Notifica nuovo post', '0', 'boolean', 'admin', 'Invia email quando viene pubblicato un nuovo post');
        $this->createOrUpdate('admin_notify_new_story', 'Notifica nuova storia', '0', 'boolean', 'admin', 'Invia email quando viene pubblicata una nuova storia');
        $this->createOrUpdate('admin_notify_daily_summary', 'Riepilogo giornaliero', '0', 'boolean', 'admin', 'Invia email con riepilogo giornaliero delle attività');
        $this->createOrUpdate('admin_notify_weekly_summary', 'Riepilogo settimanale', '1', 'boolean', 'admin', 'Invia email con riepilogo settimanale delle attività');
        $this->createOrUpdate('admin_notify_suspicious_activity', 'Notifica attività sospetta', '1', 'boolean', 'admin', 'Invia email per attività sospette (multipli tentativi login, ecc.)');
        $this->createOrUpdate('admin_notify_system_alerts', 'Notifica alert sistema', '1', 'boolean', 'admin', 'Invia email per alert di sistema');
        $this->createOrUpdate('admin_summary_day', 'Giorno riepilogo', 'monday', 'select', 'admin', 'Giorno per linvio del riepilogo settimanale', [
            ['value' => 'monday', 'label' => 'Lunedì'],
            ['value' => 'tuesday', 'label' => 'Martedì'],
            ['value' => 'wednesday', 'label' => 'Mercoledì'],
            ['value' => 'thursday', 'label' => 'Giovedì'],
            ['value' => 'friday', 'label' => 'Venerdì'],
            ['value' => 'saturday', 'label' => 'Sabato'],
            ['value' => 'sunday', 'label' => 'Domenica'],
        ]);
        $this->createOrUpdate('admin_summary_time', 'Ora riepilogo', '09:00', 'text', 'admin', 'Ora per linvio dei riepilogi (formato HH:MM)');

        // === GRUPPO NOTIFICHE UTENTI ===
        $this->createOrUpdate('notifications_push_enabled', 'Notifiche push', '1', 'boolean', 'notifications', 'Abilita le notifiche push per gli utenti');
        $this->createOrUpdate('notifications_like', 'Notifica like', '1', 'boolean', 'notifications', 'Notifica quando qualcuno mette like');
        $this->createOrUpdate('notifications_comment', 'Notifica commento', '1', 'boolean', 'notifications', 'Notifica quando qualcuno commenta');
        $this->createOrUpdate('notifications_follow', 'Notifica follow', '1', 'boolean', 'notifications', 'Notifica quando qualcuno ti segue');
        $this->createOrUpdate('notifications_message', 'Notifica messaggio', '1', 'boolean', 'notifications', 'Notifica quando ricevi un messaggio');
        $this->createOrUpdate('notifications_mention', 'Notifica menzione', '1', 'boolean', 'notifications', 'Notifica quando vieni menzionato');
        $this->createOrUpdate('notifications_save', 'Notifica post salvato', '1', 'boolean', 'notifications', 'Notifica quando qualcuno salva il tuo post');
        $this->createOrUpdate('notifications_share', 'Notifica condivisione', '1', 'boolean', 'notifications', 'Notifica quando qualcuno condivide il tuo post');

        // === GRUPPO SICUREZZA ===
        $this->createOrUpdate('security_max_login_attempts', 'Tentativi login massimi', '5', 'text', 'security', 'Numero massimo di tentativi di login prima del blocco');
        $this->createOrUpdate('security_lockout_minutes', 'Durata blocco (minuti)', '15', 'text', 'security', 'Minuti di blocco dopo troppi tentativi di login');
        $this->createOrUpdate('security_password_min_length', 'Lunghezza minima password', '8', 'text', 'security', 'Numero minimo di caratteri per la password');
        $this->createOrUpdate('security_require_uppercase', 'Richiedi maiuscola', '1', 'boolean', 'security', 'Richiedi almeno una lettera maiuscola');
        $this->createOrUpdate('security_require_number', 'Richiedi numero', '1', 'boolean', 'security', 'Richiedi almeno un numero');
        $this->createOrUpdate('security_require_special', 'Richiedi carattere speciale', '0', 'boolean', 'security', 'Richiedi almeno un carattere speciale');
        $this->createOrUpdate('security_session_timeout', 'Timeout sessione (minuti)', '120', 'text', 'security', 'Minuti di inattività prima della scadenza della sessione');
        $this->createOrUpdate('security_2fa_enabled', 'Autenticazione a due fattori', '0', 'boolean', 'security', 'Abilita l autenticazione a due fattori');
        $this->createOrUpdate('security_captcha_enabled', 'Captcha', '0', 'boolean', 'security', 'Abilita captcha per login e registrazione');
        $this->createOrUpdate('security_captcha_on_login', 'Captcha su login', '1', 'boolean', 'security', 'Mostra captcha anche nella pagina di login');
        $this->createOrUpdate('security_captcha_on_register', 'Captcha su registrazione', '1', 'boolean', 'security', 'Mostra captcha nella pagina di registrazione');

        // === GRUPPO LOGIN ===
        $this->createOrUpdate('login_registration_enabled', 'Registrazione utenti', '1', 'boolean', 'login', 'Permetti la registrazione di nuovi utenti');
        $this->createOrUpdate('login_remember_me', 'Ricordami', '1', 'boolean', 'login', 'Abilita lopzione "Ricordami" al login');
        $this->createOrUpdate('login_social_google', 'Login Google', '0', 'boolean', 'login', 'Abilita login con Google');
        $this->createOrUpdate('login_google_client_id', 'Google Client ID', '', 'text', 'login', 'Client ID per OAuth Google (da Google Cloud Console)');
        $this->createOrUpdate('login_google_client_secret', 'Google Client Secret', '', 'password', 'login', 'Client Secret per OAuth Google');
        $this->createOrUpdate('login_google_redirect', 'Google Redirect URL', '', 'text', 'login', 'URL di callback per Google OAuth');
        $this->createOrUpdate('login_social_facebook', 'Login Facebook', '0', 'boolean', 'login', 'Abilita login con Facebook');
        $this->createOrUpdate('login_facebook_client_id', 'Facebook App ID', '', 'text', 'login', 'App ID per Facebook OAuth (da Facebook Developers)');
        $this->createOrUpdate('login_facebook_client_secret', 'Facebook App Secret', '', 'password', 'login', 'App Secret per Facebook OAuth');
        $this->createOrUpdate('login_facebook_redirect', 'Facebook Redirect URL', '', 'text', 'login', 'URL di callback per Facebook OAuth');
        $this->createOrUpdate('login_social_apple', 'Login Apple', '0', 'boolean', 'login', 'Abilita login con Apple');
        $this->createOrUpdate('login_apple_client_id', 'Apple Service ID', '', 'text', 'login', 'Service ID per Apple OAuth (da Apple Developer)');
        $this->createOrUpdate('login_apple_client_secret', 'Apple Team ID & Key ID', '', 'password', 'login', 'Team ID e Key ID per Apple OAuth');
        $this->createOrUpdate('login_apple_redirect', 'Apple Redirect URL', '', 'text', 'login', 'URL di callback per Apple OAuth');
        $this->createOrUpdate('login_email_verification', 'Verifica email', '1', 'boolean', 'login', 'Richiedi verifica email dopo registrazione');
        $this->createOrUpdate('login_max_sessions', 'Sessioni massime', '5', 'text', 'login', 'Numero massimo di sessioni simultanee per utente');
        $this->createOrUpdate('login_force_password_reset', 'Reset password obbligatorio', '0', 'boolean', 'login', 'Forza il reset password dopo X giorni');
        $this->createOrUpdate('login_password_reset_days', 'Giorni per reset password', '90', 'text', 'login', 'Giorni dopo i quali richiedere reset password');

        // === GRUPPO MEDIA E UPLOAD ===
        $this->createOrUpdate('media_max_image_size', 'Dimensione max immagine (MB)', '10', 'text', 'media', 'Dimensione massima per upload immagini in megabyte');
        $this->createOrUpdate('media_max_video_size', 'Dimensione max video (MB)', '100', 'text', 'media', 'Dimensione massima per upload video in megabyte');
        $this->createOrUpdate('media_max_file_size', 'Dimensione max file (KB)', '51200', 'text', 'media', 'Dimensione massima per upload in kilobyte (default 50MB)');
        $this->createOrUpdate('media_max_carousel_items', 'Max elementi carousel', '10', 'text', 'media', 'Numero massimo di elementi in un carousel');
        $this->createOrUpdate('media_allowed_formats', 'Formati permessi', 'jpg,jpeg,png,gif,mp4,mov,m4v,webm', 'text', 'media', 'Formati separati da virgola');
        $this->createOrUpdate('media_max_caption_length', 'Lunghezza max didascalia', '2200', 'text', 'media', 'Numero massimo di caratteri per didascalia post');
        $this->createOrUpdate('media_allowed_images', 'Formati immagini permessi', 'jpg,jpeg,png,gif,webp', 'text', 'media', 'Formati immagini separati da virgola');
        $this->createOrUpdate('media_allowed_videos', 'Formati video permessi', 'mp4,mov,avi,webm', 'text', 'media', 'Formati video separati da virgola');
        $this->createOrUpdate('media_story_duration', 'Durata story (secondi)', '15', 'text', 'media', 'Durata massima delle stories in secondi');
        $this->createOrUpdate('media_carousel_limit', 'Max foto carousel', '10', 'text', 'media', 'Numero massimo di foto in un carousel');
        $this->createOrUpdate('media_compression_enabled', 'Compressione automatica', '1', 'boolean', 'media', 'Comprimi automaticamente le immagini uploadate');
        $this->createOrUpdate('media_thumbnail_size', 'Dimensione thumbnail', '300', 'text', 'media', 'Larghezza thumbnail in pixel per il feed');
        $this->createOrUpdate('media_video_processing_enabled', 'Elaborazione video (FFmpeg)', '1', 'boolean', 'media', 'Genera durata e anteprima video con FFmpeg');
        $this->createOrUpdate('media_ffmpeg_path', 'Percorso FFmpeg', 'ffmpeg', 'text', 'media', 'Percorso completo o comando FFmpeg (es: /usr/bin/ffmpeg)');
        $this->createOrUpdate('media_ffprobe_path', 'Percorso FFprobe', 'ffprobe', 'text', 'media', 'Percorso completo o comando FFprobe (es: /usr/bin/ffprobe)');
        $this->createOrUpdate('media_video_thumbnail_width', 'Larghezza thumbnail video (px)', '640', 'text', 'media', 'Larghezza dell\'anteprima video in pixel');
        $this->createOrUpdate('media_video_thumbnail_second', 'Secondo anteprima video', '1', 'text', 'media', 'Secondo del video da cui estrarre la miniatura');

        // === GRUPPO ENGAGEMENT ===
        $this->createOrUpdate('engagement_like_enabled', 'Like attivi', '1', 'boolean', 'engagement', 'Permetti agli utenti di mettere like');
        $this->createOrUpdate('engagement_comment_enabled', 'Commenti attivi', '1', 'boolean', 'engagement', 'Permetti agli utenti di commentare');
        $this->createOrUpdate('engagement_share_enabled', 'Condivisioni attive', '1', 'boolean', 'engagement', 'Permetti agli utenti di condividere post');
        $this->createOrUpdate('engagement_save_enabled', 'Salvataggio post attivo', '1', 'boolean', 'engagement', 'Permetti agli utenti di salvare i post');
        $this->createOrUpdate('engagement_dm_enabled', 'Messaggi diretti attivi', '1', 'boolean', 'engagement', 'Permetti messaggi diretti tra utenti');
        $this->createOrUpdate('engagement_follow_enabled', 'Follow attivo', '1', 'boolean', 'engagement', 'Permetti agli utenti di seguire altri utenti');
        $this->createOrUpdate('engagement_story_reply_enabled', 'Risposte alle story', '1', 'boolean', 'engagement', 'Permetti risposte alle stories');
        $this->createOrUpdate('engagement_story_reaction_enabled', 'Reazioni alle story', '1', 'boolean', 'engagement', 'Permetti reazioni emoji alle stories');

        // === GRUPPO PROFILI E PRIVACY ===
        $this->createOrUpdate('profile_allow_private', 'Account privati', '1', 'boolean', 'profile', 'Permetti agli utenti di avere account privati');
        $this->createOrUpdate('profile_show_online', 'Stato online visibile', '1', 'boolean', 'profile', 'Mostra lo stato online agli altri utenti');
        $this->createOrUpdate('profile_show_stories_to_non_followers', 'Story a non follower', '0', 'boolean', 'profile', 'Mostra stories agli utenti che non ti seguono');
        $this->createOrUpdate('profile_show_activity_status', 'Mostra attività recente', '1', 'boolean', 'profile', 'Mostra attività recente (utenti visitati, ecc.)');
        $this->createOrUpdate('profile_max_bio_length', 'Lunghezza max bio', '150', 'text', 'profile', 'Numero massimo di caratteri per la bio');
        $this->createOrUpdate('profile_max_username_length', 'Lunghezza max username', '30', 'text', 'profile', 'Numero massimo di caratteri per l\'username');
        $this->createOrUpdate('profile_suggestions_enabled', 'Suggerimenti profili', '1', 'boolean', 'profile', 'Mostra suggerimenti di profili da seguire');

        // === GRUPPO STORIES ===
        $this->createOrUpdate('stories_reply_enabled', 'Risposte alle storie', '1', 'boolean', 'stories', 'Permetti agli utenti di rispondere alle storie');
        $this->createOrUpdate('stories_like_enabled', 'Like alle storie', '1', 'boolean', 'stories', 'Permetti agli utenti di mettere like alle storie');
        $this->createOrUpdate('stories_private_require_follow', 'Profili privati richiedono follow', '1', 'boolean', 'stories', 'Utenti con profilo privato devono essere seguiti per interagire');
        $this->createOrUpdate('stories_max_reply_length', 'Lunghezza max risposta', '500', 'text', 'stories', 'Numero massimo di caratteri per le risposte');
        $this->createOrUpdate('stories_reply_image_enabled', 'Immagini nelle risposte', '1', 'boolean', 'stories', 'Permetti invio immagini nelle risposte alle storie');

        // === GRUPPO MODERAZIONE ===
        $this->createOrUpdate('moderation_auto_approve_posts', 'Auto-approvazione post', '1', 'boolean', 'moderation', 'Approvazione automatica dei post (0 = richiede approvazione admin)');
        $this->createOrUpdate('moderation_report_cooldown', 'Cooldown segnalazioni (ore)', '24', 'text', 'moderation', 'Ore prima di poter segnalare di nuovo lo stesso utente');
        $this->createOrUpdate('moderation_max_reports_to_ban', 'Max segnalazioni per ban', '5', 'text', 'moderation', 'Numero di segnalazioni per bannare automaticamente un utente');
        $this->createOrUpdate('moderation_auto_hide_reports', 'Auto-nascondi contenuto', '1', 'boolean', 'moderation', 'Nascondi automaticamente contenuto con troppe segnalazioni');
        $this->createOrUpdate('moderation_spam_detection', 'Rilevamento spam', '1', 'boolean', 'moderation', 'Abilita rilevamento automatico spam');
        $this->createOrUpdate('moderation_block_words', 'Parole bloccate', 'spam,scam,buy now', 'text', 'moderation', 'Parole che causano automaticamente la segnalazione (separate da virgola)');

        // === GRUPPO CACHE E PERFORMANCE ===
        $this->createOrUpdate('cache_feed_enabled', 'Cache feed attiva', '1', 'boolean', 'cache', 'Abilita caching del feed per migliorare performance');
        $this->createOrUpdate('cache_feed_ttl', 'TTL cache feed (minuti)', '5', 'text', 'cache', 'Minuti di validità della cache del feed');
        $this->createOrUpdate('cache_profile_enabled', 'Cache profili attiva', '1', 'boolean', 'cache', 'Abilita caching dei profili');
        $this->createOrUpdate('cache_profile_ttl', 'TTL cache profili (minuti)', '10', 'text', 'cache', 'Minuti di validità della cache dei profili');
        $this->createOrUpdate('cache_explore_enabled', 'Cache explore attiva', '1', 'boolean', 'cache', 'Abilita caching della pagina explore');
        $this->createOrUpdate('image_optimization_enabled', 'Ottimizzazione immagini', '1', 'boolean', 'cache', 'Ottimizza automaticamente le immagini per web');

        // === GRUPPO API ESTERNE ===
        $this->createOrUpdate('api_giphy_enabled', 'API Giphy', '1', 'boolean', 'external_apis', 'Abilita la ricerca GIF con Giphy');
        $this->createOrUpdate('api_giphy_key', 'Giphy API Key', '', 'text', 'external_apis', 'API Key per Giphy (https://developers.giphy.com)');
        $this->createOrUpdate('api_giphy_rating', 'Giphy Rating', 'pg-13', 'select', 'external_apis', 'Filtro contenuti GIF', [
            ['value' => 'g', 'label' => 'General (Tutti)'],
            ['value' => 'pg', 'label' => 'Parental Guidance'],
            ['value' => 'pg-13', 'label' => 'PG-13'],
            ['value' => 'r', 'label' => 'Restricted'],
        ]);
        $this->createOrUpdate('api_tenor_enabled', 'API Tenor', '0', 'boolean', 'external_apis', 'Abilita la ricerca GIF con Tenor');
        $this->createOrUpdate('api_tenor_key', 'Tenor API Key', '', 'text', 'external_apis', 'API Key per Tenor (https://tenor.com/developer)');
        $this->createOrUpdate('api_unsplash_enabled', 'Unsplash API', '0', 'boolean', 'external_apis', 'Abilita ricerca immagini stock da Unsplash');
        $this->createOrUpdate('api_unsplash_key', 'Unsplash Access Key', '', 'text', 'external_apis', 'Access Key per Unsplash (https://unsplash.com/developers)');
        $this->createOrUpdate('api_cloudinary_enabled', 'Cloudinary', '0', 'boolean', 'external_apis', 'Usa Cloudinary per ottimizzazione immagini');
        $this->createOrUpdate('api_cloudinary_name', 'Cloudinary Cloud Name', '', 'text', 'external_apis', 'Cloud Name da Cloudinary');
        $this->createOrUpdate('api_cloudinary_key', 'Cloudinary API Key', '', 'text', 'external_apis', 'API Key per Cloudinary');
        $this->createOrUpdate('api_cloudinary_secret', 'Cloudinary API Secret', '', 'password', 'external_apis', 'API Secret per Cloudinary');

        // === GRUPPO IA ===
        $this->createOrUpdate('ai_enabled', 'Funzioni IA attive', '0', 'boolean', 'ai', 'Abilita le funzioni IA nel progetto');
        $this->createOrUpdate('ai_provider', 'Provider IA', 'none', 'select', 'ai', 'Provider per le funzioni IA', [
            ['value' => 'none', 'label' => 'Disattivato'],
            ['value' => 'openai', 'label' => 'OpenAI'],
        ]);
        $this->createOrUpdate('ai_openai_api_key', 'OpenAI API Key', '', 'password', 'ai', 'Chiave API per OpenAI');
        $this->createOrUpdate('ai_openai_base_url', 'OpenAI Base URL', 'https://api.openai.com', 'text', 'ai', 'Endpoint base per OpenAI');
        $this->createOrUpdate('ai_openai_model', 'OpenAI Model', 'gpt-4o-mini', 'text', 'ai', 'Modello predefinito per le richieste IA');
        $this->createOrUpdate('ai_search_enabled', 'Ricerca intelligente', '1', 'boolean', 'ai', 'Espandi le ricerche con contesto semantico');
        $this->createOrUpdate('ai_moderation_enabled', 'Moderazione IA', '1', 'boolean', 'ai', 'Valuta i testi per contenuti non sicuri');

        // === GRUPPO PAGAMENTI ===
        $this->createOrUpdate('stripe_sandbox', 'Modalità sandbox', '1', 'boolean', 'payment', 'Usa chiavi Stripe di test');
        $this->createOrUpdate('stripe_key', 'Chiave pubblicabile', '', 'text', 'payment', 'Chiave pubblicabile Stripe (pk_test_... o pk_live_...)');
        $this->createOrUpdate('stripe_secret', 'Chiave segreta', '', 'password', 'payment', 'Chiave segreta Stripe (sk_test_... o sk_live_...)');
        $this->createOrUpdate('stripe_webhook_secret', 'Webhook Secret', '', 'password', 'payment', 'Secret per verificare i webhook Stripe');
        $this->createOrUpdate('stripe_price_premium', 'ID Prezzo Premium', '', 'text', 'payment', 'Stripe Price ID per il piano Premium');
        $this->createOrUpdate('stripe_price_business', 'ID Prezzo Business', '', 'text', 'payment', 'Stripe Price ID per il piano Business');
    }

    /**
     * Create or update a setting
     */
    protected function createOrUpdate(string $key, string $name, string $value, string $type, string $group, ?string $description = null, ?array $options = null): Setting
    {
        return Setting::updateOrCreate(
            ['key' => $key],
            [
                'key' => $key,
                'name' => $name,
                'value' => $value,
                'type' => $type,
                'group' => $group,
                'description' => $description,
                'options' => $options,
            ]
        );
    }
}
