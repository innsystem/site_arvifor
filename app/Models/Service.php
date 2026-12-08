<?php

namespace App\Models;

use App\ServiceStatus;
use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'slug',
    'sort_order',
    'seo_title',
    'seo_description',
    'image',
    'image_alt',
    'caption',
    'summary',
    'body',
    'icon',
    'status',
    'show_on_home',
    'image_width',
    'image_height',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'image_width' => 'integer',
            'image_height' => 'integer',
            'status' => ServiceStatus::class,
            'show_on_home' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Service>  $query
     * @return Builder<Service>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ServiceStatus::Published);
    }

    /**
     * @param  Builder<Service>  $query
     * @return Builder<Service>
     */
    public function scopeOnHome(Builder $query): Builder
    {
        return $query->where('show_on_home', true);
    }

    /**
     * @param  Builder<Service>  $query
     * @return Builder<Service>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function isPublished(): bool
    {
        return $this->status === ServiceStatus::Published;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function mediaUrl(?string $path = null): string
    {
        $path = trim((string) ($path ?? $this->image));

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

    /**
     * @return list<Service>
     */
    public static function publishedList(): array
    {
        if (self::query()->exists()) {
            return self::query()->published()->ordered()->get()->all();
        }

        return array_map(
            static fn (array $attributes): self => (new self)->forceFill($attributes),
            self::defaultRecords(),
        );
    }

    /**
     * Fotos da fileira "Nossos Projetos" na inicial.
     *
     * @return list<Service>
     */
    public static function homeProjects(): array
    {
        if (self::query()->exists()) {
            return self::query()->published()->onHome()->ordered()->get()->all();
        }

        return array_values(array_filter(
            self::publishedList(),
            static fn (self $service): bool => (bool) $service->show_on_home,
        ));
    }

    public static function publishedBySlug(string $slug): ?self
    {
        if (self::query()->exists()) {
            return self::query()->published()->where('slug', $slug)->first();
        }

        foreach (self::defaultRecords() as $attributes) {
            if ($attributes['slug'] === $slug) {
                return (new self)->forceFill($attributes);
            }
        }

        return null;
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    public static function iconOptions(): array
    {
        return [
            ['value' => 'bi-crosshair', 'label' => 'Mira'],
            ['value' => 'bi-lightning-charge', 'label' => 'Raio'],
            ['value' => 'bi-arrow-90deg-down', 'label' => 'Dobra'],
            ['value' => 'bi-stars', 'label' => 'Estrelas'],
            ['value' => 'bi-brush', 'label' => 'Pincel'],
            ['value' => 'bi-tools', 'label' => 'Ferramentas'],
            ['value' => 'bi-gear-wide-connected', 'label' => 'Engrenagens'],
        ];
    }

    public static function makeSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base !== '' ? $base : 'servico';
        $suffix = 2;

        while (
            self::query()
                ->when($ignoreId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function defaultRecords(): array
    {
        return [
            [
                'name' => 'Corte a Laser',
                'slug' => 'corte-a-laser',
                'sort_order' => 1,
                'seo_title' => 'Corte a laser em chapas metálicas — ARVIFOR',
                'seo_description' => 'Corte a laser de chapas metálicas com precisão, geometrias complexas, excelente acabamento e aproveitamento de material.',
                'image' => 'images/corte-a-laser.jpg',
                'image_alt' => 'Cabeçote de corte a laser sobre chapa metálica, com faíscas e peças vazadas na mesa',
                'caption' => 'Cabeçote sobre chapa, com faíscas e peças vazadas na mesa.',
                'summary' => 'Corte de chapas com precisão, geometrias complexas e bom acabamento.',
                'body' => 'Tecnologia de alta precisão para o corte de chapas metálicas, permitindo a fabricação de peças com geometrias complexas, excelente acabamento e elevado padrão dimensional. Ideal para projetos que exigem agilidade, precisão e aproveitamento de material.',
                'icon' => 'bi-crosshair',
                'status' => ServiceStatus::Published,
                'show_on_home' => true,
                'image_width' => 1290,
                'image_height' => 860,
            ],
            [
                'name' => 'Solda a Laser',
                'slug' => 'solda-a-laser',
                'sort_order' => 2,
                'seo_title' => 'Solda a laser industrial — ARVIFOR',
                'seo_description' => 'Solda a laser com precisão, excelente acabamento, baixa deformação térmica e resistência nos detalhes.',
                'image' => 'images/solda-a-laser.jpg',
                'image_alt' => 'Operador com tocha manual unindo chapas de inox em ângulo',
                'caption' => 'Operador com tocha manual unindo chapas de inox em ângulo.',
                'summary' => 'União de metais com precisão, acabamento e baixa deformação térmica.',
                'body' => 'Processo de união de metais que proporciona soldas precisas, com excelente acabamento e baixa deformação térmica. Uma solução eficiente para aplicações que exigem qualidade visual, resistência e precisão nos detalhes.',
                'icon' => 'bi-lightning-charge',
                'status' => ServiceStatus::Published,
                'show_on_home' => true,
                'image_width' => 1528,
                'image_height' => 860,
            ],
            [
                'name' => 'Corte e Dobra',
                'slug' => 'corte-e-dobra',
                'sort_order' => 3,
                'seo_title' => 'Corte e dobra de chapas — ARVIFOR',
                'seo_description' => 'Corte e dobra de chapas metálicas conforme as especificações do projeto, com medidas precisas e ângulos definidos.',
                'image' => 'images/corte-e-dobra.jpg',
                'image_alt' => 'Dobradeira CNC conformando uma chapa metálica',
                'caption' => 'Dobradeira CNC conformando uma chapa.',
                'summary' => 'Peças e estruturas na medida e no ângulo do projeto.',
                'body' => 'Processos fundamentais na transformação de chapas metálicas, realizados conforme as especificações de cada projeto. Permitem produzir peças, componentes e estruturas com medidas precisas, ângulos definidos e excelente padronização.',
                'icon' => 'bi-arrow-90deg-down',
                'status' => ServiceStatus::Published,
                'show_on_home' => true,
                'image_width' => 1024,
                'image_height' => 1024,
            ],
            [
                'name' => 'Polimento',
                'slug' => 'polimento',
                'sort_order' => 4,
                'seo_title' => 'Polimento de metais — ARVIFOR',
                'seo_description' => 'Polimento de superfícies metálicas para melhor acabamento, uniformidade e aparência das peças.',
                'image' => 'images/polimento.jpg',
                'image_alt' => 'Politriz orbital sobre chapa de inox em bancada',
                'caption' => 'Politriz orbital sobre chapa de inox em bancada.',
                'summary' => 'Acabamento, uniformidade e aparência das superfícies metálicas.',
                'body' => 'Tratamento de superfícies metálicas para proporcionar melhor acabamento, uniformidade e aparência. O polimento contribui para a valorização das peças, atendendo às exigências estéticas e funcionais de diferentes aplicações industriais.',
                'icon' => 'bi-stars',
                'status' => ServiceStatus::Published,
                'show_on_home' => true,
                'image_width' => 600,
                'image_height' => 600,
            ],
            [
                'name' => 'Pintura Eletrostática',
                'slug' => 'pintura-eletrostatica',
                'sort_order' => 5,
                'seo_title' => 'Pintura eletrostática industrial — ARVIFOR',
                'seo_description' => 'Pintura eletrostática em pó, com acabamento uniforme, aderência e proteção das superfícies metálicas.',
                'image' => 'images/pintura-eletrostatica.jpg',
                'image_alt' => 'Cabine de pintura a pó, com revestimento aplicado em peças suspensas',
                'caption' => 'Cabine de pintura a pó, revestimento aplicado em peças suspensas.',
                'summary' => 'Revestimento uniforme, proteção e durabilidade.',
                'body' => 'Aplicação de revestimento em pó por meio de processo eletrostático, proporcionando acabamento uniforme, excelente aderência e proteção das superfícies metálicas. Ideal para aumentar a durabilidade e a resistência das peças.',
                'icon' => 'bi-brush',
                'status' => ServiceStatus::Published,
                'show_on_home' => true,
                'image_width' => 1000,
                'image_height' => 667,
            ],
        ];
    }
}
