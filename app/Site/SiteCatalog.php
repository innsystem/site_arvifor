<?php

namespace App\Site;

final class SiteCatalog
{
    /**
     * Os cinco processos, na ordem da home.
     *
     * @return array<int, array{slug: string, name: string, title: string, description: string, image: string, width: int, height: int, alt: string, caption: string, summary: string, text: string}>
     */
    public static function services(): array
    {
        return [
            [
                'slug' => 'corte-a-laser',
                'name' => 'Corte a Laser',
                'title' => 'Corte a laser em chapas metálicas — ARVIFOR',
                'description' => 'Corte a laser de chapas metálicas com precisão, geometrias complexas, excelente acabamento e aproveitamento de material.',
                'image' => 'images/corte-a-laser.jpg',
                'width' => 1290,
                'height' => 860,
                'alt' => 'Cabeçote de corte a laser sobre chapa metálica, com faíscas e peças vazadas na mesa',
                'caption' => 'Cabeçote sobre chapa, com faíscas e peças vazadas na mesa.',
                'summary' => 'Corte de chapas com precisão, geometrias complexas e bom acabamento.',
                'text' => 'Tecnologia de alta precisão para o corte de chapas metálicas, permitindo a fabricação de peças com geometrias complexas, excelente acabamento e elevado padrão dimensional. Ideal para projetos que exigem agilidade, precisão e aproveitamento de material.',
            ],
            [
                'slug' => 'solda-a-laser',
                'name' => 'Solda a Laser',
                'title' => 'Solda a laser industrial — ARVIFOR',
                'description' => 'Solda a laser com precisão, excelente acabamento, baixa deformação térmica e resistência nos detalhes.',
                'image' => 'images/solda-a-laser.jpg',
                'width' => 1528,
                'height' => 860,
                'alt' => 'Operador com tocha manual unindo chapas de inox em ângulo',
                'caption' => 'Operador com tocha manual unindo chapas de inox em ângulo.',
                'summary' => 'União de metais com precisão, acabamento e baixa deformação térmica.',
                'text' => 'Processo de união de metais que proporciona soldas precisas, com excelente acabamento e baixa deformação térmica. Uma solução eficiente para aplicações que exigem qualidade visual, resistência e precisão nos detalhes.',
            ],
            [
                'slug' => 'corte-e-dobra',
                'name' => 'Corte e Dobra',
                'title' => 'Corte e dobra de chapas — ARVIFOR',
                'description' => 'Corte e dobra de chapas metálicas conforme as especificações do projeto, com medidas precisas e ângulos definidos.',
                'image' => 'images/corte-e-dobra.jpg',
                'width' => 1024,
                'height' => 1024,
                'alt' => 'Dobradeira CNC conformando uma chapa metálica',
                'caption' => 'Dobradeira CNC conformando uma chapa.',
                'summary' => 'Peças e estruturas na medida e no ângulo do projeto.',
                'text' => 'Processos fundamentais na transformação de chapas metálicas, realizados conforme as especificações de cada projeto. Permitem produzir peças, componentes e estruturas com medidas precisas, ângulos definidos e excelente padronização.',
            ],
            [
                'slug' => 'polimento',
                'name' => 'Polimento',
                'title' => 'Polimento de metais — ARVIFOR',
                'description' => 'Polimento de superfícies metálicas para melhor acabamento, uniformidade e aparência das peças.',
                'image' => 'images/polimento.jpg',
                'width' => 600,
                'height' => 600,
                'alt' => 'Politriz orbital sobre chapa de inox em bancada',
                'caption' => 'Politriz orbital sobre chapa de inox em bancada.',
                'summary' => 'Acabamento, uniformidade e aparência das superfícies metálicas.',
                'text' => 'Tratamento de superfícies metálicas para proporcionar melhor acabamento, uniformidade e aparência. O polimento contribui para a valorização das peças, atendendo às exigências estéticas e funcionais de diferentes aplicações industriais.',
            ],
            [
                'slug' => 'pintura-eletrostatica',
                'name' => 'Pintura Eletrostática',
                'title' => 'Pintura eletrostática industrial — ARVIFOR',
                'description' => 'Pintura eletrostática em pó, com acabamento uniforme, aderência e proteção das superfícies metálicas.',
                'image' => 'images/pintura-eletrostatica.jpg',
                'width' => 1000,
                'height' => 667,
                'alt' => 'Cabine de pintura a pó, com revestimento aplicado em peças suspensas',
                'caption' => 'Cabine de pintura a pó, revestimento aplicado em peças suspensas.',
                'summary' => 'Revestimento uniforme, proteção e durabilidade.',
                'text' => 'Aplicação de revestimento em pó por meio de processo eletrostático, proporcionando acabamento uniforme, excelente aderência e proteção das superfícies metálicas. Ideal para aumentar a durabilidade e a resistência das peças.',
            ],
        ];
    }

