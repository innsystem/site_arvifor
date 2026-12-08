<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_renders_the_site_shell(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Ir para o conteúdo', false);
        $response->assertSee('rel="preload"', false);
        $response->assertSee('loading="lazy"', false);
        $response->assertDontSee('aria-label="Buscar"', false);
        $response->assertSee('Solicitar Orçamento', false);
        $response->assertSee('contato@arvifor.com.br', false);
        $response->assertSee('(11) 9 1047-3456', false);
        $response->assertSee('ARVIFOR INDUSTRIAL LTDA', false);
        $response->assertSee('id="conteudo"', false);
        $response->assertDontSee('Site em Construção', false);
        $response->assertSee('Fabricação de peças metálicas, do corte ao acabamento', false);
        $response->assertSee('Envie o desenho da sua peça e informe as etapas que deseja cotar.', false);
        $response->assertSee('Conheça nossos serviços', false);
        $response->assertSee('images/corte-a-laser.jpg', false);
        $response->assertSee('Da matéria-prima à peça pronta', false);
        $response->assertDontSee('Processos modernos e equipe qualificada para atender às mais diversas demandas da indústria.', false);
        $response->assertSee('Corte a Laser', false);
        $response->assertSee('Solda a Laser', false);
        $response->assertSee('Corte e Dobra', false);
        $response->assertSee('Polimento', false);
        $response->assertSee('Pintura Eletrostática', false);
        $response->assertSee('id="servicos"', false);
        $response->assertSee('Duas formas de contratar', false);
        $response->assertSee('Serviços industriais terceirizados', false);
        $response->assertSee('Fabricação sob medida', false);
        $response->assertDontSee('caldeiraria', false);
        $response->assertSee('id="diferenciais"', false);
        $response->assertSee('Precisão nos processos', false);
        $response->assertSee('Experiência no setor', false);
        $response->assertSee('Soluções industriais', false);
        $response->assertSee('Compromisso com o cliente', false);
        $response->assertSee('id="projetos"', false);
        $response->assertSee('Qualidade em cada detalhe', false);
        $response->assertSee('Nossos Projetos', false);
        $response->assertSee('Ver projetos', false);
        $response->assertDontSee('projetos realizados', false);
        $response->assertSee('Vamos transformar seu projeto em realidade?', false);
        $response->assertSee('Entre em contato e solicite um orçamento sem compromisso.', false);
        $response->assertSee('Falar pelo WhatsApp', false);
        $response->assertSee('id="orcamento-home-titulo"', false);
        $response->assertSee('id="orcamento-home-nome"', false);
        $response->assertSee('name="mensagem"', false);
        $response->assertSee('Enviar por e-mail', false);
        $response->assertSee('Abrir no WhatsApp', false);
        $response->assertSee('action="'.route('site.quote').'"', false);
        $response->assertSee('data-orcamento', false);
        $response->assertDontSee('Preferir o formulário', false);
        $response->assertSee('wa.me/5511910473456', false);
        $response->assertDontSee('Seu projeto merece precisão e qualidade.', false);
    }

    public function test_a_missing_page_stays_inside_the_site(): void
    {
        $response = $this->get('/endereco-inexistente');

        $response->assertNotFound();
        $response->assertSee('Não encontramos esta página.', false);
        $response->assertSee('Voltar ao início', false);
        $response->assertSee('Falar pelo WhatsApp', false);
        $response->assertSee('id="conteudo"', false);
    }
}
