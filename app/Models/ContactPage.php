<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'seo_title',
    'seo_description',
    'hero_kicker',
    'hero_title',
    'hero_lead',
    'home_kicker',
    'home_title',
    'home_lead',
])]
class ContactPage extends Model
{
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
     *     hero_lead: string,
     *     home_kicker: string,
     *     home_title: string,
     *     home_lead: string
     * }
     */
    public static function defaults(): array
    {
        return [
            'seo_title' => 'Contato e orçamento — ARVIFOR',
            'seo_description' => 'Fale com a ARVIFOR Industrial pelo WhatsApp, telefone ou e-mail e solicite um orçamento.',
            'hero_kicker' => 'ARVIFOR INDUSTRIAL',
            'hero_title' => 'Contato e orçamento',
            'hero_lead' => 'Descreva a peça, o material e as etapas que deseja cotar. Envie por e-mail ou fale conosco pelo WhatsApp.',
            'home_kicker' => 'Orçamento',
            'home_title' => 'Conte o que o projeto precisa',
            'home_lead' => 'Descreva a peça, o material e as etapas. Envie por e-mail ou fale conosco pelo WhatsApp.',
        ];
    }
}
