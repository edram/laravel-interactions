<?php

namespace Edram\LaravelInteractions\Concerns\Target;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasFollowers
{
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
        return $this->interactors('follow', $actorClass);
    }
}
