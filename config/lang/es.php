<?php

return [
    'commands' => [
        'ping' => [
            'response' => 'Pong! Latencia: :latency ms',
        ],
        'hello' => [
            'response' => 'Hola, :username!',
        ],
        'help' => [
            'title' => 'Comandos Disponibles',
        ],
        'job' => [
            'dispatched' => 'Job #:id agregado a la cola! Usa `php acantha queue:work` para procesar.',
        ],
    ],

    'common' => [
        'error' => 'ERROR',
        'success' => 'OK',
        'warning' => 'ADVERTENCIA',
        'info' => 'INFO',
        'loading' => 'CARGANDO',
    ],

    'bot' => [
        'logged_as' => 'Conectado como: :username',
        'ready' => ':name está en línea y listo!',
        'framework_tagline' => 'Acantha - Framework de Bot de Discord',
    ],    
    'jobs' => [
        'processing_success' => 'Procesando job con éxito : )',
    ],
    
    'services' => [
        'example' => [
            'good_morning' => 'Buenos días',
            'good_afternoon' => 'Buenas tardes',
            'good_evening' => 'Buenas noches',
        ],
    ],
];
