<?php

return [
    'hi' => 'Hi :name,',
    'hello' => 'Hello :name,',
    'when' => 'When',
    'when_value' => ':date at :time',
    'reason' => 'Reason',
    'booked' => [
        'confirmed' => 'Your appointment at :clinic is confirmed.',
        'button' => 'View, reschedule or cancel',
        'footnote' => 'The calendar file attached adds it to Google Calendar, Outlook or Apple Calendar. Please bring this email or your phone number to the front desk.',
        'subject' => 'Appointment confirmed: :datetime with :doctor',
    ],
    'doctor' => [
        'new' => 'A new appointment was booked.',
        'open' => 'Open in Doclink',
        'subject' => 'New appointment: :name, :datetime',
    ],
    'cancelled' => [
        'doctor' => 'An appointment was cancelled.',
        'patient' => 'Hi :name, your appointment was cancelled.',
        'subject' => 'Appointment cancelled: :datetime',
    ],
    'reminder' => [
        'text' => 'A friendly reminder about your appointment tomorrow at :clinic.',
        'link' => 'Need to cancel? Manage your appointment',
        'subject' => 'Reminder: appointment on :datetime',
    ],
    'ics' => [
        'calendar' => 'Appointment',
        'summary_online' => 'Online consultation with :doctor',
        'summary_clinic' => 'Appointment with :doctor',
        'place_online' => 'Online (the clinic will share the link)',
        'manage' => 'Manage',
        'online_prefix' => 'Online:',
        'alarm' => 'Appointment reminder',
    ],
    'reset' => [
        'subject' => 'Reset your Doclink password',
        'line1' => 'We received a request to reset the password for your Doclink account.',
        'action' => 'Choose a new password',
        'line2' => 'This link expires in 60 minutes. If you did not ask for a reset, you can ignore this email.',
        'salutation' => 'The Doclink team, Axcore Solutions',
    ],
    'trial' => [
        'welcome' => [
            'subject' => 'Welcome to Doclink: your 14-day free trial has started',
            'intro' => 'Welcome! Your free trial for :clinic is active until :date, with every feature and no limits.',
            'first' => 'What to do first',
            'step1' => 'Add your clinic logo and details in Settings.',
            'step2' => 'Add your doctors and share their public booking pages.',
            'step3' => 'Book your first appointment.',
            'button' => 'Open Doclink',
            'foot' => 'No credit card needed. You can choose a plan any time under Billing.',
        ],
        '3d' => [
            'subject' => 'Your Doclink trial ends in 3 days',
            'text' => 'Your free trial for :clinic ends on :date. Choose a plan to keep using Doclink without interruption.',
            'foot' => 'Nothing is lost: all your patients, appointments and records stay exactly as they are.',
        ],
        'ended' => [
            'subject' => 'Your Doclink trial has ended',
            'text' => 'Your free trial for :clinic ended on :date. Your data is safe. Choose a plan to continue where you left off.',
            'foot' => 'We keep your data so you can pick up any time.',
        ],
        'choose_plan' => 'Choose a plan',
    ],
];
