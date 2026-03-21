<?php

use Flarum\Api\Serializer\BasicPostSerializer;
use Flarum\Api\Serializer\CurrentUserSerializer;
use Flarum\Extend;
use Ralkage\WordCensor\AddUserAttributes;
use Ralkage\WordCensor\CensorPostContent;

return [
    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),

    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js'),

    new Extend\Locales(__DIR__.'/locale'),

    (new Extend\User())
        ->registerPreference('wordCensorEnabled', function ($value) {
            return boolval($value);
        }, true),

    (new Extend\Settings())
        ->default('ralkage-word-censor.word_list', '')
        ->default('ralkage-word-censor.replacement', '*'),

    // @TODO: Replace with the new implementation https://docs.flarum.org/2.x/extend/api#extending-api-resources
    (new Extend\ApiSerializer(CurrentUserSerializer::class))
        ->attributes(AddUserAttributes::class),

    // @TODO: Replace with the new implementation https://docs.flarum.org/2.x/extend/api#extending-api-resources
    (new Extend\ApiSerializer(BasicPostSerializer::class))
        ->attributes(CensorPostContent::class),
];