    /**
     * @return array{slug: string, name: string, title: string, description: string, image: string, width: int, height: int, alt: string, caption: string, summary: string, text: string}|null
     */
    public static function service(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    /**
     * @return array<int, array{slug: string, name: string, title: string, description: string, image: string, width: int, height: int, alt: string, intro: string, audience: string, link_services: bool, items: array<int, string>}>
     */
    public static function solutions(): array
    {
        return [
            [
                'slug' => 'terceirizacao-industrial',
                'name' => 'Serviços industriais terceirizados',
                'title' => 'Terceirização de serviços metalúrgicos — ARVIFOR',
                'description' => 'Terceirização de corte a laser, solda, corte e dobra, polimento e pintura eletrostática para ampliar a capacidade da indústria.',
                'image' => 'images/solda-a-laser.jpg',
                'width' => 1528,
                'height' => 860,
                'alt' => 'Referência de solda a laser em chapas de inox',
                'intro' => 'Para empresas que precisam ampliar a capacidade produtiva, otimizar processos ou terceirizar etapas específicas da fabricação.',
                'audience' => 'Empresas que precisam ampliar capacidade, otimizar uma etapa ou terceirizar parte da fabricação.',
                'link_services' => true,
                'items' => [],
            ],
            [
                'slug' => 'fabricacao-sob-medida',
                'name' => 'Fabricação sob medida',
                'title' => 'Fabricação de peças metálicas sob medida — ARVIFOR',
                'description' => 'Fabricação de peças, componentes e conjuntos metálicos conforme desenho técnico e necessidade de cada projeto.',
                'image' => 'images/corte-e-dobra.jpg',
                'width' => 1024,
                'height' => 1024,
                'alt' => 'Referência de dobra de chapa em prensa',
                'intro' => 'Para empresas que possuem projetos, desenhos técnicos ou necessidades específicas e procuram um parceiro para fabricar peças, componentes e conjuntos metálicos personalizados.',
                'audience' => 'Empresas com projetos, desenhos técnicos ou necessidades específicas de peças e conjuntos metálicos.',
                'link_services' => false,
                'items' => [
                    'Fabricação conforme desenho técnico',
                    'Desenvolvimento de peças sob medida',
                    'Transformação e acabamento de metais',
                    'Fabricação de componentes e conjuntos',
                ],
            ],
        ];
    }

    /**
     * @return array{slug: string, name: string, title: string, description: string, image: string, width: int, height: int, alt: string, intro: string, audience: string, link_services: bool, items: array<int, string>}|null
     */
    public static function solution(string $slug): ?array
    {
        foreach (self::solutions() as $solution) {
            if ($solution['slug'] === $slug) {
                return $solution;
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    public static function interestOptions(): array
    {
        $options = array_map(
            fn (array $service): string => $service['name'],
            self::services(),
        );

        foreach (self::solutions() as $solution) {
            $options[] = $solution['name'];
        }

        $options[] = 'Outro';

        return $options;
    }
}
