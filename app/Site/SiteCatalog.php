<?php

namespace App\Site;

use App\Models\AboutPage;
use App\Models\Service;

final class SiteCatalog
{
    /**
     * @return list<Service>
     */
    public static function services(): array
    {
        return Service::publishedList();
    }

    public static function service(string $slug): ?Service
    {
        return Service::publishedBySlug($slug);
    }

    /**
     * @return array<int, string>
     */
    public static function interestOptions(): array
    {
        $options = array_map(
            static fn (Service $service): string => $service->name,
            self::services(),
        );

        foreach (AboutPage::current()->frontCardList() as $card) {
            $options[] = $card['title'];
        }

        $options[] = 'Outro';

        return $options;
    }
}
