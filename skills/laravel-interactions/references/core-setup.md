---
name: core-setup
description: Install Laravel Interactions, configure storage, and apply actor and target traits to application models
---

## Usage

Install and publish the package from the Laravel application root:

```bash
composer require edram/laravel-interactions
php artisan vendor:publish --tag="laravel-interactions-config"
php artisan vendor:publish --tag="laravel-interactions-migrations"
php artisan migrate
```

Set the application's normal actor model before using `likers`, `followers`, `subscribers`, or `voters` relations:

```php
// config/laravel-interactions.php
return [
    'default_actor' => App\Models\User::class,
    'key_type' => 'bigint',
];
```

Choose `bigint`, `uuid`, or `ulid` before running the migration. All actor and target models stored in the table must use that configured key type.

Add `Interacts` to models that initiate actions and `Interactable` to models that receive them:

```php
use Edram\LaravelInteractions\Concerns\Interactable;
use Edram\LaravelInteractions\Concerns\Interacts;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Interactable;
    use Interacts;
}

class Post extends Model
{
    use Interactable;
}

class Comment extends Model
{
    use Interactable;
}
```

An actor may be any Eloquent model:

```php
class Team extends Model
{
    use Interacts;
}
```

Use both traits when the same model can initiate and receive actions, as with User-to-User follows.

For a smaller model API, add the Actor and Target core concerns followed by only the semantic concerns the model needs:

```php
use Edram\LaravelInteractions\Concerns\Actor\Follows;
use Edram\LaravelInteractions\Concerns\Actor\HasInteractions;
use Edram\LaravelInteractions\Concerns\Actor\Likes;
use Edram\LaravelInteractions\Concerns\Target\HasFollowers;
use Edram\LaravelInteractions\Concerns\Target\HasLikers;
use Edram\LaravelInteractions\Concerns\Target\ReceivesInteractions;

class User extends Authenticatable
{
    use HasInteractions;
    use Follows;
    use Likes;
    use ReceivesInteractions;
    use HasFollowers;
}

class Post extends Model
{
    use ReceivesInteractions;
    use HasLikers;
}
```

Actor semantic concerns (`Likes`, `Favorites`, `Subscribes`, `Follows`, `Votes`) require `HasInteractions`. Target semantic concerns (`HasLikers`, `HasFavoriters`, `HasSubscribers`, `HasFollowers`, `HasVoters`) require `ReceivesInteractions`. Do not combine these granular concerns with the all-in-one concern from the same side.

## Key Points

- Publish/configure the key type before the first migration; changing it later requires an application data migration.
- `default_actor` chooses the related class for convenient target relations; it does not prevent Team or other models from acting.
- A target needs `Interactable` for inverse checks and target-side relationships.
- Do not edit files under `vendor/edram/laravel-interactions`; configure or extend behavior from the application.

<!--
Source references:
- README.md
- config/laravel-interactions.php
-->
