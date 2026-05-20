# Criando Seus Comandos

Comandos são a forma mais comum de interagir com um bot. Quando alguém digita `!ping`, `!ban`, `!clima` ou qualquer outro comando, seu bot executa uma ação específica.

## O que são comandos?

Um comando é simplesmente uma ação que o bot executa quando detecta uma mensagem que começa com o prefixo configurado (por padrão `!`). 

Por exemplo, se você criar um comando chamado `clima`, e alguém digitar:

```
!clima São Paulo
```

O bot vai:
1. Detectar que a mensagem começa com `!`
2. Identificar que o comando é `clima`
3. Extrair os argumentos `São Paulo`
4. Executar seu código
5. Responder com a previsão do tempo

Todo esse processo de detectar, identificar e extrair é feito automaticamente pelo framework. Você só precisa escrever o código que busca e mostra o clima.

## Criando seu primeiro comando

Vamos criar um comando simples que diz "Olá" para o usuário.

### Gerar o arquivo

Execute no terminal:

```bash
docker compose exec bot php acantha make:command OlaCommand
```

**O que aconteceu?**

Um arquivo foi criado em `app/Commands/OlaCommand.php` com todo o código base já preenchido. Você não precisa escrever tudo do zero.

### Editando o comando

Abra o arquivo `app/Commands/OlaCommand.php` e você verá algo assim:

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'ola',
    description: 'Comando ola',
    aliases: []
)]
final class OlaCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $message->channel->sendMessage('Comando executado!');
    }
}
```

Vamos entender cada parte:

### A parte de cima (Configuração)

```php
#[CommandAttribute(
    name: 'ola',
    description: 'Comando ola',
    aliases: []
)]
```

Esta parte define as configurações do comando:

- `name: 'ola'` - É o nome que as pessoas vão digitar. Neste caso: `!ola`
- `description: 'Comando ola'` - Descrição que aparece quando alguém digita `!help`
- `aliases: []` - Nomes alternativos. Se você colocar `['hello', 'oi']`, o comando vai funcionar com `!ola`, `!hello` ou `!oi`

Vamos melhorar essa configuração:

```php
#[CommandAttribute(
    name: 'ola',
    description: 'Diz olá para o usuário',
    aliases: ['hello', 'oi']
)]
```

### A função handle (O que o comando faz)

```php
public function handle(Message $message, array $args, Discord $discord): void
{
    $message->channel->sendMessage('Comando executado!');
}
```

Esta é a função que roda quando alguém usa o comando. Vamos melhorá-la:

```php
public function handle(Message $message, array $args, Discord $discord): void
{
    $username = $message->author->username;
    $message->channel->sendMessage("Olá, $username!");
}
```

Agora o bot vai responder com "Olá, NomeDoUsuário!".

### Testando o comando

> **IMPORTANTE:** Sempre que criar ou modificar um comando, você precisa reiniciar o bot para que as mudanças tenham efeito!

Salve o arquivo e reinicie o bot:

```bash
# Com Docker:
docker compose restart bot

# Sem Docker (Ctrl+C e depois):
php bot.php
```

Aguarde alguns segundos e digite no Discord:

```
!ola
```

O bot deve responder "Olá, SeuNome!".

## Criando um comando com argumentos

Vamos criar algo mais útil: um comando que calcula quanto é X vezes Y.

### Gerar o arquivo

```bash
docker compose exec bot php acantha make:command CalcularCommand
```

### Editar o comando

Abra `app/Commands/CalcularCommand.php` e edite:

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'calcular',
    description: 'Multiplica dois números',
    aliases: ['calc', 'mult']
)]
final class CalcularCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        if (count($args) < 2) {
            $message->channel->sendMessage(
                $this->error('Uso correto: !calcular <número1> <número2>')
            );
            return;
        }
        
        $numero1 = (float) $args[0];
        $numero2 = (float) $args[1];
        $resultado = $numero1 * $numero2;
        
        $message->channel->sendMessage(
            $this->success("$numero1 x $numero2 = $resultado")
        );
    }
}
```

**Vamos entender o código:**

#### Verificando se tem argumentos

```php
if (count($args) < 2) {
    $message->channel->sendMessage(
        $this->error('Uso correto: !calcular <número1> <número2>')
    );
    return;
}
```

Quando alguém digita `!calcular 5 3`, os argumentos são:
- `$args[0]` = "5"
- `$args[1]` = "3"

