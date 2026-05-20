# Documentação do Acantha Framework

Bem-vindo à documentação completa do Acantha Framework - um framework moderno para criar bots Discord em PHP 8.2.

## O que é o Acantha?

Acantha é um framework completo que simplifica o desenvolvimento de bots Discord. Ele cuida de toda a complexidade técnica (conexão com Discord, gerenciamento de eventos, banco de dados, filas) para que você foque apenas em criar as funcionalidades do seu bot.

## Organização da Documentação

Esta documentação está organizada na ordem recomendada de leitura:

1. [Introdução](01-introducao.md) - O que é o Acantha e por que usar
2. [Instalação](02-instalacao.md) - Como instalar e configurar
3. [Acantha Console](03-acantha-console.md) - CLI e comandos de terminal
4. [Models](04-models.md) - Trabalhando com banco de dados
5. [Events](05-events.md) - Criando eventos automáticos
6. [Commands](06-commands.md) - Criando comandos do Discord
7. [Jobs](07-jobs.md) - Tarefas em segundo plano
8. [Recursos Avançados](08-recursos-avancados.md) - Traits, Helpers, Services
9. [Traduções](09-traducoes.md) - Sistema de internacionalização (i18n)

## Por onde começar?

### Se você é iniciante

Comece pela [Introdução](01-introducao.md). Ela explica os conceitos básicos e por que o framework é útil.

### Se você já sabe programar

Vá direto para [Instalação](02-instalacao.md) e coloque seu bot online em minutos.

### Se você quer contribuir

Leia toda a Parte 2 (arquivos 08 a 12) para entender como tudo funciona.

## Estrutura do Projeto

Quando você instala o Acantha, a estrutura é assim:

```
seu-bot/
├── app/              # Seu código aqui
│   ├── Commands/     # Seus comandos
│   ├── Events/       # Seus eventos
│   ├── Jobs/         # Seus jobs
│   ├── Models/       # Seus models
│   └── Services/     # Seus services
│
├── core/             # Framework (não mexa aqui)
│   └── ...          # Código do Acantha
│
├── config/           # Arquivos de configuração
├── database/         # Migrations SQL
├── documentation/    # Esta documentação
├── .env             # Variáveis de ambiente
├── acantha          # CLI para gerar código
└── bot.php          # Arquivo principal
```

**Regra de ouro:** Você só trabalha na pasta `app/`. Nunca edite a pasta `core/`.

## Recursos do Framework

O Acantha oferece tudo que você precisa:

**Comandos** - Sistema para criar comandos do Discord (`!ping`, `!help`, etc)

**Eventos** - Reações automáticas (boas vindas, moderação, logs)

**Models (ORM)** - Trabalhe com banco de dados sem escrever SQL

**Jobs** - Tarefas pesadas em segundo plano

**Services** - Código reutilizável para lógica complexa

**HTTP Client** - Integre com APIs externas facilmente

**Async/Promises** - Operações assíncronas quando necessário

**CLI Tool** - Gere código automaticamente (`acantha make:command`)

**Traduções (i18n)** - Suporte completo para múltiplos idiomas (pt-br, en, es)

**Filas Flexíveis** - Sistema de jobs com suporte a arquivos ou MySQL

**Docker** - Ambiente pronto, só iniciar

## Requisitos Mínimos

- Docker e Docker Compose (recomendado)
- PHP 8.2 ou superior (se não usar Docker)
- MySQL 8.0 ou superior (se não usar Docker)
- Composer (se não usar Docker)

## Links Rápidos

### Começando
- [O que é o Acantha?](01-introducao.md)
- [Instalar e configurar](02-instalacao.md)
- [Comandos do CLI](03-acantha-console.md)

### Básico
- [Trabalhar com banco de dados](04-models.md)
- [Criar eventos automáticos](05-events.md)
- [Criar comandos do Discord](06-commands.md)

### Avançado
- [Jobs e filas](07-jobs.md)
- [Traits, Helpers e Services](08-recursos-avancados.md)
- [Sistema de traduções](09-traducoes.md)

## Convenções

Ao ler esta documentação, você verá:

**Código de exemplo:**
```php
$user = new User();
$user->name = 'João';
$user->save();
```

**Comandos de terminal:**
```bash
docker compose exec bot php acantha make:command PingCommand
```

**Nota**: Se você tem PHP instalado localmente, pode executar os comandos diretamente sem Docker:
```bash
php acantha make:command PingCommand
php bot.php
```

**⚠️ IMPORTANTE - Sempre Reiniciar o Bot:**

> **Após criar ou modificar qualquer código (comandos, eventos, jobs, models, etc), você DEVE reiniciar o bot. O PHP não recarrega arquivos automaticamente!**
>
> Com Docker: `docker compose restart bot`
>
> Sem Docker: Pressione `Ctrl+C` e execute `php bot.php` novamente

**Dicas úteis:**

Use `docker compose logs -f bot` para ver logs em tempo real.

## Comunidade e Suporte

### Encontrou um bug?

Abra uma issue no GitHub com:
- Descrição do problema
- Como reproduzir
- Versão do PHP e do framework

### Tem uma dúvida?

1. Procure nesta documentação
2. Veja os exemplos em `app/Commands/` e `app/Events/`
3. Abra uma discussion no GitHub

### Quer contribuir?

Contribuições são bem-vindas! Veja [Arquitetura Geral](12-arquitetura.md) para entender como contribuir.

## Sobre

**Nome:** Acantha Framework

**Versão:** 1.0.0

**PHP:** 8.2+

**Licença:** MIT

**Autor:** Desenvolvido com foco em simplicidade e produtividade

## Próximo Passo

Pronto para começar? Vá para a [Introdução](01-introducao.md)!

