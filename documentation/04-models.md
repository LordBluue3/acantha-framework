# Trabalhando com Dados (Models)

Quando seu bot precisa lembrar de informações (pontos de usuários, configurações do servidor, histórico, etc), você precisa salvar esses dados em um banco de dados. Models são a forma mais fácil de fazer isso.

## O que são Models?

Model é uma classe PHP que representa uma tabela do banco de dados. Em vez de escrever SQL complicado, você trabalha com objetos simples.

Pense assim:
- Uma tabela `users` no banco → Um Model chamado `User` no código
- Cada linha da tabela → Um objeto/instância do Model
- Cada coluna da tabela → Uma propriedade do objeto

## Exemplo prático para entender

Imagine que você quer guardar pontos de experiência (XP) dos usuários. Você precisa de uma tabela assim:

```
users
├── id (número único)
├── discord_id (ID do Discord)
├── username (nome)
├── xp (pontos de experiência)
└── level (nível)
```

Com Models, você não precisa escrever SQL. É só fazer:

```php
$user = new User();
$user->discordId = '123456789';
$user->username = 'João';
$user->xp = 0;
$user->level = 1;
$user->save();
```

Pronto! O usuário foi salvo no banco automaticamente.

## Criando seu primeiro Model

Vamos criar um Model para gerenciar XP de usuários.

### Passo 1: Criar a tabela no banco

Primeiro, precisamos criar a tabela. Crie um arquivo `database/migrations/create_xp_users_table.sql`:

```sql
CREATE TABLE IF NOT EXISTS xp_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    discord_id VARCHAR(255) UNIQUE NOT NULL,
    username VARCHAR(255) NOT NULL,
    xp INT DEFAULT 0,
    level INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

Execute no banco de dados:

```bash
docker compose exec bot mysql -h db -u root -proot app_db < database/migrations/create_xp_users_table.sql
```

### Passo 2: Gerar o Model

Execute no terminal:

```bash
docker compose exec bot php acantha make:model XpUser
```

**O que aconteceu?**

Um arquivo foi criado em `app/Models/XpUser.php`.

### Passo 3: Editar o Model

Abra `app/Models/XpUser.php` e edite para ficar assim:

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Core\Models\Model;
use Core\Attributes\Table;
use Core\Attributes\Column;

#[Table('xp_users')]
final class XpUser extends Model
{
    #[Column(name: 'id', type: 'int', primaryKey: true, autoIncrement: true)]
    private int $id;

    #[Column(name: 'discord_id', type: 'string')]
    private string $discordId;

    #[Column(name: 'username', type: 'string')]
    private string $username;

    #[Column(name: 'xp', type: 'int')]
    private int $xp = 0;

    #[Column(name: 'level', type: 'int')]
    private int $level = 1;

    #[Column(name: 'created_at', type: 'string')]
    private string $createdAt;

    #[Column(name: 'updated_at', type: 'string')]
    private string $updatedAt;
}
```

Vamos entender as partes:

#### Definindo a tabela

```php
#[Table('xp_users')]
```

Esta linha diz qual tabela do banco este Model representa.

#### Definindo as colunas

```php
#[Column(name: 'discord_id', type: 'string')]
private string $discordId;
```

Cada propriedade representa uma coluna:
- `name: 'discord_id'` → Nome da coluna no banco
- `type: 'string'` → Tipo de dado
- `private string $discordId` → Nome da propriedade no PHP (camelCase)

#### A chave primária

```php
#[Column(name: 'id', type: 'int', primaryKey: true, autoIncrement: true)]
private int $id;
```

Toda tabela precisa de um ID único. As opções `primaryKey` e `autoIncrement` dizem ao framework que essa é a chave primária que se auto-incrementa.

## Usando o Model

Agora você pode usar o Model em seus comandos. Vamos criar um comando de XP:

```bash
docker compose exec bot php acantha make:command XpCommand
```

