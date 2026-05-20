# Tarefas em Segundo Plano (Jobs)

Algumas tarefas são pesadas e demoram muito tempo. Se você executá-las diretamente em um comando, seu bot vai travar e parecer que não está respondendo. Jobs resolvem esse problema.

## O que são Jobs?

Jobs são tarefas que rodam "nos bastidores", sem bloquear o bot. Enquanto o job processa, seu bot continua respondendo a comandos normalmente.

Pense em um restaurante:
- Comandos são como o garçom anotando pedidos (rápido)
- Jobs são como a cozinha preparando a comida (lento, mas não atrapalha o garçom)

## Configurando a Fila de Jobs

Antes de usar Jobs, você precisa escolher onde eles serão armazenados. Abra o arquivo `.env`:

```env
QUEUE_CONNECTION=file
```

Você pode escolher entre dois tipos:

**file** (Recomendado para começar)
- Salva os jobs em arquivos JSON
- Não precisa configurar nada
- Perfeito para desenvolvimento e bots pequenos
- Os jobs ficam em `storage/framework/jobs/`

**mysql** (Para produção)
- Salva os jobs no banco de dados MySQL
- Precisa ter MySQL configurado
- Melhor performance para muitos jobs
- Requer as configurações DB_* no .env

**Qual escolher?**
- Começando? Use `file`
- Já tem MySQL configurado? Pode usar qualquer um
- MySQL não está funcionando? Use `file` sem problemas!

## Quando usar Jobs?

Use Jobs para tarefas que:

**Demoram muito tempo:**
- Enviar 1000 DMs para membros
- Gerar um relatório com muitos dados
- Fazer download de arquivos grandes
- Processar uma imagem

**Precisam ser feitas depois:**
- Enviar uma mensagem agendada
- Fazer backup diário
- Limpar dados antigos

**Podem falhar e precisam tentar novamente:**
- Enviar email (pode dar timeout)
- Consultar API externa (pode estar fora)
- Upload de arquivos (pode dar erro)

## Exemplo para entender melhor

Imagine um comando `!relatorio` que gera um relatório PDF de todos os membros do servidor. Se você fizer isso diretamente no comando:

1. Usuário digita `!relatorio`
2. Bot começa a processar
3. Bot fica 2 minutos gerando o PDF
4. Durante esses 2 minutos, bot não responde NADA
5. Quando termina, envia o PDF

Péssima experiência!

Com Jobs:

1. Usuário digita `!relatorio`
2. Bot responde: "Gerando relatório! Você receberá uma DM quando ficar pronto."
3. Bot adiciona a tarefa na fila
4. Bot volta a funcionar normalmente
5. Nos bastidores, o Job processa o relatório
6. Quando termina, envia DM para o usuário

Muito melhor!

## Criando seu primeiro Job

Vamos criar um Job que envia uma mensagem com delay.

### Gerar o arquivo

Execute no terminal:

```bash
docker compose exec bot php acantha make:job MensagemAtrasadaJob
```

**O que aconteceu?**

Um arquivo foi criado em `app/Jobs/MensagemAtrasadaJob.php`.

### Editando o Job

Abra o arquivo `app/Jobs/MensagemAtrasadaJob.php`:

```php
<?php

declare(strict_types=1);

namespace App\Jobs;

use Core\Jobs\Job;

final class MensagemAtrasadaJob extends Job
{
    protected int $tries = 3;
    protected int $timeout = 30;
    
    public function handle(): void
    {
        // Seu código aqui
    }
}
```

Vamos entender as partes:

### Configurações do Job

```php
protected int $tries = 3;
protected int $timeout = 30;
```

- `$tries` - Quantas vezes tentar em caso de erro
- `$timeout` - Tempo máximo de execução (segundos)

Se o Job falhar, ele tenta novamente até 3 vezes. Se passar de 30 segundos, é cancelado.

### Recebendo dados

Jobs geralmente precisam receber informações. Use o construtor:

```php
<?php

declare(strict_types=1);

namespace App\Jobs;

use Core\Jobs\Job;
use Discord\Discord;

final class MensagemAtrasadaJob extends Job
{
    protected int $tries = 3;
    protected int $timeout = 30;
    
    public function __construct(
        private string $channelId,
        private string $mensagem,
        private int $segundos
    ) {}
    
    public function handle(): void
    {
        sleep($this->segundos);
        
        $discord = app()->get(Discord::class);
        $channel = $discord->getChannel($this->channelId);
        
        if ($channel) {
            $channel->sendMessage($this->mensagem);
        }
    }
}
```

**O que esse código faz:**

1. Recebe no construtor: ID do canal, mensagem, quantos segundos esperar
2. Espera X segundos usando `sleep()`
3. Busca o canal no Discord
4. Envia a mensagem

## Despachando (executando) Jobs

Para executar um Job, você "despacha" ele usando o Dispatcher. Crie um comando:

```bash
docker compose exec bot php acantha make:command LembrarCommand
```

