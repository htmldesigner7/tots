<?php

namespace Tests\Feature;

use Tests\TestCase;

class SiteUrlTest extends TestCase
{
    public function test_local_app_url_is_replaced_by_the_real_domain_in_seo_tags(): void
    {
        config(['app.url' => 'http://localhost/ananya-tots-laravel/public']);

        $html = $this->get('https://www.example-live.org/')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="https://www.example-live.org/">', $html);
        $this->assertStringContainsString('<meta property="og:url" content="https://www.example-live.org/">', $html);
        $this->assertStringContainsString('<meta property="og:image" content="https://www.example-live.org/assets/img/og-image.jpg">', $html);
        $this->assertStringNotContainsString('localhost', $html);
    }

    public function test_configured_real_url_is_kept(): void
    {
        config(['app.url' => 'https://www.ananyatots.com']);

        $html = $this->get('https://other-host.test/about')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="https://www.ananyatots.com/about">', $html);
    }
}
