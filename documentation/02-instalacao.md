# Instalação e Configuração

Neste guia você vai aprender a instalar o Acantha Framework e colocar seu bot online pela primeira vez.

## Requisitos

Antes de começar, você precisa ter instalado no seu computador:

- Docker e Docker Compose (recomendado) - ou -
- PHP 8.2 ou superior
- MySQL 8.0 ou superior
- Composer

**Nota**: Este guia usa Docker, que é mais fácil porque já vem com tudo configurado. Se você não sabe o que é Docker, não se preocupe, basta instalá-lo e seguir os comandos.

## Passo 1: Obter o Acantha

Clone o projeto para seu computador:

```bash
git clone <repository-url> meu-bot
cd meu-bot
```

Isso cria uma pasta chamada `meu-bot` com todos os arquivos do framework.

## Passo 2: Iniciar os containers

O Acantha usa Docker para simplificar a instalação. Você não precisa instalar PHP, MySQL ou outras dependências manualmente. Tudo roda dentro de "containers" isolados.

Execute este comando:

```bash
docker compose up -d
```

**O que esse comando faz?**
- Baixa e configura PHP 8.2 automaticamente
- Baixa e configura MySQL 8.4 automaticamente
- Cria uma rede interna para eles conversarem
- Inicia tudo em segundo plano (por isso o `-d`)

Aguarde alguns minutos na primeira vez. Nas próximas vezes será instantâneo.

## Passo 3: Instalar dependências PHP

O Acantha usa bibliotecas de terceiros (como a biblioteca do Discord). Execute:

```bash
docker compose run --rm bot composer install
```

**O que esse comando faz?**
- Entra no container do bot
- Instala todas as bibliotecas necessárias
- Sai automaticamente quando terminar

Você verá várias mensagens e barras de progresso. Isso é normal.

## Passo 4: Configurar o arquivo .env

O arquivo `.env` é onde você coloca informações sensíveis como seu token do Discord. Primeiro, copie o arquivo de exemplo:

```bash
cp .env.example .env
```

Agora abra o arquivo `.env` que foi criado e edite estas linhas:

```env
APP_NAME="Meu Bot Incrível"
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=America/Sao_Paulo
APP_LOCALE=pt-br

DISCORD_TOKEN=seu_token_vai_aqui
DISCORD_PREFIX=!

QUEUE_CONNECTION=file

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=app_db
DB_USERNAME=root
DB_PASSWORD=root
```

**Explicação de cada campo:**

- `APP_NAME` - O nome do seu bot (aparece nos logs)
- `APP_ENV` - Ambiente: `local` para desenvolvimento, `production` para produção
- `APP_DEBUG` - `true` mostra erros detalhados, útil durante desenvolvimento
- `APP_TIMEZONE` - Fuso horário do Brasil
- `APP_LOCALE` - Idioma do bot: `pt-br` (português), `en` (inglês) ou `es` (espanhol)
- `DISCORD_TOKEN` - **IMPORTANTE** Seu token do Discord (veja próximo passo)
- `DISCORD_PREFIX` - Prefixo dos comandos. `!` significa que os comandos serão `!ping`, `!help`, etc
- `QUEUE_CONNECTION` - Tipo de fila: `file` (arquivos) ou `mysql` (banco de dados)
- `DB_*` - Configurações do banco de dados (já estão corretas para Docker, não precisa mudar)

## Passo 5: Obter seu token do Discord

O token é como uma senha que permite seu bot conversar com o Discord. Siga estes passos:

### 5.1 - Criar aplicação no Discord

1. Acesse https://discord.com/developers/applications
2. Clique em "New Application" (canto superior direito)
3. Dê um nome para seu bot (ex: "Meu Bot Incrível")
4. Clique em "Create"

### 5.2 - Criar o bot

1. No menu lateral esquerdo, clique em "Bot"
2. Clique em "Add Bot"
3. Confirme clicando em "Yes, do it!"

### 5.3 - Copiar o token

1. Na seção "TOKEN", clique em "Reset Token"
2. Confirme clicando em "Yes, do it!"
3. Clique em "Copy" para copiar o token
4. Cole no arquivo `.env` no lugar de `seu_token_vai_aqui`

**IMPORTANTE:** Nunca compartilhe seu token com ninguém. Se você compartilhar acidentalmente, clique em "Reset Token" para gerar um novo.

### 5.4 - Ativar permissões necessárias (IMPORTANTE)

Ainda na página do Bot:

1. Role até a seção "Privileged Gateway Intents"
2. **Ative TODAS as três opções:**
   - **PRESENCE INTENT** ← Ative
   - **SERVER MEMBERS INTENT** ← Ative  
   - **MESSAGE CONTENT INTENT** ← Ative
3. Clique em "Save Changes" no final da página

**ATENÇÃO:** Se você não ativar essas três opções, o bot vai falhar ao iniciar com erro "Disallowed intent(s)". Certifique-se de que todas estão marcadas antes de continuar.

### 5.5 - Convidar o bot para seu servidor

1. No menu lateral, clique em "OAuth2" → "URL Generator"
2. Em "SCOPES", marque:
   - `bot`
   - `applications.commands`
3. Em "BOT PERMISSIONS", marque:
   - Administrator (para ter todas as permissões)
   - Ou marque permissões específicas que seu bot precisa
4. Copie o URL gerado no final da página
5. Cole no navegador e escolha seu servidor
6. Clique em "Autorizar"

