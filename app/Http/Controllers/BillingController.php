<?php

namespace App\Http\Controllers;

use Axcore\CoreSaas\Models\PlanSubscription;
use Axcore\CoreSaas\Services\PayPalSubscriptionService;
use Axcore\CoreSaas\Support\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(): View
    {
        $organization = Tenant::current();
        $subscription = $organization->activeSubscription;

        return view('billing.index', compact('organization', 'subscription'));
    }

    public function subscribe(Request $request, PayPalSubscriptionService $paypal): RedirectResponse
    {
        $data = $request->validate(['plan' => ['required', 'in:monthly,yearly']]);
        $organization = Tenant::current();

        try {
            $result = $paypal->createSubscription($data['plan'], [
                'email_address' => $organization->billing_email,
                'name' => ['given_name' => $organization->name],
            ]);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['plan' => 'Checkout is not available right now. Please try again shortly or contact us.']);
        }

        PlanSubscription::create([
            'organization_id' => $organization->id,
            'plan' => $data['plan'],
            'status' => 'trialing', // flips to 'active' once PayPal's webhook confirms activation
            'paypal_subscription_id' => $result['id'],
        ]);

        $approveUrl = collect($result['links'] ?? [])->firstWhere('rel', 'approve')['href'] ?? null;

        if (! $approveUrl) {
            return back()->withErrors(['plan' => 'Could not start checkout with PayPal. Please try again.']);
        }

        return redirect()->away($approveUrl);
    }

    public function returnFromPaypal(): RedirectResponse
    {
        return redirect()->route('billing.index')
            ->with('status', 'Thanks! Your subscription is being confirmed by PayPal - this usually takes a few seconds.');
    }

    public function cancelFromPaypal(): RedirectResponse
    {
        return redirect()->route('billing.index')
            ->with('status', 'Checkout was cancelled.');
    }

    public function cancel(PayPalSubscriptionService $paypal): RedirectResponse
    {
        $organization = Tenant::current();
        $subscription = $organization->activeSubscription;

        if ($subscription?->paypal_subscription_id) {
            $paypal->cancelSubscription($subscription->paypal_subscription_id);
        }

        return redirect()->route('billing.index')->with('status', 'Your subscription has been cancelled.');
    }
}
