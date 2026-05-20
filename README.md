# Acantha Framework

**Framework moderno para Discord Bots em PHP 8.5**

[![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=flat&logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Acantha é um framework elegante e poderoso para desenvolvimento de bots Discord, construído com as mais modernas funcionalidades do PHP 8.5.

## ✨ Características

- 🚀 **PHP 8.5** com strict types e Attributes
- 📦 **PSR Standards** (PSR-1, PSR-4, PSR-12)
- 🎯 **Core/App Separation** - Framework separado do código do usuário
- ⚡ **Command System** com registro automático via Attributes
- 🎪 **Event System** com suporte a todos eventos Discord
- 📬 **Jobs & Queues** para processamento em background
- 🗄️ **Active Record ORM** com Attributes para metadata
- 🔍 **Query Builder** fluente para banco de dados
- 🔌 **Singleton Services** para lógica de negócio
- ⚙️ **Async/Promises** para operações paralelas
- 🌐 **HTTP Client** para APIs externas
- 🔌 **WebSocket Client** para dados em tempo real
- 🎨 **Relacionamentos** (HasMany, BelongsTo)
- 🎭 **Mutators/Accessors** para transformação de dados
- 📅 **Model Events** (creating, created, updating, updated, deleting, deleted)
- 🗑️ **Soft Deletes** para exclusão lógica
- 🔄 **Scopes** para queries reutilizáveis

## 📋 Requisitos

- PHP >= 8.5
- MySQL >= 8.4
- Composer
- Docker (opcional, mas recomendado)

## 🚀 Instalação Rápida

```bash
# Clonar repositório
git clone <repository-url> meu-bot
cd meu-bot

# Configurar ambiente
cp .env.example .env
# Edite .env e adicione seu DISCORD_TOKEN

# Iniciar containers
docker compose up -d

# Instalar dependências
docker compose run --rm bot composer install

# Executar migrations
docker compose exec bot mysql -h db -u root -proot app_db < database/migrations/create_jobs_table.sql
docker compose exec bot mysql -h db -u root -proot app_db < database/migrations/create_users_table.sql

# Iniciar bot
docker compose logs -f bot
```

## 📚 Documentação

Acesse a [documentação completa](documentation/README.md) para guias detalhados:

- [Getting Started](documentation/getting-started.md) - Instalação e primeiro comando
- [Commands](documentation/commands.md) - Sistema de comandos
- [Events](documentation/events.md) - Sistema de eventos
- [Jobs & Queues](documentation/jobs.md) - Processamento em background
- [Database](documentation/database.md) - Query Builder e migrations
- [Models](documentation/models.md) - ORM Active Record
- [Model Advanced](documentation/model-advanced.md) - Relacionamentos, Scopes, Mutators, Events, Soft Deletes
- [Attributes](documentation/attributes.md) - PHP 8.5 Attributes
- [Helpers & Traits](documentation/helpers-traits.md) - Classes base e funcionalidades reutilizáveis
- [Async](documentation/async.md) - Operações assíncronas

## 💡 Exemplo Rápido

### Criar um Comando

```bash
php acantha make:command PingCommand
```

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'ping',
    description: 'Responde com Pong!',
    aliases: ['p']
)]
final class PingCommand extends Command
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $message->channel->sendMessage('🏓 Pong!');
    }
}
```

### Criar um Model

```bash
php acantha make:model User
```

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Core\Models\Model;
use Core\Attributes\Table;
use Core\Attributes\Column;
use Core\Attributes\HasMany;
use Core\Attributes\SoftDeletes;

#[Table('users')]
final class User extends Model
{
    #[Column(name: 'id', type: 'int', primaryKey: true, autoIncrement: true)]
    private int $id;

    #[Column(name: 'username', type: 'string')]
    private string $username;

    #[Column(name: 'points', type: 'int')]
    private int $points = 0;

    #[HasMany(model: Post::class, foreignKey: 'user_id')]
    private array $posts;

    #[SoftDeletes]
    #[Column(name: 'deleted_at', type: 'string', nullable: true)]
    private ?string $deletedAt = null;

    public function scopeActive(): array
    {
        return self::where('active', true);
    }

    protected function getFullNameAttribute(?string $value): string
    {
        return "{$this->firstName} {$this->lastName}";
    }
}
```

### Usar no Comando

