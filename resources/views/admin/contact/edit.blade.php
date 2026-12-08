@extends('admin.layouts.panel')

@section('title', 'Contato — Painel ARVIFOR')

@section('heading', 'Contato')

@section('panel')
    <div class="admin-toolbar">
        <p>Textos de <code>/contato</code> e do bloco de orçamento na inicial. Telefone, WhatsApp, e-mail, endereço e horário vêm de Configurações.</p>
    </div>

    <form method="post" action="{{ route('admin.contact.update') }}">
        @csrf
        @method('PUT')

        <section class="admin-card admin-form-card">
            <h2>SEO da página Contato</h2>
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
            <h2>Página Contato</h2>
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
                    <label class="form-label" for="hero_lead">Texto de apoio</label>
                    <textarea class="form-control @error('hero_lead') is-invalid @enderror" name="hero_lead" id="hero_lead" rows="3" maxlength="500" required>{{ old('hero_lead', $page->hero_lead) }}</textarea>
                    @error('hero_lead')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Bloco de orçamento na inicial</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="home_kicker">Rótulo</label>
                    <input class="form-control @error('home_kicker') is-invalid @enderror" type="text" name="home_kicker" id="home_kicker" value="{{ old('home_kicker', $page->home_kicker) }}" maxlength="80" required>
                    @error('home_kicker')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="home_title">Título</label>
                    <input class="form-control @error('home_title') is-invalid @enderror" type="text" name="home_title" id="home_title" value="{{ old('home_title', $page->home_title) }}" maxlength="160" required>
                    @error('home_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="home_lead">Texto</label>
                    <textarea class="form-control @error('home_lead') is-invalid @enderror" name="home_lead" id="home_lead" rows="3" maxlength="500" required>{{ old('home_lead', $page->home_lead) }}</textarea>
                    @error('home_lead')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <div class="admin-form-actions">
            <button class="btn btn-arvifor" type="submit">Salvar contato</button>
            <a class="btn btn-outline-arvifor" href="{{ route('admin.settings.edit') }}">Abrir configurações</a>
            <a class="btn btn-outline-arvifor" href="{{ route('site.contact') }}" target="_blank" rel="noopener noreferrer">Abrir no site</a>
        </div>
    </form>
@endsection
