<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_about_page_uses_the_official_text(): void
    {
        $response = $this->get('/sobre');

        $response->assertOk();
        $response->assertSee('Sobre a ARVIFOR Industrial', false);
        $response->assertSee('nasce com o propósito', false);
        $response->assertSee('com uma nova marca', false);
        $response->assertSee('corte a laser, solda a laser, corte e dobra de chapas', false);
        $response->assertSee('qualidade em cada detalhe', false);
        $response->assertSee('ARVIFOR. Experiência que transforma, precisão que constrói.', false);
        $response->assertSee('Serviços industriais terceirizados', false);
        $response->assertSee('Fabricação sob medida', false);
        $response->assertSee('nav-link active', false);
    }

    public function test_the_home_menu_links_to_dedicated_pages(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('href="'.route('site.services').'"', false);
        $response->assertSee('href="'.route('site.about').'"', false);
        $response->assertSee('href="'.route('site.projects').'"', false);
        $response->assertSee('href="'.route('site.contact').'"', false);
        $response->assertSee('data-section="servicos"', false);
        $response->assertSee('data-section="sobre"', false);
        $response->assertSee('data-section="projetos"', false);
        $response->assertSee('data-section="contato"', false);
        $response->assertSee('data-section="diferenciais"', false);
    }

    public function test_the_service_list_shows_the_five_processes_in_order(): void
    {
        $response = $this->get('/servicos');

        $response->assertOk();
        $response->assertSeeInOrder([
            'Corte a Laser',
            'Solda a Laser',
            'Corte e Dobra',
            'Polimento',
            'Pintura Eletrostática',
        ], false);
        $response->assertSee('Serviços industriais terceirizados', false);
        $response->assertSee('Fabricação sob medida', false);
    }

    #[DataProvider('services')]
    public function test_each_service_page_shows_its_full_text(string $slug, string $title, string $fragment): void
    {
        $response = $this->get('/servicos/'.$slug);

        $response->assertOk();
        $response->assertSee($title, false);
        $response->assertSee($fragment, false);
        $response->assertSee('terceirização industrial', false);
        $response->assertSee('fabricação sob medida', false);
        $response->assertSee(route('site.about'), false);
    }

    public function test_an_unknown_service_stays_on_the_site_404(): void
    {
        $response = $this->get('/servicos/cliente-inexistente');

        $response->assertNotFound();
        $response->assertSee('Não encontramos esta página.', false);
        $response->assertDontSee('projetos realizados', false);
    }

    public function test_legacy_solution_urls_redirect_to_about(): void
    {
        $this->get('/solucoes/terceirizacao-industrial')
            ->assertRedirect('/sobre');

        $this->get('/solucoes/fabricacao-sob-medida')
            ->assertRedirect('/sobre');
    }

    public function test_the_projects_page_describes_references(): void
    {
        $response = $this->get('/projetos');

        $response->assertOk();
        $response->assertSee('Projetos', false);
        $response->assertSee('Imagens de referência dos processos.', false);
        $response->assertSee('Cabeçote sobre chapa, com faíscas e peças vazadas na mesa.', false);
        $response->assertSee('Cabine de pintura a pó, revestimento aplicado em peças suspensas.', false);
        $response->assertSee('data-lightbox', false);
        $response->assertDontSee('projetos realizados', false);
    }

    public function test_the_contact_page_prepares_a_whatsapp_message_without_storing_it(): void
    {
        $response = $this->get('/contato');

        $response->assertOk();
        $response->assertSee('Contato e orçamento — ARVIFOR', false);
        $response->assertSee('name="nome"', false);
        $response->assertSee('name="empresa"', false);
        $response->assertSee('name="telefone"', false);
        $response->assertSee('placeholder="(00) 00000-0000"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('type="email"', false);
        $response->assertSee('aria-required="true"', false);
        $response->assertSee('name="interesse"', false);
        $response->assertSee('name="mensagem"', false);
        $response->assertSee('Fabricação sob medida', false);
        $response->assertSee('Outro', false);
        $response->assertSee('data-orcamento', false);
        $response->assertSee('contato@arvifor.com.br', false);
        $response->assertSee('06912-000', false);
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function services(): array
    {
        return [
            'corte a laser' => ['corte-a-laser', 'Corte a laser em chapas metálicas — ARVIFOR', 'geometrias complexas'],
            'solda a laser' => ['solda-a-laser', 'Solda a laser industrial — ARVIFOR', 'baixa deformação térmica'],
            'corte e dobra' => ['corte-e-dobra', 'Corte e dobra de chapas — ARVIFOR', 'ângulos definidos'],
            'polimento' => ['polimento', 'Polimento de metais — ARVIFOR', 'exigências estéticas e funcionais'],
            'pintura eletrostática' => ['pintura-eletrostatica', 'Pintura eletrostática industrial — ARVIFOR', 'processo eletrostático'],
        ];
    }
}
