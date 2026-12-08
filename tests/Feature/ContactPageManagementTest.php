<?php

namespace Tests\Feature;

use App\Models\ContactPage;
use App\Models\User;
use Database\Seeders\ContactPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_contact_page_shows_settings_and_the_shared_form(): void
    {
        $this->seed(ContactPageSeeder::class);

        $this->get(route('site.contact'))
            ->assertOk()
            ->assertSee('Contato e orçamento — ARVIFOR', false)
            ->assertSee('Descreva a peça, o material e as etapas que deseja cotar.', false)
            ->assertSee('contato@arvifor.com.br', false)
            ->assertSee('06912-000', false)
            ->assertSee('data-orcamento', false)
            ->assertSee('name="interesse"', false);
    }

    public function test_an_admin_can_update_contact_and_home_quote_texts(): void
    {
        $this->seed(ContactPageSeeder::class);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.contact.update'), [
                'seo_title' => 'Fale com a ARVIFOR — Contato',
                'seo_description' => 'Canais e orçamento da ARVIFOR.',
                'hero_kicker' => 'ATENDIMENTO',
                'hero_title' => 'Fale conosco',
                'hero_lead' => 'Texto de apoio editado da página contato.',
                'home_kicker' => 'Pedido',
                'home_title' => 'Título editado do orçamento na home',
                'home_lead' => 'Texto editado do bloco de orçamento na inicial.',
            ])
            ->assertRedirect(route('admin.contact.edit'))
            ->assertSessionHas('success', 'Textos de contato atualizados.');

        $page = ContactPage::query()->first();

        $this->assertSame('Fale conosco', $page?->hero_title);
        $this->assertSame('Título editado do orçamento na home', $page?->home_title);

        $this->get(route('site.contact'))
            ->assertOk()
            ->assertSee('Fale com a ARVIFOR — Contato', false)
            ->assertSee('Fale conosco', false)
            ->assertSee('Texto de apoio editado da página contato.', false);

        $this->get(route('site.home'))
            ->assertOk()
            ->assertSee('Pedido', false)
            ->assertSee('Título editado do orçamento na home', false)
            ->assertSee('Texto editado do bloco de orçamento na inicial.', false)
            ->assertSee('id="orcamento-home-titulo"', false)
            ->assertSee('data-orcamento', false);
    }
}
