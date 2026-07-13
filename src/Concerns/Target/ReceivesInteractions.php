<?php

namespace Edram\LaravelInteractions\Concerns\Target;

use BackedEnum;
use Edram\LaravelInteractions\Concerns\ResolvesInteractions;
use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use LogicException;

trait ReceivesInteractions
{
    use ResolvesInteractions;

    public static function bootReceivesInteractions(): void
    {
        static::deleting(function ($model): void {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                return;
            }

            $model->receivedInteractions()->eachById(
                fn (Interaction $interaction) => $interaction->delete()
            );
        });
    }

    /** @return MorphMany<Interaction, $this> */
    public function receivedInteractions(string|BackedEnum|null $action = null): MorphMany
    {
        $action = $action === null ? null : $this->normalizeInteractionAction($action);
        $relation = $this->morphMany($this->interactionModelClass(), 'interactable');

        if ($action !== null) {
            $relation->where('action', $action);
        }

        return $relation;
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function interactors(string|BackedEnum $action, ?string $actorClass = null): BelongsToMany
    {
        $actorClass = $this->defaultInteractionActorClass($actorClass);
        $actor = new $actorClass;
        $action = $this->normalizeInteractionAction($action);

        return $this->belongsToMany(
            $actorClass,
            config('laravel-interactions.table'),
            'interactable_id',
            'actor_id',
            $this->getKeyName(),
            $actor->getKeyName(),
        )
            ->wherePivot('interactable_type', '=', $this->getMorphClass())
            ->wherePivot('actor_type', '=', $actor->getMorphClass())
            ->wherePivot('action', '=', $action)
            ->withTimestamps();
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return class-string<Model>
     */
    protected function defaultInteractionActorClass(?string $actorClass): string
    {
        $actorClass ??= config('laravel-interactions.default_actor')
            ?? config('auth.providers.users.model');

        if (! is_string($actorClass)) {
            throw new LogicException('Configure a default interaction actor model.');
        }

        return $this->interactionRelatedModelClass($actorClass);
    }
}
