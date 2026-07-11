<?php

namespace Edram\LaravelInteractions\Events;

use Edram\LaravelInteractions\Models\Interaction;

class InteractionDeleted
{
    public function __construct(public Interaction $interaction) {}
}
