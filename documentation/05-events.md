# Criando Eventos Automáticos

Enquanto comandos precisam que alguém digite algo para funcionar, eventos acontecem automaticamente quando certas coisas ocorrem no Discord.

## O que são eventos?

Eventos são reações automáticas do seu bot a situações específicas. Por exemplo:

- Alguém entra no servidor → Bot dá boas vindas
- Alguém sai do servidor → Bot registra a saída
- Mensagem é enviada → Bot verifica se tem palavrão
- Bot fica online → Bot registra no log que iniciou
- Alguém reage a uma mensagem → Bot faz alguma ação

A grande diferença para comandos: **eventos não precisam de prefixo (`!`) e acontecem sozinhos**.

## Por que usar eventos?

Imagine que você quer que seu bot dê boas vindas automáticas quando alguém entra no servidor. Você não pode usar um comando porque a pessoa acabou de entrar e não sabe que existe um comando `!boasvindas`.

Com eventos, você programa o bot para detectar automaticamente quando alguém entra e enviar uma mensagem de boas vindas.

## Criando seu primeiro evento

Vamos criar um evento que detecta quando alguém entra no servidor.

### Gerar o arquivo

Execute no terminal:

```bash
docker compose exec bot php acantha make:event BoasVindasEvent
```

**O que aconteceu?**

Um arquivo foi criado em `app/Events/BoasVindasEvent.php` com o código base.

### Editando o evento

Abra o arquivo `app/Events/BoasVindasEvent.php`:

```php
<?php

declare(strict_types=1);

namespace App\Events;

use Core\Attributes\Event as EventAttribute;
use Discord\Discord;

#[EventAttribute(event: 'guild_member_add')]
final class BoasVindasEvent extends BaseEvent
{
    public function handle(mixed $data, Discord $discord): void
    {
        // Seu código aqui
    }
}
```

Vamos entender cada parte:

### A configuração do evento

```php
#[EventAttribute(event: 'guild_member_add')]
```

Esta linha define qual evento do Discord estamos ouvindo. Neste caso, `guild_member_add` significa "quando alguém entra no servidor".

Existem dezenas de eventos diferentes do Discord. Mais abaixo você verá a lista completa.

### A função handle (O que acontece)

```php
public function handle(mixed $data, Discord $discord): void
{
    // Seu código aqui
}
```

Esta função roda automaticamente quando o evento acontece. A variável `$data` contém informações sobre o que aconteceu.

No caso de `guild_member_add`, `$data` é o membro que entrou.

### Implementando as boas vindas

Vamos fazer o bot dar boas vindas:

```php
<?php

declare(strict_types=1);

namespace App\Events;

use Core\Attributes\Event as EventAttribute;
use Discord\Discord;
use Discord\Parts\User\Member;

#[EventAttribute(event: 'guild_member_add')]
final class BoasVindasEvent extends BaseEvent
{
    public function handle(mixed $data, Discord $discord): void
    {
        $member = $data;
        
        $username = $member->user->username;
        $guildName = $member->guild->name;
        
        $channelId = '1234567890';
        $channel = $discord->getChannel($channelId);
        
        if ($channel) {
            $this->sendSuccessEmbed(
                $channel,
                'Bem-vindo!',
                "**$username** acabou de entrar em $guildName! Seja bem-vindo(a)!"
            );
        }
        
        $this->logSuccess("Novo membro: $username");
    }
}
```

**IMPORTANTE:** Substitua `'1234567890'` pelo ID real do canal onde quer enviar as boas vindas. Para pegar o ID:

1. No Discord, vá em Configurações → Avançado
2. Ative "Modo Desenvolvedor"
3. Clique com botão direito no canal
4. Clique em "Copiar ID"

### Testando o evento

> **IMPORTANTE:** Sempre reinicie o bot após criar ou modificar eventos!

Salve o arquivo e reinicie o bot:

```bash
# Com Docker:
docker compose restart bot

# Sem Docker (Ctrl+C e depois):
php bot.php
```

Agora saia e entre novamente no servidor (ou peça para alguém entrar). O bot deve enviar a mensagem de boas vindas automaticamente.

## Eventos do Discord disponíveis

Aqui estão os eventos mais comuns que você pode usar:

### Eventos de membros

**guild_member_add** - Alguém entra no servidor

```php
#[EventAttribute(event: 'guild_member_add')]
public function handle(mixed $data, Discord $discord): void
{
    $member = $data;
    $username = $member->user->username;
}
```

**guild_member_remove** - Alguém sai do servidor

```php
#[EventAttribute(event: 'guild_member_remove')]
public function handle(mixed $data, Discord $discord): void
{
    $member = $data;
    $username = $member->user->username;
}
```

**guild_member_update** - Perfil de alguém é atualizado (nick, cargo, etc)

### Eventos de mensagens

**message_create** - Nova mensagem é enviada

```php
#[EventAttribute(event: 'message_create')]
public function handle(mixed $data, Discord $discord): void
{
    $message = $data;
    $content = $message->content;
    $author = $message->author->username;
}
```

**message_delete** - Mensagem é deletada

