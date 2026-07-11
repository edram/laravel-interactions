---
name: core-built-in-interactions
description: Use the built-in like, favorite, subscribe, follow, and vote methods and relationships
---

## Usage

Use the semantic methods rather than spelling built-in actions through `interact()`:

| Interaction | Actor methods | Target methods/relations |
| --- | --- | --- |
| Like | `like`, `unlike`, `toggleLike`, `hasLiked`, `likes`, `likedItems` | `isLikedBy`, `likers`, `likersFor` |
| Favorite | `favorite`, `unfavorite`, `toggleFavorite`, `hasFavorited`, `favorites`, `favoriteItems` | `isFavoritedBy`, `favoriters` |
| Subscribe | `subscribe`, `unsubscribe`, `toggleSubscribe`, `hasSubscribed`, `subscriptions`, `subscribedItems` | `isSubscribedBy`, `subscribers` |
| Follow | `follow`, `unfollow`, `toggleFollow`, `isFollowing`, `following` | `isFollowedBy`, `followers` |
| Vote | `vote`, `upvote`, `downvote`, `cancelVote`, `hasVoted`, `votes` | `isVotedBy`, `voters`, `upvoters`, `downvoters`, `totalVotes` |

Content interactions:

```php
$user->like($post);
$user->hasLiked($post);          // true
$post->isLikedBy($user);         // true
$post->likers;                   // default actor models
$user->likes;                    // Interaction records
$user->likedItems(Post::class)->paginate();

$user->favorite($post);
$post->favoriters;
$user->favoriteItems(Post::class)->get();

$user->subscribe($post);
$post->subscribers;
$user->subscribedItems(Post::class)->paginate();
```

User relationships:

```php
$user->follow($otherUser);
$user->isFollowing($otherUser);  // true
$otherUser->isFollowedBy($user); // true
$user->following;
$otherUser->followers;
```

Votes use one record per actor and target. A later vote updates its direction or weight:

```php
$user->upvote($post);       // value: 1
$user->downvote($post, 3);  // same record, value: -3
$user->vote($post, 5);      // same record, value: 5

$post->upvoters;
$post->downvoters;
$post->totalVotes();

$user->cancelVote($post);
```

Target-side actor relations use `default_actor`. Select another polymorphic actor type explicitly when needed:

```php
$post->likersFor(Team::class)->paginate();
$post->interactors('like', Team::class)->get();
```

These are Eloquent relations, so normal eager loading and counts apply:

```php
$posts = Post::with('likers')->withCount('likers')->get();
```

## Key Points

- Boolean create methods are idempotent; repeated calls do not create duplicate rows.
- Remove methods return `false` when no matching interaction exists.
- Toggle methods return the new state: `true` after creation, `false` after removal.
- Vote value cannot be zero; use `cancelVote()` to remove a vote.
- Actor record relations such as `likes` and `votes` return Interaction models; `likedItems()` and target relations return application models.

<!--
Source references:
- README.md
- src/Concerns/Interacts.php
- src/Concerns/Interactable.php
-->
