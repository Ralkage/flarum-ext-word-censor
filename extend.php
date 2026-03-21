<?php

use Flarum\Api\Context;
use Flarum\Api\Resource;
use Flarum\Api\Schema;
use Flarum\Extend;
use Flarum\Post\CommentPost;
use Flarum\User\User;
use Ralkage\WordCensor\WordCensorService;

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

    (new Extend\ApiResource(Resource\UserResource::class))
        ->fields(fn () => [
            Schema\Boolean::make('wordCensorEnabled')
                ->visible(fn (User $user, Context $context) => $context->getActor()->id === $user->id)
                ->get(fn (User $user) => (bool) $user->getPreference('wordCensorEnabled', true)),
        ]),

    (new Extend\ApiResource(Resource\PostResource::class))
        ->field('contentHtml', function (Schema\Str $field) {
            $ref = new ReflectionProperty($field, 'getter');
            $ref->setAccessible(true);
            $originalGet = $ref->getValue($field);

            return $field->get(function (CommentPost $post, Context $context) use ($originalGet) {
                $value = $originalGet ? $originalGet($post, $context) : null;

                if ($value === null) {
                    return $value;
                }

                $censor = resolve(WordCensorService::class);

                if ($censor->shouldCensor($context->getActor())) {
                    return $censor->censorHtml($value);
                }

                return $value;
            });
        }),
];
