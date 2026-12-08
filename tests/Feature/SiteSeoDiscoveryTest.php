<?php

namespace Tests\Feature;

use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSeoDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_site_base_exposes_essential_indexing_meta_tags(): void
    {
        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('<meta name="robots"', false)
            ->assertSee('index, follow', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card"', false)
            ->assertSee('summary_large_image', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee(url('/sitemap.xml'), false)
            ->assertSee(url('/llms.txt'), false);
    }

    public function test_robots_txt_allows_indexing_and_points_to_the_sitemap(): void
    {
        $this->get(route('site.robots'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('User-agent: *', false)
            ->assertSee('Disallow: /admin', false)
            ->assertSee('User-agent: GPTBot', false)
            ->assertSee('User-agent: ClaudeBot', false)
            ->assertSee('Sitemap: '.url('/sitemap.xml'), false)
            ->assertSee(url('/llms.txt'), false);
    }

    public function test_the_sitemap_lists_the_main_public_pages(): void
    {
        $this->seed([ServiceSeeder::class]);

        $this->get(route('site.sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee(route('site.home'), false)
            ->assertSee(route('site.about'), false)
            ->assertSee(route('site.services'), false)
            ->assertSee(route('site.projects'), false)
            ->assertSee(route('site.contact'), false)
            ->assertSee('/servicos/corte-a-laser', false)
            ->assertDontSee('/solucoes/', false);
    }

    public function test_llms_txt_summarizes_the_site_for_assistants(): void
    {
        $this->seed([ServiceSeeder::class]);

        $this->get(route('site.llms'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# ARVIFOR Industrial', false)
            ->assertSee('## Serviços', false)
            ->assertSee('Corte a Laser', false)
            ->assertSee('## Formas de contratar', false)
            ->assertSee('Serviços industriais terceirizados', false)
            ->assertSee(url('/sitemap.xml'), false);
    }
}
