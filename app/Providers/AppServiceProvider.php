<?php

namespace App\Providers;

use App\Models\AboutPage;
use App\Models\ContactPage;
use App\Models\HomePage;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewContract;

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
        Vite::useStyleTagAttributes(fn (?string $src, string $url, ?array $chunk): array => $this->versionedViteAsset($url, $chunk, 'href'));

        Vite::useScriptTagAttributes(fn (?string $src, string $url, ?array $chunk): array => $this->versionedViteAsset($url, $chunk, 'src'));

        Vite::usePreloadTagAttributes(function (?string $src, string $url, ?array $chunk): array {
            $file = (string) ($chunk['file'] ?? '');

            if (str_ends_with($file, '.css')) {
                return $this->versionedViteAsset($url, $chunk, 'href');
            }

            if (str_ends_with($file, '.js')) {
                return $this->versionedViteAsset($url, $chunk, 'href');
            }

            return [];
        });

        View::composer(['site.*', 'components.site.*', 'errors::*'], function (ViewContract $view): void {
            $view->with('settings', SiteSetting::current());

            if (! $view->offsetExists('homePage')) {
                $view->with('homePage', HomePage::current());
            }

            if (! $view->offsetExists('about')) {
                $view->with('about', AboutPage::current());
            }

            if (! $view->offsetExists('services')) {
                $view->with('services', Service::publishedList());
            }

            if (! $view->offsetExists('solutionCards')) {
                $view->with('solutionCards', AboutPage::current()->frontCardList());
            }

            if (! $view->offsetExists('homeProjectServices')) {
                $view->with('homeProjectServices', Service::homeProjects());
            }

            if (! $view->offsetExists('contactPage')) {
                $view->with('contactPage', ContactPage::current());
            }
        });
    }

    /**
     * @param  array<string, mixed>|null  $chunk
     * @return array<string, string>
     */
    private function versionedViteAsset(string $url, ?array $chunk, string $attribute): array
    {
        if (is_file(public_path('hot')) || ! is_array($chunk) || ! isset($chunk['file'])) {
            return [];
        }

        $path = public_path('build/'.$chunk['file']);

        if (! is_file($path)) {
            return [];
        }

        $separator = str_contains($url, '?') ? '&' : '?';

        return [$attribute => $url.$separator.'v='.filemtime($path)];
    }
}
