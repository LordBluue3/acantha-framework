<?php

declare(strict_types=1);

use Core\Models\Model;
use Core\Attributes\Table;
use Core\Attributes\Column;

#[Table('test_models')]
class TestModel extends Model
{
    #[Column(name: 'id', type: 'int', primaryKey: true, autoIncrement: true)]
    private int $id;
    
    #[Column(name: 'name', type: 'string')]
    private string $name;
    
    #[Column(name: 'active', type: 'bool')]
    private bool $active = true;
}

test('Model can be instantiated', function () {
    $model = new TestModel();
    
    expect($model)->toBeInstanceOf(Model::class);
});

test('Model has find method', function () {
    expect(method_exists(Model::class, 'find'))->toBeTrue();
});

test('Model has all method', function () {
    expect(method_exists(Model::class, 'all'))->toBeTrue();
});

test('Model has where method', function () {
    expect(method_exists(Model::class, 'where'))->toBeTrue();
});

test('Model has save method', function () {
    expect(method_exists(Model::class, 'save'))->toBeTrue();
});

test('Model has delete method', function () {
    expect(method_exists(Model::class, 'delete'))->toBeTrue();
});

test('Model has hasMany method', function () {
    expect(method_exists(Model::class, 'hasMany'))->toBeTrue();
});

test('Model has belongsTo method', function () {
    expect(method_exists(Model::class, 'belongsTo'))->toBeTrue();
});

test('Model has withTrashed method', function () {
    expect(method_exists(Model::class, 'withTrashed'))->toBeTrue();
});

test('Model has onlyTrashed method', function () {
    expect(method_exists(Model::class, 'onlyTrashed'))->toBeTrue();
});

test('Model has restore method', function () {
    expect(method_exists(Model::class, 'restore'))->toBeTrue();
});

test('Model has forceDelete method', function () {
    expect(method_exists(Model::class, 'forceDelete'))->toBeTrue();
});
