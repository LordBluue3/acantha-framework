# Sistema de Tradução (i18n)

O Acantha possui um sistema de tradução completo para suportar múltiplos idiomas.

## Configuração

Defina o idioma padrão no arquivo `.env`:

```env
APP_LOCALE=pt-br
```

Idiomas disponíveis:
- `pt-br` - Português do Brasil
- `en` - Inglês
- `es` - Espanhol

## Arquivos de Idioma

Os arquivos de tradução ficam em `config/lang/`:

```
config/
└── lang/
    ├── pt-br.php
    ├── en.php
    └── es.php
```

## Usando Traduções

### Função trans()

```php
trans('commands.ping.response', ['latency' => 50]);
```

### Função __ (atalho)

```php
__('errors.command_not_found');
```

### Exemplos em Comandos

```php
public function handle(Message $message, array $args, Discord $discord): void
{
    $response = trans('commands.hello.response', [
        'username' => $message->author->username
    ]);
    
    $message->channel->sendMessage($response);
}
```

### Exemplos em Eventos

```php
public function handle(mixed $data, Discord $discord): void
{
    $member = $data;
    
    $welcomeMessage = trans('events.welcome.message', [
        'username' => $member->user->username
    ]);
    
    $channel->sendMessage($welcomeMessage);
}
```

## Estrutura dos Arquivos de Idioma

Os arquivos de tradução retornam um array associativo:

```php
<?php

return [
    'commands' => [
        'ping' => [
            'description' => 'Verifica a latência do bot',
            'response' => 'Pong! Latência: :latency ms',
        ],
    ],
    
    'errors' => [
        'command_not_found' => 'Comando não encontrado',
        'no_permission' => 'Você não tem permissão',
    ],
];
```

### Acesso com Dot Notation

Use ponto (`.`) para acessar valores aninhados:

```php
trans('commands.ping.description')  // "Verifica a latência do bot"
trans('errors.command_not_found')   // "Comando não encontrado"
```

### Substituição de Variáveis

Use `:variavel` nos textos e passe array de substituição:

```php
// No arquivo de idioma:
'welcome' => 'Olá, :name! Você é o membro :number'

// No código:
trans('welcome', [
    'name' => 'João',
    'number' => 100
])
// Resultado: "Olá, João! Você é o membro 100"
```

## Adicionar Novo Idioma

### 1. Criar arquivo de idioma

Crie `config/lang/fr.php` (exemplo: francês):

```php
<?php

return [
    'commands' => [
        'ping' => [
            'description' => 'Vérifier la latence du bot',
            'response' => 'Pong! Latence: :latency ms',
        ],
    ],
    'errors' => [
        'command_not_found' => 'Commande introuvable',
    ],
];
```

### 2. Usar o novo idioma

No `.env`:

```env
APP_LOCALE=fr
```

## Mudar Idioma em Tempo de Execução

```php
use Core\Support\Lang;

$lang = Lang::getInstance();
$lang->setLocale('en');
```

## Exemplo Completo: Comando Multilíngue

```php
<?php

namespace App\Commands;

use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'ping',
    description: 'Check bot latency',
    aliases: ['p']
)]
final class PingCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $start = microtime(true);
        
        $message->channel->sendMessage('...')->then(function ($msg) use ($start) {
            $latency = round((microtime(true) - $start) * 1000);
            
            $response = trans('commands.ping.response', [
                'latency' => $latency
            ]);
            
            $msg->edit($response);
        });
    }
}
```

## Categorias Disponíveis

Os arquivos de idioma incluem estas categorias padrão:

- `commands.*` - Mensagens de comandos do Discord
- `common.*` - Mensagens comuns (success, error, warning, info, loading)
- `bot.*` - Mensagens de inicialização do bot
- `jobs.*` - Mensagens de processamento de jobs
- `services.*` - Mensagens de services

## Fallback de Idioma

Se uma tradução não for encontrada no idioma atual, o sistema automaticamente usa `pt-br` como fallback:

```php
// Se APP_LOCALE=en e 'commands.test' não existe em en.php,
// o sistema busca automaticamente em pt-br.php
$text = trans('commands.test');
```

## Boas Práticas

1. **Use sempre traduções** - Evite textos hardcoded no código
2. **Mantenha consistência** - Use as mesmas chaves em todos os idiomas
3. **Nomeie com clareza** - Use nomes descritivos: `commands.ban.no_permission` em vez de `ban.err1`
4. **Agrupe por contexto** - Coloque traduções relacionadas na mesma categoria
- `warnings.*` - Avisos
- `events.*` - Mensagens de eventos
- `common.*` - Textos comuns (sim, não, ok, etc)

## Dicas

1. **Sempre use traduções** em vez de textos fixos no código
2. **Mantenha consistência** entre os arquivos de idioma
3. **Use nomes descritivos** para as chaves
4. **Agrupe por contexto** (commands, errors, etc)
5. **Documente variáveis** quando usar substituição

## Fallback

Se uma chave de tradução não for encontrada, a função retorna a própria chave:

```php
trans('chave.inexistente')  // Retorna: "chave.inexistente"
```

Se o arquivo de idioma não existir, carrega `pt-br.php` como fallback.
