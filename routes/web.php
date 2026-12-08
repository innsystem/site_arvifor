<?php

use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\ContactPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomePageController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\ProjectPageController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\ServicesPageController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Site\AboutController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\LlmsTxtController;
use App\Http\Controllers\Site\OrcamentoController;
use App\Http\Controllers\Site\ProjectController;
use App\Http\Controllers\Site\RobotsController;
use App\Http\Controllers\Site\ServiceController as SiteServiceController;
use App\Http\Controllers\Site\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', RobotsController::class)->name('site.robots');
Route::get('/sitemap.xml', SitemapController::class)->name('site.sitemap');
Route::get('/llms.txt', LlmsTxtController::class)->name('site.llms');

Route::view('/', 'site.pages.home')->name('site.home');

Route::get('/sobre', AboutController::class)->name('site.about');

Route::get('/servicos', [SiteServiceController::class, 'index'])->name('site.services');
Route::get('/servicos/{slug}', [SiteServiceController::class, 'show'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('site.service');

Route::redirect('/solucoes/{slug}', '/sobre', 301)
    ->where('slug', '[a-z0-9\-]+');

Route::get('/projetos', ProjectController::class)->name('site.projects');
Route::redirect('/processos', '/projetos', 301);

Route::get('/contato', ContactController::class)->name('site.contact');

Route::post('/orcamento', OrcamentoController::class)
    ->middleware('throttle:5,1')
    ->name('site.quote');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'store'])->name('admin.login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('usuarios', UserController::class)
        ->except(['show'])
        ->parameters(['usuarios' => 'user']);
    Route::get('/configuracoes', [SiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/configuracoes', [SiteSettingController::class, 'update'])->name('settings.update');
    Route::get('/inicial', [HomePageController::class, 'edit'])->name('home.edit');
    Route::put('/inicial', [HomePageController::class, 'update'])->name('home.update');
    Route::get('/sobre', [AboutPageController::class, 'edit'])->name('about.edit');
    Route::put('/sobre', [AboutPageController::class, 'update'])->name('about.update');
    Route::get('/servicos/pagina', [ServicesPageController::class, 'edit'])->name('services.page.edit');
    Route::put('/servicos/pagina', [ServicesPageController::class, 'update'])->name('services.page.update');
    Route::resource('servicos', ServiceController::class)
        ->except(['show'])
        ->parameters(['servicos' => 'service'])
        ->names('services');
    Route::get('/projetos', [ProjectPageController::class, 'edit'])->name('projects.edit');
    Route::put('/projetos', [ProjectPageController::class, 'update'])->name('projects.update');
    Route::get('/contato', [ContactPageController::class, 'edit'])->name('contact.edit');
    Route::put('/contato', [ContactPageController::class, 'update'])->name('contact.update');
});
