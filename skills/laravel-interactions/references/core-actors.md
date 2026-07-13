---
name: core-actors
description: Configure the default Actor and query explicit, multiple, or mixed Actor model types
---

## Usage

Any Eloquent model using `Interacts`, or `HasInteractions` with selected Actor concerns, can initiate interactions. Configure the most common Actor used by target-side relations:

```php
// config/laravel-interactions.php
'default_actor' => App\Models\User::class,
```

Multiple Actor types can use the same interaction action:

```php
class Team extends Model
{
    use Interactable;
    use Interacts;
}

$user->like($post);
$team->like($post);

$post->likers()->get();            // User from default_actor
$post->likers(Team::class)->get(); // Team

$user->follow($team);
$team->followers()->get();         // User from default_actor
$team->followers(Team::class)->get();
```

Direct Eloquent relations return one Actor model type. Query interaction records when all Actor types are required:

```php
$likes = $post->receivedInteractions('like')
    ->with('actor')
    ->get();

$actors = $likes->pluck('actor')->filter();
```

## Key Points

- `default_actor` is a relation default, not an allowlist of permitted Actor models.
- Resolution order is an explicitly passed Actor class, `default_actor`, then `auth.providers.users.model`.
- Pass an Actor class to `likers()`, `followers()`, `subscribers()`, `voters()`, or `interactors()` to override the default.
- Use `receivedInteractions($action)->with('actor')` for mixed Actor types because one direct Eloquent relation cannot hydrate models from different tables.
- All Actor and target models stored in the interactions table must use its configured key type.

<!--
Source references:
- README.md
- config/laravel-interactions.php
- src/Concerns/Target/ReceivesInteractions.php
-->
