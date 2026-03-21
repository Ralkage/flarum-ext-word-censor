<?php

namespace Ralkage\WordCensor;

use Flarum\Api\Serializer\CurrentUserSerializer;
use Flarum\User\User;

class AddUserAttributes
{
    public function __invoke(CurrentUserSerializer $serializer, User $user, array $attributes): array
    {
        $attributes['wordCensorEnabled'] = (bool) $user->getPreference('wordCensorEnabled', true);

        return $attributes;
    }
}
