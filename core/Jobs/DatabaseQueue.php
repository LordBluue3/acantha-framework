<?php

declare(strict_types=1);

namespace Core\Jobs;

use Core\Database\DB;

final class DatabaseQueue implements QueueInterface
{
    private string $table = 'jobs';

    public function push(Job $job, string $queue = 'default'): int
    {
        $payload = $this->serialize($job);

        DB::table($this->table)->insert([
            'queue' => $queue,
            'payload' => $payload,
            'attempts' => 0,
            'reserved_at' => null,
            'available_at' => time(),
            'created_at' => time(),
        ]);

        return (int) DB::connection()->lastInsertId();
    }

    public function pop(string $queue = 'default'): ?array
    {
        $job = $this->getNextAvailableJob($queue);

        if ($job === null) {
            return null;
        }

        $this->markAsReserved((int) $job['id']);

        return $job;
    }

    private function getNextAvailableJob(string $queue): ?array
    {
        return DB::table($this->table)
            ->where('queue', '=', $queue)
            ->where('reserved_at', '=', null)
            ->where('available_at', '<=', time())
            ->orderBy('id', 'ASC')
            ->first();
    }

    private function markAsReserved(int $id): void
    {
        DB::table($this->table)
            ->where('id', '=', $id)
            ->update([
                'reserved_at' => time(),
                'attempts' => DB::connection()->query(
                    "SELECT attempts FROM {$this->table} WHERE id = {$id}"
                )->fetchColumn() + 1,
            ]);
    }

    public function delete(int $id): void
    {
        DB::table($this->table)
            ->where('id', '=', $id)
            ->delete();
    }

    public function release(int $id, int $delay = 0): void
    {
        DB::table($this->table)
            ->where('id', '=', $id)
            ->update([
                'reserved_at' => null,
                'available_at' => time() + $delay,
            ]);
    }

    public function fail(int $id, string $exception): void
    {
        DB::table($this->table)
            ->where('id', '=', $id)
            ->update([
                'failed_at' => time(),
                'exception' => $exception,
            ]);
    }

    private function serialize(Job $job): string
    {
        return serialize($job);
    }

    public function unserialize(string $payload): Job
    {
        return unserialize($payload);
    }

    public function size(string $queue = 'default'): int
    {
        $result = DB::table($this->table)
            ->where('queue', '=', $queue)
            ->where('reserved_at', '=', null)
            ->where('available_at', '<=', time());

        return count($result->get());
    }
}