Edite `app/Commands/LembrarCommand.php`:

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use App\Jobs\MensagemAtrasadaJob;
use Core\Attributes\Command as CommandAttribute;
use Core\Jobs\Dispatcher;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'lembrar',
    description: 'Define um lembrete',
    aliases: ['lembrete', 'remind']
)]
final class LembrarCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        if (count($args) < 2) {
            $message->channel->sendMessage(
                $this->error('Uso: !lembrar <segundos> <mensagem>')
            );
            return;
        }
        
        $segundos = (int) $args[0];
        $mensagem = implode(' ', array_slice($args, 1));
        
        $dispatcher = new Dispatcher();
        $jobId = $dispatcher->dispatch(
            new MensagemAtrasadaJob(
                $message->channel->id,
                "Lembrete: $mensagem",
                $segundos
            )
        );
        
        $message->channel->sendMessage(
            $this->success("Lembrete definido! ID: $jobId")
        );
    }
}
```

**Como funciona:**

1. Usuário digita: `!lembrar 10 Beber água`
2. Comando valida os argumentos
3. Cria o Job com os dados
4. Despacha o Job para a fila
5. Responde imediatamente
6. Depois de 10 segundos, o Job roda e envia a mensagem

### Testando

> **IMPORTANTE:** Sempre reinicie o bot após criar comandos ou jobs!

Reinicie o bot:

```bash
# Com Docker:
docker compose restart bot

# Sem Docker (Ctrl+C e depois):
php bot.php
```

Digite no Discord:

```
!lembrar 10 Teste de lembrete!
```

O bot responde na hora, e após 10 segundos, envia "Lembrete: Teste de lembrete!".

## Iniciando o Worker

Jobs ficam na fila esperando serem processados. Você precisa iniciar um "worker" que processa a fila.

Em um novo terminal, execute:

```bash
docker compose exec bot php acantha queue:work
```

Deixe esse terminal aberto. Ele vai processar todos os Jobs.

**Dica:** Em produção, use um gerenciador de processos como Supervisor para manter o worker sempre rodando.

## Onde seus Jobs são criados

Todos os Jobs ficam na pasta `app/Jobs/`:

```
app/
└── Jobs/
    ├── ExampleJob.php           (Exemplo que já vem)
    ├── SendEmailJob.php         (Outro exemplo)
    ├── MensagemAtrasadaJob.php  (Seu job)
    └── ...outros jobs...
```

## Exemplo prático: Envio de DMs em massa

Vamos criar um Job que envia DM para todos os membros do servidor:

```bash
docker compose exec bot php acantha make:job EnviarDmMassaJob
```

Edite `app/Jobs/EnviarDmMassaJob.php`:

```php
<?php

declare(strict_types=1);

namespace App\Jobs;

use Core\Jobs\Job;
use Discord\Discord;

final class EnviarDmMassaJob extends Job
{
    protected int $tries = 3;
    protected int $timeout = 300;
    
    public function __construct(
        private string $guildId,
        private string $mensagem
    ) {}
    
    public function handle(): void
    {
        $discord = app()->get(Discord::class);
        $guild = $discord->guilds->get('id', $this->guildId);
        
        if (!$guild) {
            return;
        }
        
        foreach ($guild->members as $member) {
            if ($member->user->bot) {
                continue;
            }
            
            try {
                $member->user->sendMessage($this->mensagem);
                sleep(1);
            } catch (\Exception $e) {
                echo "Erro ao enviar DM para {$member->user->username}: {$e->getMessage()}\n";
            }
        }
        
        echo "DMs enviadas com sucesso!\n";
    }
}
```

Crie o comando para usar o Job:

```bash
docker compose exec bot php acantha make:command AnunciarCommand
```

Edite `app/Commands/AnunciarCommand.php`:

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use App\Jobs\EnviarDmMassaJob;
use Core\Attributes\Command as CommandAttribute;
use Core\Jobs\Dispatcher;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'anunciar',
    description: 'Envia anúncio por DM para todos',
    aliases: ['broadcast']
)]
final class AnunciarCommand extends BaseCommand
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        if (!$this->isAdmin($message)) {
            $message->channel->sendMessage(
                $this->error('Apenas administradores podem usar este comando!')
            );
            return;
        }
        
        if (empty($args)) {
            $message->channel->sendMessage(
                $this->error('Uso: !anunciar <mensagem>')
            );
            return;
        }
        
        $mensagem = implode(' ', $args);
        
        $dispatcher = new Dispatcher();
        $jobId = $dispatcher->dispatch(
            new EnviarDmMassaJob(
                $message->guild_id,
                $mensagem
            )
        );
        
        $message->channel->sendMessage(
            $this->success("Anúncio sendo enviado! Job ID: $jobId")
        );
    }
}
```

**Como funciona:**

1. Apenas admins podem usar
2. Cria o Job com a mensagem
3. Job envia DM para cada membro (menos bots)
4. Espera 1 segundo entre cada envio (para não ser banido por spam)
5. Trata erros (alguns usuários podem ter DM desativada)

## Comandos úteis do CLI

### Ver tamanho da fila

```bash
docker compose exec bot php acantha queue:size
```

Mostra quantos Jobs estão esperando.

### Processar a fila

```bash
docker compose exec bot php acantha queue:work
```

Inicia o worker que processa Jobs.

## Próximos passos

Agora você conhece as funcionalidades principais para criar bots. Vamos ver recursos avançados que deixam seu código mais limpo e profissional.

Continue para: [Recursos Avançados](08-recursos-avancados.md)
