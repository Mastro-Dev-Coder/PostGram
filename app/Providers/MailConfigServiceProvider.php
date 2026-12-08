<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;

class MailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load mail settings from database on every request
        try {
            $this->configureMailFromDatabase();
        } catch (\Throwable $e) {
            // Ignore mail configuration errors during installer/bootstrap.
        }
    }

    /**
     * Configure mail settings from database
     */
    protected function configureMailFromDatabase(): void
    {
        $mailer = Setting::get('mail_mailer', 'smtp');
        $host = Setting::get('mail_host', '');
        $port = Setting::get('mail_port', 587);
        $encryption = Setting::get('mail_encryption', 'tls');
        $username = Setting::get('mail_username', '');
        $password = Setting::get('mail_password', '');
        $fromAddress = Setting::get('mail_from_address', 'noreply@example.com');
        $fromName = Setting::get('mail_from_name', 'Postgram');

        // Only configure if we have valid settings
        if (!empty($host)) {
            Config::set('mail.default', $mailer);
            Config::set('mail.mailers.' . $mailer, [
                'transport' => $mailer,
                'host' => $host,
                'port' => $port,
                'encryption' => $encryption,
                'username' => $username ?: null,
                'password' => $password ?: null,
                'timeout' => null,
                'auth_mode' => null,
            ]);
            Config::set('mail.from', [
                'address' => $fromAddress,
                'name' => $fromName,
            ]);
        }
    }
}
