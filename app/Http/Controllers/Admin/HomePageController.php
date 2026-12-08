<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomePageRequest;
use App\Models\HomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class HomePageController extends Controller
{
    public function edit(): View
    {
        return view('admin.home.edit', [
            'page' => HomePage::query()->first() ?? new HomePage(HomePage::defaults()),
        ]);
    }

    public function update(UpdateHomePageRequest $request): RedirectResponse
    {
        $page = HomePage::query()->first() ?? new HomePage;
        $data = $request->safe()->except(['hero_image_file']);

        $page->fill([
            ...$data,
            'hero_image' => $this->storeImage(
                $request->file('hero_image_file'),
                $data['hero_image'] ?? null,
                $page->hero_image ?: HomePage::defaults()['hero_image'],
            ),
        ])->save();

        return redirect()
            ->route('admin.home.edit')
            ->with('success', 'Abertura da inicial atualizada.');
    }

    private function storeImage(?UploadedFile $file, ?string $submittedPath, ?string $fallbackPath): string
    {
        if ($file instanceof UploadedFile) {
            return $file->store('home', 'public');
        }

        $path = trim((string) ($submittedPath ?: $fallbackPath));

        if ($path !== '') {
            return $path;
        }

        return (string) $fallbackPath;
    }
}