```php
$users = User::active();
$topUsers = User::topUsers(10);

$user = User::find(1);
echo $user->fullName;

foreach ($user->posts as $post) {
    echo $post->title;
}
```

## 🛠️ CLI Acantha

```bash
# Generators
php acantha make:command NomeCommand    # Gera um comando
php acantha make:event NomeEvent        # Gera um evento
php acantha make:job NomeJob            # Gera um job
php acantha make:service NomeService    # Gera um service
php acantha make:model NomeModel        # Gera um model

# Queue
php acantha queue:work                  # Inicia worker da fila
php acantha queue:size                  # Mostra tamanho da fila

# Utilitários
php acantha list                        # Lista todos comandos
```

## 🏗️ Arquitetura

```
acantha/
├── app/                    # Código do usuário
│   ├── Commands/          # Comandos do Discord
│   ├── Events/            # Eventos do Discord
│   ├── Jobs/              # Jobs para fila
│   ├── Models/            # Models do banco
│   └── Services/          # Services singleton
├── core/                  # Framework (NÃO MODIFICAR)
│   ├── Async/            # Sistema async
│   ├── Attributes/       # Attributes PHP 8.5
│   ├── Commands/         # Base para commands
│   ├── Database/         # Query Builder
│   ├── Events/           # Base para events
│   ├── Jobs/             # Sistema de jobs
│   ├── Models/           # Base para models
│   └── ...
├── config/               # Configurações
├── database/             # Migrations
└── documentation/        # Documentação
```

## 🤝 Contribuindo

Contribuições são bem-vindas! Por favor:

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

## 🌟 Showcase

Construído algo incrível com Acantha? Adicione seu projeto aqui!

---

**Acantha Framework** - Construindo bots Discord com elegância 🌿

## ✨ Características

- 🏗️ **Arquitetura MVC-like** - Separação clara entre core e app
- 🎯 **PSR Compliant** - Segue PSR-1, PSR-12 e PSR-4
- 🔒 **Strict Types** - Type safety com `declare(strict_types=1)`
- ⚡ **PHP 8.5 Attributes** - Configuração declarativa moderna
- 🎨 **CLI Acantha** - Gerador de código para comandos e eventos
- 💾 **Query Builder** - ORM-like para banco de dados
- 🗃️ **Models com Attributes** - Active Record pattern com type hints
- � **Jobs/Queues** - Sistema de filas para processamento assíncrono
- ⚙️ **Services** - Camada de serviços para lógica de negócio
- �📦 **SOLID Principles** - Código limpo e manutenível

## 📁 Estrutura do Projeto

```
.
├── core/                   # ⚠️ Framework core - NÃO MODIFIQUE
│   ├── Bootstrap/         # Inicialização da aplicação
│   ├── Commands/          # Sistema base de comandos
│   ├── Events/            # Sistema base de eventos
│   ├── Database/          # Query Builder e Connection
│   ├── Console/           # Artisan CLI
│   ├── Support/           # Helpers e utilities
│   └── stubs/             # Templates de geração
├── app/                   # ✅ SEU código vai aqui
│   ├── Commands/          # Seus comandos customizados
│   ├── Events/            # Seus event listeners
│   ├── Jobs/              # Seus jobs/queues
│   ├── Models/            # Seus modelos (ORM)
│   └── Services/          # Seus serviços
├── bootstrap/             # Bootstrap da aplicação
│   ├── app.php           # Carrega o framework
│   └── bot.php           # Registra comandos/eventos
├── config/                # Arquivos de configuração
│   ├── app.php
│   ├── discord.php
│   └── database.php
├── bot.php                # Ponto de entrada
├── acantha                # CLI para geração de código
└── docs/                  # Documentação
    ├── ARCHITECTURE.md    # Arquitetura do framework
    ├── DEVELOPMENT.md     # Guia de desenvolvimento
    ├── JOBS_SERVICES.md   # Jobs e Services
    ├── ATTRIBUTES_MODELS.md # Attributes e Models (PHP 8.5)
    └── REFACTORING.md     # Resumo da reestruturação
```

📖 **Leia [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) para entender a separação Core vs App**
📖 **Leia [docs/ATTRIBUTES_MODELS.md](docs/ATTRIBUTES_MODELS.md) para usar Attributes e Models**

## ⚙️ Configuração

### 1. Configure as variáveis de ambiente

