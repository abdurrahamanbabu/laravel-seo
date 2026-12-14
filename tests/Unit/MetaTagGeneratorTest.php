<?php

declare(strict_types=1);

namespace Abdurrahaman\LaravelSeo\Tests\Unit;

use Abdurrahaman\LaravelSeo\DTOs\SeoData;
use Abdurrahaman\LaravelSeo\Services\MetaTagGenerator;
use Abdurrahaman\LaravelSeo\Tests\TestCase;

class MetaTagGeneratorTest extends TestCase
{
    private MetaTagGenerator $generator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->generator = new MetaTagGenerator();
    }

    public function test_builds_title_with_template(): void
    {
        $data = new SeoData(title: 'About Us');
        $title = $this->generator->buildTitle($data);

        $this->assertStringContainsString('About Us', $title);
        $this->assertStringContainsString('Test Site', $title);
    }

    public function test_generates_meta_description(): void
    {
        $data = new SeoData(
            title: 'Test',
            description: 'A great meta description for testing purposes.'
        );

        $html = $this->generator->generate($data);

        $this->assertStringContainsString('name="description"', $html);
        $this->assertStringContainsString('A great meta description', $html);
    }

    public function test_generates_keywords_meta_from_focus_and_additional_keywords_when_enabled(): void
    {
        config(['laravel-seo.output_keywords_meta' => true]);
        $data = new SeoData(
            focusKeyword: 'laravel',
            keywords: ['seo', 'laravel']
        );

        $html = $this->generator->generate($data);

        $this->assertStringContainsString('<meta name="keywords" content="laravel, seo">', $html);
    }

    public function test_does_not_generate_keywords_meta_when_disabled(): void
    {
        config(['laravel-seo.output_keywords_meta' => false]);
        $data = new SeoData(focusKeyword: 'laravel', keywords: ['seo']);

        $html = $this->generator->generate($data);

        $this->assertStringNotContainsString('name="keywords"', $html);
    }

    public function test_generates_robots_meta(): void
    {
        $data = new SeoData(robotsIndex: false, robotsFollow: true);
        $html = $this->generator->generate($data);

        $this->assertStringContainsString('noindex', $html);
        $this->assertStringContainsString('follow', $html);
    }

    public function test_generates_canonical(): void
    {
        $data = new SeoData(canonicalUrl: 'https://example.com/about');
        $html = $this->generator->generate($data);

        $this->assertStringContainsString('rel="canonical"', $html);
        $this->assertStringContainsString('https://example.com/about', $html);
    }
}