Pronto! Seu bot apareceu no servidor, mas ainda está offline. Vamos ligar ele agora.

## Passo 6: Criar as tabelas do banco

O Acantha precisa de algumas tabelas no banco de dados. Execute:

```bash
docker compose exec bot mysql -h db -u root -proot app_db < database/migrations/create_jobs_table.sql
docker compose exec bot mysql -h db -u root -proot app_db < database/migrations/create_users_table.sql
```

**O que esses comandos fazem?**
- Entram no container do banco de dados
- Executam os arquivos SQL que criam as tabelas
- A primeira tabela é para o sistema de filas de jobs
- A segunda é um exemplo de tabela de usuários

## Passo 7: Iniciar o bot

Agora vem a melhor parte. Vamos ligar o bot:

```bash
docker compose up -d
docker compose logs -f bot
```

**O que esses comandos fazem?**
- O primeiro garante que tudo está rodando
- O segundo mostra os logs em tempo real (você verá as mensagens do bot)

Se tudo deu certo, você verá algo assim:

```
Iniciando bot...

    _                     _   _           
   / \   ___ __ _ _ __ | |_| |__   __ _ 
  / _ \ / __/ _` | '_ \| __| '_ \ / _` |
 / ___ \ (_| (_| | | | | |_| | | | (_| |
/_/   \_\___\__,_|_| |_|\__|_| |_|\__,_|

Framework v1.0.0

Bot: Meu Bot Incrível
Prefixo: !
Comandos: 8
Eventos: 2

Bot conectado!
```

Pronto! Seu bot está online no Discord. Vá até seu servidor e você verá o bot aparecendo como "online" na lista de membros.

### Alternativa: Executar sem Docker

Se você tem PHP 8.2+ instalado na sua máquina, pode executar o bot diretamente sem Docker:

```bash
php bot.php
```

**Vantagens:**
- Mais rápido para desenvolvimento
- Não precisa do Docker instalado
- Usa menos recursos do computador

**Desvantagens:**
- Você precisa instalar PHP, MySQL e Composer manualmente
- Precisa configurar o banco de dados localmente
- As configurações de banco no `.env` mudam (use `DB_HOST=127.0.0.1` ao invés de `db`)

**Nota**: Durante desenvolvimento, você pode usar `php bot.php` diretamente. Para produção, Docker é recomendado por ser mais fácil de gerenciar.

## Testando o bot

Digite no chat do seu servidor:

```
!ping
```

O bot deve responder com "Pong!". Parabéns, seu bot está funcionando!

Digite também:

```
!help
```

Para ver todos os comandos disponíveis.

## IMPORTANTE: Reiniciar Após Mudanças

**Sempre que você criar ou modificar código (comandos, eventos, jobs, etc), é necessário reiniciar o bot:**

```bash
# Com Docker:
docker compose restart bot

# Sem Docker:
# Pressione Ctrl+C no terminal onde o bot está rodando
# E execute novamente:
php bot.php
```

**Por quê?** O PHP não recarrega arquivos automaticamente. O bot carrega todo o código quando inicia, então mudanças só têm efeito após reiniciar.

## Comandos úteis

### Ver logs do bot

```bash
docker compose logs -f bot
```

Mostra todas as mensagens e erros do bot em tempo real. Pressione `Ctrl+C` para sair.

### Parar o bot

```bash
docker compose stop
```

### Iniciar o bot novamente

```bash
docker compose start
```

### Reiniciar o bot (útil após fazer mudanças no código)

```bash
docker compose restart bot
```

### Parar e remover tudo

```bash
docker compose down
```

Isso para o bot e o banco de dados. Os dados do banco são preservados.

## Problemas Comuns

### Erro: "Disallowed intent(s)"

Se você ver este erro nos logs:

```
websocket closed {"op":4014,"reason":"Disallowed intent(s)."}
not reconnecting - critical op code
```

**Solução:**

1. Volte para https://discord.com/developers/applications
2. Selecione sua aplicação
3. Vá em "Bot"
4. Role até "Privileged Gateway Intents"
5. **Ative TODAS as três opções:**
   - PRESENCE INTENT
   - SERVER MEMBERS INTENT
   - MESSAGE CONTENT INTENT
6. Clique em "Save Changes"
7. Reinicie o bot: `docker compose restart bot`

### Bot não responde aos comandos

**Possíveis causas:**

1. **Prefixo errado** - Verifique no `.env` se `DISCORD_PREFIX` está correto
2. **Bot offline** - Verifique se o bot está online na lista de membros
3. **Permissões** - Verifique se o bot tem permissão para ler e enviar mensagens no canal

### Token inválido

Se você ver erro de "401 Unauthorized":

1. O token no `.env` está incorreto
2. Volte ao Discord Developer Portal
3. Vá em Bot → Reset Token
4. Copie o novo token
5. Atualize no `.env`
6. Reinicie: `docker compose restart bot`

### Container não inicia

Se `docker compose up -d` falhar:

1. Verifique se o Docker está rodando: `docker --version`
2. Verifique se há outro serviço na porta 3306 (MySQL)
3. Tente parar tudo e reiniciar: `docker compose down && docker compose up -d`

## Próximos passos

Agora que seu bot está funcionando, é hora de aprender sobre os comandos do CLI e começar a criar suas funcionalidades.

Continue para: [Acantha Console](03-acantha-console.md)
