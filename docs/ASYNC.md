# Async/Await

## Tipos de Async no Framework

O framework suporta **3 tipos de operações assíncronas**:

### 1. Jobs/Queues (Recomendado)
Para tarefas pesadas que devem rodar em background:

```php
use Core\Jobs\Dispatcher;
use App\Jobs\SendEmailJob;

Dispatcher::dispatch(new SendEmailJob('user@example.com', 'Assunto', 'Corpo'));
```

### 2. Promises (ReactPHP)
Para múltiplas operações simultâneas com callbacks:

```php
use Core\Async\Promise;
use App\Services\AsyncService;

$async = AsyncService::getInstance();

$async->fetchAsync('https://api.github.com/users/github')
    ->then(
        fn($data) => echo "Sucesso: {$data['login']}",
        fn($error) => echo "Erro: {$error->getMessage()}"
    );
```

### 3. Event Loop
Para timers e operações periódicas:

```php
use Core\Async\Loop;

Loop::addTimer(5, fn() => echo "Executado após 5 segundos");
Loop::addPeriodicTimer(10, fn() => echo "Executado a cada 10 segundos");
```

## Promise API

### Criar Promise

```php
use Core\Async\Promise;

$promise = Promise::create(function($resolve, $reject) {
    try {
        $result = doSomething();
        $resolve($result);
    } catch (\Throwable $e) {
        $reject($e);
    }
});

$promise->then(
    fn($value) => echo "Sucesso: $value",
    fn($error) => echo "Erro: {$error->getMessage()}"
);
```

### Promise Resolvida

```php
$promise = Promise::resolve('valor');
$promise->then(fn($value) => echo $value);
```

### Promise Rejeitada

```php
$promise = Promise::reject(new \Exception('Erro'));
$promise->then(null, fn($error) => echo $error->getMessage());
```

### Promise::all (Paralelo)

Executa múltiplas promises em paralelo:

```php
$promises = [
    $async->fetchAsync('https://api.github.com/users/github'),
    $async->fetchAsync('https://api.github.com/users/microsoft'),
    $async->fetchAsync('https://api.github.com/users/google'),
];

Promise::all($promises)->then(
    fn($results) => echo "Todas concluídas: " . count($results),
    fn($error) => echo "Alguma falhou: {$error->getMessage()}"
);
```

### Promise::delay

Aguarda um tempo:

```php
Promise::delay(3)->then(fn() => echo "Executado após 3 segundos");
```

### Promise::timeout

Cancela promise se demorar muito:

```php
$promise = $async->fetchAsync('https://slow-api.com');

Promise::timeout($promise, 5)->then(
    fn($data) => echo "Sucesso",
    fn($error) => echo "Timeout ou erro"
);
```

### Promise::retry

Tenta novamente em caso de falha:

```php
Promise::retry(
    fn() => $async->fetchAsync('https://unstable-api.com'),
    maxAttempts: 3,
    delaySeconds: 2
)->then(
    fn($data) => echo "Sucesso após retry",
    fn($error) => echo "Falhou após 3 tentativas"
);
```

## AsyncService

Service para operações assíncronas:

### Fetch Assíncrono

```php
use App\Services\AsyncService;

$async = AsyncService::getInstance();

$async->fetchAsync('https://api.github.com/users/github')
    ->then(fn($data) => var_dump($data));
```

### Múltiplas URLs em Paralelo

```php
$urls = [
    'https://api.github.com/users/github',
    'https://api.github.com/users/microsoft',
];

$async->fetchMultiple($urls)->then(function($results) {
    foreach ($results as $data) {
        echo "Usuario: {$data['login']}\n";
    }
});
```

### Com Timeout

```php
$async->fetchWithTimeout('https://slow-api.com', 5)
    ->then(
        fn($data) => echo "Sucesso",
        fn($error) => echo "Timeout!"
    );
```

### Com Retry

```php
$async->fetchWithRetry('https://unstable-api.com', 3)
    ->then(
        fn($data) => echo "Sucesso",
        fn($error) => echo "Falhou após 3 tentativas"
    );
```

### Tarefas Paralelas

```php
$tasks = [
    fn() => doTask1(),
    fn() => doTask2(),
    fn() => doTask3(),
];

$async->parallel($tasks)->then(function($results) {
    echo "Todas as tarefas concluídas";
});
```

## Event Loop

### Timer Único

```php
use Core\Async\Loop;

Loop::addTimer(5, function() {
    echo "Executado uma vez após 5 segundos";
});
```

### Timer Periódico

```php
Loop::addPeriodicTimer(10, function() {
    echo "Executado a cada 10 segundos";
});
```

### Future Tick

