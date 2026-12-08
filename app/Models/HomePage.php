<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'hero_kicker',
    'hero_title',
    'hero_button_label',
    'hero_button_url',
    'hero_image',
])]
class HomePage extends Model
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
     *     hero_kicker: string,
     *     hero_title: string,
     *     hero_button_label: string,
     *     hero_button_url: string,
     *     hero_image: string
     * }
     */
    public static function defaults(): array
    {
        return [
            'hero_kicker' => 'ARVIFOR INDUSTRIAL',
            'hero_title' => 'Fabricação de peças metálicas, do corte ao acabamento',
            'hero_button_label' => 'Conheça nossos serviços',
            'hero_button_url' => '#servicos',
            'hero_image' => 'images/slider_1.png',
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

        if (str_starts_with($path, 'home/')) {
            return Storage::disk('public')->url($path);
        }

        return asset($path);
    }
}
