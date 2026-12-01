<?php

use App\Site\SiteCatalog;
use Illuminate\Support\Facades\Route;

Route::view('/', 'site.pages.home')->name('site.home');

Route::view('/sobre', 'site.pages.sobre')->name('site.about');

Route::get('/servicos', function () {
    return view('site.pages.servicos', [
        'services' => SiteCatalog::services(),
    ]);
})->name('site.services');

Route::get('/servicos/{slug}', function (string $slug) {
    $service = SiteCatalog::service($slug);

    abort_if($service === null, 404);

    return view('site.pages.servico', [
        'service' => $service,
    ]);
})->where('slug', '[a-z0-9\-]+')->name('site.service');

Route::get('/solucoes/{slug}', function (string $slug) {
    $solution = SiteCatalog::solution($slug);

    abort_if($solution === null, 404);

    return view('site.pages.solucao', [
        'solution' => $solution,
        'services' => SiteCatalog::services(),
    ]);
})->where('slug', '[a-z0-9\-]+')->name('site.solution');

Route::get('/processos', function () {
    return view('site.pages.processos', [
        'services' => SiteCatalog::services(),
    ]);
})->name('site.processes');

Route::get('/contato', function () {
    return view('site.pages.contato', [
        'interests' => SiteCatalog::interestOptions(),
    ]);
})->name('site.contact');
