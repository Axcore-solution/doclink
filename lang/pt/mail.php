<?php

return [
    'hi' => 'Olá :name,',
    'hello' => 'Olá :name,',
    'when' => 'Quando',
    'when_value' => ':date às :time',
    'reason' => 'Motivo',
    'booked' => [
        'confirmed' => 'A sua consulta em :clinic está confirmada.',
        'button' => 'Ver, reagendar ou cancelar',
        'footnote' => 'O ficheiro de calendário em anexo adiciona a consulta ao Google Calendar, Outlook ou Apple Calendar. Apresente este email ou o seu número de telefone na receção.',
        'subject' => 'Consulta confirmada: :datetime com :doctor',
    ],
    'doctor' => [
        'new' => 'Foi marcada uma nova consulta.',
        'open' => 'Abrir no Doclink',
        'subject' => 'Nova consulta: :name, :datetime',
    ],
    'cancelled' => [
        'doctor' => 'Uma consulta foi cancelada.',
        'patient' => 'Olá :name, a sua consulta foi cancelada.',
        'subject' => 'Consulta cancelada: :datetime',
    ],
    'reminder' => [
        'text' => 'Um lembrete amigável da sua consulta amanhã em :clinic.',
        'link' => 'Precisa de cancelar? Gerir a sua consulta',
        'subject' => 'Lembrete: consulta em :datetime',
    ],
    'ics' => [
        'calendar' => 'Consulta',
        'summary_online' => 'Consulta online com :doctor',
        'summary_clinic' => 'Consulta com :doctor',
        'place_online' => 'Online (a clínica partilhará a ligação)',
        'manage' => 'Gerir',
        'online_prefix' => 'Online:',
        'alarm' => 'Lembrete de consulta',
    ],
    'reset' => [
        'subject' => 'Repor a palavra-passe do Doclink',
        'line1' => 'Recebemos um pedido para repor a palavra-passe da sua conta Doclink.',
        'action' => 'Escolher nova palavra-passe',
        'line2' => 'Esta ligação expira em 60 minutos. Se não pediu a reposição, pode ignorar este email.',
        'salutation' => 'A equipa Doclink, Axcore Solutions',
    ],
    'trial' => [
        'welcome' => [
            'subject' => 'Bem-vindo ao Doclink: o seu teste gratuito de 14 dias começou',
            'intro' => 'Bem-vindo! O teste gratuito de :clinic está ativo até :date, com todas as funcionalidades e sem limites.',
            'first' => 'O que fazer primeiro',
            'step1' => 'Adicione o logótipo e os dados da clínica nas Definições.',
            'step2' => 'Adicione os seus médicos e partilhe as respetivas páginas de marcação.',
            'step3' => 'Marque a primeira consulta.',
            'button' => 'Abrir o Doclink',
            'foot' => 'Sem cartão de crédito. Pode escolher um plano quando quiser em Faturação.',
        ],
        '3d' => [
            'subject' => 'O seu teste do Doclink termina em 3 dias',
            'text' => 'O teste gratuito de :clinic termina a :date. Escolha um plano para continuar a usar o Doclink sem interrupções.',
            'foot' => 'Nada se perde: pacientes, consultas e registos ficam exatamente como estão.',
        ],
        'ended' => [
            'subject' => 'O seu teste do Doclink terminou',
            'text' => 'O teste gratuito de :clinic terminou a :date. Os seus dados estão seguros. Escolha um plano para continuar de onde parou.',
            'foot' => 'Guardamos os seus dados para que possa retomar quando quiser.',
        ],
        'choose_plan' => 'Escolher um plano',
    ],
];
