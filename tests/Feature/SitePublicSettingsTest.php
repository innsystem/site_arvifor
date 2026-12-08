<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePublicSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_site_uses_the_saved_general_settings(): void
    {
        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'title' => 'ARVIFOR Gestão',
            'keywords' => 'corte, dobra, usinagem',
            'description' => 'Descrição padrão do painel.',
            'head_scripts' => '<meta name="painel-head" content="ativo">',
            'body_scripts' => '<meta name="painel-body" content="ativo">',
            'phone' => '(11) 98888-1000',
            'contact_phone' => '(11) 97777-2000',
            'contact_email' => 'comercial@arvifor.com.br',
            'whatsapp' => '5511988881000',
            'address' => 'Rua das Chapas, 10 – Embu-Guaçu/SP',
            'business_hours' => 'Segunda a quinta, das 7h às 17h',
            'social_links' => [
                ['type' => 'instagram', 'url' => 'https://www.instagram.com/arvifor'],
                ['type' => 'tiktok', 'url' => 'https://www.tiktok.com/@arvifor'],
            ],
        ]);

        $home = $this->get('/');

        $home->assertOk();
        $home->assertSee('(11) 98888-1000', false);
        $home->assertSee('comercial@arvifor.com.br', false);
        $home->assertSee('Rua das Chapas, 10 – Embu-Guaçu/SP', false);
        $home->assertSee('Segunda a quinta, das 7h às 17h', false);
        $home->assertSee('wa.me/5511988881000', false);
        $home->assertSee('data-whatsapp="5511988881000"', false);
        $home->assertSee('https://www.instagram.com/arvifor', false);
        $home->assertSee('bi-instagram', false);
        $home->assertSee('https://www.tiktok.com/@arvifor', false);
        $home->assertSee('bi-tiktok', false);
        $home->assertSee('name="keywords" content="corte, dobra, usinagem"', false);
        $home->assertSee('<meta name="painel-head" content="ativo">', false);
        $home->assertSee('<meta name="painel-body" content="ativo">', false);
        $home->assertDontSee('wa.me/5511910473456', false);

        $contact = $this->get('/contato');

        $contact->assertOk();
        $contact->assertSee('(11) 97777-2000', false);
        $contact->assertSee('comercial@arvifor.com.br', false);
        $contact->assertSee('Segunda a quinta, das 7h às 17h', false);
        $contact->assertSee('Rua das Chapas, 10 – Embu-Guaçu/SP', false);
    }

    public function test_pages_keep_the_current_contacts_when_settings_were_not_saved(): void
    {
        $home = $this->get('/');

        $home->assertOk();
        $home->assertSee('(11) 9 1047-3456', false);
        $home->assertSee('contato@arvifor.com.br', false);
        $home->assertSee('wa.me/5511910473456', false);
        $home->assertSee('Segunda a sexta, das 8h às 18h', false);
        $home->assertSee('https://www.facebook.com/arviforindustrial', false);
    }
}
