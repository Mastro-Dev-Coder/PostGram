<x-admin-layout title="{{ __('ui.settings') }}">
    <div class="max-w-6xl">
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Sidebar con gruppi -->
            <div class="lg:w-64 flex-shrink-0">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden sticky top-4">
                    <nav class="p-2">
                        @php
                            $groupIcons = [
                                'site' => 'fa-globe',
                                'admin' => 'fa-user-shield',
                                'email' => 'fa-envelope',
                                'notifications' => 'fa-bell',
                                'security' => 'fa-shield-alt',
                                'login' => 'fa-sign-in-alt',
                                'external_apis' => 'fa-plug',
                                'media' => 'fa-photo-video',
                                'engagement' => 'fa-heart',
                                'profile' => 'fa-user',
                                'moderation' => 'fa-exclamation-triangle',
                                'cache' => 'fa-rocket',
                                'payment' => 'fa-credit-card',
                            ];
                            $groupLabels = [
                                'site' => __('ui.admin_tab_site'),
                                'admin' => __('ui.admin_tab_admin'),
                                'email' => __('ui.admin_tab_email'),
                                'notifications' => __('ui.admin_tab_notifications'),
                                'security' => __('ui.admin_tab_security'),
                                'login' => __('ui.admin_tab_login'),
                                'external_apis' => __('ui.admin_tab_external_apis'),
                                'media' => __('ui.admin_tab_media'),
                                'engagement' => __('ui.admin_tab_engagement'),
                                'profile' => __('ui.admin_tab_profile'),
                                'moderation' => __('ui.admin_tab_moderation'),
                                'cache' => __('ui.admin_tab_cache'),
                                'payment' => 'Pagamenti',
                            ];

                            $allowedGroups = array_keys($groupLabels);
                            $visibleGroups = collect($groups)
                                ->filter(fn($group) => in_array($group, $allowedGroups, true))
                                ->values();
                        @endphp
                        @foreach ($visibleGroups as $group)
                            <a href="{{ route('admin.settings', ['group' => $group]) }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 mb-1
                                      {{ $activeGroup === $group ? 'bg-gradient-to-r from-orange-500/20 to-orange-500/5 text-orange-600 dark:text-orange-400 border border-orange-500/30' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                                <i class="fas {{ $groupIcons[$group] ?? 'fa-cog' }} w-5"></i>
                                <span class="font-medium">{{ $groupLabels[$group] ?? ucfirst($group) }}</span>
                                @if ($activeGroup === $group)
                                    <i class="fas fa-chevron-right ml-auto text-xs"></i>
                                @endif
                            </a>
                        @endforeach
                    </nav>
                </div>
            </div>

            <!-- Form impostazioni -->
            <div class="flex-1">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="group" value="{{ $activeGroup }}">

                    <!-- Sezioni per gruppo -->
                    @php
                        $sections = [
                            'site' => [
                                [
                                    'key' => 'site_logo',
                                    'label' => 'Logo del sito',
                                    'type' => 'image',
                                    'preview' => true,
                                    'desc' => 'Carica il logo del sito (PNG, JPG, SVG)',
                                ],
                                [
                                    'key' => 'site_name',
                                    'label' => 'Nome del sito',
                                    'type' => 'text',
                                    'placeholder' => 'Postgram',
                                ],
                                [
                                    'key' => 'site_description',
                                    'label' => 'Descrizione del sito',
                                    'type' => 'textarea',
                                    'placeholder' => 'Breve descrizione...',
                                ],
                                [
                                    'key' => 'site_favicon',
                                    'label' => 'Favicon',
                                    'type' => 'image',
                                    'preview' => true,
                                    'desc' => 'Carica la favicon (ICO, PNG, 32x32)',
                                ],
                                [
                                    'key' => 'site_keywords',
                                    'label' => 'Parole chiave SEO',
                                    'type' => 'textarea',
                                    'placeholder' => 'social, network, photo',
                                ],
                                [
                                    'key' => 'site_maintenance_mode',
                                    'label' => 'Modalità manutenzione',
                                    'type' => 'checkbox',
                                    'desc' => 'Disattiva il sito per tutti gli utenti non admin',
                                ],
                                [
                                    'key' => 'site_maintenance_message',
                                    'label' => 'Messaggio manutenzione',
                                    'type' => 'textarea',
                                    'placeholder' => 'Il sito è in manutenzione...',
                                ],
                            ],
                            'admin' => [
                                [
                                    'key' => 'admin_email',
                                    'label' => 'Email amministratore',
                                    'type' => 'email',
                                    'placeholder' => 'admin@example.com',
                                    'desc' => 'Email dove ricevere tutte le notifiche amministrative',
                                ],
                                [
                                    'key' => 'admin_notify_new_user',
                                    'label' => 'Notifica nuovo utente',
                                    'type' => 'checkbox',
                                    'desc' => 'Invia email quando si registra un nuovo utente',
                                ],
                                [
                                    'key' => 'admin_notify_new_report',
                                    'label' => 'Notifica nuova segnalazione',
                                    'type' => 'checkbox',
                                    'desc' => 'Invia email quando viene effettuata una segnalazione',
                                ],
                                [
                                    'key' => 'admin_notify_new_post',
                                    'label' => 'Notifica nuovo post',
                                    'type' => 'checkbox',
                                    'desc' => 'Invia email quando viene pubblicato un nuovo post',
                                ],
                                [
                                    'key' => 'admin_notify_new_story',
                                    'label' => 'Notifica nuova storia',
                                    'type' => 'checkbox',
                                    'desc' => 'Invia email quando viene pubblicata una nuova storia',
                                ],
                                [
                                    'key' => 'admin_notify_daily_summary',
                                    'label' => 'Riepilogo giornaliero',
                                    'type' => 'checkbox',
                                    'desc' => 'Invia email con riepilogo giornaliero delle attività',
                                ],
                                [
                                    'key' => 'admin_notify_weekly_summary',
                                    'label' => 'Riepilogo settimanale',
                                    'type' => 'checkbox',
                                    'desc' => 'Invia email con riepilogo settimanale delle attività',
                                ],
                                [
                                    'key' => 'admin_notify_suspicious_activity',
                                    'label' => 'Notifica attività sospetta',
                                    'type' => 'checkbox',
                                    'desc' => 'Invia email per attività sospette (tentativi login falliti, ecc.)',
                                ],
                                [
                                    'key' => 'admin_notify_system_alerts',
                                    'label' => 'Notifica alert sistema',
                                    'type' => 'checkbox',
                                    'desc' => 'Invia email per alert di sistema',
                                ],
                                [
                                    'key' => 'admin_summary_day',
                                    'label' => 'Giorno riepilogo',
                                    'type' => 'select',
                                    'options' => [
                                        ['value' => 'monday', 'label' => 'Lunedì'],
                                        ['value' => 'tuesday', 'label' => 'Martedì'],
                                        ['value' => 'wednesday', 'label' => 'Mercoledì'],
                                        ['value' => 'thursday', 'label' => 'Giovedì'],
                                        ['value' => 'friday', 'label' => 'Venerdì'],
                                        ['value' => 'saturday', 'label' => 'Sabato'],
                                        ['value' => 'sunday', 'label' => 'Domenica'],
                                    ],
                                ],
                                [
                                    'key' => 'admin_summary_time',
                                    'label' => 'Ora riepilogo',
                                    'type' => 'text',
                                    'placeholder' => '09:00',
                                ],
                            ],
                            'email' => [
                                [
                                    'key' => 'mail_mailer',
                                    'label' => 'Driver email',
                                    'type' => 'select',
                                    'options' => [
                                        ['value' => 'smtp', 'label' => 'SMTP'],
                                        ['value' => 'sendmail', 'label' => 'Sendmail'],
                                        ['value' => 'log', 'label' => 'Log'],
                                    ],
                                ],
                                [
                                    'key' => 'mail_host',
                                    'label' => 'Host SMTP',
                                    'type' => 'text',
                                    'placeholder' => 'smtp.example.com',
                                ],
                                [
                                    'key' => 'mail_port',
                                    'label' => 'Porta SMTP',
                                    'type' => 'text',
                                    'placeholder' => '587',
                                ],
                                [
                                    'key' => 'mail_username',
                                    'label' => 'Username SMTP',
                                    'type' => 'text',
                                    'placeholder' => 'username@email.com',
                                ],
                                [
                                    'key' => 'mail_password',
                                    'label' => 'Password SMTP',
                                    'type' => 'password',
                                    'placeholder' => '••••••••',
                                ],
                                [
                                    'key' => 'mail_encryption',
                                    'label' => 'Crittografia',
                                    'type' => 'select',
                                    'options' => [
                                        ['value' => 'tls', 'label' => 'TLS'],
                                        ['value' => 'ssl', 'label' => 'SSL'],
                                        ['value' => '', 'label' => 'Nessuna'],
                                    ],
                                ],
                                [
                                    'key' => 'mail_from_address',
                                    'label' => 'Email mittente',
                                    'type' => 'email',
                                    'placeholder' => 'noreply@example.com',
                                ],
                                [
                                    'key' => 'mail_from_name',
                                    'label' => 'Nome mittente',
                                    'type' => 'text',
                                    'placeholder' => 'Postgram',
                                ],
                            ],
                            'notifications' => [
                                [
                                    'key' => 'notifications_push_enabled',
                                    'label' => 'Notifiche push',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita le notifiche push per gli utenti',
                                ],
                                [
                                    'key' => 'notifications_like',
                                    'label' => 'Notifica like',
                                    'type' => 'checkbox',
                                    'desc' => 'Notifica quando qualcuno mette like',
                                ],
                                [
                                    'key' => 'notifications_comment',
                                    'label' => 'Notifica commento',
                                    'type' => 'checkbox',
                                    'desc' => 'Notifica quando qualcuno commenta',
                                ],
                                [
                                    'key' => 'notifications_follow',
                                    'label' => 'Notifica follow',
                                    'type' => 'checkbox',
                                    'desc' => 'Notifica quando qualcuno ti segue',
                                ],
                                [
                                    'key' => 'notifications_message',
                                    'label' => 'Notifica messaggio',
                                    'type' => 'checkbox',
                                    'desc' => 'Notifica quando ricevi un messaggio',
                                ],
                                [
                                    'key' => 'notifications_mention',
                                    'label' => 'Notifica menzione',
                                    'type' => 'checkbox',
                                    'desc' => 'Notifica quando vieni menzionato',
                                ],
                                [
                                    'key' => 'notifications_save',
                                    'label' => 'Notifica post salvato',
                                    'type' => 'checkbox',
                                    'desc' => 'Notifica quando qualcuno salva il tuo post',
                                ],
                                [
                                    'key' => 'notifications_share',
                                    'label' => 'Notifica condivisione',
                                    'type' => 'checkbox',
                                    'desc' => 'Notifica quando qualcuno condivide il tuo post',
                                ],
                            ],
                            'security' => [
                                [
                                    'key' => 'security_max_login_attempts',
                                    'label' => 'Tentativi login massimi',
                                    'type' => 'text',
                                    'placeholder' => '5',
                                ],
                                [
                                    'key' => 'security_lockout_minutes',
                                    'label' => 'Durata blocco (minuti)',
                                    'type' => 'text',
                                    'placeholder' => '15',
                                ],
                                [
                                    'key' => 'security_password_min_length',
                                    'label' => 'Lunghezza minima password',
                                    'type' => 'text',
                                    'placeholder' => '8',
                                ],
                                [
                                    'key' => 'security_require_uppercase',
                                    'label' => 'Richiedi maiuscola',
                                    'type' => 'checkbox',
                                    'desc' => 'Richiedi almeno una lettera maiuscola',
                                ],
                                [
                                    'key' => 'security_require_number',
                                    'label' => 'Richiedi numero',
                                    'type' => 'checkbox',
                                    'desc' => 'Richiedi almeno un numero',
                                ],
                                [
                                    'key' => 'security_require_special',
                                    'label' => 'Richiedi carattere speciale',
                                    'type' => 'checkbox',
                                    'desc' => 'Richiedi almeno un carattere speciale',
                                ],
                                [
                                    'key' => 'security_session_timeout',
                                    'label' => 'Timeout sessione (minuti)',
                                    'type' => 'text',
                                    'placeholder' => '120',
                                ],
                                [
                                    'key' => 'security_2fa_enabled',
                                    'label' => 'Autenticazione a due fattori',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita l autenticazione a due fattori',
                                ],
                                [
                                    'key' => 'security_captcha_enabled',
                                    'label' => 'Captcha attivo',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita captcha globale',
                                ],
                                [
                                    'key' => 'security_captcha_on_login',
                                    'label' => 'Captcha su login',
                                    'type' => 'checkbox',
                                    'desc' => 'Mostra captcha nella pagina di login',
                                ],
                                [
                                    'key' => 'security_captcha_on_register',
                                    'label' => 'Captcha su registrazione',
                                    'type' => 'checkbox',
                                    'desc' => 'Mostra captcha nella pagina di registrazione',
                                ],
                                [
                                    'key' => 'nocaptcha_sitekey',
                                    'label' => 'reCAPTCHA Site Key',
                                    'type' => 'text',
                                    'placeholder' => '6Le...',
                                    'desc' => 'Site key da Google reCAPTCHA',
                                ],
                                [
                                    'key' => 'nocaptcha_secret',
                                    'label' => 'reCAPTCHA Secret Key',
                                    'type' => 'password',
                                    'placeholder' => '6Le...',
                                    'desc' => 'Secret key da Google reCAPTCHA',
                                ],
                            ],
                            'login' => [
                                [
                                    'key' => 'login_registration_enabled',
                                    'label' => 'Registrazione utenti',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti la registrazione di nuovi utenti',
                                ],
                                [
                                    'key' => 'login_remember_me',
                                    'label' => 'Ricordami',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita lopzione Ricordami al login',
                                ],
                                [
                                    'key' => 'login_social_google',
                                    'label' => 'Login Google',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita login con Google',
                                ],
                                [
                                    'key' => 'login_google_client_id',
                                    'label' => 'Google Client ID',
                                    'type' => 'text',
                                    'placeholder' => 'xxxxx.apps.googleusercontent.com',
                                    'desc' => 'Client ID da Google Cloud Console',
                                ],
                                [
                                    'key' => 'login_google_client_secret',
                                    'label' => 'Google Client Secret',
                                    'type' => 'password',
                                    'placeholder' => 'xxxxxxxx',
                                    'desc' => 'Client Secret da Google Cloud Console',
                                ],
                                [
                                    'key' => 'login_google_redirect',
                                    'label' => 'Google Redirect URL',
                                    'type' => 'text',
                                    'placeholder' => 'https://tuosito.com/auth/google/callback',
                                ],
                                [
                                    'key' => 'login_social_facebook',
                                    'label' => 'Login Facebook',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita login con Facebook',
                                ],
                                [
                                    'key' => 'login_facebook_client_id',
                                    'label' => 'Facebook App ID',
                                    'type' => 'text',
                                    'placeholder' => 'xxxxxxxxxxxxxxxx',
                                    'desc' => 'App ID da Facebook Developers',
                                ],
                                [
                                    'key' => 'login_facebook_client_secret',
                                    'label' => 'Facebook App Secret',
                                    'type' => 'password',
                                    'placeholder' => 'xxxxxxxxxxxxxxxx',
                                    'desc' => 'App Secret da Facebook Developers',
                                ],
                                [
                                    'key' => 'login_facebook_redirect',
                                    'label' => 'Facebook Redirect URL',
                                    'type' => 'text',
                                    'placeholder' => 'https://tuosito.com/auth/facebook/callback',
                                ],
                                [
                                    'key' => 'login_social_apple',
                                    'label' => 'Login Apple',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita login con Apple',
                                ],
                                [
                                    'key' => 'login_apple_client_id',
                                    'label' => 'Apple Service ID',
                                    'type' => 'text',
                                    'placeholder' => 'com.tuosito.app',
                                    'desc' => 'Service ID da Apple Developer',
                                ],
                                [
                                    'key' => 'login_apple_client_secret',
                                    'label' => 'Apple Team ID & Key ID',
                                    'type' => 'password',
                                    'placeholder' => 'TeamID:KeyID',
                                    'desc' => 'Team ID e Key ID da Apple Developer',
                                ],
                                [
                                    'key' => 'login_apple_redirect',
                                    'label' => 'Apple Redirect URL',
                                    'type' => 'text',
                                    'placeholder' => 'https://tuosito.com/auth/apple/callback',
                                ],
                                [
                                    'key' => 'login_email_verification',
                                    'label' => 'Verifica email',
                                    'type' => 'checkbox',
                                    'desc' => 'Richiedi verifica email dopo registrazione',
                                ],
                                [
                                    'key' => 'login_max_sessions',
                                    'label' => 'Sessioni massime',
                                    'type' => 'text',
                                    'placeholder' => '5',
                                ],
                                [
                                    'key' => 'login_force_password_reset',
                                    'label' => 'Reset password obbligatorio',
                                    'type' => 'checkbox',
                                    'desc' => 'Forza il reset password dopo X giorni',
                                ],
                                [
                                    'key' => 'login_password_reset_days',
                                    'label' => 'Giorni per reset password',
                                    'type' => 'text',
                                    'placeholder' => '90',
                                ],
                            ],
                            'external_apis' => [
                                [
                                    'key' => 'api_giphy_enabled',
                                    'label' => 'API Giphy',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita ricerca GIF con Giphy',
                                ],
                                [
                                    'key' => 'api_giphy_key',
                                    'label' => 'Giphy API Key',
                                    'type' => 'text',
                                    'placeholder' => 'xxxxxxxxxxxxxxxx',
                                    'desc' => 'API Key da https://developers.giphy.com',
                                ],
                                [
                                    'key' => 'api_giphy_rating',
                                    'label' => 'Giphy Rating',
                                    'type' => 'select',
                                    'options' => [
                                        ['value' => 'g', 'label' => 'General (Tutti)'],
                                        ['value' => 'pg', 'label' => 'Parental Guidance'],
                                        ['value' => 'pg-13', 'label' => 'PG-13'],
                                        ['value' => 'r', 'label' => 'Restricted'],
                                    ],
                                ],
                                [
                                    'key' => 'api_tenor_enabled',
                                    'label' => 'API Tenor',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita ricerca GIF con Tenor',
                                ],
                                [
                                    'key' => 'api_tenor_key',
                                    'label' => 'Tenor API Key',
                                    'type' => 'text',
                                    'placeholder' => 'xxxxxxxxxxxxxxxx',
                                    'desc' => 'API Key da https://tenor.com/developer',
                                ],
                                [
                                    'key' => 'api_unsplash_enabled',
                                    'label' => 'Unsplash API',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita ricerca immagini stock da Unsplash',
                                ],
                                [
                                    'key' => 'api_unsplash_key',
                                    'label' => 'Unsplash Access Key',
                                    'type' => 'text',
                                    'placeholder' => 'xxxxxxxxxxxxxxxx',
                                    'desc' => 'Access Key da https://unsplash.com/developers',
                                ],
                                [
                                    'key' => 'api_cloudinary_enabled',
                                    'label' => 'Cloudinary',
                                    'type' => 'checkbox',
                                    'desc' => 'Usa Cloudinary per ottimizzazione immagini',
                                ],
                                [
                                    'key' => 'api_cloudinary_name',
                                    'label' => 'Cloudinary Cloud Name',
                                    'type' => 'text',
                                    'placeholder' => 'tuocloudname',
                                ],
                                [
                                    'key' => 'api_cloudinary_key',
                                    'label' => 'Cloudinary API Key',
                                    'type' => 'text',
                                    'placeholder' => 'xxxxxxxxxxxxxxxx',
                                ],
                                [
                                    'key' => 'api_cloudinary_secret',
                                    'label' => 'Cloudinary API Secret',
                                    'type' => 'password',
                                    'placeholder' => 'xxxxxxxxxxxxxxxx',
                                ],
                            ],
                            'media' => [
                                [
                                    'key' => 'media_max_image_size',
                                    'label' => 'Dimensione max immagine (MB)',
                                    'type' => 'text',
                                    'placeholder' => '10',
                                ],
                                [
                                    'key' => 'media_max_video_size',
                                    'label' => 'Dimensione max video (MB)',
                                    'type' => 'text',
                                    'placeholder' => '100',
                                ],
                                [
                                    'key' => 'media_allowed_images',
                                    'label' => 'Formati immagini permessi',
                                    'type' => 'text',
                                    'placeholder' => 'jpg,jpeg,png,gif,webp',
                                ],
                                [
                                    'key' => 'media_allowed_videos',
                                    'label' => 'Formati video permessi',
                                    'type' => 'text',
                                    'placeholder' => 'mp4,mov,avi,webm',
                                ],
                                [
                                    'key' => 'media_story_duration',
                                    'label' => 'Durata story (secondi)',
                                    'type' => 'text',
                                    'placeholder' => '15',
                                ],
                                [
                                    'key' => 'media_carousel_limit',
                                    'label' => 'Max foto carousel',
                                    'type' => 'text',
                                    'placeholder' => '10',
                                ],
                                [
                                    'key' => 'media_compression_enabled',
                                    'label' => 'Compressione automatica',
                                    'type' => 'checkbox',
                                    'desc' => 'Comprimi automaticamente le immagini uploadate',
                                ],
                                [
                                    'key' => 'media_thumbnail_size',
                                    'label' => 'Dimensione thumbnail',
                                    'type' => 'text',
                                    'placeholder' => '300',
                                ],
                                [
                                    'key' => 'media_video_processing_enabled',
                                    'label' => 'Elaborazione video (FFmpeg)',
                                    'type' => 'checkbox',
                                    'desc' => 'Genera durata e anteprima video con FFmpeg',
                                ],
                                [
                                    'key' => 'media_ffmpeg_path',
                                    'label' => 'Percorso FFmpeg',
                                    'type' => 'text',
                                    'placeholder' => '/usr/bin/ffmpeg',
                                    'desc' => 'Percorso completo o comando FFmpeg',
                                ],
                                [
                                    'key' => 'media_ffprobe_path',
                                    'label' => 'Percorso FFprobe',
                                    'type' => 'text',
                                    'placeholder' => '/usr/bin/ffprobe',
                                    'desc' => 'Percorso completo o comando FFprobe',
                                ],
                                [
                                    'key' => 'media_video_thumbnail_width',
                                    'label' => 'Larghezza thumbnail video (px)',
                                    'type' => 'text',
                                    'placeholder' => '640',
                                ],
                                [
                                    'key' => 'media_video_thumbnail_second',
                                    'label' => 'Secondo anteprima video',
                                    'type' => 'text',
                                    'placeholder' => '1',
                                ],
                            ],
                            'engagement' => [
                                [
                                    'key' => 'engagement_like_enabled',
                                    'label' => 'Like attivi',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti agli utenti di mettere like',
                                ],
                                [
                                    'key' => 'engagement_comment_enabled',
                                    'label' => 'Commenti attivi',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti agli utenti di commentare',
                                ],
                                [
                                    'key' => 'engagement_share_enabled',
                                    'label' => 'Condivisioni attive',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti agli utenti di condividere post',
                                ],
                                [
                                    'key' => 'engagement_save_enabled',
                                    'label' => 'Salvataggio post attivo',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti agli utenti di salvare i post',
                                ],
                                [
                                    'key' => 'engagement_dm_enabled',
                                    'label' => 'Messaggi diretti attivi',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti messaggi diretti tra utenti',
                                ],
                                [
                                    'key' => 'engagement_follow_enabled',
                                    'label' => 'Follow attivo',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti agli utenti di seguire altri utenti',
                                ],
                                [
                                    'key' => 'engagement_story_reply_enabled',
                                    'label' => 'Risposte alle story',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti risposte alle stories',
                                ],
                                [
                                    'key' => 'engagement_story_reaction_enabled',
                                    'label' => 'Reazioni alle story',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti reazioni emoji alle stories',
                                ],
                            ],
                            'profile' => [
                                [
                                    'key' => 'profile_allow_private',
                                    'label' => 'Account privati',
                                    'type' => 'checkbox',
                                    'desc' => 'Permetti agli utenti di avere account privati',
                                ],
                                [
                                    'key' => 'profile_show_online',
                                    'label' => 'Stato online visibile',
                                    'type' => 'checkbox',
                                    'desc' => 'Mostra lo stato online agli altri utenti',
                                ],
                                [
                                    'key' => 'profile_show_stories_to_non_followers',
                                    'label' => 'Story a non follower',
                                    'type' => 'checkbox',
                                    'desc' => 'Mostra stories agli utenti che non ti seguono',
                                ],
                                [
                                    'key' => 'profile_show_activity_status',
                                    'label' => 'Mostra attività recente',
                                    'type' => 'checkbox',
                                    'desc' => 'Mostra attività recente',
                                ],
                                [
                                    'key' => 'profile_max_bio_length',
                                    'label' => 'Lunghezza max bio',
                                    'type' => 'text',
                                    'placeholder' => '150',
                                ],
                                [
                                    'key' => 'profile_max_username_length',
                                    'label' => 'Lunghezza max username',
                                    'type' => 'text',
                                    'placeholder' => '30',
                                ],
                                [
                                    'key' => 'profile_suggestions_enabled',
                                    'label' => 'Suggerimenti profili',
                                    'type' => 'checkbox',
                                    'desc' => 'Mostra suggerimenti di profili da seguire',
                                ],
                            ],
                            'moderation' => [
                                [
                                    'key' => 'moderation_auto_approve_posts',
                                    'label' => 'Auto-approvazione post',
                                    'type' => 'checkbox',
                                    'desc' => 'Approvazione automatica dei post',
                                ],
                                [
                                    'key' => 'moderation_report_cooldown',
                                    'label' => 'Cooldown segnalazioni (ore)',
                                    'type' => 'text',
                                    'placeholder' => '24',
                                ],
                                [
                                    'key' => 'moderation_max_reports_to_ban',
                                    'label' => 'Max segnalazioni per ban',
                                    'type' => 'text',
                                    'placeholder' => '5',
                                ],
                                [
                                    'key' => 'moderation_auto_hide_reports',
                                    'label' => 'Auto-nascondi contenuto',
                                    'type' => 'checkbox',
                                    'desc' => 'Nascondi automaticamente contenuto con troppe segnalazioni',
                                ],
                                [
                                    'key' => 'moderation_spam_detection',
                                    'label' => 'Rilevamento spam',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita rilevamento automatico spam',
                                ],
                                [
                                    'key' => 'moderation_block_words',
                                    'label' => 'Parole bloccate',
                                    'type' => 'textarea',
                                    'placeholder' => 'spam,scam,buy now',
                                ],
                            ],
                            'cache' => [
                                [
                                    'key' => 'cache_feed_enabled',
                                    'label' => 'Cache feed attiva',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita caching del feed per migliorare performance',
                                ],
                                [
                                    'key' => 'cache_feed_ttl',
                                    'label' => 'TTL cache feed (minuti)',
                                    'type' => 'text',
                                    'placeholder' => '5',
                                ],
                                [
                                    'key' => 'cache_profile_enabled',
                                    'label' => 'Cache profili attiva',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita caching dei profili',
                                ],
                                [
                                    'key' => 'cache_profile_ttl',
                                    'label' => 'TTL cache profili (minuti)',
                                    'type' => 'text',
                                    'placeholder' => '10',
                                ],
                                [
                                    'key' => 'cache_explore_enabled',
                                    'label' => 'Cache explore attiva',
                                    'type' => 'checkbox',
                                    'desc' => 'Abilita caching della pagina explore',
                                ],
                                [
                                    'key' => 'image_optimization_enabled',
                                    'label' => 'Ottimizzazione immagini',
                                    'type' => 'checkbox',
                                    'desc' => 'Ottimizza automaticamente le immagini per web',
                                ],
                            ],
                            'payment' => [
                                [
                                    'key' => 'stripe_sandbox',
                                    'label' => 'Modalità sandbox',
                                    'type' => 'checkbox',
                                    'desc' => 'Usa chiavi Stripe di test (sandbox)',
                                ],
                                [
                                    'key' => 'stripe_key',
                                    'label' => 'Chiave pubblicabile (Publishable Key)',
                                    'type' => 'text',
                                    'placeholder' => 'pk_test_... o pk_live_...',
                                ],
                                [
                                    'key' => 'stripe_secret',
                                    'label' => 'Chiave segreta (Secret Key)',
                                    'type' => 'password',
                                    'placeholder' => 'sk_test_... o sk_live_...',
                                ],
                                [
                                    'key' => 'stripe_webhook_secret',
                                    'label' => 'Webhook Secret',
                                    'type' => 'password',
                                    'placeholder' => 'whsec_...',
                                ],
                                [
                                    'key' => 'stripe_price_premium',
                                    'label' => 'ID Prezzo Premium (Stripe Price ID)',
                                    'type' => 'text',
                                    'placeholder' => 'price_...',
                                ],
                                [
                                    'key' => 'stripe_price_business',
                                    'label' => 'ID Prezzo Business (Stripe Price ID)',
                                    'type' => 'text',
                                    'placeholder' => 'price_...',
                                ],
                            ],
                        ];
                    @endphp

                    @php
                        $isEnglish = app()->getLocale() === 'en';
                        $humanizeKey = function (string $value) {
                            return \Illuminate\Support\Str::of($value)
                                ->replace('_', ' ')
                                ->replace('2fa', '2FA')
                                ->replace('api', 'API')
                                ->replace('ttl', 'TTL')
                                ->title()
                                ->toString();
                        };
                        $translateFallbackText = function ($text) use ($isEnglish) {
                            if (!$isEnglish || !is_string($text) || $text === '') {
                                return $text;
                            }

                            return strtr($text, [
                                // Exact labels
                                'Logo del sito' => 'Site logo',
                                'Nome del sito' => 'Site name',
                                'Descrizione del sito' => 'Site description',
                                'Parole chiave SEO' => 'SEO keywords',
                                'ModalitÃ  manutenzione' => 'Maintenance mode',
                                'Messaggio manutenzione' => 'Maintenance message',
                                'Email amministratore' => 'Administrator email',
                                'Notifica nuovo utente' => 'New user notification',
                                'Notifica nuova segnalazione' => 'New report notification',
                                'Notifica nuovo post' => 'New post notification',
                                'Notifica nuova storia' => 'New story notification',
                                'Riepilogo giornaliero' => 'Daily summary',
                                'Riepilogo settimanale' => 'Weekly summary',
                                'Notifica attivitÃ  sospetta' => 'Suspicious activity notification',
                                'Notifica alert sistema' => 'System alert notification',
                                'Giorno riepilogo' => 'Summary day',
                                'Ora riepilogo' => 'Summary time',
                                'Driver email' => 'Email driver',
                                'Host SMTP' => 'SMTP host',
                                'Porta SMTP' => 'SMTP port',
                                'Username SMTP' => 'SMTP username',
                                'Password SMTP' => 'SMTP password',
                                'Crittografia' => 'Encryption',
                                'Email mittente' => 'Sender email',
                                'Nome mittente' => 'Sender name',
                                'Notifiche push' => 'Push notifications',
                                'Notifica like' => 'Like notification',
                                'Notifica commento' => 'Comment notification',
                                'Notifica follow' => 'Follow notification',
                                'Notifica messaggio' => 'Message notification',
                                'Notifica menzione' => 'Mention notification',
                                'Notifica post salvato' => 'Saved-post notification',
                                'Notifica condivisione' => 'Share notification',
                                'Tentativi login massimi' => 'Max login attempts',
                                'Durata blocco (minuti)' => 'Lockout duration (minutes)',
                                'Lunghezza minima password' => 'Minimum password length',
                                'Richiedi maiuscola' => 'Require uppercase letter',
                                'Richiedi numero' => 'Require number',
                                'Richiedi carattere speciale' => 'Require special character',
                                'Timeout sessione (minuti)' => 'Session timeout (minutes)',
                                'Autenticazione a due fattori' => 'Two-factor authentication',
                                'Captcha attivo' => 'Captcha enabled',
                                'Captcha su login' => 'Captcha on login',
                                'Captcha su registrazione' => 'Captcha on registration',
                                'Registrazione utenti' => 'User registration',
                                'Ricordami' => 'Remember me',
                                'Login Google' => 'Google login',
                                'Login Facebook' => 'Facebook login',
                                'Login Apple' => 'Apple login',
                                'Verifica email' => 'Email verification',
                                'Sessioni massime' => 'Maximum sessions',
                                'Reset password obbligatorio' => 'Forced password reset',
                                'Giorni per reset password' => 'Days before password reset',
                                'Dimensione max immagine (MB)' => 'Max image size (MB)',
                                'Dimensione max video (MB)' => 'Max video size (MB)',
                                'Formati immagini permessi' => 'Allowed image formats',
                                'Formati video permessi' => 'Allowed video formats',
                                'Durata story (secondi)' => 'Story duration (seconds)',
                                'Max foto carousel' => 'Max carousel photos',
                                'Compressione automatica' => 'Automatic compression',
                                'Dimensione thumbnail' => 'Thumbnail size',
                                'Like attivi' => 'Likes enabled',
                                'Commenti attivi' => 'Comments enabled',
                                'Condivisioni attive' => 'Shares enabled',
                                'Salvataggio post attivo' => 'Post saving enabled',
                                'Messaggi diretti attivi' => 'Direct messages enabled',
                                'Follow attivo' => 'Follow enabled',
                                'Risposte alle story' => 'Story replies',
                                'Reazioni alle story' => 'Story reactions',
                                'Account privati' => 'Private accounts',
                                'Stato online visibile' => 'Online status visibility',
                                'Story a non follower' => 'Stories to non-followers',
                                'Mostra attivitÃ  recente' => 'Show recent activity',
                                'Lunghezza max bio' => 'Max bio length',
                                'Lunghezza max username' => 'Max username length',
                                'Suggerimenti profili' => 'Profile suggestions',
                                'Auto-approvazione post' => 'Auto-approve posts',
                                'Cooldown segnalazioni (ore)' => 'Report cooldown (hours)',
                                'Max segnalazioni per ban' => 'Max reports before ban',
                                'Auto-nascondi contenuto' => 'Auto-hide content',
                                'Rilevamento spam' => 'Spam detection',
                                'Parole bloccate' => 'Blocked words',
                                'Cache feed attiva' => 'Feed cache enabled',
                                'TTL cache feed (minuti)' => 'Feed cache TTL (minutes)',
                                'Cache profili attiva' => 'Profile cache enabled',
                                'TTL cache profili (minuti)' => 'Profile cache TTL (minutes)',
                                'Cache explore attiva' => 'Explore cache enabled',
                                'Ottimizzazione immagini' => 'Image optimization',

                                // Exact descriptions
                                'Carica il logo del sito (PNG, JPG, SVG)' => 'Upload the site logo (PNG, JPG, SVG).',
                                'Carica la favicon (ICO, PNG, 32x32)' => 'Upload the favicon (ICO, PNG, 32x32).',
                                'Disattiva il sito per tutti gli utenti non admin' =>
                                    'Disable the site for all non-admin users.',
                                'Email dove ricevere tutte le notifiche amministrative' =>
                                    'Email address to receive all administrative notifications.',
                                'Invia email quando si registra un nuovo utente' =>
                                    'Send an email when a new user registers.',
                                'Invia email quando viene effettuata una segnalazione' =>
                                    'Send an email when a report is submitted.',
                                'Invia email quando viene pubblicato un nuovo post' =>
                                    'Send an email when a new post is published.',
                                'Invia email quando viene pubblicata una nuova storia' =>
                                    'Send an email when a new story is published.',
                                'Invia email con riepilogo giornaliero delle attivitÃ ' =>
                                    'Send a daily activity summary email.',
                                'Invia email con riepilogo settimanale delle attivitÃ ' =>
                                    'Send a weekly activity summary email.',
                                'Invia email per attivitÃ  sospette (tentativi login falliti, ecc.)' =>
                                    'Send an email for suspicious activity (failed logins, etc.).',
                                'Invia email per alert di sistema' => 'Send an email for system alerts.',
                                'Abilita le notifiche push per gli utenti' => 'Enable push notifications for users.',
                                'Notifica quando qualcuno mette like' => 'Notify when someone likes.',
                                'Notifica quando qualcuno commenta' => 'Notify when someone comments.',
                                'Notifica quando qualcuno ti segue' => 'Notify when someone follows you.',
                                'Notifica quando ricevi un messaggio' => 'Notify when you receive a message.',
                                'Notifica quando vieni menzionato' => 'Notify when you are mentioned.',
                                'Notifica quando qualcuno salva il tuo post' => 'Notify when someone saves your post.',
                                'Notifica quando qualcuno condivide il tuo post' =>
                                    'Notify when someone shares your post.',
                                'Richiedi almeno una lettera maiuscola' => 'Require at least one uppercase letter.',
                                'Richiedi almeno un numero' => 'Require at least one number.',
                                'Richiedi almeno un carattere speciale' => 'Require at least one special character.',
                                'Abilita l autenticazione a due fattori' => 'Enable two-factor authentication.',
                                'Abilita captcha globale' => 'Enable global captcha.',
                                'Mostra captcha nella pagina di login' => 'Show captcha on the login page.',
                                'Mostra captcha nella pagina di registrazione' =>
                                    'Show captcha on the registration page.',
                                'Site key da Google reCAPTCHA' => 'Site key from Google reCAPTCHA.',
                                'Secret key da Google reCAPTCHA' => 'Secret key from Google reCAPTCHA.',
                                'Permetti la registrazione di nuovi utenti' => 'Allow new user registrations.',
                                'Abilita lopzione Ricordami al login' => 'Enable the Remember Me option on login.',
                                'Abilita login con Google' => 'Enable login with Google.',
                                'Client ID da Google Cloud Console' => 'Client ID from Google Cloud Console.',
                                'Client Secret da Google Cloud Console' => 'Client Secret from Google Cloud Console.',
                                'Abilita login con Facebook' => 'Enable login with Facebook.',
                                'App ID da Facebook Developers' => 'App ID from Facebook Developers.',
                                'App Secret da Facebook Developers' => 'App Secret from Facebook Developers.',
                                'Abilita login con Apple' => 'Enable login with Apple.',
                                'Service ID da Apple Developer' => 'Service ID from Apple Developer.',
                                'Team ID e Key ID da Apple Developer' => 'Team ID and Key ID from Apple Developer.',
                                'Richiedi verifica email dopo registrazione' =>
                                    'Require email verification after registration.',
                                'Forza il reset password dopo X giorni' => 'Force password reset after X days.',
                                'Abilita ricerca GIF con Giphy' => 'Enable GIF search with Giphy.',
                                'API Key da https://developers.giphy.com' =>
                                    'API key from https://developers.giphy.com',
                                'Abilita ricerca GIF con Tenor' => 'Enable GIF search with Tenor.',
                                'API Key da https://tenor.com/developer' => 'API key from https://tenor.com/developer',
                                'Abilita ricerca immagini stock da Unsplash' =>
                                    'Enable stock image search from Unsplash.',
                                'Access Key da https://unsplash.com/developers' =>
                                    'Access key from https://unsplash.com/developers',
                                'Usa Cloudinary per ottimizzazione immagini' =>
                                    'Use Cloudinary for image optimization.',
                                'Comprimi automaticamente le immagini uploadate' =>
                                    'Automatically compress uploaded images.',
                                'Permetti agli utenti di mettere like' => 'Allow users to like.',
                                'Permetti agli utenti di commentare' => 'Allow users to comment.',
                                'Permetti agli utenti di condividere post' => 'Allow users to share posts.',
                                'Permetti agli utenti di salvare i post' => 'Allow users to save posts.',
                                'Permetti messaggi diretti tra utenti' => 'Allow direct messages between users.',
                                'Permetti agli utenti di seguire altri utenti' => 'Allow users to follow other users.',
                                'Permetti risposte alle stories' => 'Allow story replies.',
                                'Permetti reazioni emoji alle stories' => 'Allow emoji reactions to stories.',
                                'Permetti agli utenti di avere account privati' =>
                                    'Allow users to have private accounts.',
                                'Mostra lo stato online agli altri utenti' => 'Show online status to other users.',
                                'Mostra stories agli utenti che non ti seguono' =>
                                    'Show stories to users who do not follow you.',
                                'Mostra attivitÃ  recente' => 'Show recent activity.',
                                'Mostra suggerimenti di profili da seguire' => 'Show profile suggestions to follow.',
                                'Approvazione automatica dei post' => 'Automatically approve posts.',
                                'Nascondi automaticamente contenuto con troppe segnalazioni' =>
                                    'Automatically hide content with too many reports.',
                                'Abilita rilevamento automatico spam' => 'Enable automatic spam detection.',
                                'Abilita caching del feed per migliorare performance' =>
                                    'Enable feed caching to improve performance.',
                                'Abilita caching dei profili' => 'Enable profile caching.',
                                'Abilita caching della pagina explore' => 'Enable explore-page caching.',
                                'Ottimizza automaticamente le immagini per web' =>
                                    'Automatically optimize images for the web.',

                                // Placeholders / option labels
                                'Breve descrizione...' => 'Short description...',
                                'Il sito Ã¨ in manutenzione...' => 'The site is under maintenance...',
                                'Email di destinazione' => 'Destination email',
                                'General (Tutti)' => 'General (All)',

                                'Abilita ' => 'Enable ',
                                'Disattiva ' => 'Disable ',
                                'Invia email quando ' => 'Send email when ',
                                'Invia email con ' => 'Send email with ',
                                'Invia email per ' => 'Send email for ',
                                'Notifica ' => 'Notify ',
                                'Notifiche ' => 'Notifications ',
                                'Notifica' => 'Notification',
                                'Durata blocco' => 'Lockout duration',
                                'Lunghezza minima password' => 'Minimum password length',
                                'Richiedi ' => 'Require ',
                                'Timeout sessione' => 'Session timeout',
                                'Autenticazione a due fattori' => 'Two-factor authentication',
                                'Tentativi login massimi' => 'Maximum login attempts',
                                'Giorno riepilogo' => 'Summary day',
                                'Ora riepilogo' => 'Summary time',
                                'Parole bloccate' => 'Blocked words',
                                'Nessuna' => 'None',
                                'Lunedì' => 'Monday',
                                'Martedì' => 'Tuesday',
                                'Mercoledì' => 'Wednesday',
                                'Giovedì' => 'Thursday',
                                'Venerdì' => 'Friday',
                                'Sabato' => 'Saturday',
                                'Domenica' => 'Sunday',
                                'Carica ' => 'Upload ',
                                'Nome del sito' => 'Site name',
                                'Descrizione del sito' => 'Site description',
                                'Email amministratore' => 'Administrator email',
                                'Email mittente' => 'Sender email',
                                'Nome mittente' => 'Sender name',
                                'Crittografia' => 'Encryption',
                                'storie' => 'stories',
                                'attività' => 'activities',
                                'impostazioni' => 'settings',
                                'segnalazioni' => 'reports',
                                'profili' => 'profiles',
                            ]);
                        };

                        $settingText = function (array $section, string $type) use (
                            $humanizeKey,
                            $translateFallbackText,
                        ) {
                            $langKey = "ui.admin_settings.{$section['key']}.{$type}";
                            $translated = __($langKey);
                            if ($translated !== $langKey) {
                                return $translated;
                            }

                            if ($type === 'label') {
                                $label = $section['label'] ?? $humanizeKey($section['key']);
                                return $translateFallbackText($label);
                            }

                            if ($type === 'desc') {
                                return $translateFallbackText($section['desc'] ?? null);
                            }

                            if ($type === 'placeholder') {
                                return $translateFallbackText($section['placeholder'] ?? null);
                            }

                            return null;
                        };
                    @endphp

                    @foreach ($sections[$activeGroup] ?? [] as $section)
                        @if ($section['type'] === 'text' || $section['type'] === 'email' || $section['type'] === 'password')
                            <div data-setting-highlight="{{ $section['key'] }}"
                                class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm mb-6 border border-gray-100 dark:border-gray-700 transition-all duration-300">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    {{ $settingText($section, 'label') }}
                                </label>
                                <input type="{{ $section['type'] }}" name="settings[{{ $section['key'] }}]"
                                    value="{{ old('settings.' . $section['key'], App\Models\Setting::get($section['key'], '')) }}"
                                    class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                    placeholder="{{ $settingText($section, 'placeholder') ?? '' }}">
                                @isset($section['desc'])
                                    <p class="text-sm text-gray-500 mt-2">{{ $settingText($section, 'desc') }}</p>
                                @endisset
                            </div>
                        @elseif($section['type'] === 'image')
                            <div data-setting-highlight="{{ $section['key'] }}"
                                class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm mb-6 border border-gray-100 dark:border-gray-700 transition-all duration-300">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    {{ $settingText($section, 'label') }}
                                </label>
                                @if (App\Models\Setting::get($section['key']))
                                    <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                        <p class="text-sm text-gray-500 mb-2">{{ __('ui.preview') }}:</p>
                                        @if ($section['key'] === 'site_favicon')
                                            <img src="{{ asset('storage/' . App\Models\Setting::get($section['key'])) }}"
                                                alt="{{ __('ui.favicon') }}" class="w-12 h-12 rounded-lg mx-auto">
                                        @else
                                            <img src="{{ asset('storage/' . App\Models\Setting::get($section['key'])) }}"
                                                alt="{{ __('ui.logo') }}" class="h-16 mx-auto">
                                        @endif
                                    </div>
                                @endif
                                <div class="relative">
                                    <input type="file" name="{{ $section['key'] }}"
                                        class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100"
                                        accept="image/*">
                                </div>
                                <input type="hidden" name="settings[{{ $section['key'] }}]"
                                    value="{{ App\Models\Setting::get($section['key'], '') }}">
                                @isset($section['desc'])
                                    <p class="text-sm text-gray-500 mt-2">{{ $settingText($section, 'desc') }}</p>
                                @endisset
                            </div>
                        @elseif($section['type'] === 'textarea')
                            <div data-setting-highlight="{{ $section['key'] }}"
                                class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm mb-6 border border-gray-100 dark:border-gray-700 transition-all duration-300">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    {{ $settingText($section, 'label') }}
                                </label>
                                <textarea name="settings[{{ $section['key'] }}]" rows="3"
                                    class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                                    placeholder="{{ $settingText($section, 'placeholder') ?? '' }}">{{ old('settings.' . $section['key'], App\Models\Setting::get($section['key'], '')) }}</textarea>
                                @isset($section['desc'])
                                    <p class="text-sm text-gray-500 mt-2">{{ $settingText($section, 'desc') }}</p>
                                @endisset
                            </div>
                        @elseif($section['type'] === 'checkbox')
                            <div data-setting-highlight="{{ $section['key'] }}"
                                class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm mb-6 border border-gray-100 dark:border-gray-700 transition-all duration-300">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">
                                            {{ $settingText($section, 'label') }}
                                        </p>
                                        @isset($section['desc'])
                                            <p class="text-sm text-gray-500 mt-1">{{ $settingText($section, 'desc') }}</p>
                                        @endisset
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer"
                                            name="settings[{{ $section['key'] }}]" value="1"
                                            {{ App\Models\Setting::get($section['key'], '0') === '1' ? 'checked' : '' }}>
                                        <div
                                            class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 dark:peer-focus:ring-orange-800 rounded-full dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all dark:border-gray-600 peer-checked:bg-gradient-to-r peer-checked:from-orange-500 peer-checked:to-pink-500">
                                        </div>
                                    </label>
                                </div>
                            </div>
                        @elseif($section['type'] === 'select')
                            <div data-setting-highlight="{{ $section['key'] }}"
                                class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm mb-6 border border-gray-100 dark:border-gray-700 transition-all duration-300">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    {{ $settingText($section, 'label') }}
                                </label>
                                <select name="settings[{{ $section['key'] }}]"
                                    class="w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all">
                                    @foreach ($section['options'] as $option)
                                        @php
                                            $optionLabelKey = "ui.admin_settings.{$section['key']}.options.{$option['value']}";
                                            $optionLabel = __($optionLabelKey);
                                            if ($optionLabel === $optionLabelKey) {
                                                $optionLabel = $translateFallbackText(
                                                    $option['label'] ?? $humanizeKey((string) $option['value']),
                                                );
                                            }
                                        @endphp
                                        <option value="{{ $option['value'] }}"
                                            {{ App\Models\Setting::get($section['key']) === $option['value'] ? 'selected' : '' }}>
                                            {{ $optionLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                @isset($section['desc'])
                                    <p class="text-sm text-gray-500 mt-2">{{ $settingText($section, 'desc') }}</p>
                                @endisset
                            </div>
                        @endif
                    @endforeach

                    @if ($activeGroup === 'email')
                        <!-- Test Email Section -->
                        <div
                            class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm mb-6 border border-gray-100 dark:border-gray-700">
                            <h3 class="font-semibold text-gray-900 dark:text-white mb-4">
                                <i class="fas fa-paper-plane text-orange-500 mr-2"></i>{{ __('ui.test_email') }}
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                                {{ __('ui.test_email_desc') }}
                            </p>
                            <form action="{{ route('admin.settings.test-email') }}" method="POST" class="flex gap-4">
                                @csrf
                                <input type="email" name="test_email" value="{{ auth()->user()->email }}"
                                    placeholder="{{ __('ui.destination_email') }}"
                                    class="flex-1 px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-orange-500"
                                    required>
                                <button type="submit"
                                    class="px-6 py-3 bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white font-semibold rounded-xl transition-all shadow-lg">
                                    <i class="fas fa-paper-plane mr-2"></i>{{ __('ui.send_test') }}
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- Bottoni -->
                    <div class="flex items-center gap-4 mt-8">
                        <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-orange-500 to-pink-500 hover:from-orange-600 hover:to-pink-600 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-save mr-2"></i>{{ __('ui.save_settings') }}
                        </button>
                        <a href="{{ route('admin.settings', ['group' => $activeGroup]) }}"
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition-colors">
                            <i class="fas fa-undo mr-2"></i>{{ __('ui.cancel') }}
                        </a>
                    </div>
                </form>

                <!-- Reset impostazioni -->
                <div class="mt-8 pt-6 border-t dark:border-gray-700">
                    <form action="{{ route('admin.settings.reset') }}" method="POST"
                        onsubmit="return confirm('{{ __('ui.reset_settings_confirm') }}');">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="group" value="{{ $activeGroup }}">
                        <button type="submit" class="text-red-500 hover:text-red-600 text-sm font-medium">
                            <i class="fas fa-trash-alt mr-1"></i>{{ __('ui.reset_default_settings') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar destra - Info account -->
            <div class="lg:w-72 flex-shrink-0">
                <div
                    class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm sticky top-4 border border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('ui.admin_account') }}
                    </h3>
                    <div class="flex items-center gap-4 mb-4 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                        <img src="{{ asset('storage/' . (auth()->user()->profile->avatar ?? 'images/def-avatar.png')) }}"
                            alt="{{ auth()->user()->name }}" class="w-14 h-14 rounded-xl object-cover">
                        <div>
                            <p class="font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                            <p class="text-sm text-orange-500 mt-1">
                                <i class="fas fa-shield-alt mr-1"></i>{{ __('ui.admin') }}
                            </p>
                        </div>
                    </div>
                    <div class="space-y-2 pt-4 border-t dark:border-gray-700">
                        <a href="{{ route('home') }}"
                            class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="text-gray-300 dark:text-white w-4" viewBox="0 0 24 24"
                                fill="none">
                                <path opacity="0.5"
                                    d="M2.36407 12.9579C1.98463 10.3208 1.79491 9.00229 2.33537 7.87495C2.87583 6.7476 4.02619 6.06234 6.32691 4.69181L7.71175 3.86687C9.80104 2.62229 10.8457 2 12 2C13.1543 2 14.199 2.62229 16.2882 3.86687L17.6731 4.69181C19.9738 6.06234 21.1242 6.7476 21.6646 7.87495C22.2051 9.00229 22.0154 10.3208 21.6359 12.9579L21.3572 14.8952C20.8697 18.2827 20.626 19.9764 19.451 20.9882C18.2759 22 16.5526 22 13.1061 22H10.8939C7.44737 22 5.72409 22 4.54903 20.9882C3.37396 19.9764 3.13025 18.2827 2.64284 14.8952L2.36407 12.9579Z"
                                    stroke="currentColor" stroke-width="1.5"></path>
                                <path d="M15 18H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                </path>
                            </svg>
                            <span class="text-gray-700 dark:text-gray-300">{{ __('ui.go_to_site') }}</span>
                        </a>
                        <a href="{{ route('profile.show', auth()->user()->profile->username ?? 'me') }}"
                            class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-sm">
                            <i class="fas fa-user text-blue-500 w-5"></i>
                            <span class="text-gray-700 dark:text-gray-300">{{ __('ui.profile') }}</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors text-sm text-left">
                                <i class="fas fa-sign-out-alt text-red-500 w-5"></i>
                                <span class="text-gray-700 dark:text-gray-300">{{ __('ui.logout') }}</span>
                            </button>
                        </form>
                    </div>
                    <div class="mt-4 pt-4 border-t dark:border-gray-700 text-xs text-gray-500">
                        <p><i class="fas fa-info-circle mr-1"></i>{{ __('ui.admin_panel') }} v1.0</p>
                        <p class="mt-1"><i class="fas fa-code mr-1"></i>Laravel {{ app()->version() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
