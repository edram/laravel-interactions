<?php

use Edram\LaravelInteractions\Models\Interaction;

return [
    /*
    |--------------------------------------------------------------------------
    | Storage
    |--------------------------------------------------------------------------
    */

    'table' => 'interactions',

    'model' => Interaction::class,

    /*
    | Used by likers(), favoriters(), subscribers(), voters(), and similar
    | relations when no actor model class is passed explicitly.
    */
    'default_actor' => null,

    /*
    | All actors and interactables must use the same key type. Supported values:
    | bigint, uuid, and ulid. Set this before running the migration.
    */
    'key_type' => 'bigint',
];
