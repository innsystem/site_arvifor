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
    'show_reference_notice',
    'reference_notice',
])]
class ProjectsPage extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'show_reference_notice' => 'boolean',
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
     *     hero_lead: string,
     *     show_reference_notice: bool,
     *     reference_notice: string
     * }
     */
    public static function defaults(): array
    {
        return [
            'seo_title' => 'Projetos e aplicações industriais — ARVIFOR',
            'seo_description' => 'Referências visuais de corte a laser, solda a laser, corte e dobra, polimento e pintura eletrostática.',
            'hero_kicker' => 'ARVIFOR INDUSTRIAL',
            'hero_title' => 'Projetos',
            'hero_lead' => 'Imagens de referência dos processos. As fotos da operação da ARVIFOR entram no lugar delas quando o cliente enviar.',
            'show_reference_notice' => true,
            'reference_notice' => 'Imagens de referência dos processos. As fotos da operação da ARVIFOR entram no lugar delas quando o cliente enviar.',
        ];
    }

    public function displayedReferenceNotice(): string
    {
        if (! $this->show_reference_notice) {
            return '';
        }

        return trim((string) ($this->reference_notice ?: self::defaults()['reference_notice']));
    }

    public function openingLead(): string
    {
        if ($this->show_reference_notice) {
            return $this->displayedReferenceNotice();
        }

        return trim((string) $this->hero_lead);
    }
}
