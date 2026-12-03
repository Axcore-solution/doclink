<?php

return [
    'greeting' => [
        'morning' => 'Guten Morgen',
        'afternoon' => 'Guten Tag',
        'evening' => 'Guten Abend',
    ],
    'today_at' => ':date · Hier ist der heutige Tag bei :org.',
    'chip' => [
        'appointments' => '{1} :count Termin heute|[0,*] :count Termine heute',
        'waiting' => ':count warten auf die Behandlung',
        'upcoming' => ':count bevorstehend',
    ],
    'book_appointment' => 'Termin buchen',
    'todays_list' => 'Heutige Liste',
    'setup' => [
        'title' => 'In drei Schritten startklar',
        'logo' => '1. Klinik-Logo hinzufügen',
        'doctor' => '2. Arzt hinzufügen (erhält eine öffentliche Seite)',
        'first' => '3. Ersten Termin buchen',
    ],
    'kpi' => [
        'today' => 'Termine heute',
        'patients' => 'Patienten',
        'revenue' => 'Umsatz diesen Monat',
        'net' => 'Netto diesen Monat',
        'upcoming' => 'Bevorstehend',
        'doctors' => 'Ärzte',
    ],
    'hint' => [
        'waiting' => ':count warten gerade',
        'new' => '+:count neu diesen Monat',
        'expenses' => 'Ausgaben :amount',
        'upcoming' => 'Gebucht nach heute',
    ],
    'schedule' => [
        'title' => 'Tagesplan',
        'sub' => 'Klicken Sie auf „Check-in“, sobald der Patient am Empfang ist',
        'full_list' => 'Vollständige Liste',
        'check_in' => 'Check-in',
        'open' => 'Öffnen',
        'empty_title' => 'Heute keine Termine',
        'empty_text' => 'Buchungen von den öffentlichen Seiten Ihrer Ärzte und vom Empfang erscheinen hier.',
    ],
    'visits' => [
        'title' => 'Besuche pro Monat',
        'sub' => 'Letzte 6 Monate',
        'series' => 'Besuche',
    ],
    'booking' => [
        'title' => 'Öffentliche Buchungsseiten',
        'sub' => 'Teilen Sie diese Links mit Patienten',
        'open' => 'Öffnen',
        'empty_title' => 'Noch keine Ärzte',
        'empty_text' => 'Fügen Sie einen Arzt hinzu, um ihm eine öffentliche Seite mit Online-Buchung zu geben.',
        'add_doctor' => 'Arzt hinzufügen',
    ],
    'recent' => [
        'title' => 'Neueste Patienten',
        'all' => 'Alle Patienten',
        'empty_title' => 'Noch keine Patienten',
        'empty_text' => 'Die Patientenakte wird automatisch beim ersten Check-in angelegt.',
    ],
    'doctor' => [
        'next' => 'Nächster Patient',
        'next_none' => 'Keine weiteren Termine geplant',
        'my_patients' => 'Meine Patienten',
        'done_today' => 'Heute abgeschlossen',
        'open_visit' => 'Konsultation öffnen',
        'awaiting' => 'Wartet auf Anmeldung',
        'scope' => 'Es werden nur Ihre eigenen Termine und Patienten angezeigt.',
    ],
];
