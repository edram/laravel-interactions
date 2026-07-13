<?php

namespace Edram\LaravelInteractions\Concerns;

use Edram\LaravelInteractions\Concerns\Target\HasFavoriters;
use Edram\LaravelInteractions\Concerns\Target\HasFollowers;
use Edram\LaravelInteractions\Concerns\Target\HasLikers;
use Edram\LaravelInteractions\Concerns\Target\HasSubscribers;
use Edram\LaravelInteractions\Concerns\Target\HasVoters;
use Edram\LaravelInteractions\Concerns\Target\ReceivesInteractions;

trait Interactable
{
    use HasFavoriters;
    use HasFollowers;
    use HasLikers;
    use HasSubscribers;
    use HasVoters;
    use ReceivesInteractions;
}
