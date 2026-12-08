@extends('admin.layouts.panel')

@section('title', 'Sobre — Painel ARVIFOR')

@section('heading', 'Página Sobre')

@section('panel')
    @php
        $paragraphs = old('paragraphs', $about->paragraphList());
        $frontCards = old('fronts_cards', $about->frontCardList());
    @endphp

    <form method="post" action="{{ route('admin.about.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="admin-card admin-form-card">
            <h2>SEO</h2>
            <div class="mb-3">
                <label class="form-label" for="seo_title">Título</label>
                <input class="form-control @error('seo_title') is-invalid @enderror" type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $about->seo_title) }}" maxlength="160" required>
                @error('seo_title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-0">
                <label class="form-label" for="seo_description">Descrição</label>
                <textarea class="form-control @error('seo_description') is-invalid @enderror" name="seo_description" id="seo_description" rows="3" maxlength="500">{{ old('seo_description', $about->seo_description) }}</textarea>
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
                    <input class="form-control @error('hero_kicker') is-invalid @enderror" type="text" name="hero_kicker" id="hero_kicker" value="{{ old('hero_kicker', $about->hero_kicker) }}" maxlength="80" required>
                    @error('hero_kicker')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="hero_title">Título</label>
                    <input class="form-control @error('hero_title') is-invalid @enderror" type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $about->hero_title) }}" maxlength="160" required>
                    @error('hero_title')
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
                        'value' => $about->hero_image,
                        'media' => $about,
                        'cropRatio' => 'free',
                    ])
                </div>
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Texto da página</h2>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label" for="body_image_alt">Texto alternativo da foto</label>
                    <input class="form-control @error('body_image_alt') is-invalid @enderror" type="text" name="body_image_alt" id="body_image_alt" value="{{ old('body_image_alt', $about->body_image_alt) }}" maxlength="160" required>
                    @error('body_image_alt')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    @include('admin.partials.image-field', [
                        'label' => 'Foto do texto',
                        'id' => 'body_image_file',
                        'name' => 'body_image',
                        'oldKey' => 'body_image',
                        'fileName' => 'body_image_file',
                        'fileErrorKey' => 'body_image_file',
                        'value' => $about->body_image,
                        'media' => $about,
                        'cropRatio' => 'free',
                    ])
                </div>
            </div>

            <div class="admin-section-heading">
                <div>
                    <h3 class="h5 mb-0">Parágrafos</h3>
                    <p class="admin-help">O último bloco separado é a frase de assinatura abaixo.</p>
                </div>
                <button class="btn btn-outline-arvifor" type="button" data-add-paragraph>Adicionar parágrafo</button>
            </div>
            <div class="about-paragraph-list" data-paragraph-list>
                @foreach ($paragraphs as $index => $paragraph)
                    <div class="about-paragraph-row" data-paragraph-row>
                        <label class="form-label" for="paragraphs_{{ $index }}">Parágrafo {{ $index + 1 }}</label>
                        <textarea class="form-control @error('paragraphs.'.$index) is-invalid @enderror" name="paragraphs[]" id="paragraphs_{{ $index }}" rows="3" maxlength="2000" required>{{ $paragraph }}</textarea>
                        @error('paragraphs.'.$index)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <button class="btn btn-link text-danger px-0 mt-2" type="button" data-remove-paragraph>Remover</button>
                    </div>
                @endforeach
            </div>
            @error('paragraphs')
                <div class="alert alert-warning mt-3 mb-0">{{ $message }}</div>
            @enderror

            <div class="mt-3 mb-0">
                <label class="form-label" for="closing">Frase de assinatura</label>
                <input class="form-control @error('closing') is-invalid @enderror" type="text" name="closing" id="closing" value="{{ old('closing', $about->closing) }}" maxlength="255" required>
                @error('closing')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Botões de orçamento</h2>
            <p class="admin-help">Aparecem no final da página Sobre. O WhatsApp usa o número das configurações gerais.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="quote_button_label">Botão de orçamento</label>
                    <input class="form-control @error('quote_button_label') is-invalid @enderror" type="text" name="quote_button_label" id="quote_button_label" value="{{ old('quote_button_label', $about->quote_button_label) }}" maxlength="80" required>
                    @error('quote_button_label')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="whatsapp_button_label">Botão do WhatsApp</label>
                    <input class="form-control @error('whatsapp_button_label') is-invalid @enderror" type="text" name="whatsapp_button_label" id="whatsapp_button_label" value="{{ old('whatsapp_button_label', $about->whatsapp_button_label) }}" maxlength="80" required>
                    @error('whatsapp_button_label')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Duas formas de contratar</h2>
            <p class="admin-help">Rótulo, título e foto da inicial, além dos dois cartões usados na inicial, em Sobre e em Serviços.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="fronts_kicker">Rótulo da inicial</label>
                    <input class="form-control @error('fronts_kicker') is-invalid @enderror" type="text" name="fronts_kicker" id="fronts_kicker" value="{{ old('fronts_kicker', $about->fronts_kicker) }}" maxlength="80" required>
                    @error('fronts_kicker')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="fronts_title">Título</label>
                    <input class="form-control @error('fronts_title') is-invalid @enderror" type="text" name="fronts_title" id="fronts_title" value="{{ old('fronts_title', $about->fronts_title) }}" maxlength="160" required>
                    @error('fronts_title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="fronts_image_alt">Texto alternativo da foto da inicial</label>
                    <input class="form-control @error('fronts_image_alt') is-invalid @enderror" type="text" name="fronts_image_alt" id="fronts_image_alt" value="{{ old('fronts_image_alt', $about->fronts_image_alt) }}" maxlength="160" required>
                    @error('fronts_image_alt')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    @include('admin.partials.image-field', [
                        'label' => 'Foto lateral da inicial',
                        'id' => 'fronts_image_file',
                        'name' => 'fronts_image',
                        'oldKey' => 'fronts_image',
                        'fileName' => 'fronts_image_file',
                        'fileErrorKey' => 'fronts_image_file',
                        'value' => $about->fronts_image,
                        'media' => $about,
                        'cropRatio' => 'free',
                    ])
                </div>
            </div>

            <div class="admin-section-heading mt-4">
                <div>
                    <h3 class="h5 mb-0">Cartões</h3>
                    <p class="admin-help">Os dois cartões aparecem na seção Sobre da inicial, na página Sobre e em Serviços.</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($frontCards as $index => $card)
                    <div class="col-lg-6">
                        <div class="admin-card admin-form-card mb-0">
                            <h3 class="h6">Cartão {{ $index + 1 }}</h3>
                            <div class="mb-3">
                                <label class="form-label" for="fronts_cards_{{ $index }}_title">Título</label>
                                <input class="form-control @error('fronts_cards.'.$index.'.title') is-invalid @enderror" type="text" name="fronts_cards[{{ $index }}][title]" id="fronts_cards_{{ $index }}_title" value="{{ $card['title'] ?? '' }}" maxlength="160" required>
                                @error('fronts_cards.'.$index.'.title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="fronts_cards_{{ $index }}_text">Texto</label>
                                <textarea class="form-control @error('fronts_cards.'.$index.'.text') is-invalid @enderror" name="fronts_cards[{{ $index }}][text]" id="fronts_cards_{{ $index }}_text" rows="4" maxlength="1000" required>{{ $card['text'] ?? '' }}</textarea>
                                @error('fronts_cards.'.$index.'.text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="fronts_cards_{{ $index }}_link_label">Texto do link</label>
                                <input class="form-control @error('fronts_cards.'.$index.'.link_label') is-invalid @enderror" type="text" name="fronts_cards[{{ $index }}][link_label]" id="fronts_cards_{{ $index }}_link_label" value="{{ $card['link_label'] ?? '' }}" maxlength="80" required>
                                @error('fronts_cards.'.$index.'.link_label')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-0">
                                <label class="form-label" for="fronts_cards_{{ $index }}_link_url">Endereço do link</label>
                                <input class="form-control @error('fronts_cards.'.$index.'.link_url') is-invalid @enderror" type="text" name="fronts_cards[{{ $index }}][link_url]" id="fronts_cards_{{ $index }}_link_url" value="{{ $card['link_url'] ?? '' }}" maxlength="255" required>
                                <div class="form-text">Ex.: <code>/contato</code> ou <code>/servicos</code>.</div>
                                @error('fronts_cards.'.$index.'.link_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('fronts_cards')
                <div class="alert alert-warning mt-3 mb-0">{{ $message }}</div>
            @enderror
        </section>

        <div class="admin-form-actions">
            <button class="btn btn-arvifor" type="submit">Salvar página Sobre</button>
            <a class="btn btn-outline-arvifor" href="{{ route('site.about') }}" target="_blank" rel="noopener noreferrer">Abrir no site</a>
        </div>
    </form>

    <template id="about-paragraph-template">
        <div class="about-paragraph-row" data-paragraph-row>
            <label class="form-label">Parágrafo</label>
            <textarea class="form-control" name="paragraphs[]" rows="3" maxlength="2000" required></textarea>
            <button class="btn btn-link text-danger px-0 mt-2" type="button" data-remove-paragraph>Remover</button>
        </div>
    </template>
@endsection
