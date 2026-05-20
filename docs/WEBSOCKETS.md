# WebSockets

## WebSocket Client (Core)

O framework fornece um cliente WebSocket básico no core.

## Usar WebSocket em Services

WebSockets são ideais para:
- Dados em tempo real
- Preços de cripto
- Cotações de ações
- Chat em tempo real
- Notificações push

### Exemplo: Conectar a WebSocket

```php
use Core\WebSocket\WebSocketClient;

$ws = new WebSocketClient();
$ws->connect('wss://stream.binance.com:9443/ws/btcusdt@ticker');

while ($ws->isConnected()) {
    $data = $ws->receive(5);
    
    if ($data !== null) {
        $decoded = json_decode($data, true);
        echo "Price: " . $decoded['c'] . "\n";
    }
}

$ws->close();
```

## Service com WebSocket

### CryptoService

Consulta preços de criptomoedas via Binance WebSocket:

```php
<?php

declare(strict_types=1);

namespace App\Services;

use Core\Services\Service;
use Core\WebSocket\WebSocketClient;

final class CryptoService extends Service
{
    private WebSocketClient $ws;

    public function __construct()
    {
        parent::__construct();
        $this->ws = new WebSocketClient();
    }

    public function getCurrentPrice(string $symbol): ?array
    {
        $url = "wss://stream.binance.com:9443/ws/{$symbol}@ticker";
        
        try {
            $this->ws->connect($url);
            
            $data = $this->ws->receive(5);
            $this->ws->close();
            
            if ($data === null) {
                return null;
            }
            
            return json_decode($data, true);
        } catch (\Throwable $e) {
            error_log("WebSocket Error: {$e->getMessage()}");
            return null;
        }
    }

    public function subscribeToUpdates(string $symbol, callable $callback, int $duration = 60): void
    {
        $url = "wss://stream.binance.com:9443/ws/{$symbol}@ticker";
        
        try {
            $this->ws->connect($url);
            
            $startTime = time();
            while (time() - $startTime < $duration && $this->ws->isConnected()) {
                $data = $this->ws->receive(1);
                
                if ($data !== null) {
                    $decoded = json_decode($data, true);
                    $callback($decoded);
                }
            }
            
            $this->ws->close();
        } catch (\Throwable $e) {
            error_log("WebSocket Error: {$e->getMessage()}");
            $this->ws->close();
        }
    }
}
```

### Usar no Command

```php
use App\Services\CryptoService;

$crypto = CryptoService::getInstance();

$price = $crypto->getCurrentPrice('btcusdt');
echo "BTC: $" . $price['c'];

$crypto->subscribeToUpdates('btcusdt', function($data) {
    echo "Nova atualização: " . $data['c'] . "\n";
}, 30);
```

## Exemplo Real: Comando Crypto

Use `!crypto BTC` no Discord:

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use Core\Attributes\Command as CommandAttribute;
use App\Services\CryptoService;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'crypto',
    description: 'Preço de criptomoeda'
)]
final class CryptoCommand extends Command
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $symbol = strtolower($args[0] ?? 'btc') . 'usdt';
        
        $crypto = CryptoService::getInstance();
        $data = $crypto->getCurrentPrice($symbol);
        
        if ($data === null) {
            $message->channel->sendMessage('Erro ao consultar preço');
            return;
        }
        
        $message->channel->sendMessage(
            "**{$data['s']}**\n" .
            "Preço: $" . number_format((float)$data['c'], 2) . "\n" .
            "Variação 24h: " . $data['P'] . "%"
        );
    }
}
```

## APIs WebSocket Populares

### Binance (Cripto)
```
wss://stream.binance.com:9443/ws/btcusdt@ticker
```

### Coinbase (Cripto)
```
wss://ws-feed.exchange.coinbase.com
```

### Finnhub (Ações)
```
wss://ws.finnhub.io?token=YOUR_TOKEN
```

### Kraken (Cripto)
```
wss://ws.kraken.com
```

## Métodos do WebSocketClient

### connect(string $url): bool
Conecta ao servidor WebSocket

```php
$ws->connect('wss://example.com/socket');
```

### send(string $data): bool
Envia dados para o servidor

```php
$ws->send(json_encode(['type' => 'subscribe', 'channel' => 'ticker']));
```

### receive(?int $timeout): ?string
Recebe dados do servidor

```php
$data = $ws->receive(5);
```

### close(): void
Fecha a conexão

```php
$ws->close();
```

### isConnected(): bool
Verifica se está conectado

```php
if ($ws->isConnected()) {
    echo "Conectado!";
}
```

## Boas Práticas

### 1. Sempre feche a conexão

```php
try {
    $ws->connect($url);
    // Seu código
} finally {
    $ws->close();
}
```

### 2. Defina timeout

```php
$data = $ws->receive(5);
```

### 3. Valide os dados

```php
$data = $ws->receive();

if ($data === null) {
    return;
}

$decoded = json_decode($data, true);
if (!$decoded) {
    return;
}
```

### 4. Trate exceções

```php
try {
    $ws->connect($url);
} catch (\Throwable $e) {
    error_log("WebSocket Error: {$e->getMessage()}");
    return null;
}
```

### 5. Limite o tempo de execução

```php
$startTime = time();
$maxDuration = 60;

while (time() - $startTime < $maxDuration && $ws->isConnected()) {
    $data = $ws->receive(1);
    // Processar dados
}
```

## WebSocket vs HTTP

| Característica | HTTP | WebSocket |
|---------------|------|-----------|
| Conexão | Request/Response | Persistente |
| Latência | Alta | Baixa |
| Overhead | Alto | Baixo |
| Tempo Real | Não | Sim |
| Bidirecional | Não | Sim |

Use WebSocket quando precisar de **dados em tempo real** e **baixa latência**.

Use HTTP quando precisar de **requisições esporádicas** e **cache**.

## Exemplo Avançado: Stream de Preços

```php
public function streamPrices(array $symbols, callable $callback): void
{
    $streams = array_map(
        fn($s) => strtolower($s) . '@ticker',
        $symbols
    );
    
    $url = 'wss://stream.binance.com:9443/stream?streams=' . implode('/', $streams);
    
    $this->ws->connect($url);
    
    while ($this->ws->isConnected()) {
        $data = $this->ws->receive(1);
        
        if ($data !== null) {
            $decoded = json_decode($data, true);
            if (isset($decoded['data'])) {
                $callback($decoded['data']);
            }
        }
    }
}
```

Uso:
```php
$crypto->streamPrices(['btcusdt', 'ethusdt'], function($data) {
    echo "{$data['s']}: ${$data['c']}\n";
});
```
