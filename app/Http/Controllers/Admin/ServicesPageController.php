<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateServicesPageRequest;
use App\Models\ServicesPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class ServicesPageController extends Controller
{
    public function edit(): View
    {
        return view('admin.services.page', [
            'page' => ServicesPage::query()->first() ?? new ServicesPage(ServicesPage::defaults()),
        ]);
    }

    public function update(UpdateServicesPageRequest $request): RedirectResponse
    {
        $page = ServicesPage::query()->first() ?? new ServicesPage;
        $existing = $page->exists ? $page->hero_image : ServicesPage::defaults()['hero_image'];
        $data = $request->safe()->except(['hero_image_file']);

        $page->fill([
            ...$data,
            'hero_image' => $this->storeImage(
                $request->file('hero_image_file'),
                $request->validated('hero_image'),
                $existing,
            ),
        ])->save();

        return redirect()
            ->route('admin.services.page.edit')
            ->with('success', 'Página de serviços atualizada.');
    }

    private function storeImage(?UploadedFile $file, ?string $submittedPath, ?string $fallbackPath): string
    {
        if ($file instanceof UploadedFile) {
            return $file->store('services', 'public');
        }

        $path = trim((string) ($submittedPath ?: $fallbackPath));

        if ($path !== '') {
            return $path;
        }

        return (string) $fallbackPath;
    }
}
