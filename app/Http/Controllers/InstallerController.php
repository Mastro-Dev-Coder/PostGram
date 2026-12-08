<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\Setting;

class InstallerController extends Controller
{
    protected $steps = [
        'requirements' => 'Requisiti',
        'license' => 'Licenza',
        'database' => 'Database',
        'site' => 'Configurazione Sito',
        'admin' => 'Amministratore',
        'install' => 'Installazione',
    ];

    // Step 1: Requirements dinamici
    protected function getRequirements()
    {
        return [
            'php' => [
                'label' => 'PHP Version >= 8.1',
                'icon' => 'fa-code',
                'ok' => version_compare(PHP_VERSION, '8.1.0', '>=')
            ],
            'mysql' => [
                'label' => 'MySQL / MariaDB',
                'icon' => 'fa-database',
                'ok' => extension_loaded('pdo_mysql')
            ],
            'extensions' => [
                'label' => 'Estensioni PHP richieste',
                'icon' => 'fa-folder',
                'ok' => collect(['openssl', 'mbstring', 'tokenizer', 'xml', 'ctype', 'json'])
                    ->every(fn($ext) => extension_loaded($ext))
            ],
            'upload' => [
                'label' => 'Upload File Size >= 10MB',
                'icon' => 'fa-upload',
                'ok' => (int) ini_get('upload_max_filesize') >= 10
            ],
            'openssl' => [
                'label' => 'OpenSSL PHP Extension',
                'icon' => 'fa-key',
                'ok' => extension_loaded('openssl')
            ],
        ];
    }

