<?php

return [
    'commands' => [
        'ping' => [
            'response' => 'Pong! Latência: :latency ms',
        ],
        'hello' => [
            'response' => 'Olá, :username!',
        ],
        'help' => [
            'title' => 'Comandos Disponíveis',
        ],
        'job' => [
            'dispatched' => 'Job #:id adicionado na fila! Use `php acantha queue:work` para processar.',
        ],
    ],

    'common' => [
        'error' => 'ERRO',
        'success' => 'OK',
        'warning' => 'AVISO',
        'info' => 'INFO',
        'loading' => 'AGUARDE',
    ],

    'bot' => [
        'logged_as' => 'Logado como: :username',
        'ready' => ':name está online e pronto!',
        'framework_tagline' => 'Acantha - Framework de Bot Discord para',
    ],
    
    'jobs' => [
        'processing_success' => 'Processando job com sucesso : )',
    ],
    
    'services' => [
        'example' => [
            'good_morning' => 'Bom dia',
            'good_afternoon' => 'Boa tarde',
            'good_evening' => 'Boa noite',
        ],
    ],
];
