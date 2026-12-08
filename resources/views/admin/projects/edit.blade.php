@extends('admin.layouts.panel')

@section('title', 'Projetos — Painel ARVIFOR')

@section('heading', 'Projetos')

@section('panel')
    <div class="admin-toolbar">
        <p>Textos de <code>/projetos</code>. As fotos vêm do cadastro de Serviços; a flag de cada serviço define a fileira Nossos Projetos na inicial.</p>
    </div>

    <form method="post" action="{{ route('admin.projects.update') }}">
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
                    <textarea class="form-control @error('hero_lead') is-invalid @enderror" name="hero_lead" id="hero_lead" rows="3" maxlength="500">{{ old('hero_lead', $page->hero_lead) }}</textarea>
                    <div class="form-text">Usado quando o aviso de referência estiver desligado.</div>
                    @error('hero_lead')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Aviso de imagem de referência</h2>
            <p class="admin-help">Enquanto as fotos forem de referência, mantenha o aviso ligado. Com as fotos reais da operação, desligue.</p>
            <div class="form-check mb-3">
                <input class="form-check-input @error('show_reference_notice') is-invalid @enderror" type="checkbox" name="show_reference_notice" id="show_reference_notice" value="1" @checked(old('show_reference_notice', $page->show_reference_notice))>
                <label class="form-check-label" for="show_reference_notice">Mostrar aviso na abertura</label>
                @error('show_reference_notice')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-0">
                <label class="form-label" for="reference_notice">Texto do aviso</label>
                <textarea class="form-control @error('reference_notice') is-invalid @enderror" name="reference_notice" id="reference_notice" rows="3" maxlength="500">{{ old('reference_notice', $page->reference_notice) }}</textarea>
                @error('reference_notice')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </section>

        <div class="admin-form-actions">
            <button class="btn btn-arvifor" type="submit">Salvar projetos</button>
            <a class="btn btn-outline-arvifor" href="{{ route('admin.services.index') }}">Abrir serviços</a>
            <a class="btn btn-outline-arvifor" href="{{ route('site.projects') }}" target="_blank" rel="noopener noreferrer">Abrir no site</a>
        </div>
    </form>
@endsection
