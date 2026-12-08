<?php

namespace Tests\Feature;

use App\Models\AboutPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AboutPageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_about_form_starts_with_the_official_defaults(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.about.edit'))
            ->assertOk()
            ->assertSee('Página Sobre', false)
            ->assertSee('Duas formas de contratar', false)
            ->assertSee('Cartões', false)
            ->assertSee('Serviços industriais terceirizados', false)
            ->assertSee('Fabricação sob medida', false)
            ->assertSee('data-crop-ratio="free"', false)
            ->assertSee('admin-image-crop-modal', false)
            ->assertSee('ARVIFOR. Experiência que transforma, precisão que constrói.', false)
            ->assertSee('Solicite um orçamento', false);
    }

    public function test_an_admin_can_save_about_content_shared_with_the_home(): void
    {
        Storage::fake('public');

        $payload = $this->validPayload([
            'seo_title' => 'Sobre a ARVIFOR editada',
            'hero_title' => 'Nossa história atualizada',
            'closing' => 'Assinatura editada da ARVIFOR.',
            'fronts_title' => 'Formas de contratar editadas',
            'fronts_kicker' => 'Sobre atualizado',
            'quote_button_label' => 'Pedir orçamento agora',
            'whatsapp_button_label' => 'Chamar no WhatsApp',
            'fronts_cards' => [
                [
                    'title' => 'Terceirização editada',
                    'text' => 'Texto editado do cartão de terceirização.',
                    'link_label' => 'Pedir terceirização',
                    'link_url' => '/contato',
                ],
                [
                    'title' => 'Sob medida editada',
                    'text' => 'Texto editado do cartão sob medida.',
                    'link_label' => 'Pedir sob medida',
                    'link_url' => '/contato',
                ],
            ],
        ]);

        $payload['hero_image_file'] = UploadedFile::fake()->image('hero-sobre.jpg', 1200, 800);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.about.update'), $payload)
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHas('success', 'Página Sobre atualizada.');

        $about = AboutPage::query()->first();

        $this->assertNotNull($about);
        $this->assertSame('Sobre a ARVIFOR editada', $about->seo_title);
        $this->assertSame('Nossa história atualizada', $about->hero_title);
        $this->assertSame('Formas de contratar editadas', $about->fronts_title);
        $this->assertSame('Terceirização editada', $about->frontCardList()[0]['title']);
        $this->assertTrue(str_starts_with((string) $about->hero_image, 'about/'));
        Storage::disk('public')->assertExists($about->hero_image);

        $this->get(route('site.about'))
            ->assertOk()
            ->assertSee('Sobre a ARVIFOR editada', false)
            ->assertSee('Nossa história atualizada', false)
            ->assertSee('Assinatura editada da ARVIFOR.', false)
            ->assertSee('Formas de contratar editadas', false)
            ->assertSee('Terceirização editada', false)
            ->assertSee('Sob medida editada', false)
            ->assertSee('Pedir orçamento agora', false)
            ->assertSee('Chamar no WhatsApp', false);

        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('Sobre atualizado', false)
            ->assertSee('Formas de contratar editadas', false)
            ->assertSee('Texto editado do cartão de terceirização.', false)
            ->assertSee('Pedir terceirização', false);
    }

    public function test_about_validation_rejects_incomplete_content(): void
    {
        $payload = $this->validPayload([
            'seo_title' => '',
            'fronts_title' => '',
        ]);
        $payload['paragraphs'] = [];
        $payload['fronts_cards'] = [
            [
                'title' => '',
                'text' => '',
                'link_label' => '',
                'link_url' => '',
            ],
        ];

        $this->actingAs(User::factory()->create())
            ->from(route('admin.about.edit'))
            ->put(route('admin.about.update'), $payload)
            ->assertRedirect(route('admin.about.edit'))
            ->assertSessionHasErrors([
                'seo_title' => 'Informe o título da página Sobre.',
                'fronts_title' => 'Informe o título das formas de contratar.',
                'paragraphs' => 'Informe ao menos um parágrafo.',
                'fronts_cards',
            ]);

        $this->assertDatabaseCount('about_pages', 0);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        $defaults = AboutPage::defaults();

        return array_replace_recursive([
            'seo_title' => $defaults['seo_title'],
            'seo_description' => $defaults['seo_description'],
            'hero_kicker' => $defaults['hero_kicker'],
            'hero_title' => $defaults['hero_title'],
            'hero_image' => $defaults['hero_image'],
            'body_image' => $defaults['body_image'],
            'body_image_alt' => $defaults['body_image_alt'],
            'paragraphs' => $defaults['paragraphs'],
            'closing' => $defaults['closing'],
            'quote_button_label' => $defaults['quote_button_label'],
            'whatsapp_button_label' => $defaults['whatsapp_button_label'],
            'fronts_kicker' => $defaults['fronts_kicker'],
            'fronts_title' => $defaults['fronts_title'],
            'fronts_image' => $defaults['fronts_image'],
            'fronts_image_alt' => $defaults['fronts_image_alt'],
            'fronts_cards' => $defaults['fronts_cards'],
        ], $overrides);
    }
}
