---
name: features-custom-actions
description: Create custom actions, query their models, attach feed status, listen for events, and understand deletion behavior
---

## Usage

Use the generic API for application-specific actions without changing the package:

```php
$interaction = $user->interact(
    $post,
    'bookmark',
    metadata: ['folder' => 'reading'],
);

$user->hasInteracted($post, 'bookmark');
$user->toggleInteraction($post, 'bookmark');
$user->uninteract($post, 'bookmark');
```

Action names are lowercase slugs up to 64 characters. A string-backed enum is also accepted:

```php
enum InteractionAction: string
{
    case Bookmark = 'bookmark';
    case HeartReaction = 'reaction:heart';
}

$user->interact($post, InteractionAction::Bookmark);
```

Query records or concrete models depending on the required result:

```php
$user->interactions('bookmark')->get();
$post->receivedInteractions('bookmark')->with('actor')->get();

$user->interactedItems('bookmark', Post::class)->paginate();
$post->interactors('bookmark', User::class)->paginate();
```

Use the optional signed integer `value` for weighted custom actions and `metadata` for structured application data:

```php
$user->interact($post, 'rating', value: 4, metadata: ['source' => 'web']);
```

Attach several states to a model, collection, or paginator with one interaction query:

```php
$posts = Post::paginate();

$user->attachInteractionStatus($posts, ['like', 'favorite', 'vote', 'bookmark']);

$posts[0]->interaction_status;
// ['like' => true, 'favorite' => null, 'vote' => -1, 'bookmark' => true]
```

Status values are uniform: `null` means absent, `true` means present without a numeric value, and an integer is the stored value.

Listen to persistence lifecycle events from the application event provider or listener registration:

```php
use Edram\LaravelInteractions\Events\InteractionCreated;
use Illuminate\Support\Facades\Event;

Event::listen(InteractionCreated::class, function (InteractionCreated $event): void {
    $interaction = $event->interaction;
});
```

Available events are `InteractionCreated`, `InteractionUpdated`, and `InteractionDeleted`. Idempotent no-op calls do not dispatch another event.

## Key Points

- Use a new custom action string first; do not add application-specific methods to package files under `vendor/`.
- Repeating `interact()` for an existing tuple returns the stored interaction; it does not replace existing metadata/value. Use application logic around the returned model when updates are required.
- Hard-deleting or force-deleting an actor/target removes its interactions; normal soft deletion preserves them.
- A missing default actor only affects convenience relations; pass an actor class explicitly to `interactors()` when appropriate.

<!--
Source references:
- README.md
- src/Concerns/Actor/HasInteractions.php
- src/Events/InteractionCreated.php
-->
