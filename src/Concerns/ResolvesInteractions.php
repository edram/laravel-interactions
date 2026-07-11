<?php

namespace Edram\LaravelInteractions\Concerns;

use BackedEnum;
use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use LogicException;

trait ResolvesInteractions
{
    /** @return class-string<Interaction> */
    protected function interactionModelClass(): string
    {
        $model = config('laravel-interactions.model');

        if (! is_string($model) || ! is_a($model, Interaction::class, true)) {
            throw new LogicException('The configured interaction model must extend Interaction.');
        }

        return $model;
    }

    /** @return class-string<Model> */
    protected function interactionRelatedModelClass(string $model): string
    {
        if (! is_a($model, Model::class, true)) {
            throw new LogicException('Interaction-related classes must extend Eloquent Model.');
        }

        return $model;
    }

    protected function normalizeInteractionAction(string|BackedEnum $action): string
    {
        $action = $action instanceof BackedEnum ? (string) $action->value : $action;

        if (preg_match('/\A[a-z][a-z0-9._:-]{0,63}\z/', $action) !== 1) {
            throw new InvalidArgumentException('Interaction actions must be lowercase slugs up to 64 characters.');
        }

        return $action;
    }
}
