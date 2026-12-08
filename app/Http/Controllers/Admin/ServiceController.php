<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\ServiceStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::query()->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.services.create', [
            'service' => new Service([
                'sort_order' => (int) Service::query()->max('sort_order') + 1,
                'status' => ServiceStatus::Draft,
                'show_on_home' => true,
                'icon' => 'bi-tools',
                'image_width' => 1290,
                'image_height' => 860,
            ]),
            'icons' => Service::iconOptions(),
            'statuses' => ServiceStatus::cases(),
        ]);
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image_file']);
        $slug = trim((string) ($data['slug'] ?? ''));

        Service::query()->create([
            ...$data,
            'slug' => $slug !== '' ? $slug : Service::makeSlug($data['name']),
            'image' => $this->storeImage(
                $request->file('image_file'),
                $data['image'] ?? null,
                'images/corte-a-laser.jpg',
            ),
            'image_width' => $data['image_width'] ?? 1290,
            'image_height' => $data['image_height'] ?? 860,
            'show_on_home' => $request->boolean('show_on_home'),
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Serviço cadastrado.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', [
            'service' => $service,
            'icons' => Service::iconOptions(),
            'statuses' => ServiceStatus::cases(),
        ]);
    }

    public function update(UpdateServiceRequest $request, Service $service): RedirectResponse
    {
        $data = $request->safe()->except(['image_file']);
        $slug = trim((string) ($data['slug'] ?? ''));

        $service->fill([
            ...$data,
            'slug' => $slug !== '' ? $slug : Service::makeSlug($data['name'], $service->id),
            'image' => $this->storeImage(
                $request->file('image_file'),
                $data['image'] ?? null,
                $service->image,
            ),
            'image_width' => $data['image_width'] ?? $service->image_width,
            'image_height' => $data['image_height'] ?? $service->image_height,
            'show_on_home' => $request->boolean('show_on_home'),
        ])->save();

        return redirect()
            ->route('admin.services.edit', $service)
            ->with('success', 'Serviço atualizado.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Serviço removido.');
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
