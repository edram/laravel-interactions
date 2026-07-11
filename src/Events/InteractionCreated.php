<?php

namespace Edram\LaravelInteractions\Events;

use Edram\LaravelInteractions\Models\Interaction;

class InteractionCreated
{
    public function __construct(public Interaction $interaction) {}
}
