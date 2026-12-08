<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class SubscriptionController extends Controller
{
    protected function getStripeKey()
    {
        return Setting::get('stripe_secret') ?: env('STRIPE_SECRET');
    }

    protected function getStripePrices()
    {
        return [
            'premium' => Setting::get('stripe_price_premium') ?: env('STRIPE_PRICE_PREMIUM', 'price_premium'),
            'business' => Setting::get('stripe_price_business') ?: env('STRIPE_PRICE_BUSINESS', 'price_business'),
        ];
    }

    public function index()
    {
        $user = auth()->user();
        $active = $user->activeSubscription;
        $stripeEnabled = $this->isStripeConfigured();
        return view('subscriptions.index', compact('active', 'stripeEnabled'));
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate([
            'plan' => 'required|in:premium,business',
        ]);

        $user = auth()->user();

        if ($user->activeSubscription) {
            return back()->with('error', 'Hai già un abbonamento attivo.');
        }

        if (!$this->isStripeConfigured()) {
            return back()->with('error', 'Stripe non è configurato. Contatta l\'amministratore.');
        }

        Stripe::setApiKey($this->getStripeKey());

        $prices = $this->getStripePrices();
        $priceId = $prices[$data['plan']];

        if (str_starts_with($priceId, 'price_')) {
            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan' => $data['plan'],
                'status' => 'pending',
            ]);

            $checkoutSession = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price' => $priceId,
                    'quantity' => 1,
                ]],
                'mode' => 'subscription',
                'success_url' => route('subscriptions.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('subscriptions.index'),
                'metadata' => [
                    'subscription_id' => $subscription->id,
                    'user_id' => $user->id,
                    'plan' => $data['plan'],
                ],
                'client_reference_id' => (string) $user->id,
            ]);

            $subscription->update([
                'stripe_session_id' => $checkoutSession->id,
            ]);

            return redirect($checkoutSession->url);
        }

        // Fallback: attivazione diretta senza Stripe (per test)
        Subscription::create([
            'user_id' => $user->id,
            'plan' => $data['plan'],
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => now()->addMonth(),
        ]);

        return redirect()->route('stats')->with('success', 'Abbonamento attivato con successo!');
    }

    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        if ($sessionId) {
            Stripe::setApiKey($this->getStripeKey());
            try {
                $session = Session::retrieve($sessionId);
                if ($session->payment_status === 'paid' || $session->status === 'complete') {
                    $subscription = Subscription::where('stripe_session_id', $sessionId)->first();
                    if ($subscription && $subscription->status !== 'active') {
                        $subscription->update([
                            'status' => 'active',
                            'starts_at' => now(),
                            'ends_at' => now()->addMonth(),
                            'stripe_subscription_id' => $session->subscription ?? $sessionId,
                        ]);
                    }
                    return redirect()->route('subscriptions.index')->with('success', 'Pagamento completato! Abbonamento attivo.');
                }
            } catch (\Exception $e) {
                return redirect()->route('subscriptions.index')->with('error', 'Errore nella verifica del pagamento.');
            }
        }

        return redirect()->route('subscriptions.index');
    }

    public function cancel()
    {
        $sub = auth()->user()->activeSubscription;
        if ($sub) {
            if ($sub->stripe_subscription_id) {
                Stripe::setApiKey($this->getStripeKey());
                try {
                    \Stripe\Subscription::update($sub->stripe_subscription_id, [
                        'cancel_at_period_end' => true,
                    ]);
                } catch (\Exception $e) {
                }
            }
            $sub->update(['status' => 'cancelled', 'ends_at' => now()]);
        }
        return back()->with('success', 'Abbonamento cancellato.');
    }

    protected function isStripeConfigured(): bool
    {
        $key = Setting::get('stripe_secret') ?: env('STRIPE_SECRET');
        $pricePremium = Setting::get('stripe_price_premium') ?: env('STRIPE_PRICE_PREMIUM');
        return !empty($key) && !empty($pricePremium) && !str_starts_with($pricePremium, 'price_');
    }
}
