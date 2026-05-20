# Guia de Desenvolvimento

## 🎯 Onde Adicionar Seu Código

**⚠️ IMPORTANTE**: Desenvolva apenas no diretório `app/`. O diretório `core/` é o framework e não deve ser modificado.

## 🎨 Criando um Novo Comando

### 1. Gere o comando usando o Artisan:
```bash
php acantha make:command MeuComando
```

### 2. Edite o arquivo gerado em `app/Commands/MeuComandoCommand.php`:

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use Discord\Parts\Channel\Message;
use Discord\Discord;

final class MeuComandoCommand extends Command
{
    protected string $name = 'meucomando';
    protected string $description = 'Descrição do comando';
    protected array $aliases = ['mc', 'meu'];

    public function handle(Message $message, array $args, Discord $discord): void
    {
        $username = $message->author->username;
        $message->channel->sendMessage("Olá {$username}!");
    }
}
```

### 3. Registre o comando em `bootstrap/bot.php`:

```php
use App\Commands\MeuComandoCommand;

$commands->register(new MeuComandoCommand());
```

## 🎪 Criando um Novo Event

### 1. Gere o evento usando o Artisan:
```bash
php acantha make:event MeuEvento
```

### 2. Edite o arquivo gerado em `app/Events/MeuEventoEvent.php`:

```php
<?php

declare(strict_types=1);

namespace App\Events;

use Core\Events\Event;
use Discord\Discord;

final class MeuEventoEvent extends Event
{
    protected string $event = 'GUILD_MEMBER_ADD';

    public function handle(mixed $data, Discord $discord): void
    {
        echo "Novo membro entrou!\n";
    }
}
```

### 3. Registre o evento em `bootstrap/bot.php`:

```php
use App\Events\MeuEventoEvent;

$events->register(new MeuEventoEvent());
```

## 🔄 Criando um Novo Job

### 1. Gere o job usando o Artisan:
```bash
php acantha make:job MeuJob
```

### 2. Edite o arquivo gerado em `app/Jobs/MeuJobJob.php`:

```php
<?php

declare(strict_types=1);

namespace App\Jobs;

use Core\Jobs\Job;

final class MeuJobJob extends Job
{
    protected int $tries = 3;
    protected int $timeout = 60;

    public function __construct(
        private readonly string $data
    ) {
    }

    public function handle(): void
    {
        echo "Processando: {$this->data}\n";
    }
}
```

### 3. Despache o job:

```php
use Core\Jobs\Dispatcher;
use App\Jobs\MeuJobJob;

$job = new MeuJobJob('dados');
Dispatcher::dispatch($job);
Dispatcher::processQueue();
```

## ⚙️ Criando um Novo Service

### 1. Gere o service usando o Artisan:
```bash
php acantha make:service MeuServico
```

### 2. Edite o arquivo gerado em `app/Services/MeuServicoService.php`:

```php
<?php

declare(strict_types=1);

namespace App\Services;

use Core\Services\Service;
use Core\Database\DB;

final class MeuServicoService extends Service
{
    public function buscarDados(string $id): ?array
    {
        return DB::table('dados')
            ->where('id', '=', $id)
            ->first();
    }
}
```

### 3. Use o service:

```php
use App\Services\MeuServicoService;

$service = MeuServicoService::getInstance();
$dados = $service->buscarDados('123');
```

## Usando o Banco de Dados

### Select
```php
use App\Database\DB;

$users = DB::table('users')->get();

$user = DB::table('users')
    ->where('discord_id', '=', '123456')
    ->first();

$activeUsers = DB::table('users')
    ->where('status', '=', 'active')
    ->orderBy('created_at', 'DESC')
    ->limit(10)
    ->get();
```

### Insert
```php
DB::table('users')->insert([
    'discord_id' => '123456',
    'username' => 'Usuario',
    'status' => 'active',
    'created_at' => date('Y-m-d H:i:s'),
]);
```

### Update
```php
DB::table('users')
    ->where('discord_id', '=', '123456')
    ->update([
        'status' => 'inactive',
        'updated_at' => date('Y-m-d H:i:s'),
    ]);
```

### Delete
```php
DB::table('users')
    ->where('discord_id', '=', '123456')
    ->delete();
```

## Eventos Disponíveis do Discord

- `ready` - Bot conectado
- `MESSAGE_CREATE` - Mensagem criada
- `MESSAGE_UPDATE` - Mensagem editada
- `MESSAGE_DELETE` - Mensagem deletada
- `GUILD_MEMBER_ADD` - Membro entrou no servidor
- `GUILD_MEMBER_REMOVE` - Membro saiu do servidor
- `GUILD_MEMBER_UPDATE` - Membro atualizado
- `CHANNEL_CREATE` - Canal criado
- `CHANNEL_DELETE` - Canal deletado
- `GUILD_BAN_ADD` - Membro banido
- `GUILD_BAN_REMOVE` - Ban removido

## Helpers

### env()
```php
$token = env('DISCORD_TOKEN');
$debug = env('APP_DEBUG', false);
```

### config()
```php
$prefix = config('discord.prefix');
$dbHost = config('database.connections.mysql.host');
```

### base_path()
```php
$path = base_path('storage/logs/bot.log');
```

## Boas Práticas

1. Sempre valide as permissões antes de executar ações
2. Use try-catch para operações que podem falhar
3. Mantenha comandos simples e focados
4. Use aliases para comandos comuns
5. Adicione descrições claras aos comandos
6. Valide os argumentos dos comandos
7. Use o banco de dados para persistir informações importantes
8. Registre logs de erros importantes
