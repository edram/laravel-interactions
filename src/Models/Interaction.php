<?php

namespace Edram\LaravelInteractions\Models;

use Edram\LaravelInteractions\Events\InteractionCreated;
use Edram\LaravelInteractions\Events\InteractionDeleted;
use Edram\LaravelInteractions\Events\InteractionUpdated;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string $actor_type
 * @property int|string $actor_id
 * @property string $interactable_type
 * @property int|string $interactable_id
 * @property string $action
 * @property int|null $value
 * @property array<string, mixed>|null $metadata
 */
class Interaction extends Model
{
    protected $guarded = [];

    protected $dispatchesEvents = [
        'created' => InteractionCreated::class,
        'updated' => InteractionUpdated::class,
        'deleted' => InteractionDeleted::class,
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function getTable(): string
    {
        return config('laravel-interactions.table', parent::getTable());
    }

    /** @return MorphTo<Model, $this> */
    public function actor(): MorphTo
    {
        return $this->morphTo();
    }

    /** @return MorphTo<Model, $this> */
    public function interactable(): MorphTo
    {
        return $this->morphTo();
    }
}
