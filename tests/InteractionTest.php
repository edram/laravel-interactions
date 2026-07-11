<?php

use Edram\LaravelInteractions\Concerns\Interactable;
use Edram\LaravelInteractions\Concerns\Interacts;
use Edram\LaravelInteractions\Events\InteractionCreated;
use Edram\LaravelInteractions\Events\InteractionDeleted;
use Edram\LaravelInteractions\Events\InteractionUpdated;
use Edram\LaravelInteractions\Models\Interaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

enum InteractionTestAction: string
{
    case Bookmark = 'bookmark';
}

class InteractionTestActor extends Model
{
    use Interactable;
    use Interacts;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'actors';
}

class InteractionTestPost extends Model
{
    use Interactable;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'posts';
}

class InteractionTestTeam extends Model
{
    use Interacts;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'teams';
}

class InteractionTestSoftPost extends Model
{
    use Interactable;
    use SoftDeletes;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'soft_posts';
}

beforeEach(function () {
    config()->set('laravel-interactions.default_actor', InteractionTestActor::class);

    Schema::create('actors', function (Blueprint $table): void {
        $table->id();
    });

    Schema::create('posts', function (Blueprint $table): void {
        $table->id();
    });

    Schema::create('teams', function (Blueprint $table): void {
        $table->id();
    });

    Schema::create('soft_posts', function (Blueprint $table): void {
        $table->id();
        $table->softDeletes();
    });
});

it('creates a polymorphic custom interaction', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $interaction = $actor->interact($post, 'bookmark', metadata: ['folder' => 'reading']);

    expect($interaction)->toBeInstanceOf(Interaction::class)
        ->and($interaction->actor->is($actor))->toBeTrue()
        ->and($interaction->interactable->is($post))->toBeTrue()
        ->and($interaction->action)->toBe('bookmark')
        ->and($interaction->metadata)->toBe(['folder' => 'reading']);
});

it('creates each actor target action combination only once', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $first = $actor->interact($post, 'bookmark');
    $second = $actor->interact($post, 'bookmark');

    expect($second->is($first))->toBeTrue()
        ->and(Interaction::query()->count())->toBe(1);
});

it('removes an interaction idempotently', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();
    $actor->interact($post, 'bookmark');

    expect($actor->uninteract($post, 'bookmark'))->toBeTrue()
        ->and($actor->uninteract($post, 'bookmark'))->toBeFalse()
        ->and($actor->hasInteracted($post, 'bookmark'))->toBeFalse();
});

it('toggles an interaction and returns its new state', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    expect($actor->toggleInteraction($post, 'bookmark'))->toBeTrue()
        ->and($actor->toggleInteraction($post, 'bookmark'))->toBeFalse();
});

it('accepts a backed enum action', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $interaction = $actor->interact($post, InteractionTestAction::Bookmark);

    expect($interaction->action)->toBe('bookmark')
        ->and($actor->hasInteracted($post, InteractionTestAction::Bookmark))->toBeTrue();
});

it('rejects invalid custom action names', function (string $action) {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $actor->interact($post, $action);
})->with(['', 'Like', 'contains space', str_repeat('a', 65)])
    ->throws(InvalidArgumentException::class);

it('likes and unlikes an interactable model', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $like = $actor->like($post);

    expect($like->action)->toBe('like')
        ->and($actor->hasLiked($post))->toBeTrue()
        ->and($post->isLikedBy($actor))->toBeTrue()
        ->and($post->likers)->toHaveCount(1)
        ->and($post->likers->first()->is($actor))->toBeTrue()
        ->and($actor->unlike($post))->toBeTrue()
        ->and($actor->unlike($post))->toBeFalse();
});

it('queries liked items by target model type', function () {
    $actor = InteractionTestActor::create();
    $liked = InteractionTestPost::create();
    InteractionTestPost::create();
    $actor->like($liked);

    expect($actor->likes)->toHaveCount(1)
        ->and($actor->likedItems(InteractionTestPost::class)->get())->toHaveCount(1)
        ->and($actor->likedItems(InteractionTestPost::class)->first()->is($liked))->toBeTrue();
});

it('favorites and unfavorites an interactable model', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $actor->favorite($post);

    expect($actor->hasFavorited($post))->toBeTrue()
        ->and($post->isFavoritedBy($actor))->toBeTrue()
        ->and($post->favoriters)->toHaveCount(1)
        ->and($actor->favoriteItems(InteractionTestPost::class)->get())->toHaveCount(1)
        ->and($actor->toggleFavorite($post))->toBeFalse()
        ->and($actor->unfavorite($post))->toBeFalse();
});

