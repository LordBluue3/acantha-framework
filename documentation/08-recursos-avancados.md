# Recursos Avançados

Agora que você domina o básico, vamos ver recursos que vão deixar seu código mais limpo, profissional e reutilizável.

## Traits - Funcionalidades Reutilizáveis

Traits são "pedaços de código" que você pode adicionar em várias classes. É como ter super-poderes que você pode dar para quem quiser.

### HasEmbeds - Mensagens Bonitas

O trait `HasEmbeds` permite enviar mensagens coloridas e estilizadas (embeds).

#### Como funciona

Seus comandos e eventos já têm acesso a este trait automaticamente através do `BaseCommand` e `BaseEvent`.

#### Métodos disponíveis

**sendSuccessEmbed** - Embed verde de sucesso

```php
$this->sendSuccessEmbed(
    $message->channel,
    'Operação Concluída',
    'Seu perfil foi atualizado com sucesso!'
);
```

**sendErrorEmbed** - Embed vermelho de erro

```php
$this->sendErrorEmbed(
    $message->channel,
    'Erro',
    'Você não tem permissão para fazer isso.'
);
```

**sendWarningEmbed** - Embed laranja de aviso

```php
$this->sendWarningEmbed(
    $message->channel,
    'Atenção',
    'Esta ação não pode ser desfeita!'
);
```

**sendInfoEmbed** - Embed azul de informação

```php
$this->sendInfoEmbed(
    $message->channel,
    'Informação',
    'O servidor tem 1.234 membros online.'
);
```

**sendEmbed** - Embed personalizado

```php
$this->sendEmbed(
    $message->channel,
    'Título Personalizado',
    'Descrição personalizada',
    0xFF00FF  // Cor em hexadecimal (rosa neste caso)
);
```

#### Exemplo prático

```php
public function handle(Message $message, array $args, Discord $discord): void
{
    if (empty($args)) {
        $this->sendErrorEmbed(
            $message->channel,
            'Argumentos Faltando',
            'Você precisa informar o nome do usuário.'
        );
        return;
    }
    
    $nome = implode(' ', $args);
    
    $this->sendSuccessEmbed(
        $message->channel,
        'Usuário Encontrado',
        "Nome: **$nome**\nStatus: Online\nCargo: Membro"
    );
}
```

### HasPermissions - Verificar Permissões

O trait `HasPermissions` facilita verificar se um usuário tem permissão para executar algo.

#### Métodos disponíveis

**isAdmin** - Verifica se é administrador

```php
if ($this->isAdmin($message)) {
    // É admin, pode executar
} else {
    // Não é admin
}
```

**hasRole** - Verifica se tem um cargo específico

```php
if ($this->hasRole($message, '987654321')) {
    // Tem o cargo
}
```

**requireAdmin** - Exige que seja admin (retorna mensagem de erro automaticamente)

```php
if (!$this->requireAdmin($message)) {
    return;  // Já enviou mensagem de erro
}

// Código admin aqui
```

**requireRole** - Exige um cargo específico

```php
if (!$this->requireRole($message, '987654321')) {
    return;  // Já enviou mensagem de erro
}

// Código para quem tem o cargo
```

#### Exemplo prático

```php
#[CommandAttribute(
    name: 'limpar',
    description: 'Limpa mensagens do canal',
    aliases: ['clear', 'purge']
)]
final class LimparCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        if (!$this->requireAdmin($message)) {
            return;
        }
        
        $quantidade = isset($args[0]) ? (int) $args[0] : 10;
        
        if ($quantidade < 1 || $quantidade > 100) {
            $this->sendErrorEmbed(
                $message->channel,
                'Quantidade Inválida',
                'Especifique um número entre 1 e 100.'
            );
            return;
        }
        
        $this->sendSuccessEmbed(
            $message->channel,
            'Limpando Mensagens',
            "Apagando $quantidade mensagens..."
        );
    }
}
```

## BaseCommand - Classe Base de Comandos

Todos os seus comandos estendem `BaseCommand`, que fornece vários métodos úteis.

### Métodos de formatação de mensagem

**success** - Formata mensagem de sucesso

```php
$message->channel->sendMessage(
    $this->success('Operação realizada!')
);
```

Retorna: `[OK] Operação realizada!`

**error** - Formata mensagem de erro

```php
$message->channel->sendMessage(
    $this->error('Algo deu errado!')
);
```

Retorna: `[ERRO] Algo deu errado!`

**warning** - Formata mensagem de aviso

```php
$message->channel->sendMessage(
    $this->warning('Cuidado!')
);
```

Retorna: `[AVISO] Cuidado!`

**info** - Formata mensagem de informação

```php
$message->channel->sendMessage(
    $this->info('Processando...')
);
```

Retorna: `[INFO] Processando...`

**loading** - Formata mensagem de carregamento

```php
$message->channel->sendMessage(
    $this->loading('Aguarde...')
);
```

Retorna: `[AGUARDE] Aguarde...`

### Métodos de menção

**mention** - Menciona um usuário

```php
$userId = $message->author->id;
$mensagem = $this->mention($userId) . ' Você ganhou um prêmio!';
$message->channel->sendMessage($mensagem);
```

**channelMention** - Menciona um canal

```php
$mensagem = 'Veja as regras em ' . $this->channelMention('123456789');
$message->channel->sendMessage($mensagem);
```

**roleMention** - Menciona um cargo

