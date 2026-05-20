<?php

declare(strict_types=1);

namespace Core\Models;

use Core\Database\DB;
use Core\Attributes\Table;
use Core\Attributes\Column;
use Core\Attributes\HasMany;
use Core\Attributes\BelongsTo;
use Core\Attributes\SoftDeletes;
use ReflectionClass;
use ReflectionProperty;
use ReflectionMethod;

abstract class Model
{
    private array $attributes = [];
    private array $original = [];
    private array $relations = [];
    private bool $exists = false;
    protected static array $globalScopes = [];

    public static function find(int|string $id): ?static
    {
        $instance = new static();
        $table = self::getTableName();
        $primaryKey = self::getPrimaryKey();

        $query = DB::table($table)->where($primaryKey, '=', $id);
        
        if (self::usesSoftDeletes()) {
            $query->where(self::getSoftDeleteColumn(), '=', null);
        }

        $data = $query->first();

        if ($data === null) {
            return null;
        }

        return $instance->newFromArray($data);
    }

    public static function all(): array
    {
        $instance = new static();
        $table = self::getTableName();

        $query = DB::table($table);
        
        if (self::usesSoftDeletes()) {
            $query->where(self::getSoftDeleteColumn(), '=', null);
        }

        $results = $query->get();

        return array_map(
            fn($data) => $instance->newFromArray($data),
            $results
        );
    }

    public static function where(string $column, string $operator, mixed $value = null): array
    {
        $instance = new static();
        $table = self::getTableName();

        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }

        $query = DB::table($table)->where($column, $operator, $value);
        
        if (self::usesSoftDeletes()) {
            $query->where(self::getSoftDeleteColumn(), '=', null);
        }

        $results = $query->get();

