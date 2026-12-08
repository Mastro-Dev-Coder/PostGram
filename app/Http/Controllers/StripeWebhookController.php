<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $stripeSecret = Setting::get('stripe_secret') ?: env('STRIPE_SECRET');

        Stripe::setApiKey($stripeSecret);

        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookSecret = Setting::get('stripe_webhook_secret') ?: env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
        } catch (SignatureVerificationException $e) {
            return response('Invalid signature', 400);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;
                $this->handleCheckoutCompleted($session);
                break;

            case 'invoice.paid':
                $invoice = $event->data->object;
                $this->handleInvoicePaid($invoice);
                break;

            case 'customer.subscription.deleted':
                $stripeSubscription = $event->data->object;
                $this->handleSubscriptionDeleted($stripeSubscription);
                break;
        }

        return response('Webhook handled', 200);
    }

    protected function handleCheckoutCompleted($session)
    {
        $subscription = Subscription::where('stripe_session_id', $session->id)->first();
        if (!$subscription) {
            $subscription = Subscription::find($session->metadata->subscription_id);
        }

        if ($subscription) {
            $subscription->update([
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addMonth(),
                'stripe_subscription_id' => $session->subscription ?? $session->id,
            ]);
        }
    }

    protected function handleInvoicePaid($invoice)
    {
        $stripeSubId = $invoice->subscription;
        if (!$stripeSubId) return;

        $subscription = Subscription::where('stripe_subscription_id', $stripeSubId)->first();
        if ($subscription) {
            $subscription->update([
                'status' => 'active',
                'ends_at' => now()->addMonth(),
            ]);
        }
    }

    protected function handleSubscriptionDeleted($stripeSubscription)
    {
        $subscription = Subscription::where('stripe_subscription_id', $stripeSubscription->id)->first();
        if ($subscription) {
            $subscription->update([
                'status' => 'cancelled',
                'ends_at' => now(),
            ]);
        }
    }
}
