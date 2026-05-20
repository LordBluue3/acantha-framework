<?php

declare(strict_types=1);

namespace Core\Console;

use Core\Console\CommandGenerator;
use Core\Console\EventGenerator;
use Core\Console\JobGenerator;
use Core\Console\ServiceGenerator;
use Core\Console\ModelGenerator;
use Core\Jobs\Worker;
use Core\Jobs\Dispatcher;

final class Application
{
    private array $argv;
    private int $argc;

    public function __construct(array $argv)
    {
        $this->argv = $argv;
        $this->argc = count($argv);
    }

    public function run(): int
    {
        if ($this->argc < 2) {
            $this->showHelp();
            return 1;
        }

        $command = $this->argv[1];
        $name = $this->argv[2] ?? null;

        return match ($command) {
            'make:command' => $this->makeCommand($name),
            'make:event' => $this->makeEvent($name),
            'make:job' => $this->makeJob($name),
            'make:service' => $this->makeService($name),
            'make:model' => $this->makeModel($name),
            'queue:work' => $this->queueWork($name),
            'queue:size' => $this->queueSize($name),
            'list' => $this->listCommands(),
            default => $this->unknownCommand($command),
        };
    }

    private function makeCommand(?string $name): int
    {
        if ($name === null) {
            $this->error('Por favor, forneça o nome do comando.');
            echo "Uso: php acantha make:command NomeDoComando\n";
            return 1;
        }

        $generator = new CommandGenerator();
        $generator->generate($name);
        return 0;
    }

    private function makeEvent(?string $name): int
    {
        if ($name === null) {
            $this->error('Por favor, forneça o nome do evento.');
            echo "Uso: php acantha make:event NomeDoEvento\n";
            return 1;
        }

        $generator = new EventGenerator();
        $generator->generate($name);
        return 0;
    }

    private function makeJob(?string $name): int
    {
        if ($name === null) {
            $this->error('Por favor, forneça o nome do job.');
            echo "Uso: php acantha make:job NomeDoJob\n";
            return 1;
        }

        $generator = new JobGenerator();
        $generator->generate($name);
        return 0;
    }

    private function makeService(?string $name): int
    {
        if ($name === null) {
            $this->error('Por favor, forneça o nome do serviço.');
            echo "Uso: php acantha make:service NomeDoServico\n";
            return 1;
        }

        $generator = new ServiceGenerator();
        $generator->generate($name);
        return 0;
    }

    private function makeModel(?string $name): int
    {
        if ($name === null) {
            $this->error('Por favor, forneça o nome do modelo.');
            echo "Uso: php acantha make:model NomeDoModelo\n";
            return 1;
        }

        $generator = new ModelGenerator();
        $generator->generate($name);
        return 0;
    }

    private function queueWork(?string $queue): int
    {
        require dirname(__DIR__, 2) . '/bootstrap/app.php';
        
        $queueName = $queue ?? 'default';
        $worker = new Worker($queueName);
        
        echo "Worker iniciado na fila: {$queueName}\n";
        echo "Pressione Ctrl+C para parar\n\n";
        
        $worker->run();
        return 0;
    }

    private function queueSize(?string $queue): int
    {
        require dirname(__DIR__, 2) . '/bootstrap/app.php';
        
        $queueName = $queue ?? 'default';
        $size = Dispatcher::size($queueName);
        
        echo "Fila '{$queueName}' tem {$size} jobs pendentes\n";
        return 0;
    }

    private function listCommands(): int
    {
        echo "\n";
        echo "   █████╗  ██████╗ █████╗ ███╗   ██╗████████╗██╗  ██╗ █████╗ \n";
        echo "  ██╔══██╗██╔════╝██╔══██╗████╗  ██║╚══██╔══╝██║  ██║██╔══██╗\n";
        echo "  ███████║██║     ███████║██╔██╗ ██║   ██║   ███████║███████║\n";
        echo "  ██╔══██║██║     ██╔══██║██║╚██╗██║   ██║   ██╔══██║██╔══██║\n";
        echo "  ██║  ██║╚██████╗██║  ██║██║ ╚████║   ██║   ██║  ██║██║  ██║\n";
        echo "  ╚═╝  ╚═╝ ╚═════╝╚═╝  ╚═╝╚═╝  ╚═══╝   ╚═╝   ╚═╝  ╚═╝╚═╝  ╚═╝\n";
        echo "\n";
        echo "  CLI - Gerador de Código\n";
        echo "\n";
        
        echo "Comandos disponíveis:\n\n";
        
        echo "  Generators:\n";
        echo "    make:command <nome>      Cria um novo comando do bot\n";
        echo "    make:event <nome>        Cria um novo event listener\n";
        echo "    make:job <nome>          Cria um novo job\n";
        echo "    make:service <nome>      Cria um novo serviço\n";
        echo "    make:model <nome>        Cria um novo modelo\n\n";
        
        echo "  Queue:\n";
        echo "    queue:work [queue]       Processa jobs da fila\n";
        echo "    queue:size [queue]       Mostra tamanho da fila\n\n";
        
        echo "  Utilitários:\n";
        echo "    list                     Lista todos os comandos\n\n";
        
        echo "Exemplos:\n";
        echo "  php acantha make:command KickCommand\n";
        echo "  php acantha make:event WelcomeEvent\n";
        echo "  php acantha make:job SendEmailJob\n";
        echo "  php acantha make:service UserService\n";
        echo "  php acantha make:model Product\n";
        echo "  php acantha queue:work\n";
        echo "  php acantha queue:work emails\n";
        echo "  php acantha queue:size\n\n";
        
        return 0;
    }

    private function unknownCommand(string $command): int
    {
        $this->error("Comando desconhecido: {$command}");
        echo "\n";
        $this->showHelp();
        return 1;
    }

    private function showHelp(): void
    {
        echo "Acantha CLI - Framework Discord Bot\n\n";
        echo "Uso: php acantha <comando> [argumentos]\n\n";
        echo "Execute 'php acantha list' para ver todos os comandos disponíveis.\n";
    }

    private function error(string $message): void
    {
        echo "[ERRO] {$message}\n";
    }
}
