<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAboutPageRequest;
use App\Models\AboutPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    public function edit(): View
    {
        $about = AboutPage::query()->first() ?? new AboutPage(AboutPage::defaults());

        return view('admin.about.edit', [
            'about' => $about,
        ]);
    }

    public function update(UpdateAboutPageRequest $request): RedirectResponse
    {
        $about = AboutPage::query()->first() ?? new AboutPage;
        $defaults = AboutPage::defaults();
        $existing = $about->exists ? $about->only(array_keys($defaults)) : $defaults;
        $data = $request->safe()->except([
            'hero_image_file',
            'body_image_file',
            'fronts_image_file',
        ]);

        $about->fill([
            ...$data,
            'paragraphs' => array_values($request->validated('paragraphs')),
            'fronts_cards' => array_values($request->validated('fronts_cards')),
            'hero_image' => $this->storeImage(
                $request->file('hero_image_file'),
                $request->validated('hero_image'),
                $existing['hero_image'] ?? null,
            ),
            'body_image' => $this->storeImage(
                $request->file('body_image_file'),
                $request->validated('body_image'),
                $existing['body_image'] ?? null,
            ),
            'fronts_image' => $this->storeImage(
                $request->file('fronts_image_file'),
                $request->validated('fronts_image'),
                $existing['fronts_image'] ?? null,
            ),
        ])->save();

        return redirect()
            ->route('admin.about.edit')
            ->with('success', 'Página Sobre atualizada.');
    }

    private function storeImage(?UploadedFile $file, ?string $submittedPath, ?string $fallbackPath): string
    {
        if ($file instanceof UploadedFile) {
            return $file->store('about', 'public');
        }

        $path = trim((string) ($submittedPath ?: $fallbackPath));

        if ($path !== '') {
            return $path;
        }

        return (string) $fallbackPath;
    }
}
