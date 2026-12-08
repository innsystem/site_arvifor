@extends('admin.layouts.panel')

@section('title', 'Configurações — Painel ARVIFOR')

@section('heading', 'Configurações gerais')

@section('panel')
    @php
        $links = old('social_links', $setting->social_links ?? []);
        $socialErrors = collect($errors->getMessages())
            ->filter(fn (array $messages, string $key): bool => str_starts_with($key, 'social_links'))
            ->flatten();
    @endphp

    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <section class="admin-card admin-form-card">
            <h2>Identidade e busca</h2>
            <div class="mb-3">
                <label class="form-label" for="title">Título</label>
                <input class="form-control @error('title') is-invalid @enderror" type="text" name="title" id="title" value="{{ old('title', $setting->title) }}" maxlength="160" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="keywords">Palavras-chave</label>
                <input class="form-control @error('keywords') is-invalid @enderror" type="text" name="keywords" id="keywords" value="{{ old('keywords', $setting->keywords) }}" maxlength="255">
                @error('keywords')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-0">
                <label class="form-label" for="description">Descrição</label>
                <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description" rows="3" maxlength="500">{{ old('description', $setting->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Scripts</h2>
            <p class="admin-help">Cole aqui os códigos de medição ou tags que devem entrar no site. Eles ficam guardados para a publicação do conteúdo.</p>
            <div class="mb-3">
                <label class="form-label" for="head_scripts">Scripts do head</label>
                <textarea class="form-control admin-code @error('head_scripts') is-invalid @enderror" name="head_scripts" id="head_scripts" rows="5">{{ old('head_scripts', $setting->head_scripts) }}</textarea>
                @error('head_scripts')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-0">
                <label class="form-label" for="body_scripts">Scripts do body</label>
                <textarea class="form-control admin-code @error('body_scripts') is-invalid @enderror" name="body_scripts" id="body_scripts" rows="5">{{ old('body_scripts', $setting->body_scripts) }}</textarea>
                @error('body_scripts')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <h2>Contato</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="phone">Telefone</label>
                    <input class="form-control @error('phone') is-invalid @enderror" type="text" name="phone" id="phone" value="{{ old('phone', $setting->phone) }}" maxlength="40">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="contact_phone">Telefone de contato</label>
                    <input class="form-control @error('contact_phone') is-invalid @enderror" type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone', $setting->contact_phone) }}" maxlength="40">
                    @error('contact_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="contact_email">E-mail de contato</label>
                    <input class="form-control @error('contact_email') is-invalid @enderror" type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $setting->contact_email) }}" maxlength="160">
                    @error('contact_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="whatsapp">WhatsApp de contato</label>
                    <input class="form-control @error('whatsapp') is-invalid @enderror" type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $setting->whatsapp) }}" inputmode="numeric" maxlength="15" placeholder="5511910473456">
                    <div class="form-text">Somente números, com DDI.</div>
                    @error('whatsapp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="address">Endereço</label>
                    <input class="form-control @error('address') is-invalid @enderror" type="text" name="address" id="address" value="{{ old('address', $setting->address) }}" maxlength="255">
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="business_hours">Horário de funcionamento</label>
                    <input class="form-control @error('business_hours') is-invalid @enderror" type="text" name="business_hours" id="business_hours" value="{{ old('business_hours', $setting->business_hours) }}" maxlength="160">
                    @error('business_hours')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </section>

        <section class="admin-card admin-form-card">
            <div class="admin-section-heading">
                <div>
                    <h2>Redes sociais</h2>
                    <p class="admin-help">Adicione uma linha, escolha a rede e informe a URL. O ícone acompanha o tipo selecionado.</p>
                </div>
                <button class="btn btn-outline-arvifor" type="button" data-add-social>Adicionar rede</button>
            </div>
            <div class="social-list" data-social-list>
                @foreach ($links as $index => $link)
                    @include('admin.settings.social-row', [
                        'index' => $index,
                        'type' => $link['type'] ?? '',
                        'url' => $link['url'] ?? '',
                        'networks' => $networks,
                    ])
                @endforeach
            </div>
            @if ($socialErrors->isNotEmpty())
                <div class="alert alert-warning mt-3 mb-0">
                    @foreach ($socialErrors as $message)
                        <div>{{ $message }}</div>
                    @endforeach
                </div>
            @endif
            <template id="social-row-template">
                @include('admin.settings.social-row', [
                    'index' => '__INDEX__',
                    'type' => '',
                    'url' => '',
                    'networks' => $networks,
                ])
            </template>
        </section>

        <div class="admin-form-actions">
            <button class="btn btn-arvifor" type="submit">Salvar configurações</button>
        </div>
    </form>
@endsection
