# Testes do Core - Acantha Framework

Esta suíte de testes cobre as funcionalidades principais do framework Acantha usando PestPHP.

## Executando os Testes

```bash
docker compose run --rm bot vendor/bin/pest

docker compose run --rm bot vendor/bin/pest --compact

docker compose run --rm bot composer test
```

## Estrutura dos Testes

```
tests/
├── Pest.php                  # Configuração do Pest
├── TestCase.php              # Classe base para testes
└── Unit/
    └── Core/
        ├── Support/          # Testes de utilitários
        │   ├── EnvTest.php
        │   ├── PathTest.php
        │   └── HelpersTest.php
        ├── Commands/         # Testes do sistema de comandos
        │   ├── CommandTest.php
        │   └── CommandRegistryTest.php
        ├── Events/           # Testes do sistema de eventos
        │   ├── EventTest.php
        │   └── EventRegistryTest.php
        ├── Database/         # Testes de database
        │   └── QueryBuilderTest.php
        ├── Jobs/             # Testes de jobs
        │   └── JobTest.php
        ├── Services/         # Testes de services
        │   └── ServiceTest.php
        ├── Http/             # Testes de HTTP
        │   └── HttpClientTest.php
        ├── Models/           # Testes de Models ORM
        │   └── ModelTest.php
        ├── Async/            # Testes async
        │   ├── PromiseTest.php
        │   └── LoopTest.php
        └── Console/          # Testes CLI
            ├── ApplicationTest.php
            └── GeneratorTest.php
```

## Cobertura

### Support (Utilitários)
- ✅ Env: Gerenciamento de variáveis de ambiente (7 testes)
- ✅ Path: Helpers de caminhos (7 testes)
- ✅ Helpers: Funções globais (7 testes)

### Commands (Sistema de Comandos)
- ✅ Command: Classe base de comandos (7 testes)
- ✅ CommandRegistry: Registro e busca de comandos (7 testes)

### Events (Sistema de Eventos)
- ✅ Event: Classe base de eventos (3 testes)
- ✅ EventRegistry: Registro de eventos (3 testes)

### Database
- ✅ QueryBuilder: Construtor de queries fluente (11 testes)

### Models (ORM)
- ✅ Model: Active Record ORM (12 testes)

### Jobs
- ✅ Job: Classe base de jobs (5 testes)

### Services
- ✅ Service: Pattern singleton (4 testes)

### HTTP
- ✅ HttpClient: Cliente HTTP básico (1 teste)

### Async (Assíncrono)
- ✅ Promise: Sistema de promises (8 testes)
- ✅ Loop: Event loop (8 testes)

### Console
- ✅ Application: CLI principal (5 testes)
- ✅ Generators: Geradores de código (5 testes)

## Tecnologias

- **PestPHP 2.x** - Framework de testes
- **PHPUnit 10.x** - Base de testes
- **Mockery** - Mocking

## Convenções

- Testes unitários em `tests/Unit/Core/`
- Nome dos arquivos: `*Test.php`
- Um arquivo de teste por classe do core
- beforeEach() para setup, sem tearDown necessário
- Testes descritivos: `test('description', function() {})`

## Status Atual

**✅ Total: 100 testes passando (106 assertions)**

Todas as suítes de testes passando:
- ✅ Async (16 testes) - Promise & Loop
- ✅ Commands (14 testes) - Command & CommandRegistry
- ✅ Console (10 testes) - Application & Generators
- ✅ Database (11 testes) - QueryBuilder
- ✅ Events (6 testes) - Event & EventRegistry
- ✅ Http (1 teste) - HttpClient
- ✅ Jobs (5 testes) - Job
- ✅ Models (12 testes) - Model ORM
- ✅ Services (4 testes) - Service Singleton
- ✅ Support (21 testes) - Env, Path, Helpers

## Próximos Passos

- [ ] Adicionar testes de integração
- [ ] Adicionar testes com mocks para dependências externas
- [ ] Configurar CI/CD com GitHub Actions
- [ ] Gerar relatório de cobertura de código
- [ ] Adicionar testes para Attributes
- [ ] Adicionar testes para WebSocket
