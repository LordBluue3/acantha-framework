<?php

return [
    'commands' => [
        'ping' => [
            'response' => 'Pong! Latency: :latency ms',
        ],
        'hello' => [
            'response' => 'Hello, :username!',
        ],
        'help' => [
            'title' => 'Available Commands',
        ],
        'job' => [
            'dispatched' => 'Job #:id added to queue! Use `php acantha queue:work` to process.',
        ],
    ],

    'common' => [
        'error' => 'ERROR',
        'success' => 'OK',
        'warning' => 'WARNING',
        'info' => 'INFO',
        'loading' => 'LOADING',
    ],

    'bot' => [
        'logged_as' => 'Logged in as: :username',
        'ready' => ':name is online and ready!',
        'framework_tagline' => 'Acantha - Discord Bot Framework',
    ],    
    'jobs' => [
        'processing_success' => 'Processing job successfully : )',
    ],
    
    'services' => [
        'example' => [
            'good_morning' => 'Good morning',
            'good_afternoon' => 'Good afternoon',
            'good_evening' => 'Good evening',
        ],
    ],
];
