<?php

namespace Edram\LaravelInteractions\Tests\Fixtures;

use Edram\LaravelInteractions\Concerns\Interactable;
use Edram\LaravelInteractions\Concerns\Interacts;
use Illuminate\Database\Eloquent\Model;

abstract class InteractionModel extends Model
{
    use Interactable;
    use Interacts;
}
