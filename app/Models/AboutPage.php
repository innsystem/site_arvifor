<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'seo_title',
    'seo_description',
    'hero_kicker',
    'hero_title',
    'hero_image',
    'body_image',
    'body_image_alt',
    'paragraphs',
    'closing',
    'quote_button_label',
    'whatsapp_button_label',
    'fronts_kicker',
    'fronts_title',
    'fronts_image',
    'fronts_image_alt',
    'fronts_cards',
])]
class AboutPage extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'paragraphs' => 'array',
            'fronts_cards' => 'array',
        ];
    }

    public static function current(): self
    {
        return once(function (): self {
            $page = self::query()->first();

            if ($page instanceof self) {
                return $page;
            }

            return (new self)->forceFill(self::defaults());
        });
    }

    /**
     * @return array{
     *     seo_title: string,
     *     seo_description: string,
     *     hero_kicker: string,
     *     hero_title: string,
     *     hero_image: string,
     *     body_image: string,
     *     body_image_alt: string,
     *     paragraphs: list<string>,
     *     closing: string,
     *     quote_button_label: string,
     *     whatsapp_button_label: string,
     *     fronts_kicker: string,
     *     fronts_title: string,
     *     fronts_image: string,
     *     fronts_image_alt: string,
     *     fronts_cards: list<array{title: string, text: string, link_label: string, link_url: string}>
     * }
     */
    public static function defaults(): array
    {
        return [
            'seo_title' => 'Sobre a ARVIFOR Industrial',
            'seo_description' => 'A ARVIFOR INDUSTRIAL nasce com o propósito de oferecer soluções em usinagem e transformação de metais, unindo conhecimento técnico, experiência de mercado e compromisso com a qualidade.',
            'hero_kicker' => 'ARVIFOR INDUSTRIAL',
            'hero_title' => 'Sobre a ARVIFOR',
            'hero_image' => 'images/corte-e-dobra.jpg',
            'body_image' => 'images/corte-e-dobra.jpg',
            'body_image_alt' => 'Referência de dobra de chapa em prensa industrial',
            'paragraphs' => [
                'A ARVIFOR INDUSTRIAL nasce com o propósito de oferecer soluções em usinagem e transformação de metais, unindo conhecimento técnico, experiência de mercado e compromisso com a qualidade.',
                'Nossa história é construída a partir de anos de experiência no setor industrial, acompanhando processos, desenvolvendo soluções e entendendo as necessidades de cada projeto. Agora, com uma nova marca, iniciamos uma trajetória própria, trazendo essa bagagem para oferecer serviços com precisão, eficiência e responsabilidade.',
                'Atuamos com corte a laser, solda a laser, corte e dobra de chapas, polimento e pintura eletrostática, atendendo às diferentes demandas da indústria e oferecendo soluções que valorizam cada etapa do processo produtivo.',
                'Nosso compromisso é entregar qualidade em cada detalhe, respeitando as especificações técnicas, os prazos e as necessidades de nossos clientes.',
            ],
            'closing' => 'ARVIFOR. Experiência que transforma, precisão que constrói.',
            'quote_button_label' => 'Solicite um orçamento',
            'whatsapp_button_label' => 'Falar pelo WhatsApp',
            'fronts_kicker' => 'Sobre a ARVIFOR',
            'fronts_title' => 'Duas formas de contratar',
            'fronts_image' => 'images/corte-e-dobra.jpg',
            'fronts_image_alt' => 'Chapa metálica sendo dobrada em prensa industrial',
            'fronts_cards' => self::defaultFrontCards(),
        ];
    }

    /**
     * @return list<array{title: string, text: string, link_label: string, link_url: string}>
     */
    public static function defaultFrontCards(): array
    {
        return [
            [
                'title' => 'Serviços industriais terceirizados',
                'text' => 'Para empresas que precisam ampliar a capacidade produtiva, otimizar processos ou terceirizar etapas específicas da fabricação.',
                'link_label' => 'Solicitar orçamento',
                'link_url' => '/contato',
            ],
            [
                'title' => 'Fabricação sob medida',
                'text' => 'Para empresas que possuem projetos, desenhos técnicos ou necessidades específicas e procuram um parceiro para fabricar peças, componentes e conjuntos metálicos personalizados.',
                'link_label' => 'Solicitar orçamento',
                'link_url' => '/contato',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public function paragraphList(): array
    {
        $defaults = self::defaults()['paragraphs'];
        $paragraphs = array_values(array_filter(
            array_map(
                static fn (mixed $paragraph): string => trim((string) $paragraph),
                $this->paragraphs ?? $defaults,
            ),
            static fn (string $paragraph): bool => $paragraph !== '',
        ));

        return $paragraphs !== [] ? $paragraphs : $defaults;
    }

    /**
     * @return list<array{title: string, text: string, link_label: string, link_url: string}>
     */
    public function frontCardList(): array
    {
        $defaults = self::defaultFrontCards();
        $cards = is_array($this->fronts_cards) ? $this->fronts_cards : $defaults;

        $normalized = [];

        foreach (array_values($cards) as $index => $card) {
            if (! is_array($card)) {
                continue;
            }

            $fallback = $defaults[$index] ?? $defaults[0];
            $title = trim((string) ($card['title'] ?? ''));
            $text = trim((string) ($card['text'] ?? ''));
            $linkLabel = trim((string) ($card['link_label'] ?? ''));
            $linkUrl = trim((string) ($card['link_url'] ?? ''));

            if ($title === '' && $text === '') {
                continue;
            }

            $normalized[] = [
                'title' => $title !== '' ? $title : $fallback['title'],
                'text' => $text !== '' ? $text : $fallback['text'],
                'link_label' => $linkLabel !== '' ? $linkLabel : $fallback['link_label'],
                'link_url' => $linkUrl !== '' ? $linkUrl : $fallback['link_url'],
            ];
        }

        return $normalized !== [] ? $normalized : $defaults;
    }

    public function mediaUrl(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'about/')) {
            return Storage::disk('public')->url($path);
        }

        return asset($path);
    }
}
