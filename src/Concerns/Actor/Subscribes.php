<?php

namespace Edram\LaravelInteractions\Concerns\Actor;

use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait Subscribes
{
    public function subscribe(Model $target): Interaction
    {
        return $this->interact($target, 'subscribe');
    }

    public function unsubscribe(Model $target): bool
    {
        return $this->uninteract($target, 'subscribe');
    }

    public function toggleSubscribe(Model $target): bool
    {
        return $this->toggleInteraction($target, 'subscribe');
    }

    public function hasSubscribed(Model $target): bool
    {
        return $this->hasInteracted($target, 'subscribe');
    }

    /** @return MorphMany<Interaction, $this> */
    public function subscriptions(): MorphMany
    {
        return $this->interactions('subscribe');
    }

    /**
     * @param  class-string<Model>  $targetClass
     * @return BelongsToMany<Model, $this>
     */
    public function subscribedItems(string $targetClass): BelongsToMany
    {
        return $this->interactedItems('subscribe', $targetClass);
    }
}
