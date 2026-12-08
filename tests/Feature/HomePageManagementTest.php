<?php

namespace Tests\Feature;

use App\Models\HomePage;
use App\Models\User;
use Database\Seeders\HomePageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomePageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_hero_uses_default_opening_copy(): void
    {
        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('ARVIFOR INDUSTRIAL', false)
            ->assertSee('Fabricação de peças metálicas, do corte ao acabamento', false)
            ->assertSee('Conheça nossos serviços', false)
            ->assertSee('images/slider_1.png', false)
            ->assertSee('rel="preload"', false);
    }

    public function test_the_home_form_exposes_the_16_by_9_cropper(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.home.edit'))
            ->assertOk()
            ->assertSee('data-crop-ratio="16:9"', false)
            ->assertSee('data-crop-width="1920"', false)
            ->assertSee('data-crop-height="1080"', false)
            ->assertSee('admin-image-crop-modal', false);
    }

    public function test_an_admin_can_update_the_home_hero(): void
    {
        Storage::fake('public');
        $this->seed(HomePageSeeder::class);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.home.update'), [
                'hero_kicker' => 'ABERTURA EDITADA',
                'hero_title' => 'Título editado da faixa inicial',
                'hero_button_label' => 'Ver serviços editados',
                'hero_button_url' => '#servicos',
                'hero_image' => 'images/slider_1.png',
                'hero_image_file' => UploadedFile::fake()->image('hero.png', 1600, 900),
            ])
            ->assertRedirect(route('admin.home.edit'))
            ->assertSessionHas('success', 'Abertura da inicial atualizada.');

        $page = HomePage::query()->first();

        $this->assertSame('ABERTURA EDITADA', $page?->hero_kicker);
        $this->assertSame('Título editado da faixa inicial', $page?->hero_title);
        $this->assertNotNull($page?->hero_image);
        Storage::disk('public')->assertExists((string) $page?->hero_image);

        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('ABERTURA EDITADA', false)
            ->assertSee('Título editado da faixa inicial', false)
            ->assertSee('Ver serviços editados', false)
            ->assertSee($page->hero_image, false);
    }
}
