<?php

namespace App\Site;

use App\Models\Service;
use Illuminate\Support\Carbon;

final class SitemapBuilder
{
    /**
     * @return list<array{loc: string, lastmod: string, changefreq: string, priority: string}>
     */
    public function entries(): array
    {
        $now = now();

        $entries = [
            $this->entry(route('site.home'), $now, 'weekly', '1.0'),
            $this->entry(route('site.about'), $now, 'monthly', '0.8'),
            $this->entry(route('site.services'), $now, 'weekly', '0.9'),
            $this->entry(route('site.projects'), $now, 'weekly', '0.8'),
            $this->entry(route('site.contact'), $now, 'monthly', '0.7'),
        ];

        foreach (Service::publishedList() as $service) {
            $entries[] = $this->entry(
                route('site.service', $service),
                $this->timestamp($service->updated_at, $now),
                'monthly',
                '0.8',
            );
        }

        return $entries;
    }

    /**
     * @return array{loc: string, lastmod: string, changefreq: string, priority: string}
     */
    private function entry(string $loc, Carbon $lastmod, string $changefreq, string $priority): array
    {
        return [
            'loc' => $loc,
            'lastmod' => $lastmod->toAtomString(),
            'changefreq' => $changefreq,
            'priority' => $priority,
        ];
    }

    private function timestamp(mixed $value, Carbon $fallback): Carbon
    {
        if ($value instanceof Carbon) {
            return $value;
        }

        return $fallback;
    }
}
