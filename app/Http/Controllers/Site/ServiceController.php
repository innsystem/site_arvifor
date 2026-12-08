<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServicesPage;
use App\Site\SiteCatalog;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('site.pages.servicos', [
            'page' => ServicesPage::current(),
            'services' => Service::publishedList(),
        ]);
    }

    public function show(string $slug): View
    {
        $service = SiteCatalog::service($slug);

        abort_if($service === null, 404);

        return view('site.pages.servico', [
            'service' => $service,
        ]);
    }
}
