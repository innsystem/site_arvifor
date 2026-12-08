<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ProjectsPage;
use App\Models\Service;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __invoke(): View
    {
        $page = ProjectsPage::current();
        $services = Service::publishedList();
        $firstService = $services[0] ?? null;

        return view('site.pages.projetos', [
            'projectsPage' => $page,
            'services' => $services,
            'seoImage' => $firstService?->mediaUrl() ?: asset('images/corte-a-laser.jpg'),
        ]);
    }
}
