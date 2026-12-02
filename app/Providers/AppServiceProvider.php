<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::useStyleTagAttributes(fn (string $src, string $url, ?array $chunk): array => $this->versionedStylesheet($url, $chunk));

        Vite::usePreloadTagAttributes(function (string $src, string $url, array $chunk): array {
            if (! str_ends_with((string) ($chunk['file'] ?? ''), '.css')) {
                return [];
            }

            return $this->versionedStylesheet($url, $chunk);
        });
    }

    /**
     * @param  array<string, mixed>|null  $chunk
     * @return array<string, string>
     */
    private function versionedStylesheet(string $url, ?array $chunk): array
    {
        if (is_file(public_path('hot')) || ! is_array($chunk) || ! isset($chunk['file'])) {
            return [];
        }

        $path = public_path('build/'.$chunk['file']);

        if (! is_file($path)) {
            return [];
        }

        $separator = str_contains($url, '?') ? '&' : '?';

        return ['href' => $url.$separator.'v='.filemtime($path)];
    }
}
