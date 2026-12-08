<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Site\SitemapBuilder;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(SitemapBuilder $sitemap): Response
    {
        return response()
            ->view('site.seo.sitemap', [
                'entries' => $sitemap->entries(),
            ], 200, [
                'Content-Type' => 'application/xml; charset=UTF-8',
            ]);
    }
}
