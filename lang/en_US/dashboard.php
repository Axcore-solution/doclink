<?php

return [
    'greeting' => [
        'morning' => 'Good morning',
        'afternoon' => 'Good afternoon',
        'evening' => 'Good evening',
    ],
    'today_at' => ':date · Here\'s today at :org.',
    'chip' => [
        'appointments' => '{1} :count appointment today|[0,*] :count appointments today',
        'waiting' => ':count waiting to be seen',
        'upcoming' => ':count upcoming',
    ],
    'book_appointment' => 'Book appointment',
    'todays_list' => 'Today\'s list',
    'setup' => [
        'title' => 'Get set up in three steps',
        'logo' => '1. Add your clinic logo',
        'doctor' => '2. Add a doctor (gets a public page)',
        'first' => '3. Book the first appointment',
    ],
    'kpi' => [
        'today' => 'Today\'s appointments',
        'patients' => 'Patients',
        'revenue' => 'Revenue this month',
        'net' => 'Net this month',
        'upcoming' => 'Upcoming',
        'doctors' => 'Doctors',
    ],
    'hint' => [
        'waiting' => ':count waiting now',
        'new' => '+:count new this month',
        'expenses' => 'Expenses :amount',
        'upcoming' => 'Booked after today',
    ],
    'schedule' => [
        'title' => 'Today\'s schedule',
        'sub' => 'Click "Check in" when the patient arrives at the counter',
        'full_list' => 'Full list',
        'check_in' => 'Check in',
        'open' => 'Open',
        'empty_title' => 'No appointments today',
        'empty_text' => 'Bookings from your doctors\' public pages and from the front desk show up here.',
    ],
    'visits' => [
        'title' => 'Visits per month',
        'sub' => 'Last 6 months',
        'series' => 'Visits',
    ],
    'booking' => [
        'title' => 'Public booking pages',
        'sub' => 'Share these links with patients',
        'open' => 'Open',
        'empty_title' => 'No doctors yet',
        'empty_text' => 'Add a doctor to give them a public page with online booking.',
        'add_doctor' => 'Add doctor',
    ],
    'recent' => [
        'title' => 'Recent patients',
        'all' => 'All patients',
        'empty_title' => 'No patients yet',
        'empty_text' => 'A patient file is created automatically at their first check-in.',
    ],
    'doctor' => [
        'next' => 'Next patient',
        'next_none' => 'No more appointments scheduled',
        'my_patients' => 'My patients',
        'done_today' => 'Completed today',
        'open_visit' => 'Open consultation',
        'awaiting' => 'Waiting for check-in',
        'scope' => 'Showing only your own appointments and patients.',
    ],
];