        return array_map(
            fn($data) => $instance->newFromArray($data),
            $results
        );
    }

    public static function withTrashed(): array
    {
        $instance = new static();
        $table = self::getTableName();

        $results = DB::table($table)->get();

        return array_map(
            fn($data) => $instance->newFromArray($data),
            $results
        );
    }

    public static function onlyTrashed(): array
    {
        $instance = new static();
        $table = self::getTableName();

        if (!self::usesSoftDeletes()) {
            return [];
        }

        $results = DB::table($table)
            ->where(self::getSoftDeleteColumn(), '!=', null)
            ->get();

        return array_map(
            fn($data) => $instance->newFromArray($data),
            $results
        );
    }

    public function save(): bool
    {
        if ($this->exists) {
            return $this->performUpdate();
        }

        return $this->performInsert();
    }

    private function performInsert(): bool
    {
        if (!$this->fireModelEvent('creating')) {
            return false;
        }

        $table = self::getTableName();
        $data = $this->getDirtyAttributes();

        $id = DB::table($table)->insertGetId($data);

        if ($id) {
            $primaryKey = self::getPrimaryKey();
            $this->attributes[$primaryKey] = $id;
            $this->exists = true;
            $this->syncOriginal();
            
            $this->fireModelEvent('created');
            
            return true;
        }

        return false;
    }

    private function performUpdate(): bool
    {
        if (!$this->fireModelEvent('updating')) {
            return false;
        }

        $table = self::getTableName();
        $primaryKey = self::getPrimaryKey();
        $data = $this->getDirtyAttributes();

        if (empty($data)) {
            return true;
        }

        $success = DB::table($table)
            ->where($primaryKey, '=', $this->attributes[$primaryKey])
            ->update($data);

        if ($success) {
            $this->syncOriginal();
            $this->fireModelEvent('updated');
        }

        return $success;
    }

    public function delete(): bool
    {
        if (!$this->exists) {
            return false;
        }

        if (!$this->fireModelEvent('deleting')) {
            return false;
        }

        if (self::usesSoftDeletes()) {
            return $this->softDelete();
        }

        $table = self::getTableName();
        $primaryKey = self::getPrimaryKey();

        $success = DB::table($table)
            ->where($primaryKey, '=', $this->attributes[$primaryKey])
            ->delete();

        if ($success) {
            $this->fireModelEvent('deleted');
        }

        return $success;
    }

    private function softDelete(): bool
    {
        $column = self::getSoftDeleteColumn();
        $this->attributes[$column] = date('Y-m-d H:i:s');
        
        $success = $this->performUpdate();
        
        if ($success) {
            $this->fireModelEvent('deleted');
        }
        
        return $success;
    }

    public function restore(): bool
    {
        if (!self::usesSoftDeletes()) {
            return false;
        }

        $column = self::getSoftDeleteColumn();
        $this->attributes[$column] = null;
        
        return $this->performUpdate();
    }

    public function forceDelete(): bool
    {
        if (!$this->exists) {
            return false;
        }

        $table = self::getTableName();
        $primaryKey = self::getPrimaryKey();

        return DB::table($table)
            ->where($primaryKey, '=', $this->attributes[$primaryKey])
            ->delete();
    }

    public function trashed(): bool
    {
        if (!self::usesSoftDeletes()) {
            return false;
        }

        $column = self::getSoftDeleteColumn();
        return isset($this->attributes[$column]) && $this->attributes[$column] !== null;
    }

    private function newFromArray(array $data): static
    {
        $instance = new static();
        $instance->attributes = $data;
        $instance->original = $data;
        $instance->exists = true;

        return $instance;
    }

    private function getDirtyAttributes(): array
    {
        if (!$this->exists) {
            return $this->attributes;
        }

        $dirty = [];
        foreach ($this->attributes as $key => $value) {
            if (!isset($this->original[$key]) || $this->original[$key] !== $value) {
                $dirty[$key] = $value;
            }
        }

        return $dirty;
    }

    private function syncOriginal(): void
    {
        $this->original = $this->attributes;
    }

    public function __get(string $name): mixed
    {
        if ($this->hasGetMutator($name)) {
            return $this->mutateAttribute($name);
        }

        if ($this->isRelation($name)) {
            return $this->getRelation($name);
        }

        return $this->attributes[$name] ?? null;
    }

    public function __set(string $name, mixed $value): void
    {
        if ($this->hasSetMutator($name)) {
            $this->setMutatedAttribute($name, $value);
            return;
        }

        $this->attributes[$name] = $value;
    }

    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }

    public function __call(string $method, array $parameters): mixed
    {
        if ($this->hasScope($method)) {
            return $this->callScope($method, $parameters);
        }

        throw new \BadMethodCallException("Method {$method} does not exist");
    }

    public static function __callStatic(string $method, array $parameters): mixed
    {
        $instance = new static();
        
        if ($instance->hasScope($method)) {
            return $instance->callScope($method, $parameters);
        }

        throw new \BadMethodCallException("Method {$method} does not exist");
    }

    private function hasGetMutator(string $name): bool
    {
        $method = 'get' . str_replace('_', '', ucwords($name, '_')) . 'Attribute';
        return method_exists($this, $method);
    }

    private function mutateAttribute(string $name): mixed
    {
        $method = 'get' . str_replace('_', '', ucwords($name, '_')) . 'Attribute';
        return $this->$method($this->attributes[$name] ?? null);
    }

    private function hasSetMutator(string $name): bool
    {
        $method = 'set' . str_replace('_', '', ucwords($name, '_')) . 'Attribute';
        return method_exists($this, $method);
    }

    private function setMutatedAttribute(string $name, mixed $value): void
    {
        $method = 'set' . str_replace('_', '', ucwords($name, '_')) . 'Attribute';
        $this->attributes[$name] = $this->$method($value);
    }

    private function isRelation(string $name): bool
    {
        $reflection = new ReflectionClass(static::class);

        foreach ($reflection->getProperties() as $property) {
            if ($property->getName() === $name) {
                $hasManyAttrs = $property->getAttributes(HasMany::class);
                $belongsToAttrs = $property->getAttributes(BelongsTo::class);
                
                return !empty($hasManyAttrs) || !empty($belongsToAttrs);
            }
        }

        return false;
    }

    private function getRelation(string $name): mixed
    {
        if (isset($this->relations[$name])) {
            return $this->relations[$name];
        }

        $reflection = new ReflectionClass(static::class);

        foreach ($reflection->getProperties() as $property) {
            if ($property->getName() === $name) {
                $hasManyAttrs = $property->getAttributes(HasMany::class);
                
                if (!empty($hasManyAttrs)) {
                    $relation = $hasManyAttrs[0]->newInstance();
                    $this->relations[$name] = $this->hasMany($relation->model, $relation->foreignKey, $relation->localKey);
                    return $this->relations[$name];
                }

                $belongsToAttrs = $property->getAttributes(BelongsTo::class);
                
                if (!empty($belongsToAttrs)) {
                    $relation = $belongsToAttrs[0]->newInstance();
                    $this->relations[$name] = $this->belongsTo($relation->model, $relation->foreignKey, $relation->ownerKey);
                    return $this->relations[$name];
                }
            }
        }

        return null;
    }

    private function hasMany(string $model, string $foreignKey, string $localKey): array
    {
        $localValue = $this->attributes[$localKey] ?? null;

        if ($localValue === null) {
            return [];
        }

        return $model::where($foreignKey, $localValue);
    }

    private function belongsTo(string $model, string $foreignKey, string $ownerKey): ?Model
    {
        $foreignValue = $this->attributes[$foreignKey] ?? null;

        if ($foreignValue === null) {
            return null;
        }

        $results = $model::where($ownerKey, $foreignValue);
        return $results[0] ?? null;
    }

    private function hasScope(string $name): bool
    {
        $method = 'scope' . ucfirst($name);
        return method_exists($this, $method);
    }

    private function callScope(string $name, array $parameters): array
    {
        $method = 'scope' . ucfirst($name);
        return $this->$method(...$parameters);
    }

    protected function fireModelEvent(string $event): bool
    {
        $method = $event;
        
        if (method_exists($this, $method)) {
            $result = $this->$method();
            
            if ($result === false) {
                return false;
            }
        }

        return true;
    }

    protected function creating(): bool|null
    {
        return null;
    }

    protected function created(): void
    {
    }

    protected function updating(): bool|null
    {
        return null;
    }

    protected function updated(): void
    {
    }

    protected function deleting(): bool|null
    {
        return null;
    }

    protected function deleted(): void
    {
    }

    private static function getTableName(): string
    {
        $reflection = new ReflectionClass(static::class);
        $attributes = $reflection->getAttributes(Table::class);

        if (empty($attributes)) {
            $className = $reflection->getShortName();
            return strtolower($className) . 's';
        }

        $tableAttr = $attributes[0]->newInstance();
        return $tableAttr->name;
    }

    private static function getPrimaryKey(): string
    {
        $reflection = new ReflectionClass(static::class);

        foreach ($reflection->getProperties() as $property) {
            $attributes = $property->getAttributes(Column::class);

            foreach ($attributes as $attribute) {
                $column = $attribute->newInstance();
                if ($column->primaryKey) {
                    return $column->name ?? $property->getName();
                }
            }
        }

        return 'id';
    }

    private static function usesSoftDeletes(): bool
    {
        $reflection = new ReflectionClass(static::class);

        foreach ($reflection->getProperties() as $property) {
            $attributes = $property->getAttributes(SoftDeletes::class);
            if (!empty($attributes)) {
                return true;
            }
        }

        return false;
    }

    private static function getSoftDeleteColumn(): string
    {
        $reflection = new ReflectionClass(static::class);

        foreach ($reflection->getProperties() as $property) {
            $attributes = $property->getAttributes(SoftDeletes::class);
            if (!empty($attributes)) {
                $softDelete = $attributes[0]->newInstance();
                return $softDelete->column;
            }
        }

        return 'deleted_at';
    }

    public function toArray(): array
    {
        return $this->attributes;
    }
}
