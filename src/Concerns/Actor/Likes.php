<?php

namespace Edram\LaravelInteractions\Concerns\Actor;

use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait Likes
{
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

    /**
     * @param  class-string<Model>  $targetClass
     * @return BelongsToMany<Model, $this>
     */
    public function likedItems(string $targetClass): BelongsToMany
    {
        return $this->interactedItems('like', $targetClass);
    }
}
