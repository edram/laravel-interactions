<?php

namespace Edram\LaravelInteractions\Concerns\Actor;

use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use InvalidArgumentException;

trait Votes
{
    public function vote(Model $target, int $value): Interaction
    {
        if ($value === 0) {
            throw new InvalidArgumentException('Vote values cannot be zero.');
        }

        $interaction = $this->interact($target, 'vote', $value);

        if ($interaction->value !== $value) {
            $interaction->update(['value' => $value]);
        }

        return $interaction;
    }

    public function upvote(Model $target, int $weight = 1): Interaction
    {
        return $this->vote($target, abs($weight));
    }

    public function downvote(Model $target, int $weight = 1): Interaction
    {
        return $this->vote($target, -abs($weight));
    }

    public function cancelVote(Model $target): bool
    {
        return $this->uninteract($target, 'vote');
    }

    public function hasVoted(Model $target): bool
    {
        return $this->hasInteracted($target, 'vote');
    }

    /** @return MorphMany<Interaction, $this> */
    public function votes(): MorphMany
    {
        return $this->interactions('vote');
    }
}
