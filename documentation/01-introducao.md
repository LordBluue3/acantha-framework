# Introdução ao Acantha Framework

## O que é o Acantha?

O Acantha é um framework moderno para criar bots no Discord usando PHP. Pense nele como uma base já construída que cuida de toda a parte complicada de conectar com o Discord, deixando você focar apenas em criar as funcionalidades que seu bot precisa ter.

É como construir uma casa: o Acantha já te entrega a fundação, as paredes e o teto prontos. Você só precisa decorar e adicionar os móveis (seus comandos e funcionalidades).

## Por que usar o Acantha?

Criar um bot do Discord do zero é complexo. Você precisa lidar com WebSockets, gerenciar conexões, tratar eventos, organizar comandos e muito mais. O Acantha já faz tudo isso por você.

### Vantagens práticas

**Você não precisa entender como funciona a conexão com o Discord** - O framework já conecta automaticamente quando você inicia o bot.

**Você não precisa se preocupar com código técnico** - Toda a parte complexa está no diretório `core/` e você nunca precisa mexer lá.

**Criação rápida de comandos** - Digite um comando no terminal e pronto, seu comando está criado. É só preencher o que ele deve fazer.

**Organização automática** - O framework já organiza tudo em pastas certas. Comandos vão para `app/Commands/`, eventos vão para `app/Events/`, e assim por diante.

**Código moderno e seguro** - Usa PHP 8.2 com recursos modernos que previnem erros comuns.

## Como funciona na prática?

Imagine que você quer criar um bot que responde "Pong!" quando alguém digita `!ping`. Sem framework, você precisaria:

1. Conectar com a API do Discord
2. Ficar escutando todas as mensagens
3. Verificar se a mensagem começa com `!`
4. Verificar se depois do `!` vem `ping`
5. Enviar a resposta "Pong!"
6. Tratar erros de conexão
7. E muito mais...

Com o Acantha, você faz assim:

```bash
php acantha make:command PingCommand
```

E pronto! Um arquivo é criado para você. Você só preenche esta parte:

```php
public function handle(Message $message, array $args, Discord $discord): void
{
    $message->channel->sendMessage('Pong!');
}
```

Isso é tudo. O framework cuida do resto.

## Estrutura do projeto

Quando você olha a pasta do seu projeto, verá principalmente duas pastas importantes:

### app/ - Aqui você trabalha

Esta é SUA área. Tudo que você criar fica aqui:
- `app/Commands/` - Seus comandos do Discord
- `app/Events/` - Seus eventos (coisas que acontecem automaticamente)
- `app/Jobs/` - Tarefas que rodam em segundo plano
- `app/Models/` - Representações das suas tabelas do banco de dados
- `app/Services/` - Lógica de negócio reutilizável

### core/ - Não mexa aqui

Esta pasta contém todo o código do framework. Ela faz tudo funcionar, mas você NUNCA precisa editar nada aqui. É como o motor de um carro: você dirige o carro mas não mexe no motor.

## O que você pode criar

O Acantha permite que você crie:

**Comandos** - Ações que o bot executa quando alguém digita algo. Exemplo: `!help`, `!ban`, `!clima`

**Eventos** - Reações automáticas a coisas que acontecem. Exemplo: Dar boas vindas quando alguém entra no servidor, deletar mensagens com palavrões, etc.

**Jobs** - Tarefas pesadas que rodam em segundo plano. Exemplo: Enviar relatório diário, processar uma lista grande de usuários, fazer backup.

**Models** - Forma fácil de trabalhar com banco de dados. Exemplo: Salvar configurações do servidor, guardar pontos de usuários, armazenar logs.

**Services** - Código reutilizável para lógica complexa. Exemplo: Sistema de economia, integração com APIs externas, cálculos.

**Traduções (i18n)** - Sistema completo de múltiplos idiomas. Seu bot pode falar português, inglês, espanhol e você pode adicionar mais idiomas facilmente.

**Filas Flexíveis** - Sistema de jobs que funciona com arquivos (sem precisar de MySQL) ou com banco de dados, você escolhe.

## Próximos passos

Agora que você entendeu o conceito, vamos para a instalação e configuração inicial. Na próxima página você vai:

1. Instalar o Acantha no seu computador
2. Configurar seu token do Discord
3. Iniciar seu primeiro bot
4. Ver ele online e respondendo

Continue para: [Instalação](02-instalacao.md)