it('subscribes and unsubscribes an interactable model', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $actor->subscribe($post);

    expect($actor->hasSubscribed($post))->toBeTrue()
        ->and($post->isSubscribedBy($actor))->toBeTrue()
        ->and($post->subscribers)->toHaveCount(1)
        ->and($actor->subscribedItems(InteractionTestPost::class)->get())->toHaveCount(1)
        ->and($actor->toggleSubscribe($post))->toBeFalse()
        ->and($actor->unsubscribe($post))->toBeFalse();
});

it('follows and unfollows another interactable model', function () {
    $follower = InteractionTestActor::create();
    $followed = InteractionTestActor::create();

    $follower->follow($followed);

    expect($follower->isFollowing($followed))->toBeTrue()
        ->and($followed->isFollowedBy($follower))->toBeTrue()
        ->and($follower->following)->toHaveCount(1)
        ->and($followed->followers)->toHaveCount(1)
        ->and($follower->toggleFollow($followed))->toBeFalse()
        ->and($follower->unfollow($followed))->toBeFalse();
});

it('creates updates aggregates and cancels a vote', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    expect($actor->upvote($post, 3)->value)->toBe(3)
        ->and($actor->downvote($post, 2)->value)->toBe(-2)
        ->and($actor->votes)->toHaveCount(1)
        ->and($actor->hasVoted($post))->toBeTrue()
        ->and($post->isVotedBy($actor))->toBeTrue()
        ->and($post->voters)->toHaveCount(1)
        ->and($post->upvoters)->toHaveCount(0)
        ->and($post->downvoters)->toHaveCount(1)
        ->and($post->totalVotes())->toBe(-2)
        ->and($actor->cancelVote($post))->toBeTrue()
        ->and($actor->cancelVote($post))->toBeFalse();
});

it('rejects a zero vote value', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $actor->vote($post, 0);
})->throws(InvalidArgumentException::class);

it('dispatches lifecycle events only when an interaction changes', function () {
    Event::fake();
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();

    $actor->like($post);
    $actor->like($post);
    $actor->upvote($post);
    $actor->downvote($post);
    $actor->unlike($post);
    $actor->unlike($post);

    Event::assertDispatchedTimes(InteractionCreated::class, 2);
    Event::assertDispatchedTimes(InteractionUpdated::class, 1);
    Event::assertDispatchedTimes(InteractionDeleted::class, 1);
});

it('attaches interaction statuses to a paginated feed in one query', function () {
    $actor = InteractionTestActor::create();
    $liked = InteractionTestPost::create();
    $voted = InteractionTestPost::create();
    $actor->like($liked);
    $actor->downvote($voted);
    $posts = InteractionTestPost::query()->orderBy('id')->paginate(2);

    DB::enableQueryLog();
    $result = $actor->attachInteractionStatus($posts, ['like', 'favorite', 'vote']);
    $queries = DB::getQueryLog();

    expect($result)->toBe($posts)
        ->and($posts[0]->interaction_status)->toBe([
            'like' => true,
            'favorite' => null,
            'vote' => null,
        ])
        ->and($posts[1]->interaction_status)->toBe([
            'like' => null,
            'favorite' => null,
            'vote' => -1,
        ])
        ->and($queries)->toHaveCount(1);
});

it('removes interactions when an actor or target is deleted', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();
    $actor->like($post);
    $actor->delete();

    expect(Interaction::query()->count())->toBe(0);

    $actor = InteractionTestActor::create();
    $post = InteractionTestPost::create();
    $actor->like($post);
    $post->delete();

    expect(Interaction::query()->count())->toBe(0);
});

it('keeps interactions on soft delete and removes them on force delete', function () {
    $actor = InteractionTestActor::create();
    $post = InteractionTestSoftPost::create();
    $actor->like($post);

    $post->delete();
    expect(Interaction::query()->count())->toBe(1);

    $post->forceDelete();
    expect(Interaction::query()->count())->toBe(0);
});

it('queries interactors from a non-default polymorphic actor type', function () {
    $team = InteractionTestTeam::create();
    $post = InteractionTestPost::create();
    $team->like($post);

    expect($post->likers)->toHaveCount(0)
        ->and($post->likersFor(InteractionTestTeam::class)->get())->toHaveCount(1)
        ->and($post->likersFor(InteractionTestTeam::class)->first()->is($team))->toBeTrue();
});
