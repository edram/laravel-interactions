<?php

namespace Edram\LaravelInteractions\Concerns\Target;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasSubscribers
{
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
}
