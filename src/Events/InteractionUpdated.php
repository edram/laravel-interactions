<?php

namespace Edram\LaravelInteractions\Events;

use Edram\LaravelInteractions\Models\Interaction;

class InteractionUpdated
{
    public function __construct(public Interaction $interaction) {}
}