    // Index: primo accesso all'installer
    public function index()
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        return view('installer.index', [
            'steps' => $this->steps,
            'currentStep' => 'requirements',
            'requirements' => $this->getRequirements()
        ]);
    }

    // Mostra uno step specifico
    public function step(Request $request, string $step)
    {
        if ($this->isInstalled()) {
            return redirect('/');
        }

        if (!array_key_exists($step, $this->steps)) {
            return redirect()->route('installer.index');
        }

        $data = $request->session()->get('installer_data', []);

        $extra = [];
        if ($step === 'requirements') {
            $extra['requirements'] = $this->getRequirements();
        }

        return view('installer.index', array_merge([
            'steps' => $this->steps,
            'currentStep' => $step,
            'stepData' => $data
        ], $extra));
    }

    // Salva i dati di uno step
    public function postStep(Request $request)
    {
        // Rimuoviamo il check isInstalled per permettere la navigazione
        // if ($this->isInstalled()) {
        //     return redirect('/');
        // }

        $step = $request->get('step');

        if (!$step || !array_key_exists($step, $this->steps)) {
            return redirect()->route('installer.index');
        }

        $this->validateStep($request, $step);

        $data = $request->session()->get('installer_data', []);
        $data[$step] = $request->except(['_token', 'step']);
        $request->session()->put('installer_data', $data);

        // Vai al prossimo step
        $stepKeys = array_keys($this->steps);
        $currentIndex = array_search($step, $stepKeys);

        if ($currentIndex !== false && $currentIndex < count($stepKeys) - 1) {
            $nextStep = $stepKeys[$currentIndex + 1];
            return redirect()->route('installer.step', ['step' => $nextStep]);
        }

        return redirect()->route('installer.step', ['step' => 'install']);
    }

    protected function validateStep(Request $request, string $step): void
    {
        if ($step === 'database') {
            $request->validate([
                'host' => ['required', 'string', 'max:255'],
                'port' => ['required', 'integer', 'between:1,65535'],
                'database' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:255'],
                'password' => ['nullable', 'string'],
            ]);
        }

        if ($step === 'site') {
            $request->validate([
                'site_name' => ['required', 'string', 'max:255'],
                'site_description' => ['nullable', 'string', 'max:1000'],
                'site_url' => ['nullable', 'url', 'max:255'],
                'site_language' => ['nullable', 'in:it,en'],
                'site_timezone' => ['nullable', 'timezone'],
            ]);
        }

        if ($step === 'admin') {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }
    }

    // Test della connessione al database
    public function testDatabase(Request $request)
    {
        $host = $request->get('host');
        $port = $request->get('port', 3306);
        $database = $request->get('database');
        $username = $request->get('username');
        $password = $request->get('password');

        try {
            config([
                'database.connections.temp_mysql' => [
                    'driver' => 'mysql',
                    'host' => $host,
                    'port' => $port,
                    'database' => $database,
                    'username' => $username,
                    'password' => $password,
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                ]
            ]);

            DB::connection('temp_mysql')->getPdo();

            return response()->json([
                'success' => true,
                'message' => 'Connessione al database riuscita!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errore di connessione: ' . $e->getMessage()
            ]);
        }
    }

    // Esegue l’installazione
    public function install(Request $request)
    {
        if ($this->isInstalled()) {
            return response()->json([
                'success' => false,
                'message' => 'Il sito è già installato'
            ]);
        }

        $data = $request->session()->get('installer_data', []);

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Dati di installazione mancanti'
            ]);
        }

        try {
            $db = $data['database'] ?? [];
            config([
                'database.connections.mysql' => [
                    'driver' => 'mysql',
                    'host' => $db['host'] ?? '127.0.0.1',
                    'port' => $db['port'] ?? 3306,
                    'database' => $db['database'] ?? 'postgram',
                    'username' => $db['username'] ?? 'root',
                    'password' => $db['password'] ?? '',
                    'charset' => 'utf8mb4',
                    'collation' => 'utf8mb4_unicode_ci',
                    'prefix' => '',
                ]
            ]);

            DB::purge('mysql');
            DB::reconnect('mysql');
            DB::connection('mysql')->getPdo();

            $tables = DB::select('SHOW TABLES');
            $key = 'Tables_in_' . ($db['database'] ?? 'postgram');
            foreach ($tables as $table) {
                DB::statement("DROP TABLE IF EXISTS `{$table->$key}`;");
            }

            Artisan::call('migrate', ['--force' => true]);

            $this->seedDatabase($data);

            $this->markAsInstalled($data);

            $request->session()->forget('installer_data');

            return response()->json([
                'success' => true,
                'message' => 'Installazione completata con successo!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errore durante l\'installazione: ' . $e->getMessage()
            ]);
        }
    }

    protected function resetDatabaseSchema(): void
    {
        $connection = DB::connection('mysql');
        $schema = Schema::connection('mysql');

        try {
            $connection->statement('SET FOREIGN_KEY_CHECKS=0');
        } catch (\Throwable $e) {
            // Ignore if the driver does not support this statement.
        }

        if (method_exists($schema, 'dropAllViews')) {
            $schema->dropAllViews();
        }

        if (method_exists($schema, 'dropAllTables')) {
            $schema->dropAllTables();
        }

        if (method_exists($schema, 'dropAllTypes')) {
            $schema->dropAllTypes();
        }

        try {
            $connection->statement('SET FOREIGN_KEY_CHECKS=1');
        } catch (\Throwable $e) {
            // Ignore if the driver does not support this statement.
        }
    }

    protected function seedDatabase($data)
    {
        $siteData = $data['site'] ?? [];
        $adminData = $data['admin'] ?? [];

        Schema::disableForeignKeyConstraints();
        DB::table('users')->truncate();
        DB::table('settings')->truncate();
        Schema::enableForeignKeyConstraints();

        $user = User::create([
            'name' => $adminData['name'] ?? 'Admin',
            'email' => $adminData['email'] ?? 'admin@example.com',
            'password' => Hash::make($adminData['password'] ?? 'password'),
            'email_verified_at' => now(),
            'is_admin' => true,
            'username' => $adminData['username'] ?? 'admin',
            'bio' => '',
            'avatar' => 'images/def-avatar.png',
            'is_private' => false,
            'is_banned' => false,
        ]);

        $settings = [
            'site_name' => $siteData['site_name'] ?? 'Postgram',
            'site_description' => $siteData['site_description'] ?? 'A modern social media platform',
            'site_logo' => null,
            'site_favicon' => null,
            'site_keywords' => 'social,media,postgram',
            'site_maintenance_mode' => '0',
            'admin_email' => $adminData['email'] ?? 'admin@example.com',
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.mailtrap.io',
            'mail_port' => '2525',
            'mail_username' => null,
            'mail_password' => null,
            'mail_encryption' => 'tls',
            'mail_from_address' => 'noreply@postgram.test',
            'mail_from_name' => $siteData['site_name'] ?? 'Postgram',
            'site_installed' => '1',
            'site_installed_at' => now()->toDateTimeString(),
        ];

        foreach ($settings as $key => $value) {
            Setting::create([
                'key' => $key,
                'value' => $value,
                'group' => $this->getSettingGroup($key),
            ]);
        }

        try {
            Artisan::call('db:seed', ['--force' => true, '--class' => 'Database\\Seeders\\SettingSeeder']);
        } catch (\Exception $e) {
        }
    }

    protected function getSettingGroup($key)
    {
        $groups = [
            'site_name' => 'site',
            'site_description' => 'site',
            'site_logo' => 'site',
            'site_favicon' => 'site',
            'site_keywords' => 'site',
            'site_maintenance_mode' => 'site',
            'site_installed' => 'site',
            'site_installed_at' => 'site',
            'admin_email' => 'admin',
            'mail_mailer' => 'email',
            'mail_host' => 'email',
            'mail_port' => 'email',
            'mail_username' => 'email',
            'mail_password' => 'email',
            'mail_encryption' => 'email',
            'mail_from_address' => 'email',
            'mail_from_name' => 'email',
        ];

        return $groups[$key] ?? 'site';
        }
        
        protected function markAsInstalled($data)
        {
            $envPath = base_path('.env');
        
            if (!file_exists($envPath)) {
                return;
            }
        
            $envContent = File::get($envPath);
        
            if (preg_match("/^INSTALLED=/m", $envContent)) {
                $envContent = preg_replace(
                    "/^INSTALLED=.*$/m",
                    "INSTALLED=true",
                    $envContent
                );
            } else {
                $envContent .= "\nINSTALLED=true";
            }
        
            File::put($envPath, $envContent);
        }

    public function complete()
    {
        if (!$this->isInstalled()) {
            return redirect()->route('installer.index');
        }

        $adminEmail = Setting::where('key', 'admin_email')->value('value') ?? 'admin@postgram.test';

        return view('installer.complete', ['adminEmail' => $adminEmail]);
    }

    public function isInstalled()
    {
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            if (preg_match('/^INSTALLED=true/m', $envContent)) {
                return true;
            }
        }

        try {
            if (Schema::hasTable('settings')) {
                $setting = Setting::where('key', 'site_installed')->first();
                if ($setting && $setting->value === '1') {
                    return true;
                }
            }
        } catch (\Exception $e) {
        }

        return false;
    }

    public function status()
    {
        return response()->json([
            'installed' => $this->isInstalled()
        ]);
    }
}
