<?php

return [
    'hi' => 'Gentile :name,',
    'hello' => 'Gentile :name,',
    'when' => 'Quando',
    'when_value' => ':date alle :time',
    'reason' => 'Motivo',
    'booked' => [
        'confirmed' => 'Il tuo appuntamento presso :clinic è confermato.',
        'button' => 'Visualizza, sposta o annulla',
        'footnote' => 'Il file del calendario allegato lo aggiunge a Google Calendar, Outlook o Apple Calendar. Mostra questa email o il tuo numero di telefono alla reception.',
        'subject' => 'Appuntamento confermato: :datetime con :doctor',
    ],
    'doctor' => [
        'new' => 'È stato prenotato un nuovo appuntamento.',
        'open' => 'Apri in Doclink',
        'subject' => 'Nuovo appuntamento: :name, :datetime',
    ],
    'cancelled' => [
        'doctor' => 'Un appuntamento è stato annullato.',
        'patient' => 'Gentile :name, il tuo appuntamento è stato annullato.',
        'subject' => 'Appuntamento annullato: :datetime',
    ],
    'reminder' => [
        'text' => 'Un promemoria per il tuo appuntamento di domani presso :clinic.',
        'link' => 'Devi annullare? Gestisci il tuo appuntamento',
        'subject' => 'Promemoria: appuntamento il :datetime',
    ],
    'ics' => [
        'calendar' => 'Appuntamento',
        'summary_online' => 'Visita online con :doctor',
        'summary_clinic' => 'Appuntamento con :doctor',
        'place_online' => 'Online (la clinica condividerà il link)',
        'manage' => 'Gestisci',
        'online_prefix' => 'Online:',
        'alarm' => 'Promemoria appuntamento',
    ],
    'reset' => [
        'subject' => 'Reimposta la tua password di Doclink',
        'line1' => 'Abbiamo ricevuto una richiesta di reimpostazione della password del tuo account Doclink.',
        'action' => 'Scegli una nuova password',
        'line2' => 'Questo link scade tra 60 minuti. Se non hai richiesto la reimpostazione, puoi ignorare questa email.',
        'salutation' => 'Il team Doclink, Axcore Solutions',
    ],
    'trial' => [
        'welcome' => [
            'subject' => 'Benvenuto in Doclink: la tua prova gratuita di 14 giorni è iniziata',
            'intro' => 'Benvenuto! La prova gratuita di :clinic è attiva fino al :date, con tutte le funzioni e senza limiti.',
            'first' => 'Cosa fare per prima cosa',
            'step1' => 'Aggiungi il logo e i dati della clinica nelle Impostazioni.',
            'step2' => 'Aggiungi i tuoi medici e condividi le loro pagine di prenotazione.',
            'step3' => 'Registra il primo appuntamento.',
            'button' => 'Apri Doclink',
            'foot' => 'Nessuna carta di credito. Puoi scegliere un piano quando vuoi in Fatturazione.',
        ],
        '3d' => [
            'subject' => 'La tua prova di Doclink termina tra 3 giorni',
            'text' => 'La prova gratuita di :clinic termina il :date. Scegli un piano per continuare a usare Doclink senza interruzioni.',
            'foot' => 'Non si perde nulla: pazienti, appuntamenti e cartelle restano esattamente come sono.',
        ],
        'ended' => [
            'subject' => 'La tua prova di Doclink è terminata',
            'text' => 'La prova gratuita di :clinic è terminata il :date. I tuoi dati sono al sicuro. Scegli un piano per riprendere da dove avevi lasciato.',
            'foot' => 'Conserviamo i tuoi dati, così puoi riprendere quando vuoi.',
        ],
        'choose_plan' => 'Scegli un piano',
    ],
];