Se a pessoa digitar só `!calcular` ou `!calcular 5`, não tem argumentos suficientes. Então mostramos uma mensagem de erro explicando o uso correto.

#### Fazendo o cálculo

```php
$numero1 = (float) $args[0];
$numero2 = (float) $args[1];
$resultado = $numero1 * $numero2;
```

Convertemos os textos para números e multiplicamos.

#### Mostrando o resultado

```php
$message->channel->sendMessage(
    $this->success("$numero1 x $numero2 = $resultado")
);
```

Enviamos a resposta no canal.

### Funções úteis para comandos

O `BaseCommand` (que seu comando estende) tem várias funções úteis:

#### Mensagens coloridas

```php
$this->success('Tudo certo!')     // [OK] Tudo certo!
$this->error('Deu erro!')         // [ERRO] Deu erro!
$this->warning('Cuidado!')        // [AVISO] Cuidado!
$this->info('Informação')         // [INFO] Informação
$this->loading('Processando...')  // [AGUARDE] Processando...
```

#### Menções

```php
$this->mention($userId)           // <@123456789>
$this->channelMention($channelId) // <#987654321>
$this->roleMention($roleId)       // <@&456789123>
```

#### Embeds (Mensagens estilizadas)

```php
$this->sendSuccessEmbed(
    $message->channel,
    'Título da Mensagem',
    'Descrição detalhada aqui'
);

$this->sendErrorEmbed(
    $message->channel,
    'Erro',
    'Descrição do erro'
);

$this->sendWarningEmbed(
    $message->channel,
    'Aviso',
    'Descrição do aviso'
);

$this->sendInfoEmbed(
    $message->channel,
    'Informação',
    'Descrição da informação'
);
```

## Onde seus comandos são criados

Todos os comandos ficam na pasta `app/Commands/`. Quando você cria um novo comando, ele automaticamente aparece lá.

A estrutura típica de arquivos é:

```
app/
└── Commands/
    ├── BaseCommand.php      (Não editar - classe base com funções úteis)
    ├── PingCommand.php
    ├── HelloCommand.php
    ├── OlaCommand.php       (Seu comando)
    ├── CalcularCommand.php  (Seu comando)
    └── ...outros comandos...
```

## Exemplo prático: Comando de sorteio

Vamos criar um comando que sorteia um número:

```bash
docker compose exec bot php acantha make:command SorteioCommand
```

Edite `app/Commands/SorteioCommand.php`:

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Attributes\Command as CommandAttribute;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'sorteio',
    description: 'Sorteia um número entre dois valores',
    aliases: ['sortear', 'random']
)]
final class SorteioCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        if (count($args) < 2) {
            $message->channel->sendMessage(
                $this->error('Uso: !sorteio <min> <max>')
            );
            return;
        }
        
        $min = (int) $args[0];
        $max = (int) $args[1];
        
        if ($min >= $max) {
            $message->channel->sendMessage(
                $this->error('O valor mínimo deve ser menor que o máximo!')
            );
            return;
        }
        
        $sorteado = random_int($min, $max);
        $username = $message->author->username;
        
        $this->sendSuccessEmbed(
            $message->channel,
            'Sorteio',
            "$username sorteou o número **$sorteado** entre $min e $max!"
        );
    }
}
```

Teste digitando:

```
!sorteio 1 100
```

## Informações disponíveis na mensagem

Dentro do método `handle`, você tem acesso a muita informação através da variável `$message`:

### Sobre quem enviou

```php
$message->author->username       // Nome do usuário
$message->author->id            // ID do usuário
$message->author->discriminator // Número após o # (ex: 1234)
$message->author->avatar        // URL do avatar
$message->author->bot           // true se for bot
```

### Sobre onde foi enviado

```php
$message->channel->id    // ID do canal
$message->channel->name  // Nome do canal
$message->channel->type  // Tipo (texto, voz, etc)
```

### Sobre o servidor

```php
$message->guild_id       // ID do servidor
$message->guild          // Objeto completo do servidor
```

### Sobre a mensagem

```php
$message->content        // Conteúdo completo
$message->timestamp      // Data/hora de envio
$message->id            // ID da mensagem
```

## Próximos passos

Agora que você sabe criar comandos, vamos aprender sobre eventos - coisas que acontecem automaticamente sem precisar digitar um comando.

Continue para: [Jobs](07-jobs.md)
