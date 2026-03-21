<?php

namespace Ralkage\WordCensor;

use Flarum\Settings\SettingsRepositoryInterface;
use Flarum\User\User;

class WordCensorService
{
    protected $settings;
    protected $pattern = null;

    public function __construct(SettingsRepositoryInterface $settings)
    {
        $this->settings = $settings;
    }

    public function shouldCensor(?User $actor): bool
    {
        if (! $actor || $actor->isGuest()) {
            return true;
        }

        return (bool) $actor->getPreference('wordCensorEnabled', true);
    }

    public function censorHtml(string $html): string
    {
        $pattern = $this->getPattern();

        if (! $pattern) {
            return $html;
        }

        $replacement = $this->settings->get('ralkage-word-censor.replacement') ?: '*';

        // Split HTML into tags and text segments, only censor text
        return preg_replace_callback(
            '/(<[^>]+>)|([^<]+)/',
            function ($match) use ($pattern, $replacement) {
                // If it's an HTML tag, leave it alone
                if (! empty($match[1])) {
                    return $match[1];
                }

                // It's a text segment — censor it
                return preg_replace_callback(
                    $pattern,
                    function ($wordMatch) use ($replacement) {
                        return str_repeat($replacement, mb_strlen($wordMatch[0]));
                    },
                    $match[2]
                );
            },
            $html
        );
    }

    protected function getPattern(): ?string
    {
        if ($this->pattern !== null) {
            return $this->pattern ?: null;
        }

        $wordList = $this->settings->get('ralkage-word-censor.word_list');

        if (empty($wordList)) {
            $this->pattern = '';
            return null;
        }

        $words = array_filter(array_map('trim', explode("\n", $wordList)));

        if (empty($words)) {
            $this->pattern = '';
            return null;
        }

        // Sort by length descending so longer phrases match first
        usort($words, fn ($a, $b) => mb_strlen($b) - mb_strlen($a));

        $escaped = array_map(fn ($w) => preg_quote($w, '/'), $words);
        $this->pattern = '/\b(' . implode('|', $escaped) . ')\b/iu';

        return $this->pattern;
    }
}
