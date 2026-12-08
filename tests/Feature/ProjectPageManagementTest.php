<?php

namespace Tests\Feature;

use App\Models\ProjectsPage;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ProjectPageSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPageManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_projects_page_uses_published_services(): void
    {
        $this->seed([ServiceSeeder::class, ProjectPageSeeder::class]);

        $this->get(route('site.projects'))
            ->assertOk()
            ->assertSee('Projetos', false)
            ->assertSee('Imagens de referência dos processos.', false)
            ->assertSee('Cabeçote sobre chapa, com faíscas e peças vazadas na mesa.', false)
            ->assertSee('Cabine de pintura a pó, revestimento aplicado em peças suspensas.', false)
            ->assertSee('data-lightbox', false)
            ->assertSee('/servicos/corte-a-laser', false);
    }

    public function test_the_old_processos_url_redirects_to_projetos(): void
    {
        $this->get('/processos')->assertRedirect('/projetos');
    }

    public function test_an_admin_can_update_projects_copy_and_hide_the_reference_notice(): void
    {
        $this->seed([ServiceSeeder::class, ProjectPageSeeder::class]);

        $this->actingAs(User::factory()->create())
            ->put(route('admin.projects.update'), [
                'seo_title' => 'Projetos industriais — ARVIFOR',
                'seo_description' => 'Fotos dos projetos da ARVIFOR.',
                'hero_kicker' => 'ARVIFOR INDUSTRIAL',
                'hero_title' => 'Nossa operação',
                'hero_lead' => 'Fotos reais da operação industrial.',
                'show_reference_notice' => '0',
                'reference_notice' => 'Aviso antigo de referência.',
            ])
            ->assertRedirect(route('admin.projects.edit'))
            ->assertSessionHas('success', 'Página de projetos atualizada.');

        $page = ProjectsPage::query()->first();

        $this->assertFalse((bool) $page?->show_reference_notice);
        $this->assertSame('Fotos reais da operação industrial.', $page?->hero_lead);

        $this->get(route('site.projects'))
            ->assertOk()
            ->assertSee('Projetos industriais — ARVIFOR', false)
            ->assertSee('Nossa operação', false)
            ->assertSee('Fotos reais da operação industrial.', false)
            ->assertDontSee('Aviso antigo de referência.', false)
            ->assertDontSee('Imagens de referência dos processos.', false);
    }

    public function test_home_file_shows_only_services_marked_for_home(): void
    {
        $this->seed(ServiceSeeder::class);

        $hidden = Service::query()->where('slug', 'polimento')->firstOrFail();
        $hidden->update(['show_on_home' => false]);

        $home = $this->get(route('site.home'))->assertOk();
        $worksMarkup = str($home->getContent())->after('works-grid')->before('cta-home')->toString();

        $this->assertStringContainsString('images/corte-a-laser.jpg', $worksMarkup);
        $this->assertStringContainsString('images/pintura-eletrostatica.jpg', $worksMarkup);
        $this->assertStringNotContainsString('images/polimento.jpg', $worksMarkup);
        $home->assertSee('Nossos Projetos', false)
            ->assertSee('Ver projetos', false)
            ->assertSee(route('site.projects'), false);

        $this->get(route('site.projects'))
            ->assertOk()
            ->assertSee('images/polimento.jpg', false)
            ->assertSee('Polimento', false);
    }
}
