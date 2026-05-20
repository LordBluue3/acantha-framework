# Jobs e Services

## Jobs/Queues

Sistema de filas assíncrono com persistência em banco de dados para processar tarefas em background.

### Criar um Job

```bash
php acantha make:job ProcessMessage
```

### Exemplo de Job

```php
<?php

declare(strict_types=1);

namespace App\Jobs;

use Core\Jobs\Job;
use Core\Database\DB;

final class ProcessMessageJob extends Job
{
    protected int $tries = 3;
    protected int $timeout = 60;

    public function __construct(
        private readonly string $userId,
        private readonly string $content
    ) {
    }

    public function handle(): void
    {
        DB::table('messages')->insert([
            'user_id' => $this->userId,
            'content' => $this->content,
            'processed_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
```

### Despachar Jobs (Assíncrono)

```php
use Core\Jobs\Dispatcher;
use App\Jobs\SendEmailJob;

$job = new SendEmailJob('user@example.com', 'Hello', 'Message body');
$jobId = Dispatcher::dispatch($job);

echo "Job dispatched with ID: {$jobId}\n";
```

O job é salvo no banco e processado em background pelo worker. Seu código continua executando imediatamente.

### Rodar o Worker

Em um terminal separado:

```bash
php acantha queue:work
```

Ou especificar uma fila:

```bash
php acantha queue:work emails
```

### Ver tamanho da fila

```bash
php acantha queue:size
php acantha queue:size emails
```

### Despachar para fila específica

```php
Dispatcher::dispatch($job, 'emails');
Dispatcher::dispatch($job, 'notifications');
```

### Propriedades do Job

- `$tries` - Número de tentativas em caso de falha
- `$timeout` - Timeout em segundos

## Services

Camada de serviços para encapsular lógica de negócio reutilizável.

### Criar um Service

```bash
php acantha make:service User
```

### Exemplo de Service

```php
<?php

declare(strict_types=1);

namespace App\Services;

use Core\Services\Service;
use Core\Database\DB;

final class UserService extends Service
{
    public function findByDiscordId(string $discordId): ?array
    {
        return DB::table('users')
            ->where('discord_id', '=', $discordId)
            ->first();
    }

    public function create(string $discordId, string $username): bool
    {
        return DB::table('users')->insert([
            'discord_id' => $discordId,
            'username' => $username,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function updateLastSeen(string $discordId): bool
    {
        return DB::table('users')
            ->where('discord_id', '=', $discordId)
            ->update([
                'last_seen_at' => date('Y-m-d H:i:s'),
            ]);
    }
}
```

### Usar Services

```php
use App\Services\UserService;

$userService = UserService::getInstance();

$user = $userService->findByDiscordId('123456789');

if ($user === null) {
    $userService->create('123456789', 'username');
}
```

## Exemplo Completo em um Command

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use Core\Jobs\Dispatcher;
use App\Jobs\ProcessMessageJob;
use App\Services\UserService;
use Discord\Parts\Channel\Message;
use Discord\Discord;

final class LogCommand extends Command
{
    protected string $name = 'log';
    protected string $description = 'Registra mensagem do usuário';

    public function handle(Message $message, array $args, Discord $discord): void
    {
        $userService = UserService::getInstance();
        
        $user = $userService->findByDiscordId($message->author->id);
        
        if ($user === null) {
            $userService->create(
                $message->author->id,
                $message->author->username
            );
        }
        
        $content = implode(' ', $args);
        $job = new ProcessMessageJob($message->author->id, $content);
        
        Dispatcher::dispatch($job);
        Dispatcher::processQueue();
        
        $message->channel->sendMessage('Mensagem registrada!');
    }
}
```

## Padrões

### Jobs
- Devem ser imutáveis (usar readonly nas propriedades)
- Uma responsabilidade por job
- Tratar exceções no método `onFailure()`

### Services
- Usar singleton via `getInstance()`
- Não manter estado entre chamadas
- Focar em lógica de negócio, não em I/O direto
