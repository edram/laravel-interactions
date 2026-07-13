<?php

namespace Edram\LaravelInteractions\Concerns\Target;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasLikers
{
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
}
