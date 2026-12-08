@extends('admin.layouts.panel')

@section('title', 'Página de serviços — Painel ARVIFOR')

@section('heading', 'Texto da página Serviços')

@section('panel')
    <form method="post" action="{{ route('admin.services.page.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="admin-card admin-form-card">
            <h2>SEO</h2>
            <div class="mb-3">
                <label class="form-label" for="seo_title">Título</label>
                <input class="form-control @error('seo_title') is-invalid @enderror" type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $page->seo_title) }}" maxlength="160" required>
                @error('seo_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-0">
                <label class="form-label" for="seo_description">Descrição</label>
                <textarea class="form-control @error('seo_description') is-invalid @enderror" name="seo_description" id="seo_description" rows="3" maxlength="500">{{ old('seo_description', $page->seo_description) }}</textarea>
                @error('seo_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Abertura</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="hero_kicker">Rótulo</label>
                    <input class="form-control @error('hero_kicker') is-invalid @enderror" type="text" name="hero_kicker" id="hero_kicker" value="{{ old('hero_kicker', $page->hero_kicker) }}" maxlength="80" required>
                    @error('hero_kicker')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="hero_title">Título</label>
                    <input class="form-control @error('hero_title') is-invalid @enderror" type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $page->hero_title) }}" maxlength="160" required>
                    @error('hero_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="hero_lead">Texto de abertura</label>
                    <textarea class="form-control @error('hero_lead') is-invalid @enderror" name="hero_lead" id="hero_lead" rows="3" maxlength="500" required>{{ old('hero_lead', $page->hero_lead) }}</textarea>
                    @error('hero_lead')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    @include('admin.partials.image-field', [
                        'label' => 'Imagem de abertura',
                        'id' => 'hero_image_file',
                        'name' => 'hero_image',
                        'oldKey' => 'hero_image',
                        'fileName' => 'hero_image_file',
                        'fileErrorKey' => 'hero_image_file',
                        'value' => $page->hero_image,
                        'media' => $page,
                        'cropRatio' => '1:1',
                        'cropWidth' => 1200,
                        'cropHeight' => 1200,
                    ])
                </div>
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Duas formas de contratar</h2>
            <p class="admin-help">O título e o texto abaixo são desta página. Os dois cartões são editados em Sobre.</p>
            <div class="mb-3">
                <label class="form-label" for="fronts_title">Título</label>
                <input class="form-control @error('fronts_title') is-invalid @enderror" type="text" name="fronts_title" id="fronts_title" value="{{ old('fronts_title', $page->fronts_title) }}" maxlength="160" required>
                @error('fronts_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-0">
                <label class="form-label" for="fronts_lead">Texto</label>
                <textarea class="form-control @error('fronts_lead') is-invalid @enderror" name="fronts_lead" id="fronts_lead" rows="4" maxlength="1000" required>{{ old('fronts_lead', $page->fronts_lead) }}</textarea>
                @error('fronts_lead')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </section>

        <div class="admin-form-actions">
            <button class="btn btn-arvifor" type="submit">Salvar página</button>
            <a class="btn btn-outline-arvifor" href="{{ route('admin.services.index') }}">Voltar aos serviços</a>
            <a class="btn btn-outline-arvifor" href="{{ route('site.services') }}" target="_blank" rel="noopener noreferrer">Abrir no site</a>
        </div>
    </form>
@endsection