# Acantha Framework

**Framework moderno para Discord Bots em PHP 8.2+**

[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Acantha é um framework elegante e poderoso para desenvolvimento de bots Discord, construído com as mais modernas funcionalidades do PHP 8.2+.

## Características

- **PHP 8.2+** com strict types e Attributes
- **PSR Standards** (PSR-1, PSR-4, PSR-12)
- **Core/App Separation** - Framework separado do código do usuário
- **Command System** com registro automático via Attributes
- **Event System** com suporte a todos eventos Discord
- **Jobs & Queues** para processamento em background (MySQL ou File)
- **Sistema de Tradução** com suporte a múltiplos idiomas
- **Active Record ORM** com Attributes para metadata
- **Query Builder** fluente para banco de dados
- **Singleton Services** para lógica de negócio
- **Async/Promises** para operações paralelas
- **HTTP Client** para APIs externas
- **WebSocket Client** para dados em tempo real

## Requisitos

- PHP >= 8.2
- MySQL >= 8.4 (opcional, pode usar apenas file queue)
- Composer
- Docker (opcional)

## Instalação Rápida

```bash
# Clonar repositório
git clone https://github.com/LordBluue3/acantha-framework.git meu-bot
cd meu-bot

# Configurar ambiente
cp .env.example .env
# Edite .env e adicione seu DISCORD_TOKEN

# Instalar dependências
composer install

# Opção 1: Rodar diretamente com PHP (sem Docker)
php bot.php

# Opção 2: Rodar com Docker
docker compose up -d
docker compose logs -f bot
```

Para mais detalhes de instalação e configuração, veja a [documentação de instalação](documentation/02-instalacao.md).

## Documentação

Acesse a [documentação completa](documentation/README.md) para guias detalhados:

- [01 - Introdução](documentation/01-introducao.md) - Visão geral do framework
- [02 - Instalação](documentation/02-instalacao.md) - Instalação e configuração
- [03 - Acantha Console](documentation/03-acantha-console.md) - CLI para geração de código
- [04 - Models](documentation/04-models.md) - ORM e banco de dados
- [05 - Events](documentation/05-events.md) - Sistema de eventos
- [06 - Commands](documentation/06-commands.md) - Sistema de comandos
- [07 - Jobs](documentation/07-jobs.md) - Filas e processamento em background
- [08 - Recursos Avançados](documentation/08-recursos-avancados.md) - Traits, Helpers e Services
- [09 - Traduções](documentation/09-traducoes.md) - Sistema de internacionalização

## Exemplo Rápido

### Criar um Comando

```bash
php acantha make:command PingCommand
```

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use App\Commands\BaseCommand;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'ping',
    description: 'Responde com Pong!',
    aliases: ['p']
)]
final class PingCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $message->channel->sendMessage('Pong!');
    }
}
```

### Criar um Event

```bash
php acantha make:event WelcomeEvent
```

### Criar um Job

```bash
php acantha make:job ProcessDataJob
```

### Criar um Model

```bash
php acantha make:model User
```

## CLI Acantha

```bash
# Generators
php acantha make:command NomeCommand    # Gera um comando
php acantha make:event NomeEvent        # Gera um evento
php acantha make:job NomeJob            # Gera um job
php acantha make:service NomeService    # Gera um service
php acantha make:model NomeModel        # Gera um model

# Queue
php acantha queue:work                  # Inicia worker da fila

# Utilitários
php acantha list                        # Lista todos comandos
```

## Arquitetura

```
acantha-framework/
├── app/                    # Código do usuário
│   ├── Commands/          # Comandos do Discord
│   ├── Events/            # Eventos do Discord
│   ├── Jobs/              # Jobs para fila
│   ├── Models/            # Models do banco
│   ├── Services/          # Services singleton
│   └── Traits/            # Traits reutilizáveis
├── core/                  # Framework (NÃO MODIFICAR)
│   ├── Attributes/       # Attributes PHP 8.2
│   ├── Commands/         # Base para commands
│   ├── Console/          # CLI Acantha
│   ├── Database/         # Query Builder
│   ├── Events/           # Base para events
│   ├── Jobs/             # Sistema de jobs/queues
│   ├── Models/           # Base para models
│   ├── Support/          # Helpers e utilities
│   └── stubs/            # Templates de geração
├── bootstrap/            # Inicialização
│   ├── app.php          # Carrega o framework
│   └── bot.php          # Registra comandos/eventos
├── config/               # Configurações
│   ├── app.php
│   ├── database.php
│   ├── discord.php
│   └── lang/            # Arquivos de tradução
├── database/             # Migrations SQL
├── documentation/        # Documentação completa
└── bot.php              # Ponto de entrada
```

**Importante:** O diretório `core/` contém o framework e não deve ser modificado. Todo seu código deve ficar em `app/`.

## Contribuindo

Contribuições são bem-vindas! Por favor:

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/MinhaFeature`)
3. Commit suas mudanças (`git commit -m 'Adiciona MinhaFeature'`)
4. Push para a branch (`git push origin feature/MinhaFeature`)
5. Abra um Pull Request

## Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

---

**Acantha Framework** - Construindo bots Discord com elegância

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

## Comandos Disponíveis

- `!ping` ou `!p` - Responde com "Pong!"
- `!hello`, `!ola` ou `!hi` - Saúda o usuário

## Helpers Disponíveis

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

## Obter Token do Discord

1. Acesse https://discord.com/developers/applications
2. Crie uma nova aplicação
3. Vá em "Bot" e crie um bot
4. Copie o token
5. Em "Privileged Gateway Intents", ative "MESSAGE CONTENT INTENT"
6. Gere um link de convite em OAuth2 > URL Generator:
   - Scopes: `bot`
   - Permissions: Configure conforme necessário

## Arquitetura

O projeto segue uma arquitetura inspirada em frameworks modernos:

- **Bootstrap**: Inicializa a aplicação e carrega configurações
- **Commands**: Comandos do bot organizados em classes
- **Events**: Event listeners para eventos do Discord
- **Database**: Camada de abstração para banco de dados
- **Console**: CLI para geração de código (Artisan)
- **Config**: Arquivos de configuração centralizados

## Exemplo Completo

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use App\Commands\BaseCommand;
use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;
use Core\Database\DB;

#[CommandAttribute(
    name: 'stats',
    description: 'Mostra estatísticas do servidor',
    aliases: ['estatisticas']
)]
final class StatsCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $memberCount = $message->guild->member_count;
        $channelCount = $message->guild->channels->count();
        
        $stats = DB::table('guild_stats')
            ->where('guild_id', '=', $message->guild->id)
            ->first();
        
        $message->channel->sendMessage(
            "**Estatísticas do Servidor**\n" .
            "Membros: {$memberCount}\n" .
            "Canais: {$channelCount}"
        );
    }
}
```
