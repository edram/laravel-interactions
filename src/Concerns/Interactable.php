<?php

namespace Edram\LaravelInteractions\Concerns;

use BackedEnum;
use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use LogicException;

trait Interactable
{
    use ResolvesInteractions;

    public static function bootInteractable(): void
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

    public function isLikedBy(Model $actor): bool
    {
        return $this->receivedInteractions('like')
            ->where('actor_type', $actor->getMorphClass())
            ->where('actor_id', $actor->getKey())
            ->exists();
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function likers(?string $actorClass = null): BelongsToMany
    {
        return $this->interactors('like', $actorClass);
    }

    /**
     * @param  class-string<Model>  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function likersFor(string $actorClass): BelongsToMany
    {
        return $this->likers($actorClass);
    }

    public function isFavoritedBy(Model $actor): bool
    {
        return $this->receivedInteractions('favorite')
            ->where('actor_type', $actor->getMorphClass())
            ->where('actor_id', $actor->getKey())
            ->exists();
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function favoriters(?string $actorClass = null): BelongsToMany
    {
        return $this->interactors('favorite', $actorClass);
    }

    public function isSubscribedBy(Model $actor): bool
    {
        return $this->receivedInteractions('subscribe')
            ->where('actor_type', $actor->getMorphClass())
            ->where('actor_id', $actor->getKey())
            ->exists();
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function subscribers(?string $actorClass = null): BelongsToMany
    {
        return $this->interactors('subscribe', $actorClass);
    }

    public function isFollowedBy(Model $actor): bool
    {
        return $this->receivedInteractions('follow')
            ->where('actor_type', $actor->getMorphClass())
            ->where('actor_id', $actor->getKey())
            ->exists();
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function followers(?string $actorClass = null): BelongsToMany
    {
        return $this->interactors('follow', $actorClass ?? static::class);
    }

    public function isVotedBy(Model $actor): bool
    {
        return $this->receivedInteractions('vote')
            ->where('actor_type', $actor->getMorphClass())
            ->where('actor_id', $actor->getKey())
            ->exists();
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function voters(?string $actorClass = null): BelongsToMany
    {
        return $this->interactors('vote', $actorClass)->withPivot('value');
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function upvoters(?string $actorClass = null): BelongsToMany
    {
        return $this->voters($actorClass)->wherePivot('value', '>', 0);
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function downvoters(?string $actorClass = null): BelongsToMany
    {
        return $this->voters($actorClass)->wherePivot('value', '<', 0);
    }

    public function totalVotes(): int
    {
        return (int) $this->receivedInteractions('vote')->sum('value');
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
