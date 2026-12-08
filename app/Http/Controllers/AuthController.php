<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Mostrare la pagina di registrazione
     */
    public function showRegister()
    {
        if (Setting::get('login_registration_enabled', '1') !== '1') {
            return redirect()->route('login')
                ->with('error', 'La registrazione è attualmente disabilitata.');
        }

        return view('auth.register');
    }

    /**
     * Gestire la registrazione
     */
    public function register(Request $request)
    {
        if (Setting::get('login_registration_enabled', '1') !== '1') {
            return redirect()->route('login')
                ->with('error', 'La registrazione è attualmente disabilitata.');
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'confirmed'],
        ];

        if (Setting::get('security_captcha_enabled', '0') === '1' && Setting::get('security_captcha_on_register', '0') === '1') {
            $this->validateCaptcha($request);
        }

        $passwordRules = $this->getPasswordValidationRules();
        $rules['password'] = array_merge(['required', 'string'], $passwordRules, ['confirmed']);

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'is_admin' => User::count() === 0,
        ]);

        if (Setting::get('login_email_verification', '1') === '1') {
            // In futuro: invia email di verifica
            // Per ora, logghiamo l'utente direttamente
        }

        Auth::login($user);

        return redirect()->route('feed');
    }

    /**
     * Mostrare la pagina di login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Gestire il login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Setting::get('security_captcha_enabled', '0') === '1' && Setting::get('security_captcha_on_login', '0') === '1') {
            $this->validateCaptcha($request);
        }

        $email = $request->email;
        $maxAttempts = (int) Setting::get('security_max_login_attempts', '5');
        $lockoutMinutes = (int) Setting::get('security_lockout_minutes', '15');

        if (RateLimiter::tooManyAttempts($this->throttleKey($request), $maxAttempts)) {
            $seconds = RateLimiter::availableIn($this->throttleKey($request));
            return redirect()->back()
                ->withErrors(['email' => "Troppi tentativi di accesso. Riprova tra $seconds secondi."])
                ->withInput();
        }

        $remember = Setting::get('login_remember_me', '1') === '1' && $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            RateLimiter::clear($this->throttleKey($request));

            return redirect()->intended(route('feed'));
        }

        RateLimiter::hit($this->throttleKey($request));

        return redirect()->back()
            ->withErrors(['email' => 'Le credenziali non sono corrette.'])
            ->withInput();
    }

    /**
     * Gestire il logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    /**
     * Get throttle key for rate limiting
     */
    protected function throttleKey(Request $request): string
    {
        return strtolower($request->email) . '|' . $request->ip();
    }

    /**
     * Get password validation rules based on settings
     */
    protected function getPasswordValidationRules(): array
    {
        $rules = [];

        $minLength = (int) Setting::get('security_password_min_length', '8');
        $rules[] = "min:{$minLength}";

        if (Setting::get('security_require_uppercase', '1') === '1') {
            $rules[] = 'regex:/[A-Z]/';
        }

        if (Setting::get('security_require_number', '1') === '1') {
            $rules[] = 'regex:/[0-9]/';
        }

        if (Setting::get('security_require_special', '0') === '1') {
            $rules[] = 'regex:/[!@#$%^&*(),.?":{}|<>]/';
        }

        return $rules;
    }

    /**
     * Redirect to social provider
     */
    public function redirectToSocial(string $provider)
    {
        $enabled = match ($provider) {
            'google' => Setting::get('login_social_google', '0') === '1',
            'facebook' => Setting::get('login_social_facebook', '0') === '1',
            'apple' => Setting::get('login_social_apple', '0') === '1',
            default => false,
        };

        if (!$enabled) {
            return redirect()->route('login')
                ->with('error', 'Il login con ' . ucfirst($provider) . ' non è attualmente disponibile.');
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle social provider callback
     */
    public function handleSocialCallback(string $provider)
    {
        $enabled = match ($provider) {
            'google' => Setting::get('login_social_google', '0') === '1',
            'facebook' => Setting::get('login_social_facebook', '0') === '1',
            'apple' => Setting::get('login_social_apple', '0') === '1',
            default => false,
        };

        if (!$enabled) {
            return redirect()->route('login')
                ->with('error', 'Il login con ' . ucfirst($provider) . ' non è attualmente disponibile.');
        }

        try {
            $socialUser = Socialite::driver($provider)->user();

            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                $baseUsername = strtolower(str_replace(' ', '_', $socialUser->getName() ?? $socialUser->getNickname() ?? 'user'));
                $username = $baseUsername;
                $counter = 1;
                while (User::where('username', $username)->exists()) {
                    $username = $baseUsername . '_' . $counter++;
                }

                $user = User::create([
                    'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                    'email' => $socialUser->getEmail(),
                    'username' => $username,
                    'password' => Hash::make(Str::random(40)),
                    'is_admin' => User::count() === 0,
                ]);

                if ($socialUser->getAvatar()) {
                    $avatarUrl = $socialUser->getAvatar();
                    $avatarContents = file_get_contents($avatarUrl);
                    if ($avatarContents) {
                        $avatarName = time() . '_' . uniqid() . '.jpg';
                        $avatarPath = 'avatar/' . $avatarName;
                        Storage::disk('public')->put($avatarPath, $avatarContents);
                        $user->update([
                            'avatar' => $avatarPath,
                        ]);
                    }
                }
            }

            Auth::login($user);

            return redirect()->route('feed')->with('success', 'Benvenuto! Accesso effettuato con ' . ucfirst($provider) . '.');
        } catch (\Exception $e) {
            Log::error('Social login error', ['provider' => $provider, 'error' => $e->getMessage()]);
            return redirect()->route('login')
                ->with('error', 'Si è verificato un errore durante l\'accesso con ' . ucfirst($provider) . '. Riprova più tardi.');
        }
    }

    /**
     * Verify 2FA
     */
    public function verifyTwoFactor(Request $request)
    {
        $request->validate([
            'two_factor_code' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();

        if (
            $user->two_factor_code === $request->two_factor_code &&
            $user->two_factor_expires_at->isFuture()
        ) {
            $user->update([
                'two_factor_enabled' => true,
                'two_factor_code' => null,
                'two_factor_expires_at' => null,
            ]);

            return redirect()->route('feed')->with('success', 'Autenticazione a due fattori attivata!');
        }

        return redirect()->back()
            ->withErrors(['two_factor_code' => 'Codice non valido o scaduto.'])
            ->with('verify_two_factor', true);
    }

    /**
     * Validate Google reCAPTCHA using settings
     */
    protected function validateCaptcha(Request $request): void
    {
        $recaptchaResponse = $request->get('g-recaptcha-response');
        $secret = Setting::get('nocaptcha_secret', '');

        if (empty($secret) || empty($recaptchaResponse)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'g-recaptcha-response' => 'Captcha non valido.',
            ]);
        }

        $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $data = http_build_query([
            'secret' => $secret,
            'response' => $recaptchaResponse,
            'remoteip' => $request->ip(),
        ]);

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: application/x-www-form-urlencoded\r\n' .
                    'Content-Length: ' . strlen($data) . '\r\n',
                'content' => $data,
            ]
        ]);

        $response = @file_get_contents($verifyUrl, false, $context);
        $result = json_decode($response, true);

        if (!$result || !isset($result['success']) || !$result['success']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'g-recaptcha-response' => 'Captcha non valido.',
            ]);
        }
    }
}
