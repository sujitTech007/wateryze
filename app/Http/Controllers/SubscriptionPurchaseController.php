<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PaymentAttempt;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\StripeCheckoutService;
use App\Services\StripePaymentException;
use App\Services\SubscriptionPaymentNotifier;
use App\Services\SubscriptionPaymentProcessor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionPurchaseController extends Controller
{
    private const PENDING_CHECKOUT_ATTEMPT_SESSION_KEY = 'pending_checkout_attempt_id';

    private const PENDING_CHECKOUT_SESSION_SESSION_KEY = 'pending_checkout_session_id';

    public function index(
        Request $request,
        StripeCheckoutService $stripe,
        SubscriptionPaymentProcessor $processor,
    ): View
    {
        try {
            $checkoutState = $this->closeReturnedCheckout($request, $stripe, $processor, 'expired');
            if ($checkoutState === 'expired') {
                $request->session()->flash('status', 'The unpaid checkout was closed. You can start a new checkout whenever you are ready.');
            } elseif ($checkoutState === 'paid') {
                $request->session()->flash('status', 'Payment confirmed. Your subscription is active.');
            }
        } catch (StripePaymentException|ConnectionException $exception) {
            Log::warning('A returned checkout could not be verified or expired.', [
                'user_id' => $request->user()->id,
                'reason' => $exception->getMessage(),
            ]);
            $request->session()->flash(
                'warning',
                'We could not confirm the checkout status yet. Please refresh this page or contact support.',
            );
        }

        $user = $request->user();
        $subscriptions = $user->subscriptions()
            ->with('plan')
            ->latest()
            ->get();
        $invoices = $user->loadMissing('subscriptions.invoices')
            ->subscriptions
            ->flatMap(fn (Subscription $subscription) => $subscription->invoices)
            ->sortByDesc('invoice_date')
            ->take(20);

        return view('user.subscription.index', [
            'plans' => SubscriptionPlan::query()->where('status', 'active')->orderBy('amount')->get(),
            'subscriptions' => $subscriptions,
            'invoices' => $invoices,
            'waterMonitoringAccess' => $user->hasWaterMonitoringAccess(),
        ]);
    }

    public function abandonPendingCheckout(
        Request $request,
        StripeCheckoutService $stripe,
        SubscriptionPaymentProcessor $processor,
    ): \Illuminate\Http\JsonResponse {
        try {
            $status = $this->closeReturnedCheckout($request, $stripe, $processor, 'expired');
        } catch (StripePaymentException|ConnectionException $exception) {
            Log::warning('A checkout returned to the browser could not be verified or expired.', [
                'user_id' => $request->user()->id,
                'reason' => $exception->getMessage(),
            ]);

            return response()->json(['status' => 'pending'], 503);
        }

        if ($status === 'expired') {
            $request->session()->flash(
                'status',
                'The unpaid checkout was closed. You can start a new checkout whenever you are ready.',
            );
        } elseif ($status === 'paid') {
            $request->session()->flash('status', 'Payment confirmed. Your subscription is active.');
        }

        return response()->json(['status' => $status]);
    }

    public function downloadInvoice(Request $request, int $invoice): Response
    {
        $invoiceRecord = Invoice::query()
            ->with(['user', 'subscription.plan', 'paymentAttempt'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($invoice);

        return Pdf::loadView('invoices.pdf', [
            'invoice' => $invoiceRecord,
            'currency' => 'CAD',
        ])->setPaper('a4')->download(Str::slug($invoiceRecord->invoice_number).'.pdf');
    }

    public function checkout(
        Request $request,
        int $plan,
        StripeCheckoutService $stripe,
        SubscriptionPaymentNotifier $notifier,
    ): RedirectResponse {
        $user = $request->user();
        $subscriptionPlan = SubscriptionPlan::query()
            ->where('status', 'active')
            ->findOrFail($plan);

        if ($user->subscriptions()
            ->whereIn('status', ['active', 'past_due'])
            ->where(fn (Builder $query) => $query->whereNull('end_date')->orWhereDate('end_date', '>=', now()->toDateString()))
            ->exists()) {
            return redirect()->route('user.subscription')
                ->withErrors(['subscription' => 'An active or unpaid subscription already exists. Contact support to change your plan.']);
        }

        if ($user->paymentAttempts()->where('status', 'pending')->where('expires_at', '>', now())->exists()) {
            return redirect()->route('user.subscription')
                ->withErrors(['payment' => 'A checkout session is already pending. Complete it or wait for it to expire before starting another.']);
        }

        if (! $stripe->isConfigured()) {
            return back()->withErrors([
                'payment' => 'Online payments are not configured. Please contact support.',
            ]);
        }

        $amountCents = (int) round((float) $subscriptionPlan->amount * 100);
        if ($amountCents < 1) {
            return back()->withErrors([
                'payment' => 'This plan does not have a payable price. Please contact support.',
            ]);
        }

        $attempt = DB::transaction(function () use ($user, $subscriptionPlan, $amountCents): ?PaymentAttempt {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);
            $hasSubscription = $lockedUser->subscriptions()
                ->whereIn('status', ['active', 'past_due'])
                ->where(fn (Builder $query) => $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', now()->toDateString()))
                ->exists();
            $hasPendingCheckout = $lockedUser->paymentAttempts()
                ->where('status', 'pending')
                ->where('expires_at', '>', now())
                ->exists();

            if ($hasSubscription || $hasPendingCheckout) {
                return null;
            }

            return $lockedUser->paymentAttempts()->create([
                'subscription_plan_id' => $subscriptionPlan->id,
                'amount_cents' => $amountCents,
                'currency' => 'CAD',
                'billing_cycle' => $subscriptionPlan->billing_cycle,
                'plan_snapshot' => [
                    'name' => $subscriptionPlan->name,
                    'description' => $subscriptionPlan->description,
                    'features' => $subscriptionPlan->features ?? [],
                    'water_monitoring_enabled' => $subscriptionPlan->water_monitoring_enabled,
                ],
                'status' => 'pending',
                'expires_at' => now()->addHour(),
            ]);
        });

        if ($attempt === null) {
            return redirect()->route('user.subscription')
                ->withErrors(['payment' => 'An active subscription or checkout session already exists.']);
        }

        try {
            $session = $stripe->createCheckoutSession($attempt->load(['user', 'plan']));
        } catch (StripePaymentException $exception) {
            $attempt->update(['status' => 'failed']);
            $notifier->sendFailure(
                $attempt,
                'We could not create a secure checkout session. Please return to your billing page and try again.',
            );
            Log::warning('Stripe Checkout could not be started.', [
                'payment_attempt_id' => $attempt->id,
                'reason' => $exception->getMessage(),
            ]);

            return back()->withErrors([
                'payment' => 'Stripe could not start checkout: '.$exception->getMessage(),
            ]);
        } catch (ConnectionException $exception) {
            $attempt->update(['status' => 'failed']);
            Log::warning('Could not connect to Stripe Checkout.', [
                'payment_attempt_id' => $attempt->id,
                'reason' => $exception->getMessage(),
            ]);

            return back()->withErrors([
                'payment' => 'We could not connect securely to Stripe. Please try again in a moment.',
            ]);
        }

        DB::transaction(function () use ($attempt, $session): void {
            $lockedAttempt = PaymentAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $lockedAttempt->update([
                'stripe_checkout_session_id' => $session['id'],
                'status' => $lockedAttempt->status === 'pending' ? 'pending' : $lockedAttempt->status,
            ]);
        });

        $request->session()->put([
            self::PENDING_CHECKOUT_ATTEMPT_SESSION_KEY => $attempt->id,
            self::PENDING_CHECKOUT_SESSION_SESSION_KEY => $session['id'],
        ]);

        return redirect()->away($session['url']);
    }

    public function success(
        Request $request,
        StripeCheckoutService $stripe,
        SubscriptionPaymentProcessor $processor,
    ): RedirectResponse {
        $sessionId = $request->session()->get(self::PENDING_CHECKOUT_SESSION_SESSION_KEY);
        $attemptId = $request->session()->get(self::PENDING_CHECKOUT_ATTEMPT_SESSION_KEY);
        $attempt = is_string($sessionId) && preg_match('/^cs_[A-Za-z0-9_]+$/', $sessionId)
            ? $request->user()->paymentAttempts()
                ->where('stripe_checkout_session_id', $sessionId)
                ->first()
            : null;

        if ($attempt === null && is_numeric($attemptId)) {
            $attempt = $request->user()->paymentAttempts()->find((int) $attemptId);
            $sessionId = $attempt?->stripe_checkout_session_id;
        }

        if ($attempt === null || ! is_string($sessionId) || ! preg_match('/^cs_[A-Za-z0-9_]+$/', $sessionId)) {
            return redirect()->route('user.subscription')->withErrors([
                'payment' => 'We could not find your checkout session. Please return to billing and try again.',
            ]);
        }

        try {
            $checkout = $stripe->retrieveCheckoutSession($sessionId);
            $subscription = $processor->fulfillCheckout($checkout);
        } catch (StripePaymentException|ConnectionException $exception) {
            Log::warning('Stripe Checkout could not be verified on return.', [
                'payment_attempt_id' => $attempt->id,
                'reason' => $exception->getMessage(),
            ]);

            return redirect()->route('user.subscription')->withErrors([
                'payment' => 'We could not verify the payment yet. Your subscription has not been activated. Please refresh later or contact support.',
            ]);
        }

        if ($subscription === null) {
            return redirect()->route('user.subscription')->withErrors([
                'payment' => 'Stripe has not confirmed payment. No subscription was activated.',
            ]);
        }

        $this->forgetPendingCheckout($request, $attempt);

        if ($subscription->water_monitoring_enabled) {
            return redirect()->route('user.water-monitoring')
                ->with('status', 'Payment confirmed. Your Premium water-monitoring access is active.');
        }

        return redirect()->route('user.subscription')
            ->with('status', 'Payment confirmed. Your subscription is active.');
    }

    public function cancelled(
        Request $request,
        StripeCheckoutService $stripe,
        SubscriptionPaymentNotifier $notifier,
        SubscriptionPaymentProcessor $processor,
    ): RedirectResponse
    {
        $validated = $request->validate([
            'attempt_id' => ['nullable', 'integer', 'min:1'],
        ]);
        $attemptId = $validated['attempt_id'] ?? null;

        if ($attemptId !== null) {
            $attempt = $request->user()->paymentAttempts()
                ->whereKey($attemptId)
                ->where('status', 'pending')
                ->first();

            if ($attempt !== null) {
                try {
                    $checkoutState = $this->closeCheckout($attempt, $stripe, $processor, 'cancelled');
                } catch (StripePaymentException|ConnectionException $exception) {
                    Log::warning('A cancelled checkout could not be verified.', [
                        'payment_attempt_id' => $attempt->id,
                        'reason' => $exception->getMessage(),
                    ]);

                    return redirect()->route('user.subscription')->withErrors([
                        'payment' => 'We could not confirm whether the checkout was cancelled. No payment record was changed.',
                    ]);
                }

                if ($checkoutState === 'paid') {
                    $this->forgetPendingCheckout($request, $attempt);

                    return redirect()->route('user.subscription')
                        ->with('status', 'Payment was confirmed. Your subscription is active.');
                }

                if ($checkoutState === 'pending') {
                    return redirect()->route('user.subscription')->withErrors([
                        'payment' => 'Stripe is still processing this checkout. Please refresh your billing page in a moment.',
                    ]);
                }

                $this->forgetPendingCheckout($request, $attempt);
                $notifier->sendFailure(
                    $attempt,
                    'Checkout was cancelled before Stripe confirmed payment. You can safely try again from your billing page.',
                );
            }
        }

        return redirect()->route('user.subscription')
            ->with('status', 'Checkout was cancelled. No subscription was created.');
    }

    public function cancel(
        Request $request,
        StripeCheckoutService $stripe,
    ): RedirectResponse {
        $subscription = $request->user()->subscriptions()
            ->where('status', 'active')
            ->whereNotNull('stripe_subscription_id')
            ->latest()
            ->firstOrFail();

        try {
            $stripeSubscription = $stripe->cancelSubscriptionAtPeriodEnd($subscription->stripe_subscription_id);
            if (
                ($stripeSubscription['id'] ?? null) !== $subscription->stripe_subscription_id
                || ($stripeSubscription['cancel_at_period_end'] ?? false) !== true
            ) {
                throw new StripePaymentException('Stripe did not confirm the requested cancellation.');
            }
        } catch (StripePaymentException|ConnectionException $exception) {
            Log::warning('Stripe subscription cancellation could not be scheduled.', [
                'subscription_id' => $subscription->id,
                'reason' => $exception->getMessage(),
            ]);

            return back()->withErrors([
                'subscription' => 'The cancellation request could not be sent to Stripe. Please try again or contact support.',
            ]);
        }

        $subscription->update(['auto_renew' => false]);

        return back()->with('status', 'Cancellation is scheduled at the end of the current billing period.');
    }

    public function resume(
        Request $request,
        StripeCheckoutService $stripe,
    ): RedirectResponse {
        $subscription = $request->user()->subscriptions()
            ->where('status', 'active')
            ->where('auto_renew', false)
            ->whereNotNull('stripe_subscription_id')
            ->latest()
            ->firstOrFail();

        try {
            $stripeSubscription = $stripe->resumeSubscriptionRenewal($subscription->stripe_subscription_id);
            if (
                ($stripeSubscription['id'] ?? null) !== $subscription->stripe_subscription_id
                || ($stripeSubscription['cancel_at_period_end'] ?? true) !== false
            ) {
                throw new StripePaymentException('Stripe did not confirm the renewal request.');
            }
        } catch (StripePaymentException|ConnectionException $exception) {
            Log::warning('Stripe subscription renewal could not be resumed.', [
                'subscription_id' => $subscription->id,
                'reason' => $exception->getMessage(),
            ]);

            return back()->withErrors([
                'subscription' => 'Automatic renewal could not be resumed. Please try again or contact support.',
            ]);
        }

        $subscription->update(['auto_renew' => true]);

        return back()->with('status', 'Automatic renewal has been resumed.');
    }

    private function closeReturnedCheckout(
        Request $request,
        StripeCheckoutService $stripe,
        SubscriptionPaymentProcessor $processor,
        string $expiredStatus,
    ): string {
        $attemptId = $request->session()->get(self::PENDING_CHECKOUT_ATTEMPT_SESSION_KEY);

        if ($attemptId === null) {
            $attemptId = $request->user()->paymentAttempts()
                ->where('status', 'pending')
                ->whereNotNull('stripe_checkout_session_id')
                ->latest('id')
                ->value('id');

            if ($attemptId === null) {
                return 'no_pending';
            }
        }

        $attempt = $request->user()->paymentAttempts()
            ->whereKey($attemptId)
            ->where('status', 'pending')
            ->first();

        if ($attempt === null) {
            $request->session()->forget([
                self::PENDING_CHECKOUT_ATTEMPT_SESSION_KEY,
                self::PENDING_CHECKOUT_SESSION_SESSION_KEY,
            ]);

            return 'no_pending';
        }

        $status = $this->closeCheckout($attempt, $stripe, $processor, $expiredStatus);

        if ($status !== 'pending') {
            $this->forgetPendingCheckout($request, $attempt);
        }

        return $status;
    }

    private function closeCheckout(
        PaymentAttempt $attempt,
        StripeCheckoutService $stripe,
        SubscriptionPaymentProcessor $processor,
        string $expiredStatus,
    ): string {
        if (! $attempt->stripe_checkout_session_id) {
            return 'pending';
        }

        $checkout = $stripe->retrieveCheckoutSession($attempt->stripe_checkout_session_id);
        $status = $this->handleCheckoutStatus($attempt, $checkout, $processor, $expiredStatus);

        if ($status !== 'open') {
            return $status;
        }

        try {
            $checkout = $stripe->expireCheckoutSession($attempt->stripe_checkout_session_id);
        } catch (StripePaymentException) {
            $checkout = $stripe->retrieveCheckoutSession($attempt->stripe_checkout_session_id);
        }

        return $this->handleCheckoutStatus($attempt, $checkout, $processor, $expiredStatus);
    }

    private function handleCheckoutStatus(
        PaymentAttempt $attempt,
        array $checkout,
        SubscriptionPaymentProcessor $processor,
        string $expiredStatus,
    ): string {
        if (($checkout['id'] ?? null) !== $attempt->stripe_checkout_session_id) {
            throw new StripePaymentException('Stripe returned a different checkout session.');
        }

        if (($checkout['payment_status'] ?? null) === 'paid') {
            return $processor->fulfillCheckout($checkout) === null ? 'pending' : 'paid';
        }

        if (($checkout['status'] ?? null) === 'expired') {
            $attempt->update(['status' => $expiredStatus]);

            return 'expired';
        }

        return ($checkout['status'] ?? null) === 'open' ? 'open' : 'pending';
    }

    private function forgetPendingCheckout(Request $request, PaymentAttempt $attempt): void
    {
        if ((int) $request->session()->get(self::PENDING_CHECKOUT_ATTEMPT_SESSION_KEY) === $attempt->id) {
            $request->session()->forget([
                self::PENDING_CHECKOUT_ATTEMPT_SESSION_KEY,
                self::PENDING_CHECKOUT_SESSION_SESSION_KEY,
            ]);
        }
    }
}
