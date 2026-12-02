<?php

return [
    'title' => 'Billing',
    'subtitle' => 'Your Doclink plan. One flat price, everything included.',
    'expired_title' => 'Your plan has ended.',
    'expired_text' => 'Choose a plan below to keep using Doclink. Your data is safe.',
    'current_plan' => 'Current plan',
    'no_plan' => 'No active plan',
    'plan' => [
        'monthly' => 'Monthly',
        'yearly' => 'Yearly',
    ],
    'status' => [
        'trialing' => 'Trial',
        'active' => 'Active',
        'cancelled' => 'Cancelled',
        'past_due' => 'Past due',
        'expired' => 'Expired',
    ],
    'trial_left' => ':days day left in your trial|:days days left in your trial',
    'trial_ends' => 'ends :date',
    'renews' => 'Next renewal on :date.',
    'cancel_confirm' => 'Your plan stays active until the end of the current period, then stops renewing.',
    'cancel_confirm_title' => 'Cancel your plan?',
    'cancel_confirm_label' => 'Cancel plan',
    'cancel_plan' => 'Cancel plan',
    'paypal_note' => 'Payments are handled securely by :paypal. :app never sees or stores your card details.',
    'questions' => 'Questions about billing?',
    'contact' => 'Write to :email or message Axcore Solutions on WhatsApp at :whatsapp.',
    'plans' => [
        'monthly' => [
            'name' => 'Monthly',
            'unit' => 'per month',
            'text' => 'Pay month to month, cancel any time.',
        ],
        'yearly' => [
            'name' => 'Yearly',
            'unit' => 'per year',
            'text' => 'Same everything, billed once a year. Two months free.',
        ],
    ],
    'best_value' => 'Best value',
    'features' => [
        0 => 'Unlimited doctors, patients and appointments',
        1 => 'Public booking page for every doctor',
        2 => 'Prescriptions, patient files and cards with QR',
        3 => 'Accounting, reports and CSV, PDF, print exports',
    ],
    'subscribe' => 'Subscribe with PayPal',
    'usd_note' => 'Subscriptions are billed in US dollars (USD) via PayPal.',
    'flash' => [
        'checkout_unavailable' => 'Checkout is not available right now. Please try again shortly or contact us.',
        'checkout_failed' => 'Could not start checkout with PayPal. Please try again.',
        'confirming' => 'Thanks! Your subscription is being confirmed by PayPal - this usually takes a few seconds.',
        'checkout_cancelled' => 'Checkout was cancelled.',
        'cancelled' => 'Your subscription has been cancelled.',
    ],
];
