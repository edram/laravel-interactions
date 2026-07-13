<?php

use Edram\LaravelInteractions\Concerns\Actor\Follows;
use Edram\LaravelInteractions\Concerns\Actor\HasInteractions;
use Edram\LaravelInteractions\Concerns\Actor\Likes;
use Edram\LaravelInteractions\Concerns\Target\HasFollowers;
use Edram\LaravelInteractions\Concerns\Target\HasLikers;
use Edram\LaravelInteractions\Concerns\Target\ReceivesInteractions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

class ConcernCompositionActor extends Model
{
    use HasInteractions;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'concern_actors';
}

class ConcernCompositionLiker extends Model
{
    use HasInteractions;
    use Likes;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'concern_actors';
}

class ConcernCompositionFollower extends Model
{
    use Follows;
    use HasInteractions;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'concern_actors';
}

class ConcernCompositionPost extends Model
{
    use ReceivesInteractions;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'concern_posts';
}

class ConcernCompositionLikeablePost extends Model
{
    use HasLikers;
    use ReceivesInteractions;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'concern_posts';
}

class ConcernCompositionFollowableTeam extends Model
{
    use HasFollowers;
    use ReceivesInteractions;

    public $timestamps = false;

    protected $guarded = [];

    protected $table = 'concern_teams';
}

beforeEach(function () {
    config()->set('laravel-interactions.default_actor', ConcernCompositionLiker::class);

    Schema::create('concern_actors', function (Blueprint $table): void {
        $table->id();
    });

    Schema::create('concern_posts', function (Blueprint $table): void {
        $table->id();
    });

    Schema::create('concern_teams', function (Blueprint $table): void {
        $table->id();
    });
});

it('supports generic interactions without semantic methods', function () {
    $actor = ConcernCompositionActor::create();
    $post = ConcernCompositionPost::create();

    $actor->interact($post, 'bookmark');

    expect($actor->hasInteracted($post, 'bookmark'))->toBeTrue()
        ->and($post->receivedInteractions('bookmark')->count())->toBe(1)
        ->and(method_exists($actor, 'like'))->toBeFalse()
        ->and(method_exists($post, 'likers'))->toBeFalse();
});

it('adds only the selected semantic interaction methods', function () {
    $actor = ConcernCompositionLiker::create();
    $post = ConcernCompositionLikeablePost::create();

    $actor->like($post);

    expect($actor->hasLiked($post))->toBeTrue()
        ->and($post->isLikedBy($actor))->toBeTrue()
        ->and($post->likers()->first()->is($actor))->toBeTrue()
        ->and(method_exists($actor, 'favorite'))->toBeFalse()
        ->and(method_exists($post, 'favoriters'))->toBeFalse();
});

it('uses the default actor model for followers of another model type', function () {
    config()->set('laravel-interactions.default_actor', ConcernCompositionFollower::class);
    $user = ConcernCompositionFollower::create();
    $team = ConcernCompositionFollowableTeam::create();

    $user->follow($team);

    expect($team->followers()->first()?->is($user))->toBeTrue();
});
