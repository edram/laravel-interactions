<?php

namespace Edram\LaravelInteractions\Concerns\Actor;

use BackedEnum;
use Edram\LaravelInteractions\Concerns\ResolvesInteractions;
use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Pagination\AbstractCursorPaginator;
use Illuminate\Pagination\AbstractPaginator;
use Illuminate\Support\Collection;

trait HasInteractions
{
    use ResolvesInteractions;

    public static function bootHasInteractions(): void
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