```php
$mensagem = $this->roleMention('987654321') . ' Reunião em 10 minutos!';
$message->channel->sendMessage($mensagem);
```

## BaseEvent - Classe Base de Eventos

Todos os seus eventos estendem `BaseEvent`, que fornece métodos de log.

### Métodos de log

**log** - Log normal

```php
$this->log('Evento processado');
```

**logInfo** - Log informativo

```php
$this->logInfo('Novo membro detectado');
```

**logWarning** - Log de aviso

```php
$this->logWarning('Mensagem suspeita detectada');
```

**logError** - Log de erro

```php
$this->logError('Falha ao processar evento');
```

**logSuccess** - Log de sucesso

```php
$this->logSuccess('Ação completada com sucesso');
```

### Exemplo prático

```php
public function handle(mixed $data, Discord $discord): void
{
    $member = $data;
    
    $this->logInfo("Novo membro: {$member->user->username}");
    
    if ($member->user->bot) {
        $this->logWarning("Membro {$member->user->username} é um bot");
        return;
    }
    
    try {
        $member->user->sendMessage('Bem-vindo!');
        $this->logSuccess("DM enviada para {$member->user->username}");
    } catch (\Exception $e) {
        $this->logError("Falha ao enviar DM: {$e->getMessage()}");
    }
}
```

## Helpers - Funções Auxiliares

O arquivo `app/Support/Helpers.php` contém funções úteis globais.

### formatDiscordMessage

Formata texto para uso no Discord:

```php
$texto = formatDiscordMessage("Texto com **negrito** e *itálico*");
```

### extractMentions

Extrai menções de uma mensagem:

```php
$mentions = extractMentions($message->content);
```

### isBot

Verifica se um usuário é bot:

```php
if (isBot($message->author)) {
    return;
}
```

### sanitize

Limpa texto removendo caracteres perigosos:

```php
$textoLimpo = sanitize($textoDoUsuario);
```

## Services - Lógica Reutilizável

Services são classes que encapsulam lógica complexa para ser reutilizada.

### Quando criar um Service

Crie um Service quando:
- A mesma lógica é usada em vários comandos
- O código é complexo e precisa ser isolado
- Você precisa integrar com APIs externas

### Onde criar

Services ficam em `app/Services/`. O framework já vem com alguns exemplos:

```
app/
└── Services/
    ├── DiscordService.php
    ├── WeatherService.php
    ├── GitHubService.php
    └── CryptoService.php
```

### Criando um Service

```bash
docker compose exec bot php acantha make:service MeuService
```

### Usando um Service

Services são singletons (apenas uma instância existe):

```php
use App\Services\WeatherService;

$weather = WeatherService::getInstance();
$clima = $weather->getCurrent('São Paulo');
```

### Exemplo: Service de Estatísticas

Vamos criar um Service que calcula estatísticas do servidor:

```bash
docker compose exec bot php acantha make:service StatsService
```

Edite `app/Services/StatsService.php`:

```php
<?php

declare(strict_types=1);

namespace App\Services;

use Core\Services\Service;
use Discord\Discord;
use Discord\Parts\Guild\Guild;

final class StatsService extends Service
{
    public function getTotalMembers(Guild $guild): int
    {
        return $guild->member_count;
    }
    
    public function getOnlineMembers(Guild $guild): int
    {
        $online = 0;
        
        foreach ($guild->members as $member) {
            if ($member->status === 'online') {
                $online++;
            }
        }
        
        return $online;
    }
    
    public function getBotCount(Guild $guild): int
    {
        $bots = 0;
        
        foreach ($guild->members as $member) {
            if ($member->user->bot) {
                $bots++;
            }
        }
        
        return $bots;
    }
    
    public function getTopRole(Guild $guild): ?string
    {
        $roles = $guild->roles->sortBy('position', SORT_DESC);
        $topRole = $roles->first();
        
        return $topRole ? $topRole->name : null;
    }
}
```

Use no comando:

```php
use App\Services\StatsService;

public function handle(Message $message, array $args, Discord $discord): void
{
    $stats = StatsService::getInstance();
    $guild = $message->guild;
    
    $total = $stats->getTotalMembers($guild);
    $online = $stats->getOnlineMembers($guild);
    $bots = $stats->getBotCount($guild);
    $topRole = $stats->getTopRole($guild);
    
    $this->sendInfoEmbed(
        $message->channel,
        "Estatísticas de {$guild->name}",
        "Membros: **$total**\n" .
        "Online: **$online**\n" .
        "Bots: **$bots**\n" .
        "Cargo Principal: **$topRole**"
    );
}
```

## Onde criar cada coisa

Recapitulando onde criar seus arquivos:

**Comandos** → `app/Commands/` - Ações iniciadas por usuários

**Eventos** → `app/Events/` - Reações automáticas a eventos

**Jobs** → `app/Jobs/` - Tarefas em segundo plano

**Models** → `app/Models/` - Representações de tabelas

**Services** → `app/Services/` - Lógica complexa reutilizável

**Helpers** → `app/Support/Helpers.php` - Funções auxiliares globais

**Traits** → `app/Traits/` - Funcionalidades reutilizáveis

## Conclusão

Você agora domina todos os recursos do Acantha Framework! Com comandos, eventos, models, jobs, services, traits e helpers, você tem tudo que precisa para criar bots Discord profissionais e escaláveis.

A separação entre `core/` (framework) e `app/` (seu código) garante que você pode atualizar o framework sem quebrar seu bot.

Boa sorte com seu projeto!