```bash
cp .env.example .env
```

Edite o `.env` e adicione seu token do Discord:
```env
DISCORD_TOKEN=seu_token_aqui
COMMAND_PREFIX=!
```

### 2. Instale as dependências

```bash
docker-compose run --rm bot composer install
```

### 3. Torne o artisan executável

```bash
chmod +x acantha
```

## 🚀 Iniciar o Bot

```bash
docker-compose up -d
```

## 📝 Ver Logs

```bash
docker-compose logs -f bot
```

## 🛑 Parar o Bot

```bash
docker-compose down
```

## 🎨 CLI Acantha

### Criar novo comando

```bash
php acantha make:command NomeDoComando
```

Exemplo:
```bash
php acantha make:command Kick
```

Isso criará `src/Commands/KickCommand.php`:

```php
<?php

namespace App\Commands;

use Discord\Parts\Channel\Message;
use Discord\Discord;

class KickCommand extends Command
{
    protected string $name = 'kick';
    protected string $description = 'Kicka um usuário';
    protected array $aliases = [];
    
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $message->channel->sendMessage('Comando executado!');
    }
}
```

Depois registre no `bot.php`:
```php
$commands->register(new KickCommand());
```

### Criar novo event

```bash
php acantha make:event NomeDoEvento
```

Exemplo:
```bash
php acantha make:event GuildMemberAdd
```

Isso criará `src/Events/GuildMemberAddEvent.php`.

### Listar comandos

```bash
php acantha list
```

## 💾 Banco de Dados

### Query Builder

```php
use App\Database\DB;

DB::table('users')
    ->where('discord_id', '=', '123456789')
    ->first();

DB::table('users')->insert([
    'discord_id' => '123456789',
    'username' => 'usuario',
    'created_at' => date('Y-m-d H:i:s'),
]);

DB::table('users')
    ->where('discord_id', '=', '123456789')
    ->update(['username' => 'novo_nome']);

DB::table('users')
    ->where('discord_id', '=', '123456789')
    ->delete();
```

### Configuração

Configure as credenciais do banco em `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=discord_bot
DB_USERNAME=root
DB_PASSWORD=senha
```

## 🎯 Comandos Disponíveis

- `!ping` ou `!p` - Responde com "🏓 Pong!"
- `!hello`, `!ola` ou `!hi` - Saúda o usuário

## 🔧 Helpers Disponíveis

### `env(string $key, $default = null)`
Obtém variáveis de ambiente do arquivo `.env`

### `config(string $key, $default = null)`
Obtém configurações dos arquivos em `config/`

Exemplo:
```php
config('discord.token');
config('database.connections.mysql.host');
```

### `base_path(string $path = '')`
Retorna o caminho absoluto do diretório raiz

## 📚 Obter Token do Discord

1. Acesse https://discord.com/developers/applications
2. Crie uma nova aplicação
3. Vá em "Bot" e crie um bot
4. Copie o token
5. Em "Privileged Gateway Intents", ative "MESSAGE CONTENT INTENT"
6. Gere um link de convite em OAuth2 > URL Generator:
   - Scopes: `bot`
   - Permissions: Configure conforme necessário

## 🏗️ Arquitetura

O projeto segue uma arquitetura inspirada em frameworks modernos:

- **Bootstrap**: Inicializa a aplicação e carrega configurações
- **Commands**: Comandos do bot organizados em classes
- **Events**: Event listeners para eventos do Discord
- **Database**: Camada de abstração para banco de dados
- **Console**: CLI para geração de código (Artisan)
- **Config**: Arquivos de configuração centralizados

## 📖 Exemplo Completo

```php
namespace App\Commands;

use Discord\Parts\Channel\Message;
use Discord\Discord;
use App\Database\DB;

class StatsCommand extends Command
{
    protected string $name = 'stats';
    protected string $description = 'Mostra estatísticas do servidor';
    
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $memberCount = $message->guild->member_count;
        $channelCount = $message->guild->channels->count();
        
        $stats = DB::table('guild_stats')
            ->where('guild_id', '=', $message->guild->id)
            ->first();
        
        $message->channel->sendMessage(
            "📊 **Estatísticas do Servidor**\n" .
            "👥 Membros: {$memberCount}\n" .
            "💬 Canais: {$channelCount}"
        );
    }
}
```
