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
];
