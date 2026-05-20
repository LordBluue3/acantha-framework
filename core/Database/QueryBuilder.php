<?php

declare(strict_types=1);

namespace Core\Database;

use PDO;
use PDOStatement;

final class QueryBuilder
{
    private PDO $pdo;
    private string $table;
    private array $wheres = [];
    private array $bindings = [];
    private ?int $limit = null;
    private ?int $offset = null;
    private array $orderBy = [];

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Connection::getInstance();
    }

    public function table(string $table): self
    {
        $this->table = $table;
        return $this;
    }

    public function where(string $column, string $operator, mixed $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        $this->wheres[] = "{$column} {$operator} ?";
        $this->bindings[] = $value;

        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBy[] = "{$column} {$direction}";
        return $this;
    }

    public function get(): array
    {
        $sql = $this->buildSelectSql();
        return $this->execute($sql, $this->bindings)->fetchAll();
    }

    public function first(): ?array
    {
        $results = $this->limit(1)->get();
        return $results[0] ?? null;
    }

    public function insert(array $data): bool
    {
        $sql = $this->buildInsertSql($data);
        return $this->execute($sql, array_values($data))->rowCount() > 0;
    }

    public function insertGetId(array $data): int
    {
        $sql = $this->buildInsertSql($data);
        $this->execute($sql, array_values($data));
        return (int) $this->pdo->lastInsertId();
    }

    public function update(array $data): bool
    {
        $sql = $this->buildUpdateSql($data);
        $bindings = $this->buildUpdateBindings($data);
        return $this->execute($sql, $bindings)->rowCount() > 0;
    }

    public function delete(): bool
    {
        $sql = $this->buildDeleteSql();
        return $this->execute($sql, $this->bindings)->rowCount() > 0;
    }

    private function buildSelectSql(): string
    {
        $sql = "SELECT * FROM {$this->table}";
        $sql .= $this->buildWhereClause();
        $sql .= $this->buildOrderByClause();
        $sql .= $this->buildLimitClause();
        $sql .= $this->buildOffsetClause();

        return $sql;
    }

    private function buildInsertSql(array $data): string
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        return "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
    }

    private function buildUpdateSql(array $data): string
    {
        $sets = [];
        foreach (array_keys($data) as $column) {
            $sets[] = "{$column} = ?";
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $sets);
        $sql .= $this->buildWhereClause();

        return $sql;
    }

    private function buildDeleteSql(): string
    {
        $sql = "DELETE FROM {$this->table}";
        $sql .= $this->buildWhereClause();

        return $sql;
    }

    private function buildWhereClause(): string
    {
        if (empty($this->wheres)) {
            return '';
        }

        return ' WHERE ' . implode(' AND ', $this->wheres);
    }

    private function buildOrderByClause(): string
    {
        if (empty($this->orderBy)) {
            return '';
        }

        return ' ORDER BY ' . implode(', ', $this->orderBy);
    }

    private function buildLimitClause(): string
    {
        return $this->limit !== null ? " LIMIT {$this->limit}" : '';
    }

    private function buildOffsetClause(): string
    {
        return $this->offset !== null ? " OFFSET {$this->offset}" : '';
    }

    private function buildUpdateBindings(array $data): array
    {
        return array_merge(array_values($data), $this->bindings);
    }

    private function execute(string $sql, array $bindings): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bindings);
        return $stmt;
    }
}
