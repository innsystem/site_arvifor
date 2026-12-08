@extends('admin.layouts.panel')

@section('title', 'Inicial — Painel ARVIFOR')

@section('heading', 'Abertura da inicial')

@section('panel')
    <div class="admin-toolbar">
        <p>Rótulo, título, botão e imagem de fundo da primeira faixa da home.</p>
    </div>

    <form method="post" action="{{ route('admin.home.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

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
                    <label class="form-label" for="hero_button_label">Texto do botão</label>
                    <input class="form-control @error('hero_button_label') is-invalid @enderror" type="text" name="hero_button_label" id="hero_button_label" value="{{ old('hero_button_label', $page->hero_button_label) }}" maxlength="80" required>
                    @error('hero_button_label')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="hero_title">Título</label>
                    <input class="form-control @error('hero_title') is-invalid @enderror" type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $page->hero_title) }}" maxlength="200" required>
                    @error('hero_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="hero_button_url">Destino do botão</label>
                    <input class="form-control @error('hero_button_url') is-invalid @enderror" type="text" name="hero_button_url" id="hero_button_url" value="{{ old('hero_button_url', $page->hero_button_url) }}" maxlength="255" required>
                    <div class="form-text">Ex.: <code>#servicos</code> ou <code>/servicos</code>.</div>
                    @error('hero_button_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    @include('admin.partials.image-field', [
                        'label' => 'Imagem de fundo',
                        'id' => 'hero_image_file',
                        'name' => 'hero_image',
                        'oldKey' => 'hero_image',
                        'fileName' => 'hero_image_file',
                        'fileErrorKey' => 'hero_image_file',
                        'value' => $page->hero_image,
                        'media' => $page,
                        'cropRatio' => '16:9',
                        'cropWidth' => 1920,
                        'cropHeight' => 1080,
                    ])
                </div>
            </div>
        </section>

        <div class="admin-form-actions">
            <button class="btn btn-arvifor" type="submit">Salvar abertura</button>
            <a class="btn btn-outline-arvifor" href="{{ route('site.home') }}" target="_blank" rel="noopener noreferrer">Abrir no site</a>
        </div>
    </form>
@endsection
