<?php

namespace Ralkage\WordCensor;

use Flarum\Api\Serializer\BasicPostSerializer;

class CensorPostContent
{
    protected $censor;

    public function __construct(WordCensorService $censor)
    {
        $this->censor = $censor;
    }

    public function __invoke(BasicPostSerializer $serializer, $post, array $attributes): array
    {
        if (isset($attributes['contentHtml'])) {
            $actor = $serializer->getActor();

            if ($this->censor->shouldCensor($actor)) {
                $attributes['contentHtml'] = $this->censor->censorHtml($attributes['contentHtml']);
            }
        }

        return $attributes;
    }
}
