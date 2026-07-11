<?php

namespace Edram\LaravelInteractions\Concerns;

use BackedEnum;
use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Pagination\AbstractCursorPaginator;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Collection;
use InvalidArgumentException;

trait Interacts
{
    use ResolvesInteractions;

    public static function bootInteracts(): void
    {
        static::deleting(function ($model): void {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                return;
            }

            $model->interactions()->eachById(
                fn (Interaction $interaction) => $interaction->delete()
            );
        });
    }

    /** @param array<string, mixed> $metadata */
    public function interact(
        Model $target,
        string|BackedEnum $action,
        ?int $value = null,
        array $metadata = [],
    ): Interaction {
        $action = $this->normalizeInteractionAction($action);
        $model = $this->newInteractionModel();

        return $model->newQuery()->createOrFirst([
            'actor_type' => $this->getMorphClass(),
            'actor_id' => $this->getKey(),
            'interactable_type' => $target->getMorphClass(),
            'interactable_id' => $target->getKey(),
            'action' => $action,
        ], [
            'value' => $value,
            'metadata' => $metadata ?: null,
        ]);
    }

    /** @return MorphMany<Interaction, $this> */
    public function interactions(string|BackedEnum|null $action = null): MorphMany
    {
        $action = $action === null ? null : $this->normalizeInteractionAction($action);
        $relation = $this->morphMany($this->interactionModelClass(), 'actor');

        if ($action !== null) {
            $relation->where('action', $action);
        }

        return $relation;
    }

    public function uninteract(Model $target, string|BackedEnum $action): bool
    {
        $action = $this->normalizeInteractionAction($action);
        $interaction = $this->interactionQuery($target, $action)->first();

        return $interaction ? (bool) $interaction->delete() : false;
    }

    public function hasInteracted(Model $target, string|BackedEnum $action): bool
    {
        $action = $this->normalizeInteractionAction($action);

        return $this->interactionQuery($target, $action)->exists();
    }

    public function toggleInteraction(Model $target, string|BackedEnum $action): bool
    {
        if ($this->hasInteracted($target, $action)) {
            $this->uninteract($target, $action);

            return false;
        }

        $this->interact($target, $action);

        return true;
    }

    public function like(Model $target): Interaction
    {
        return $this->interact($target, 'like');
    }

    public function unlike(Model $target): bool
    {
        return $this->uninteract($target, 'like');
    }

    public function toggleLike(Model $target): bool
    {
        return $this->toggleInteraction($target, 'like');
    }

    public function hasLiked(Model $target): bool
    {
        return $this->hasInteracted($target, 'like');
    }

    /** @return MorphMany<Interaction, $this> */
    public function likes(): MorphMany
    {
        return $this->interactions('like');
    }

    public function favorite(Model $target): Interaction
    {
        return $this->interact($target, 'favorite');
    }

    public function unfavorite(Model $target): bool
    {
        return $this->uninteract($target, 'favorite');
    }

    public function toggleFavorite(Model $target): bool
    {
        return $this->toggleInteraction($target, 'favorite');
    }

    public function hasFavorited(Model $target): bool
    {
        return $this->hasInteracted($target, 'favorite');
    }

    /** @return MorphMany<Interaction, $this> */
    public function favorites(): MorphMany
    {
        return $this->interactions('favorite');
    }

    /**
     * @param  class-string<Model>  $targetClass
     * @return BelongsToMany<Model, $this>
     */
    public function favoriteItems(string $targetClass): BelongsToMany
    {
        return $this->interactedItems('favorite', $targetClass);
    }

    public function subscribe(Model $target): Interaction
    {
        return $this->interact($target, 'subscribe');
    }

    public function unsubscribe(Model $target): bool
    {
        return $this->uninteract($target, 'subscribe');
    }

    public function toggleSubscribe(Model $target): bool
    {
        return $this->toggleInteraction($target, 'subscribe');
    }

    public function hasSubscribed(Model $target): bool
    {
        return $this->hasInteracted($target, 'subscribe');
    }

    /** @return MorphMany<Interaction, $this> */
    public function subscriptions(): MorphMany
    {
        return $this->interactions('subscribe');
    }

    /**
     * @param  class-string<Model>  $targetClass
     * @return BelongsToMany<Model, $this>
     */
    public function subscribedItems(string $targetClass): BelongsToMany
    {
        return $this->interactedItems('subscribe', $targetClass);
    }

    public function follow(Model $target): Interaction
    {
        return $this->interact($target, 'follow');
    }

    public function unfollow(Model $target): bool
    {
        return $this->uninteract($target, 'follow');
    }

    public function toggleFollow(Model $target): bool
    {
        return $this->toggleInteraction($target, 'follow');
    }

    public function isFollowing(Model $target): bool
    {
        return $this->hasInteracted($target, 'follow');
    }

    /**
     * @param  class-string<Model>|null  $targetClass
     * @return BelongsToMany<Model, $this>
     */
    public function following(?string $targetClass = null): BelongsToMany
    {
        return $this->interactedItems('follow', $targetClass ?? static::class);
    }

    public function vote(Model $target, int $value): Interaction
    {
        if ($value === 0) {
            throw new InvalidArgumentException('Vote values cannot be zero.');
        }

        $interaction = $this->interact($target, 'vote', $value);

        if ($interaction->value !== $value) {
            $interaction->update(['value' => $value]);
        }

        return $interaction;
    }

    public function upvote(Model $target, int $weight = 1): Interaction
    {
        return $this->vote($target, abs($weight));
    }

    public function downvote(Model $target, int $weight = 1): Interaction
    {
        return $this->vote($target, -abs($weight));
    }

    public function cancelVote(Model $target): bool
    {
        return $this->uninteract($target, 'vote');
    }

    public function hasVoted(Model $target): bool
    {
        return $this->hasInteracted($target, 'vote');
    }

    /** @return MorphMany<Interaction, $this> */
    public function votes(): MorphMany
    {
        return $this->interactions('vote');
    }

    /**
     * @param  Collection<int, Model>|AbstractPaginator<int, Model>|AbstractCursorPaginator<int, Model>|Model  $targets
     * @param  array<int, string|BackedEnum>  $actions
     * @return Collection<int, Model>|AbstractPaginator<int, Model>|AbstractCursorPaginator<int, Model>|Model
     */
    public function attachInteractionStatus(
        Model|Collection|AbstractPaginator|AbstractCursorPaginator $targets,
        array $actions,
    ): Model|Collection|AbstractPaginator|AbstractCursorPaginator {
        $models = match (true) {
            $targets instanceof Model => collect([$targets]),
            $targets instanceof AbstractPaginator,
            $targets instanceof AbstractCursorPaginator => $targets->getCollection(),
            default => $targets,
        };
        $actions = collect($actions)
            ->map(fn (string|BackedEnum $action) => $this->normalizeInteractionAction($action))
            ->values();

        $interactions = $this->interactions()
            ->whereIn('action', $actions)
            ->where(function ($query) use ($models): void {
                foreach ($models as $target) {
                    $query->orWhere(function ($query) use ($target): void {
                        $query->where('interactable_type', $target->getMorphClass())
                            ->where('interactable_id', $target->getKey());
                    });
                }
            })
            ->get()
            ->keyBy(fn (Interaction $interaction) => $this->interactionStatusKey(
                $interaction->interactable_type,
                $interaction->interactable_id,
                $interaction->action,
            ));

        foreach ($models as $target) {
            $status = [];

            foreach ($actions as $action) {
                $interaction = $interactions->get($this->interactionStatusKey(
                    $target->getMorphClass(),
                    $target->getKey(),
                    $action,
                ));
                $status[$action] = $interaction === null ? null : ($interaction->value ?? true);
            }

            $target->setAttribute('interaction_status', $status);
        }

        return $targets;
    }

    /**
     * @param  class-string<Model>  $targetClass
     * @return BelongsToMany<Model, $this>
     */
    public function likedItems(string $targetClass): BelongsToMany
    {
        return $this->interactedItems('like', $targetClass);
    }

    /**
     * @param  class-string<Model>  $targetClass
     * @return BelongsToMany<Model, $this>
     */
    public function interactedItems(string|BackedEnum $action, string $targetClass): BelongsToMany
    {
        $action = $this->normalizeInteractionAction($action);
        $targetClass = $this->interactionRelatedModelClass($targetClass);
        $target = new $targetClass;

        return $this->belongsToMany(
            $targetClass,
            config('laravel-interactions.table'),
            'actor_id',
            'interactable_id',
            $this->getKeyName(),
            $target->getKeyName(),
        )
            ->wherePivot('actor_type', '=', $this->getMorphClass())
            ->wherePivot('interactable_type', '=', $target->getMorphClass())
            ->wherePivot('action', '=', $action)
            ->withTimestamps();
    }

    protected function newInteractionModel(): Interaction
    {
        return app($this->interactionModelClass());
    }

    /** @return Builder<Interaction> */
    protected function interactionQuery(Model $target, string $action): Builder
    {
        return $this->newInteractionModel()->newQuery()
            ->where('actor_type', $this->getMorphClass())
            ->where('actor_id', $this->getKey())
            ->where('interactable_type', $target->getMorphClass())
            ->where('interactable_id', $target->getKey())
            ->where('action', $action);
    }

    protected function interactionStatusKey(string $type, int|string $id, string $action): string
    {
        return "{$type}:{$id}:{$action}";
    }
}
