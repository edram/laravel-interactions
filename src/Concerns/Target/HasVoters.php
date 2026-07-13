<?php

namespace Edram\LaravelInteractions\Concerns\Target;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

trait HasVoters
{
    public function isVotedBy(Model $actor): bool
    {
        return $this->receivedInteractions('vote')
            ->where('actor_type', $actor->getMorphClass())
            ->where('actor_id', $actor->getKey())
            ->exists();
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function voters(?string $actorClass = null): BelongsToMany
    {
        return $this->interactors('vote', $actorClass)->withPivot('value');
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function upvoters(?string $actorClass = null): BelongsToMany
    {
        return $this->voters($actorClass)->wherePivot('value', '>', 0);
    }

    /**
     * @param  class-string<Model>|null  $actorClass
     * @return BelongsToMany<Model, $this>
     */
    public function downvoters(?string $actorClass = null): BelongsToMany
    {
        return $this->voters($actorClass)->wherePivot('value', '<', 0);
    }

    public function totalVotes(): int
    {
        return (int) $this->receivedInteractions('vote')->sum('value');
    }
}
