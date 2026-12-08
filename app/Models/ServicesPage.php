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
    'hero_lead',
    'hero_image',
    'fronts_title',
    'fronts_lead',
])]
class ServicesPage extends Model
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
     *     hero_image: string,
     *     fronts_title: string,
     *     fronts_lead: string
     * }
     */
    public static function defaults(): array
    {
        return [
            'seo_title' => 'Serviços de transformação de metais — ARVIFOR',
            'seo_description' => 'Corte a laser, solda a laser, corte e dobra, polimento e pintura eletrostática para a indústria.',
            'hero_kicker' => 'ARVIFOR INDUSTRIAL',
            'hero_title' => 'Nossos serviços',
            'hero_lead' => 'Processos modernos e equipe qualificada para atender às mais diversas demandas da indústria.',
            'hero_image' => 'images/corte-a-laser.jpg',
            'fronts_title' => 'Duas formas de contratar',
            'fronts_lead' => 'Trabalhamos com corte a laser, solda a laser, corte e dobra, polimento e pintura eletrostática, oferecendo soluções tanto para serviços terceirizados quanto para projetos completos de fabricação.',
        ];
    }

    public function mediaUrl(?string $path = null): string
    {
        $path = trim((string) ($path ?? $this->hero_image));

        if ($path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'services/')) {
            return Storage::disk('public')->url($path);
        }

        return asset($path);
    }
}
