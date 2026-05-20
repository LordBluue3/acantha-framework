# APIs Externas

## Services para APIs

Use **Services** para integração com APIs externas. O framework fornece um `HttpClient` básico no core.

## HttpClient (Core)

Cliente HTTP simples para fazer requisições:

```php
use Core\Http\HttpClient;

$http = new HttpClient();

$response = $http->get('https://api.example.com/data');
$response = $http->post('https://api.example.com/users', ['name' => 'John']);
$response = $http->put('https://api.example.com/users/1', ['name' => 'Jane']);
$response = $http->delete('https://api.example.com/users/1');
```

Resposta:
```php
[
    'status' => 200,
    'body' => [...] // Array decodificado do JSON
]
```

## Criar Service para API

### 1. Crie o Service

```php
<?php

declare(strict_types=1);

namespace App\Services;

use Core\Services\Service;
use Core\Http\HttpClient;

final class MyApiService extends Service
{
    private HttpClient $http;
    private string $baseUrl = 'https://api.example.com';
    private string $apiKey;

    public function __construct()
    {
        parent::__construct();
        $this->http = new HttpClient();
        $this->apiKey = env('MY_API_KEY', '');
    }

    public function getData(string $id): ?array
    {
        $url = "{$this->baseUrl}/data/{$id}";

        try {
            $response = $this->http->get($url, [
                'Authorization' => "Bearer {$this->apiKey}",
            ]);

            if ($response['status'] !== 200) {
                return null;
            }

            return $response['body'];
        } catch (\Throwable $e) {
            error_log("API Error: {$e->getMessage()}");
            return null;
        }
    }

    public function createData(array $data): ?int
    {
        $url = "{$this->baseUrl}/data";

        try {
            $response = $this->http->post($url, $data, [
                'Authorization' => "Bearer {$this->apiKey}",
            ]);

            if ($response['status'] !== 201) {
                return null;
            }

            return $response['body']['id'] ?? null;
        } catch (\Throwable $e) {
            error_log("API Error: {$e->getMessage()}");
            return null;
        }
    }
}
```

### 2. Configure a API Key

No `.env`:
```env
MY_API_KEY=sua_chave_aqui
WEATHER_API_KEY=sua_chave_openweather
```

### 3. Use no Command

```php
<?php

declare(strict_types=1);

namespace App\Commands;

use Core\Commands\Command;
use Core\Attributes\Command as CommandAttribute;
use App\Services\MyApiService;
use Discord\Parts\Channel\Message;
use Discord\Discord;

#[CommandAttribute(
    name: 'myapi',
    description: 'Consulta API externa'
)]
final class MyApiCommand extends Command
{
    public function handle(Message $message, array $args, Discord $discord): void
    {
        $service = MyApiService::getInstance();
        
        $data = $service->getData($args[0] ?? '1');
        
        if ($data === null) {
            $message->channel->sendMessage('Erro ao consultar API');
            return;
        }
        
        $message->channel->sendMessage(json_encode($data, JSON_PRETTY_PRINT));
    }
}
```

## Exemplos Incluídos

### WeatherService

Consulta clima usando OpenWeatherMap:

```php
use App\Services\WeatherService;

$weather = WeatherService::getInstance();
$data = $weather->getCurrentWeather('São Paulo');

echo "Temperatura: {$data['temperature']}°C";
```

Use no Discord: `!weather São Paulo`

### GitHubService

Consulta usuários e repositórios do GitHub:

```php
use App\Services\GitHubService;

$github = GitHubService::getInstance();

$user = $github->getUserInfo('torvalds');
$repos = $github->getRepositories('torvalds');

echo "Nome: {$user['name']}";
echo "Repos: {$user['public_repos']}";
```

Use no Discord: `!github torvalds`

## Boas Práticas

### 1. Sempre use try-catch

```php
try {
    $response = $this->http->get($url);
} catch (\Throwable $e) {
    error_log("Error: {$e->getMessage()}");
    return null;
}
```

### 2. Valide o status code

```php
if ($response['status'] !== 200) {
    return null;
}
```

### 3. Formate os dados

Crie métodos privados para formatar:

```php
private function formatData(array $raw): array
{
    return [
        'id' => $raw['id'] ?? 0,
        'name' => $raw['name'] ?? '',
        'date' => $raw['created_at'] ?? '',
    ];
}
```

### 4. Use cache quando possível

```php
private static ?array $cache = null;

public function getData(): array
{
    if (self::$cache !== null) {
        return self::$cache;
    }
    
    self::$cache = $this->fetchFromApi();
    return self::$cache;
}
```

### 5. Timeout e retry

```php
private function requestWithRetry(string $url, int $retries = 3): ?array
{
    $attempt = 0;
    
    while ($attempt < $retries) {
        try {
            return $this->http->get($url);
        } catch (\Throwable $e) {
            $attempt++;
            if ($attempt >= $retries) {
                throw $e;
            }
            sleep(1);
        }
    }
    
    return null;
}
```

## APIs Populares

### OpenWeatherMap
- URL: https://openweathermap.org/api
- Gratuito até 60 chamadas/minuto

### GitHub
- URL: https://api.github.com
- Sem autenticação: 60 req/hora
- Com token: 5000 req/hora

### JSONPlaceholder (Testes)
- URL: https://jsonplaceholder.typicode.com
- API fake para testes

### ViaCEP (Brasil)
- URL: https://viacep.com.br/ws/{cep}/json/
- Sem autenticação, gratuito