Executa na próxima iteração do loop:

```php
Loop::futureTick(function() {
    echo "Executado na próxima iteração";
});
```

## Exemplo Completo: Command Async

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use Core\Attributes\Command as CommandAttribute;
use App\Services\AsyncService;
use Core\Async\Promise;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'fetch',
    description: 'Busca dados de múltiplas APIs'
)]
final class FetchCommand extends Command
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $message->channel->sendMessage('Buscando dados de 3 APIs...');

        $async = AsyncService::getInstance();

        $urls = [
            'https://api.github.com/users/github',
            'https://api.github.com/users/microsoft',
            'https://api.github.com/users/google',
        ];

        $async->fetchMultiple($urls)->then(
            function($results) use ($message) {
                $summary = array_map(
                    fn($r) => "{$r['login']}: {$r['public_repos']} repos",
                    $results
                );

                $message->channel->sendMessage(
                    "Resultados:\n" . implode("\n", $summary)
                );
            },
            function($error) use ($message) {
                $message->channel->sendMessage(
                    "Erro ao buscar dados: {$error->getMessage()}"
                );
            }
        );
    }
}
```

## Quando Usar Cada Tipo?

### Jobs/Queues
✅ Enviar emails  
✅ Processar uploads  
✅ Gerar relatórios  
✅ Tarefas agendadas  
✅ Operações pesadas  

### Promises
✅ Múltiplas APIs simultâneas  
✅ Operações com timeout  
✅ Retry automático  
✅ Callbacks encadeados  

### Event Loop
✅ Timers  
✅ Operações periódicas  
✅ Polling  
✅ WebSockets  

## Diferença: Sync vs Async vs Jobs

### Sync (Bloqueante)
```php
$data1 = $http->get('https://api1.com');
$data2 = $http->get('https://api2.com');
$data3 = $http->get('https://api3.com');
```
⏱️ Tempo total: 3s + 2s + 4s = **9 segundos**

### Async (Paralelo)
```php
Promise::all([
    $async->fetchAsync('https://api1.com'),
    $async->fetchAsync('https://api2.com'),
    $async->fetchAsync('https://api3.com'),
])->then($callback);
```
⏱️ Tempo total: max(3s, 2s, 4s) = **4 segundos**

### Jobs (Background)
```php
Dispatcher::dispatch(new ProcessDataJob($data));
```
⏱️ Tempo de resposta: **~0 segundos** (job roda em background)

## Boas Práticas

### 1. Sempre trate erros

```php
$promise->then(
    fn($value) => handleSuccess($value),
    fn($error) => handleError($error)
);
```

### 2. Use timeout para APIs externas

```php
Promise::timeout($promise, 10);
```

### 3. Limite tentativas com retry

```php
Promise::retry($factory, maxAttempts: 3);
```

### 4. Jobs para tarefas pesadas

```php
Dispatcher::dispatch(new HeavyJob());
```

### 5. Promise para I/O paralelo

```php
Promise::all([$promise1, $promise2, $promise3]);
```

## ReactPHP

O framework usa **ReactPHP** internamente (via DiscordPHP).

ReactPHP fornece:
- Event Loop
- Promises
- Streams
- HTTP Client Async
- WebSockets

Todas as operações async do Discord já usam o event loop do ReactPHP.

## Limitações do PHP

PHP não tem **async/await nativo** como JavaScript/Python.

Usamos:
- **Promises** (ReactPHP)
- **Event Loop** (ReactPHP)
- **Jobs/Queues** (Database)

Para async/await real, considere:
- **Swoole** (extensão PHP)
- **Amp** (biblioteca PHP)
- **ReactPHP** (o que já usamos)

## Exemplo Avançado: Múltiplas APIs com Timeout e Retry

```php
public function fetchAllData(): PromiseInterface
{
    $urls = [
        'https://api.github.com/users/github',
        'https://api.github.com/users/microsoft',
    ];

    $promises = array_map(function($url) {
        return Promise::retry(
            fn() => Promise::timeout(
                $this->fetchAsync($url),
                5
            ),
            3,
            2
        );
    }, $urls);

    return Promise::all($promises);
}
```

Isso:
1. Busca múltiplas URLs em paralelo
2. Cada uma com timeout de 5 segundos
3. Retry até 3 vezes se falhar
4. Aguarda delay de 2 segundos entre retries

## Performance

| Método | 3 APIs (3s cada) | Resultado |
|--------|------------------|-----------|
| Sync | 3s + 3s + 3s | 9s |
| Async | max(3s, 3s, 3s) | 3s |
| Jobs | dispatch() | ~0s |

**Async é 3x mais rápido** que sync para I/O paralelo!
