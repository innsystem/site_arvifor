<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_settings_form_starts_with_the_site_defaults(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Configurações gerais', false)
            ->assertSee('ARVIFOR Industrial', false)
            ->assertSee('fa-brands fa-instagram', false)
            ->assertSee('https://www.instagram.com/arviforindustrial', false)
            ->assertSee('Adicionar rede', false);
    }

    public function test_an_admin_can_save_the_general_settings(): void
    {
        $this->actingAs(User::factory()->create())
            ->put(route('admin.settings.update'), [
                'title' => 'ARVIFOR Industrial',
                'keywords' => 'corte a laser, usinagem',
                'description' => 'Fabricação de peças metálicas.',
                'head_scripts' => '<script>alert(1)</script>',
                'body_scripts' => '<script>console.log(1)</script>',
                'phone' => '(11) 9 1047-3456',
                'address' => 'Embu-Guaçu/SP',
                'business_hours' => 'Segunda a sexta, das 8h às 18h',
                'contact_email' => 'contato@arvifor.com.br',
                'contact_phone' => '(11) 98888-7766',
                'whatsapp' => '5511910473456',
                'social_links' => [
                    ['type' => '', 'url' => ''],
                    ['type' => 'instagram', 'url' => 'https://instagram.com/arvifor'],
                ],
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('success', 'Configurações salvas.');

        $setting = SiteSetting::query()->first();

        $this->assertNotNull($setting);
        $this->assertSame('ARVIFOR Industrial', $setting->title);
        $this->assertSame('corte a laser, usinagem', $setting->keywords);
        $this->assertSame('Fabricação de peças metálicas.', $setting->description);
        $this->assertSame('<script>alert(1)</script>', $setting->head_scripts);
        $this->assertSame('(11) 98888-7766', $setting->contact_phone);
        $this->assertSame('5511910473456', $setting->whatsapp);
        $this->assertSame([
            ['type' => 'instagram', 'url' => 'https://instagram.com/arvifor'],
        ], $setting->social_links);
    }

    public function test_saved_scripts_are_escaped_when_shown_again(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'title' => 'ARVIFOR Industrial',
            'head_scripts' => '<script>alert(1)</script>',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_settings_reject_invalid_contact_and_social_data(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'title' => '',
                'contact_email' => 'invalido',
                'whatsapp' => 'abc',
                'social_links' => [
                    ['type' => 'orkut', 'url' => 'nao-e-url'],
                ],
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors([
                'title' => 'Informe o título do site.',
                'contact_email' => 'Informe um e-mail de contato válido.',
                'whatsapp' => 'Informe o WhatsApp apenas com números, incluindo o DDI.',
                'social_links.0.type' => 'Selecione uma rede social válida.',
                'social_links.0.url' => 'Informe uma URL válida para a rede social.',
            ]);

        $this->assertDatabaseCount('site_settings', 0);
    }
}