**message_update** - Mensagem é editada

### Eventos do bot

**ready** - Bot terminou de conectar e está pronto

```php
#[EventAttribute(event: 'ready')]
public function handle(mixed $data, Discord $discord): void
{
    $this->logSuccess('Bot está online!');
}
```

### Eventos de reações

**message_reaction_add** - Reação é adicionada em uma mensagem

```php
#[EventAttribute(event: 'message_reaction_add')]
public function handle(mixed $data, Discord $discord): void
{
    $reaction = $data;
    $emoji = $reaction->emoji->name;
}
```

**message_reaction_remove** - Reação é removida

### Eventos de canal

**channel_create** - Canal é criado

**channel_delete** - Canal é deletado

**channel_update** - Canal é atualizado

### Eventos de servidor

**guild_create** - Bot entra em um servidor

**guild_delete** - Bot é removido de um servidor

### Lista completa

Existem mais de 30 eventos disponíveis. Consulte a documentação do DiscordPHP para ver todos: https://discord-php.github.io/DiscordPHP/

## Onde seus eventos são criados

Todos os eventos ficam na pasta `app/Events/`:

```
app/
└── Events/
    ├── BaseEvent.php           (Não editar - classe base)
    ├── ReadyEvent.php          (Já existe)
    ├── MessageEvent.php        (Já existe)
    ├── BoasVindasEvent.php     (Seu evento)
    └── ...outros eventos...
```

## Registrando o evento

Depois de criar um evento, você precisa registrá-lo para que funcione. Abra o arquivo `bootstrap/bot.php`:

```php
use App\Events\BoasVindasEvent;

$events->registerAll([
    new ReadyEvent(),
    new MessageEvent(),
    new BoasVindasEvent(),  // Adicione aqui
]);
```

Sempre que criar um novo evento, adicione ele nesta lista.

## Exemplo prático: Filtro de palavrões

Vamos criar um evento que deleta mensagens com palavrões:

```bash
docker compose exec bot php acantha make:event FiltroMensagensEvent
```

Edite `app/Events/FiltroMensagensEvent.php`:

```php
<?php

declare(strict_types=1);

namespace App\Events;

use Core\Attributes\Event as EventAttribute;
use Discord\Discord;
use Discord\Parts\Channel\Message;

#[EventAttribute(event: 'message_create')]
final class FiltroMensagensEvent extends BaseEvent
{
    private array $palavrasProibidas = [
        'palavrao1',
        'palavrao2',
        'palavrao3',
    ];
    
    public function handle(mixed $data, Discord $discord): void
    {
        $message = $data;
        
        if ($message->author->bot) {
            return;
        }
        
        $conteudo = strtolower($message->content);
        
        foreach ($this->palavrasProibidas as $palavrao) {
            if (str_contains($conteudo, $palavrao)) {
                $message->delete();
                
                $username = $message->author->username;
                $this->logWarning("Mensagem deletada de $username por conter palavrão");
                
                $message->channel->sendMessage(
                    $this->warning("Mensagem deletada. Por favor, evite palavrões.")
                )->then(function ($msg) {
                    $discord->getLoop()->addTimer(5, function() use ($msg) {
                        $msg->delete();
                    });
                });
                
                return;
            }
        }
    }
}
```

**O que esse código faz:**

1. Lista as palavras proibidas no array
2. Ignora mensagens de bots (para não deletar mensagens do próprio bot)
3. Converte a mensagem para minúsculas
4. Verifica se contém alguma palavra proibida
5. Se encontrar, deleta a mensagem
6. Envia um aviso temporário que se auto-deleta em 5 segundos
7. Registra no log

Não esqueça de registrar em `bootstrap/bot.php`:

```php
use App\Events\FiltroMensagensEvent;

$events->registerAll([
    new ReadyEvent(),
    new MessageEvent(),
    new BoasVindasEvent(),
    new FiltroMensagensEvent(),  // Adicione aqui
]);
```

## Funções úteis para eventos

O `BaseEvent` tem várias funções de log:

```php
$this->log('Mensagem normal')
$this->logInfo('Informação')
$this->logWarning('Aviso')
$this->logError('Erro')
$this->logSuccess('Sucesso')
```

E também herda as funções de embed do `HasEmbeds`:

```php
$this->sendSuccessEmbed($channel, 'Título', 'Descrição')
$this->sendErrorEmbed($channel, 'Título', 'Descrição')
$this->sendWarningEmbed($channel, 'Título', 'Descrição')
$this->sendInfoEmbed($channel, 'Título', 'Descrição')
```

## Diferença entre eventos e comandos

**Use comandos quando:**
- A ação deve ser iniciada por um usuário
- Precisa de argumentos/parâmetros
- É algo pontual (buscar clima, banir usuário, etc)

**Use eventos quando:**
- A ação deve ser automática
- Deve reagir a algo que aconteceu
- É algo contínuo (moderação, logs, boas vindas, etc)

## Próximos passos

Agora que você sabe criar comandos e eventos, vamos aprender a trabalhar com banco de dados usando Models.

Continue para: [Commands](06-commands.md)