Edite `app/Commands/XpCommand.php`:

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use App\Models\XpUser;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'xp',
    description: 'Mostra seu XP e nível',
    aliases: ['nivel', 'level']
)]
final class XpCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $discordId = $message->author->id;
        $username = $message->author->username;
        
        $user = XpUser::where('discord_id', $discordId)->first();
        
        if (!$user) {
            $user = new XpUser();
            $user->discordId = $discordId;
            $user->username = $username;
            $user->xp = 0;
            $user->level = 1;
            $user->save();
        }
        
        $this->sendSuccessEmbed(
            $message->channel,
            "XP de $username",
            "Nível: **{$user->level}**\nXP: **{$user->xp}**/1000"
        );
    }
}
```

**O que esse código faz:**

1. Pega o ID do Discord do usuário
2. Busca o usuário no banco usando `where()`
3. Se não encontrar, cria um novo usuário com XP e nível inicial
4. Salva no banco com `save()`
5. Mostra o XP em um embed

### Testando

> **IMPORTANTE:** Sempre reinicie o bot após criar comandos ou models!

Reinicie o bot e digite:

```
!xp
```

O bot vai criar seu registro no banco e mostrar seu XP.

## Operações com Models

### Buscar um registro específico

```php
$user = XpUser::find(1);
```

Busca pelo ID (chave primária).

### Buscar por outro campo

```php
$user = XpUser::where('discord_id', '123456789')->first();
```

Busca o primeiro registro onde `discord_id` é igual a '123456789'.

### Buscar todos

```php
$users = XpUser::all();
```

Retorna todos os registros da tabela.

### Buscar com condições

```php
$users = XpUser::where('level', '>', 5)->get();
```

Busca todos usuários com nível maior que 5.

```php
$topUsers = XpUser::orderBy('xp', 'desc')->limit(10)->get();
```

Busca os 10 usuários com mais XP.

### Criar e salvar

```php
$user = new XpUser();
$user->discordId = '123456789';
$user->username = 'João';
$user->xp = 100;
$user->level = 2;
$user->save();
```

### Atualizar

```php
$user = XpUser::find(1);
$user->xp = $user->xp + 50;
$user->save();
```

Ou de forma mais curta:

```php
$user = XpUser::find(1);
$user->xp += 50;
$user->save();
```

### Deletar

```php
$user = XpUser::find(1);
$user->delete();
```

## Exemplo completo: Sistema de XP automático

Vamos criar um sistema onde usuários ganham XP automaticamente quando enviam mensagens.

```bash
docker compose exec bot php acantha make:event XpGanhoEvent
```

Edite `app/Events/XpGanhoEvent.php`:

```php
<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\XpUser;
use Core\Attributes\Event as EventAttribute;
use Discord\Discord;
use Discord\Parts\Channel\Message;

#[EventAttribute(event: 'message_create')]
final class XpGanhoEvent extends BaseEvent
{
    private int $xpPorMensagem = 10;
    private int $xpParaUpar = 1000;
    
    public function handle(mixed $data, Discord $discord): void
    {
        $message = $data;
        
        if ($message->author->bot) {
            return;
        }
        
        $discordId = $message->author->id;
        $username = $message->author->username;
        
        $user = XpUser::where('discord_id', $discordId)->first();
        
        if (!$user) {
            $user = new XpUser();
            $user->discordId = $discordId;
            $user->username = $username;
            $user->xp = 0;
            $user->level = 1;
        }
        
        $user->xp += $this->xpPorMensagem;
        
        $xpNecessario = $user->level * $this->xpParaUpar;
        
        if ($user->xp >= $xpNecessario) {
            $user->level++;
            $user->xp = 0;
            
            $message->channel->sendMessage(
                "Parabéns {$this->mention($discordId)}! Você subiu para o nível **{$user->level}**!"
            );
        }
        
        $user->save();
    }
}
```

Registre o evento em `bootstrap/bot.php`:

```php
use App\Events\XpGanhoEvent;

$events->registerAll([
    new ReadyEvent(),
    new MessageEvent(),
    new XpGanhoEvent(),  // Adicione aqui
]);
```

Agora todo usuário ganha 10 XP por mensagem automaticamente!

## Onde seus Models são criados

Todos os Models ficam na pasta `app/Models/`:

```
app/
└── Models/
    ├── User.php           (Exemplo que já vem)
    ├── XpUser.php         (Seu model)
    └── ...outros models...
```

## Tipos de dados disponíveis

Quando define uma coluna, você pode usar estes tipos:

- `'int'` - Números inteiros
- `'string'` - Texto
- `'float'` - Números decimais
- `'bool'` - Verdadeiro/Falso
- `'array'` - Arrays (salvos como JSON)
- `'datetime'` - Data e hora

## Próximos passos

Agora que você sabe trabalhar com dados, vamos aprender sobre Jobs - tarefas que rodam em segundo plano.

Continue para: [Events](05-events.md)
