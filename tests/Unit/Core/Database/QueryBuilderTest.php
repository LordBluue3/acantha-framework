<?php

declare(strict_types=1);

use Core\Database\QueryBuilder;

test('QueryBuilder class exists', function () {
    expect(class_exists(QueryBuilder::class))->toBeTrue();
});

test('QueryBuilder has table method', function () {
    expect(method_exists(QueryBuilder::class, 'table'))->toBeTrue();
});

test('QueryBuilder has where method', function () {
    expect(method_exists(QueryBuilder::class, 'where'))->toBeTrue();
});

test('QueryBuilder has limit method', function () {
    expect(method_exists(QueryBuilder::class, 'limit'))->toBeTrue();
});

test('QueryBuilder has offset method', function () {
    expect(method_exists(QueryBuilder::class, 'offset'))->toBeTrue();
});

test('QueryBuilder has orderBy method', function () {
    expect(method_exists(QueryBuilder::class, 'orderBy'))->toBeTrue();
});

test('QueryBuilder has get method', function () {
    expect(method_exists(QueryBuilder::class, 'get'))->toBeTrue();
});

test('QueryBuilder has first method', function () {
    expect(method_exists(QueryBuilder::class, 'first'))->toBeTrue();
});

test('QueryBuilder has insert method', function () {
    expect(method_exists(QueryBuilder::class, 'insert'))->toBeTrue();
});

test('QueryBuilder has update method', function () {
    expect(method_exists(QueryBuilder::class, 'update'))->toBeTrue();
});

test('QueryBuilder has delete method', function () {
    expect(method_exists(QueryBuilder::class, 'delete'))->toBeTrue();
});


