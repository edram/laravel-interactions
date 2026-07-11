<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('creates interaction keys using the configured type', function (string $keyType, string $columnType) {
    Schema::drop('interactions');
    config()->set('laravel-interactions.key_type', $keyType);

    $migration = require __DIR__.'/../database/migrations/2018_08_08_100000_create_interactions_table.php';
    $migration->up();

    expect(Schema::getColumnType('interactions', 'actor_id'))->toBe($columnType)
        ->and(Schema::getColumnType('interactions', 'interactable_id'))->toBe($columnType);
})->with([
    'bigint' => ['bigint', 'integer'],
    'uuid' => ['uuid', 'varchar'],
    'ulid' => ['ulid', 'varchar'],
]);
