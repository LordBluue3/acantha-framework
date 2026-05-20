<?php

declare(strict_types=1);

use Core\Http\HttpClient;

test('HttpClient can be instantiated', function () {
    $client = new HttpClient();
    
    expect($client)->toBeInstanceOf(HttpClient::class);
});

