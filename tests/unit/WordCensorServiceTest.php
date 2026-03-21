<?php

namespace Ralkage\WordCensor\Tests\Unit;

use Flarum\Settings\SettingsRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Ralkage\WordCensor\WordCensorService;

class WordCensorServiceTest extends TestCase
{
    protected function createService(array $settings = []): WordCensorService
    {
        $settingsRepo = $this->createMock(SettingsRepositoryInterface::class);

        $settingsRepo->method('get')
            ->willReturnCallback(function ($key) use ($settings) {
                return $settings[$key] ?? null;
            });

        return new WordCensorService($settingsRepo);
    }

    /** @test */
    public function it_censors_a_single_word()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "damn",
            'ralkage-word-censor.replacement' => '*',
        ]);

        $result = $service->censorHtml('This is a damn test');
        $this->assertEquals('This is a **** test', $result);
    }

    /** @test */
    public function it_censors_multiple_words()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "damn\ncrap",
            'ralkage-word-censor.replacement' => '*',
        ]);

        $result = $service->censorHtml('This is damn crap');
        $this->assertEquals('This is **** ****', $result);
    }

    /** @test */
    public function it_is_case_insensitive()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "damn",
            'ralkage-word-censor.replacement' => '*',
        ]);

        $result = $service->censorHtml('DAMN Damn damn');
        $this->assertEquals('**** **** ****', $result);
    }

    /** @test */
    public function it_uses_word_boundaries()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "ass",
            'ralkage-word-censor.replacement' => '*',
        ]);

        // Should NOT censor "assistant"
        $result = $service->censorHtml('The assistant helped');
        $this->assertEquals('The assistant helped', $result);

        // Should censor standalone "ass"
        $result = $service->censorHtml('What an ass');
        $this->assertEquals('What an ***', $result);
    }

    /** @test */
    public function it_preserves_html_tags()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "damn",
            'ralkage-word-censor.replacement' => '*',
        ]);

        $result = $service->censorHtml('<p>This is <strong>damn</strong> good</p>');
        $this->assertEquals('<p>This is <strong>****</strong> good</p>', $result);
    }

    /** @test */
    public function it_does_not_censor_inside_html_attributes()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "damn",
            'ralkage-word-censor.replacement' => '*',
        ]);

        $result = $service->censorHtml('<a href="https://damn.com">damn link</a>');
        $this->assertEquals('<a href="https://damn.com">**** link</a>', $result);
    }

    /** @test */
    public function it_uses_custom_replacement_character()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "damn",
            'ralkage-word-censor.replacement' => '#',
        ]);

        $result = $service->censorHtml('This is damn');
        $this->assertEquals('This is ####', $result);
    }

    /** @test */
    public function it_returns_original_when_no_word_list()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => '',
            'ralkage-word-censor.replacement' => '*',
        ]);

        $result = $service->censorHtml('Nothing to censor here');
        $this->assertEquals('Nothing to censor here', $result);
    }

    /** @test */
    public function it_handles_phrases_with_spaces()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "go away",
            'ralkage-word-censor.replacement' => '*',
        ]);

        $result = $service->censorHtml('Please go away now');
        $this->assertEquals('Please ******* now', $result);
    }

    /** @test */
    public function it_matches_longer_phrases_first()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "bad\nbad word",
            'ralkage-word-censor.replacement' => '*',
        ]);

        $result = $service->censorHtml('That is a bad word');
        $this->assertEquals('That is a ********', $result);
    }

    /** @test */
    public function it_defaults_to_asterisk_when_no_replacement_set()
    {
        $service = $this->createService([
            'ralkage-word-censor.word_list' => "test",
        ]);

        $result = $service->censorHtml('This is a test');
        $this->assertEquals('This is a ****', $result);
    }
}
