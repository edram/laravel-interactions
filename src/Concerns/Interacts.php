<?php

namespace Edram\LaravelInteractions\Concerns;

use Edram\LaravelInteractions\Concerns\Actor\Favorites;
use Edram\LaravelInteractions\Concerns\Actor\Follows;
use Edram\LaravelInteractions\Concerns\Actor\HasInteractions;
use Edram\LaravelInteractions\Concerns\Actor\Likes;
use Edram\LaravelInteractions\Concerns\Actor\Subscribes;
use Edram\LaravelInteractions\Concerns\Actor\Votes;

trait Interacts
{
    use Favorites;
    use Follows;
    use HasInteractions;
    use Likes;
    use Subscribes;
    use Votes;
}
