# Arquitetura do Framework

## 📐 Separação Core vs App

Este projeto segue uma arquitetura clara que separa o **framework core** do **código da aplicação**.

### 🔧 Core (`core/`)

O diretório `core/` contém o framework base. **NÃO MODIFIQUE** estes arquivos, a menos que você esteja desenvolvendo o próprio framework.

```
core/
├── Bootstrap/          # Inicialização da aplicação
│   └── Application.php # Bootstrap principal
├── Commands/           # Sistema base de comandos
│   ├── Command.php     # Classe abstrata para comandos
│   └── CommandRegistry.php
├── Events/             # Sistema base de eventos
│   ├── Event.php       # Classe abstrata para eventos
│   └── EventRegistry.php
├── Database/           # Sistema de banco de dados
│   ├── Connection.php  # Gerenciamento de conexão PDO
│   ├── QueryBuilder.php # Query Builder
│   └── DB.php          # Facade para banco de dados
├── Jobs/               # Sistema de filas
│   ├── Job.php         # Classe abstrata base
│   ├── Queue.php       # Fila de processamento
│   └── Dispatcher.php  # Despachador de jobs
├── Services/           # Sistema de serviços
│   └── Service.php     # Classe base para serviços
├── Console/            # Sistema CLI (Artisan)
│   ├── Generator.php   # Gerador base
│   ├── CommandGenerator.php
│   └── EventGenerator.php
├── Support/            # Classes auxiliares
│   ├── Env.php         # Gerenciamento de variáveis de ambiente
│   ├── Config.php      # Sistema de configuração
│   ├── Path.php        # Helpers de caminho
│   └── helpers.php     # Funções auxiliares globais
└── stubs/              # Templates para geração de código
    ├── command.stub
    └── event.stub
```

#### Características do Core:

- ✅ Usa `declare(strict_types=1);` em todos os arquivos
- ✅ Segue PSR-1, PSR-2/PSR-12 (coding standards)
- ✅ Classes finais onde apropriado
- ✅ Type hints estritos
- ✅ Métodos pequenos e focados (Single Responsibility)
- ✅ Imutabilidade onde possível (readonly properties)

### 🎯 App (`app/`)

O diretório `app/` contém **SEU código**. Aqui você desenvolve a lógica do seu bot.

```
app/
├── Commands/           # Seus comandos customizados
│   ├── PingCommand.php
│   ├── HelloCommand.php
│   └── HelpCommand.php
├── Events/             # Seus event listeners
│   ├── ReadyEvent.php
│   └── MessageEvent.php
├── Jobs/               # Seus jobs
│   └── ExampleJob.php
└── Services/           # Seus serviços
    └── DiscordService.php
```

####Criar jobs para processamento assíncrono
- ✅ Criar services para lógica de negócio
- ✅  O que você deve fazer em `app/`:

- ✅ Criar novos comandos do bot
- ✅ Criar novos event listeners
- ✅ Implementar lógica de negócio
- ✅ Adicionar integrações com APIs
- ✅ Customizar comportamentos

## 🏗️ Padrões PSR

O projeto segue rigorosamente:

### PSR-1: Basic Coding Standard
- ✅ Tags PHP `<?php` apenas
- ✅ UTF-8 sem BOM
- ✅ Declaração de namespaces
- ✅ Classes em PascalCase
- ✅ Constantes em UPPER_CASE
- ✅ Métodos em camelCase

### PSR-2/PSR-12: Coding Style
- ✅ 4 espaços para indentação
- ✅ Limite de linha: 120 caracteres
- ✅ Chaves de abertura em nova linha para classes/métodos
- ✅ Visibilidade declarada em todas as propriedades/métodos
- ✅ `declare(strict_types=1);` no início dos arquivos

### PSR-4: Autoloading
```php
"autoload": {
    "psr-4": {
        "Core\\": "core/",
        "App\\": "app/"
    }
}
```

## 🎯 Princípios SOLID

### Single Responsibility Principle (SRP)
Cada classe tem uma única responsabilidade:
- `Connection.php` - apenas gerencia conexão
- `QueryBuilder.php` - apenas constrói queries
- `Config.php` - apenas lê configurações

### Open/Closed Principle (OCP)
Classes abertas para extensão, fechadas para modificação:
- `Command` é abstrata - você estende para criar comandos
- `Event` é abstrata - você estende para criar eventos
- Core classes são `final` quando não devem ser estendidas

### Liskov Substitution Principle (LSP)
Subclasses podem substituir suas classes base:
- Todos os `Command` podem ser usados pelo `CommandRegistry`
- Todos os `Event` podem ser registrados no `EventRegistry`

### Interface Segregation Principle (ISP)
Interfaces específicas em vez de genéricas:
- Métodos abstratos bem definidos
- Contratos claros entre core e app

### Dependency Inversion Principle (DIP)
Dependências injetadas via construtor:
```php
public function __construct(
    private readonly CommandRegistry $registry
) {}
```

## 📦 Funções Pequenas e Focadas

Exemplo de refatoração para funções pequenas:

**❌ Antes (função grande):**
```php
public function handle($message, $args, $discord): void
{
    $commands = $this->registry->all();
    $prefix = config('discord.prefix');
    $helpText = "📚 **Comandos Disponíveis**\n\n";
    foreach ($commands as $command) {
        $name = $command->getName();
        $description = $command->getDescription();
        $aliases = $command->getAliases();
        $helpText .= "**{$prefix}{$name}**";
        if (!empty($aliases)) {
            $helpText .= " (aliases: " . implode(', ', array_map(fn($a) => $prefix . $a, $aliases)) . ")";
        }
        $helpText .= "\n{$description}\n\n";
    }
    $message->channel->sendMessage($helpText);
}
```

**✅ Depois (funções pequenas):**
```php
public function handle(Message $message, array $args, Discord $discord): void
{
    $helpText = $this->buildHelpText();
    $message->channel->sendMessage($helpText);
}

private function buildHelpText(): string
{
    $commands = $this->registry->all();
    $prefix = config('discord.prefix');
    $text = "📚 **Comandos Disponíveis**\n\n";
    
    foreach ($commands as $command) {
        $text .= $this->formatCommand($command, $prefix);
    }
    
    return $text;
}

private function formatCommand(Command $command, string $prefix): string
{
    // Lógica focada em formatar um comando
}
```

## 🔒 Strict Types

Todos os arquivos usam `declare(strict_types=1);`:

```php
<?php

declare(strict_types=1);

namespace Core\Commands;

final class CommandRegistry
{
    private array $commands = [];
    
    public function register(Command $command): void
    {
        $this->commands[] = $command;
    }
    
    public function find(string $name): ?Command
    {
        // ...
    }
}
```

Benefícios:
- ✅ Erros de tipo em tempo de execução
- ✅ Código mais seguro e previsível
- ✅ Documentação viva através de type hints

## 🎨 Como Estender

### Criar um novo comando:

```bash
php acantha make:command MeuComando
```

Edite `app/Commands/MeuComandoCommand.php`:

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
    protected string $description = 'Descrição';
    protected array $aliases = [];

    public function handle(Message $message, array $args, Discord $discord): void
    {
        $message->channel->sendMessage('Executado!');
    }
}
```

Registre em `bootstrap/bot.php`:

```php
$commands->register(new MeuComandoCommand());
```

## 📚 Referências PSR

- [PSR-1: Basic Coding Standard](https://www.php-fig.org/psr/psr-1/)
- [PSR-12: Extended Coding Style](https://www.php-fig.org/psr/psr-12/)
- [PSR-4: Autoloader](https://www.php-fig.org/psr/psr-4/)
