<?php

declare(strict_types=1);

namespace Core\Jobs;

final class FileQueue implements QueueInterface
{
    private string $path;

    public function __construct()
    {
        $this->path = __DIR__ . '/../../storage/framework/jobs';
        
        if (!is_dir($this->path)) {
            mkdir($this->path, 0755, true);
        }
    }

    public function push(Job $job, string $queue = 'default'): int
    {
        $id = $this->generateId();
        $payload = $this->serialize($job);
        
        $data = [
            'id' => $id,
            'queue' => $queue,
            'payload' => $payload,
            'attempts' => 0,
            'reserved_at' => null,
            'available_at' => time(),
            'created_at' => time(),
        ];
        
        $filename = $this->getFilename($id, $queue);
        file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));
        
        return $id;
    }

    public function pop(string $queue = 'default'): ?array
    {
        $files = $this->getAvailableJobs($queue);
        
        if (empty($files)) {
            return null;
        }
        
        $filename = $files[0];
        $data = json_decode(file_get_contents($filename), true);
        
        if ($data['reserved_at'] === null && $data['available_at'] <= time()) {
            $this->markAsReserved($data['id'], $filename);
            $data['reserved_at'] = time();
            $data['attempts']++;
            
            return $data;
        }
        
        return null;
    }

    public function delete(int $id): void
    {
        $files = glob($this->path . "/{$id}_*.json");
        
        foreach ($files as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }
    }

    public function release(int $id, int $delay = 0): void
    {
        $files = glob($this->path . "/{$id}_*.json");
        
        foreach ($files as $file) {
            if (file_exists($file)) {
                $data = json_decode(file_get_contents($file), true);
                $data['reserved_at'] = null;
                $data['available_at'] = time() + $delay;
                file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
            }
        }
    }

    public function fail(int $id, string $exception): void
    {
        $files = glob($this->path . "/{$id}_*.json");
        
        foreach ($files as $file) {
            if (file_exists($file)) {
                $data = json_decode(file_get_contents($file), true);
                $data['failed_at'] = time();
                $data['exception'] = $exception;
                
                $failedFile = str_replace('.json', '_failed.json', $file);
                file_put_contents($failedFile, json_encode($data, JSON_PRETTY_PRINT));
                unlink($file);
            }
        }
    }

    public function unserialize(string $payload): Job
    {
        return unserialize($payload);
    }
    
    public function size(string $queue = 'default'): int
    {
        $pattern = "{$this->path}/*_{$queue}.json";
        $files = glob($pattern);
        
        return $files === false ? 0 : count($files);
    }

    private function serialize(Job $job): string
    {
        return serialize($job);
    }

    private function generateId(): int
    {
        return (int) (microtime(true) * 10000);
    }

    private function getFilename(int $id, string $queue): string
    {
        return "{$this->path}/{$id}_{$queue}.json";
    }

    private function getAvailableJobs(string $queue): array
    {
        $pattern = "{$this->path}/*_{$queue}.json";
        $files = glob($pattern);
        
        if ($files === false) {
            return [];
        }
        
        usort($files, function ($a, $b) {
            $dataA = json_decode(file_get_contents($a), true);
            $dataB = json_decode(file_get_contents($b), true);
            return $dataA['id'] <=> $dataB['id'];
        });
        
        return $files;
    }

    private function markAsReserved(int $id, string $filename): void
    {
        $data = json_decode(file_get_contents($filename), true);
        $data['reserved_at'] = time();
        $data['attempts']++;
        file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));
    }
}
