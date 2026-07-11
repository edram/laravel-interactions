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
