<?php

namespace Edram\LaravelInteractions\Concerns\Actor;

use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait Follows
{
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
}
