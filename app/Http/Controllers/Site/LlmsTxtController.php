<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Response;

class LlmsTxtController extends Controller
{
    public function __invoke(): Response
    {
        $settings = SiteSetting::current();
        $title = trim((string) $settings->title) ?: 'ARVIFOR Industrial';
        $description = trim((string) $settings->description);

        $lines = [
            '# '.$title,
            '',
            '> '.$description,
            '',
            'Site institucional da ARVIFOR Industrial, especializada em transformação de metais e fabricação industrial.',
            '',
            '## Páginas principais',
            '',
            '- [Início]('.route('site.home').'): visão geral da empresa e formulário de orçamento',
            '- [Sobre]('.route('site.about').'): história, posicionamento e formas de contratar',
            '- [Serviços]('.route('site.services').'): lista dos processos industriais',
            '- [Projetos]('.route('site.projects').'): galeria visual dos processos',
            '- [Contato]('.route('site.contact').'): canais e solicitação de orçamento',
            '',
            '## Serviços',
            '',
        ];

        foreach (Service::publishedList() as $service) {
            $lines[] = '- ['.$service->name.']('.route('site.service', $service).'): '.$service->summary;
        }

        $lines[] = '';
        $lines[] = '## Formas de contratar';
        $lines[] = '';

        foreach (AboutPage::current()->frontCardList() as $card) {
            $lines[] = '- ['.$card['title'].']('.route('site.about').'): '.$card['text'];
        }

        $lines[] = '';
        $lines[] = '## Contato';
        $lines[] = '';

        if ($settings->displayedContactPhone() !== '') {
            $lines[] = '- Telefone: '.$settings->displayedContactPhone();
        }

        if (filled($settings->contact_email)) {
            $lines[] = '- E-mail: '.$settings->contact_email;
        }

        if (filled($settings->address)) {
            $lines[] = '- Endereço: '.$settings->address;
        }

        $lines[] = '- Sitemap: '.url('/sitemap.xml');
        $lines[] = '';

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
