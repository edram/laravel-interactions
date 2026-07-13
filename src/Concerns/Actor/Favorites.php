<?php

namespace Edram\LaravelInteractions\Concerns\Actor;

use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait Favorites
{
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
}
