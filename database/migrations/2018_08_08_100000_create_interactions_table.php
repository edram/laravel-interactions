<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('laravel-interactions.table'), function (Blueprint $table): void {
            $table->id();
            $table->string('actor_type', 191);
            $this->addModelKey($table, 'actor_id');
            $table->string('interactable_type', 191);
            $this->addModelKey($table, 'interactable_id');
            $table->string('action', 64);
            $table->bigInteger('value')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(
                ['actor_type', 'actor_id', 'interactable_type', 'interactable_id', 'action'],
                'interactions_unique'
            );
            $table->index(['actor_type', 'actor_id', 'action'], 'interactions_actor_index');
            $table->index(
                ['interactable_type', 'interactable_id', 'action'],
                'interactions_target_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('laravel-interactions.table'));
    }

    private function addModelKey(Blueprint $table, string $column): void
    {
        match (config('laravel-interactions.key_type')) {
            'bigint' => $table->unsignedBigInteger($column),
            'uuid' => $table->uuid($column),
            'ulid' => $table->ulid($column),
            default => throw new InvalidArgumentException('Unsupported interaction key type.'),
        };
    }
};
