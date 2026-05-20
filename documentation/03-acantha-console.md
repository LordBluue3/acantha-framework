# Acantha Console

O Acantha Console é a ferramenta de linha de comando que facilita o desenvolvimento do seu bot. Com ela, você pode gerar código automaticamente, gerenciar a fila de jobs e muito mais.

## Executando Comandos

Todos os comandos do Acantha Console são executados através do arquivo `acantha` na raiz do projeto.

**Com Docker:**

```bash
docker compose exec bot php acantha <comando>
```

**Sem Docker (PHP instalado localmente):**

```bash
php acantha <comando>
```

Nos exemplos desta documentação, usaremos `php acantha` para simplicidade. Se você usa Docker, basta adicionar `docker compose exec bot` antes de cada comando.

## Comandos Disponíveis

### Generators (Criar Código)

Estes comandos geram automaticamente arquivos com a estrutura correta.

#### make:command

Cria um novo comando do Discord:

```bash
php acantha make:command NomeDoComando
```

**Exemplo:**
```bash
php acantha make:command PingCommand
```

Cria o arquivo `app/Commands/PingCommand.php` com toda a estrutura necessária.

#### make:event

Cria um novo evento:

```bash
php acantha make:event NomeDoEvento
```

**Exemplo:**
```bash
php acantha make:event WelcomeEvent
```

Cria o arquivo `app/Events/WelcomeEvent.php` com a estrutura base.

#### make:job

Cria um novo job para processamento em background:

```bash
php acantha make:job NomeDoJob
```

**Exemplo:**
```bash
php acantha make:job SendEmailJob
```

Cria o arquivo `app/Jobs/SendEmailJob.php`.

#### make:model

Cria um novo model para banco de dados:

```bash
php acantha make:model NomeDoModel
```

**Exemplo:**
```bash
php acantha make:model User
```

Cria o arquivo `app/Models/User.php` com estrutura básica de colunas.

#### make:service

Cria um novo service:

```bash
php acantha make:service NomeDoService
```

**Exemplo:**
```bash
php acantha make:service PaymentService
```

Cria o arquivo `app/Services/PaymentService.php`.

### Fila de Jobs

Comandos para gerenciar a fila de processamento em background.

#### queue:work

Inicia o worker que processa a fila de jobs:

```bash
php acantha queue:work
```

Este comando fica rodando continuamente, processando jobs conforme eles aparecem na fila. É recomendado mantê-lo rodando em um terminal separado ou usar um gerenciador de processos como Supervisor em produção.

**Saída esperada:**
```
Worker iniciado...
Processando Job #1...
Job #1 concluído!
Processando Job #2...
Job #2 concluído!
...
```

Para parar o worker, pressione `Ctrl+C`.

#### queue:size

Mostra quantos jobs estão aguardando na fila:

```bash
php acantha queue:size
```

**Saída esperada:**
```
Jobs na fila: 5
```

### Listagem

#### list:commands

Lista todos os comandos do Discord registrados:

```bash
php acantha list:commands
```

**Saída esperada:**
```
Comandos disponíveis:

ping - Verifica latência do bot
help - Mostra ajuda
weather - Mostra previsão do tempo
...

Total: 8 comandos
```

## Exemplos de Uso Comum

### Criar um comando completo

```bash
docker compose exec bot php acantha make:command BanCommand
```

Depois edite `app/Commands/BanCommand.php` e adicione sua lógica.

### Criar sistema de XP

1. Crie o model:
```bash
docker compose exec bot php acantha make:model XpUser
```

2. Crie o comando para ver XP:
```bash
docker compose exec bot php acantha make:command XpCommand
```

3. Crie o evento para ganhar XP:
```bash
docker compose exec bot php acantha make:event XpGainEvent
```

### Criar sistema de notificações

1. Crie o job:
```bash
docker compose exec bot php acantha make:job SendNotificationJob
```

2. Inicie o worker:
```bash
docker compose exec bot php acantha queue:work
```

Deixe rodando em um terminal separado.

## Estrutura de Arquivos Gerados

Todos os arquivos gerados seguem a mesma estrutura:

### Comandos → `app/Commands/`

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'nome',
    description: 'Descrição',
    aliases: []
)]
final class NomeCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        // Sua lógica aqui
    }
}
```

### Eventos → `app/Events/`

```php
<?php

declare(strict_types=1);

namespace App\Events;

use Core\Attributes\Event as EventAttribute;
use Discord\Discord;

#[EventAttribute(event: 'event_name')]
final class NomeEvent extends BaseEvent
{
    public function handle(mixed $data, Discord $discord): void
    {
        // Sua lógica aqui
    }
}
```

### Jobs → `app/Jobs/`

```php
<?php

declare(strict_types=1);

namespace App\Jobs;

use Core\Jobs\Job;

final class NomeJob extends Job
{
    protected int $tries = 3;
    protected int $timeout = 30;
    
    public function handle(): void
    {
        // Sua lógica aqui
    }
}
```

### Models → `app/Models/`

```php
<?php

declare(strict_types=1);

namespace App\Models;

use Core\Models\Model;
use Core\Attributes\Table;
use Core\Attributes\Column;

#[Table('nome_tabela')]
final class NomeModel extends Model
{
    #[Column(name: 'id', type: 'int', primaryKey: true, autoIncrement: true)]
    private int $id;
}
```

### Services → `app/Services/`

```php
<?php

declare(strict_types=1);

namespace App\Services;

use Core\Services\Service;

final class NomeService extends Service
{
    // Sua lógica aqui
}
```

## IMPORTANTE: Sempre Reinicie o Bot

**Após criar ou modificar qualquer arquivo, você DEVE reiniciar o bot:**

```bash
# Com Docker:
docker compose restart bot

# Sem Docker:
# Pressione Ctrl+C no terminal onde o bot está rodando
# E execute novamente:
php bot.php
```

**Quando reiniciar?**
- Após criar novos comandos com `make:command`
- Após criar novos eventos com `make:event`
- Após criar novos jobs, models ou services
- Após modificar qualquer código em `app/`
- Após editar o arquivo `bootstrap/bot.php`

**Por quê?** O bot carrega todos os arquivos quando inicia. Se você criar ou modificar algo, ele não vai "enxergar" até reiniciar.

## Dicas

### Nomear arquivos

### Nomear arquivos

Use sempre sufixos descritivos:
- Comandos: `XCommand` (ex: `PingCommand`, `HelpCommand`)
- Eventos: `XEvent` (ex: `ReadyEvent`, `WelcomeEvent`)
- Jobs: `XJob` (ex: `SendEmailJob`, `ProcessImageJob`)
- Models: Nome da entidade (ex: `User`, `Post`, `Guild`)
- Services: `XService` (ex: `PaymentService`, `ApiService`)

### Organização

Os generators já organizam tudo automaticamente:

```
app/
├── Commands/      # Todos os comandos aqui
├── Events/        # Todos os eventos aqui
├── Jobs/          # Todos os jobs aqui
├── Models/        # Todos os models aqui
└── Services/      # Todos os services aqui
```

Você não precisa criar pastas manualmente.

## Próximos Passos

Agora que você conhece os comandos do CLI, vamos aprender a trabalhar com banco de dados usando Models.

Continue para: [Models](04-models.md)
