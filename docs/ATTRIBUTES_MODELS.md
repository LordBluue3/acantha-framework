# Attributes e Models - PHP 8.5

## PHP Attributes

O framework agora usa PHP 8.5 com Attributes para configuração declarativa.

### Commands com Attributes

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'ban',
    description: 'Bane um usuário do servidor',
    aliases: ['kick', 'expulsar']
)]
final class BanCommand extends Command
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        // Lógica do comando
    }
}
```

### Events com Attributes

```php
<?php

declare(strict_types=1);

namespace App\Events;

use Core\Events\Event;
use Core\Attributes\Event as EventAttribute;
use Discord\Discord;
use Discord\WebSockets\Event as DiscordEvent;

#[EventAttribute(event: DiscordEvent::GUILD_MEMBER_ADD)]
final class WelcomeEvent extends Event
{
    public function handle(mixed $data, Discord $discord): void
    {
        // Lógica do evento
    }
}
```

## Models com Attributes

Sistema ORM-like para trabalhar com banco de dados usando Attributes.

### Criar um Model

```bash
php acantha make:model User
```

### Definir Model com Attributes

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Core\Models\Model;
use Core\Attributes\Table;
use Core\Attributes\Column;

#[Table('users')]
final class User extends Model
{
    #[Column(primaryKey: true, autoIncrement: true)]
    public int $id;

    #[Column(name: 'discord_id')]
    public string $discordId;

    #[Column]
    public string $username;

    #[Column(name: 'created_at')]
    public ?string $createdAt = null;

    #[Column(name: 'last_seen_at', nullable: true)]
    public ?string $lastSeenAt = null;
}
```

### Usar Models

#### Buscar por ID

```php
use App\Models\User;

$user = User::find(1);

if ($user !== null) {
    echo $user->username;
    echo $user->discordId;
}
```

#### Buscar todos

```php
$users = User::all();

foreach ($users as $user) {
    echo $user->username;
}
```

#### Buscar com condições

```php
$users = User::where('username', '=', 'john');

$users = User::where('created_at', '>', '2024-01-01');
```

#### Criar novo registro

```php
$user = new User();
$user->discordId = '123456789';
$user->username = 'john_doe';
$user->createdAt = date('Y-m-d H:i:s');

$user->save();
```

#### Atualizar registro

```php
$user = User::find(1);

if ($user !== null) {
    $user->username = 'new_name';
    $user->lastSeenAt = date('Y-m-d H:i:s');
    $user->save();
}
```

#### Deletar registro

```php
$user = User::find(1);

if ($user !== null) {
    $user->delete();
}
```

### Exemplo Completo em Command

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use Core\Attributes\Command as CommandAttribute;
use App\Models\User;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'register',
    description: 'Registra usuário no sistema',
    aliases: ['reg']
)]
final class RegisterCommand extends Command
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $discordId = $message->author->id;
        $username = $message->author->username;

        $existingUser = User::where('discord_id', '=', $discordId);

        if (!empty($existingUser)) {
            $message->channel->sendMessage('Você já está registrado!');
            return;
        }

        $user = new User();
        $user->discordId = $discordId;
        $user->username = $username;
        $user->createdAt = date('Y-m-d H:i:s');

        if ($user->save()) {
            $message->channel->sendMessage("Registrado com sucesso, {$username}!");
        } else {
            $message->channel->sendMessage('Erro ao registrar!');
        }
    }
}
```

## Attributes Disponíveis

### Core\Attributes\Command

```php
#[Command(
    name: 'nome-do-comando',
    description: 'Descrição do comando',
    aliases: ['alias1', 'alias2']
)]
```

### Core\Attributes\Event

```php
#[Event(event: 'DISCORD_EVENT_NAME')]
```

### Core\Attributes\Table

```php
#[Table('nome_da_tabela')]
```

### Core\Attributes\Column

```php
#[Column(
    name: 'nome_coluna_db',
    type: 'VARCHAR(255)',
    nullable: false,
    primaryKey: false,
    autoIncrement: false
)]
```

## Migrations

Crie as tabelas usando SQL:

```sql
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    discord_id VARCHAR(255) NOT NULL UNIQUE,
    username VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_seen_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

Execute:

```bash
docker compose exec bot mysql -h db -u root -proot app_db < database/migrations/create_users_table.sql
```

## Benefícios dos Attributes

1. **Declarativo**: Configuração próxima ao código
2. **Type-safe**: Validação em tempo de compilação
3. **Refletível**: Metadados acessíveis em runtime
4. **Clean**: Sem arrays de configuração enormes
5. **IDE-friendly**: Autocompletar e type hints
