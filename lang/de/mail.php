<?php

return [
    'hi' => 'Guten Tag :name,',
    'hello' => 'Guten Tag :name,',
    'when' => 'Wann',
    'when_value' => ':date um :time',
    'reason' => 'Grund',
    'booked' => [
        'confirmed' => 'Ihr Termin bei :clinic ist bestätigt.',
        'button' => 'Ansehen, verschieben oder stornieren',
        'footnote' => 'Mit der angehängten Kalenderdatei fügen Sie den Termin zu Google Kalender, Outlook oder Apple Kalender hinzu. Bitte bringen Sie diese E-Mail oder Ihre Telefonnummer zur Anmeldung mit.',
        'subject' => 'Termin bestätigt: :datetime bei :doctor',
    ],
    'doctor' => [
        'new' => 'Es wurde ein neuer Termin gebucht.',
        'open' => 'In Doclink öffnen',
        'subject' => 'Neuer Termin: :name, :datetime',
    ],
    'cancelled' => [
        'doctor' => 'Ein Termin wurde storniert.',
        'patient' => 'Guten Tag :name, Ihr Termin wurde storniert.',
        'subject' => 'Termin storniert: :datetime',
    ],
    'reminder' => [
        'text' => 'Eine freundliche Erinnerung an Ihren Termin morgen bei :clinic.',
        'link' => 'Verhindert? Termin verwalten',
        'subject' => 'Erinnerung: Termin am :datetime',
    ],
    'ics' => [
        'calendar' => 'Termin',
        'summary_online' => 'Online-Sprechstunde bei :doctor',
        'summary_clinic' => 'Termin bei :doctor',
        'place_online' => 'Online (die Praxis sendet Ihnen den Link)',
        'manage' => 'Verwalten',
        'online_prefix' => 'Online:',
        'alarm' => 'Terminerinnerung',
    ],
    'reset' => [
        'subject' => 'Doclink-Passwort zurücksetzen',
        'line1' => 'Wir haben eine Anfrage zum Zurücksetzen des Passworts für Ihr Doclink-Konto erhalten.',
        'action' => 'Neues Passwort festlegen',
        'line2' => 'Dieser Link läuft in 60 Minuten ab. Wenn Sie keine Zurücksetzung angefordert haben, können Sie diese E-Mail ignorieren.',
        'salutation' => 'Das Doclink-Team, Axcore Solutions',
    ],
    'trial' => [
        'welcome' => [
            'subject' => 'Willkommen bei Doclink: Ihre 14-tägige Testphase hat begonnen',
            'intro' => 'Willkommen! Ihre kostenlose Testphase für :clinic ist bis zum :date aktiv, mit allen Funktionen und ohne Einschränkungen.',
            'first' => 'Das tun Sie am besten zuerst',
            'step1' => 'Logo und Praxisdaten in den Einstellungen hinzufügen.',
            'step2' => 'Ihre Ärztinnen und Ärzte anlegen und deren Buchungsseiten teilen.',
            'step3' => 'Den ersten Termin erfassen.',
            'button' => 'Doclink öffnen',
            'foot' => 'Keine Kreditkarte nötig. Unter Abrechnung können Sie jederzeit einen Tarif wählen.',
        ],
        '3d' => [
            'subject' => 'Ihre Doclink-Testphase endet in 3 Tagen',
            'text' => 'Die kostenlose Testphase für :clinic endet am :date. Wählen Sie einen Tarif, um Doclink ohne Unterbrechung weiter zu nutzen.',
            'foot' => 'Es geht nichts verloren: Patienten, Termine und Akten bleiben genau so, wie sie sind.',
        ],
        'ended' => [
            'subject' => 'Ihre Doclink-Testphase ist beendet',
            'text' => 'Die kostenlose Testphase für :clinic endete am :date. Ihre Daten sind sicher. Wählen Sie einen Tarif, um dort weiterzumachen, wo Sie aufgehört haben.',
            'foot' => 'Wir bewahren Ihre Daten auf, damit Sie jederzeit weitermachen können.',
        ],
        'choose_plan' => 'Tarif wählen',
    ],
];
