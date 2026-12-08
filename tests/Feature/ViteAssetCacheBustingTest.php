<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViteAssetCacheBustingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_site_versions_css_and_js_assets(): void
    {
        $html = $this->get(route('site.home'))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/custom_template[^"\']+\.css\?v=\d+/', $html);
        $this->assertMatchesRegularExpression('/custom_template[^"\']+\.js\?v=\d+/', $html);
    }

    public function test_the_admin_panel_versions_css_and_js_assets(): void
    {
        $html = $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/custom_template[^"\']+\.css\?v=\d+/', $html);
        $this->assertMatchesRegularExpression('/custom_template[^"\']+\.js\?v=\d+/', $html);
    }
}
