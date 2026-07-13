<?php

namespace Edram\LaravelInteractions\Concerns\Target;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasFavoriters
{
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
}
