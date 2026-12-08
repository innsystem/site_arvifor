@php
    /** @var \App\Models\Service $service */
@endphp

<section class="admin-card admin-form-card">
    <h2>Identificação</h2>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="name">Nome</label>
            <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" id="name" value="{{ old('name', $service->name) }}" maxlength="120" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="slug">Endereço</label>
            <input class="form-control @error('slug') is-invalid @enderror" type="text" name="slug" id="slug" value="{{ old('slug', $service->slug) }}" maxlength="160" placeholder="gerado-pelo-nome">
            <div class="form-text">Fica em /servicos/endereco. Em branco, gera a partir do nome.</div>
            @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="sort_order">Ordem</label>
            <input class="form-control @error('sort_order') is-invalid @enderror" type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $service->sort_order ?? 1) }}" min="0" max="999" required>
            @error('sort_order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="status">Situação</label>
            <select class="form-select @error('status') is-invalid @enderror" name="status" id="status" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $service->status?->value) === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label" for="icon">Ícone</label>
            <select class="form-select @error('icon') is-invalid @enderror" name="icon" id="icon" required>
                @foreach ($icons as $icon)
                    <option value="{{ $icon['value'] }}" @selected(old('icon', $service->icon) === $icon['value'])>{{ $icon['label'] }}</option>
                @endforeach
            </select>
            @error('icon')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input @error('show_on_home') is-invalid @enderror" type="checkbox" name="show_on_home" id="show_on_home" value="1" @checked(old('show_on_home', $service->show_on_home ?? true))>
                <label class="form-check-label" for="show_on_home">Mostrar na fileira da inicial (Nossos Projetos)</label>
                @error('show_on_home')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</section>

<section class="admin-card admin-form-card">
    <h2>SEO</h2>
    <div class="mb-3">
        <label class="form-label" for="seo_title">Título</label>
        <input class="form-control @error('seo_title') is-invalid @enderror" type="text" name="seo_title" id="seo_title" value="{{ old('seo_title', $service->seo_title) }}" maxlength="160" required>
        @error('seo_title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-0">
        <label class="form-label" for="seo_description">Descrição</label>
        <textarea class="form-control @error('seo_description') is-invalid @enderror" name="seo_description" id="seo_description" rows="3" maxlength="500">{{ old('seo_description', $service->seo_description) }}</textarea>
        @error('seo_description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</section>

<section class="admin-card admin-form-card">
    <h2>Conteúdo</h2>
    <div class="mb-3">
        <label class="form-label" for="summary">Resumo</label>
        <input class="form-control @error('summary') is-invalid @enderror" type="text" name="summary" id="summary" value="{{ old('summary', $service->summary) }}" maxlength="255" required>
        @error('summary')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="body">Texto</label>
        <textarea class="form-control @error('body') is-invalid @enderror" name="body" id="body" rows="5" maxlength="5000" required>{{ old('body', $service->body) }}</textarea>
        @error('body')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="caption">Legenda</label>
        <input class="form-control @error('caption') is-invalid @enderror" type="text" name="caption" id="caption" value="{{ old('caption', $service->caption) }}" maxlength="255" required>
        @error('caption')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="image_alt">Texto alternativo</label>
        <input class="form-control @error('image_alt') is-invalid @enderror" type="text" name="image_alt" id="image_alt" value="{{ old('image_alt', $service->image_alt) }}" maxlength="160" required>
        @error('image_alt')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    @include('admin.partials.image-field', [
        'label' => 'Foto',
        'id' => 'image_file',
        'name' => 'image',
        'oldKey' => 'image',
        'fileName' => 'image_file',
        'fileErrorKey' => 'image_file',
        'value' => $service->image,
        'media' => $service,
        'cropRatio' => '1:1',
        'cropWidth' => 1200,
        'cropHeight' => 1200,
        'help' => 'JPG, PNG ou WebP até 4 MB. Recorte padronizado em 1:1 (1200×1200).',
    ])
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="image_width">Largura da imagem</label>
            <input class="form-control @error('image_width') is-invalid @enderror" type="number" name="image_width" id="image_width" value="{{ old('image_width', $service->image_width ?? 1200) }}" min="1" max="4000" data-crop-width-field>
            @error('image_width')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="image_height">Altura da imagem</label>
            <input class="form-control @error('image_height') is-invalid @enderror" type="number" name="image_height" id="image_height" value="{{ old('image_height', $service->image_height ?? 1200) }}" min="1" max="4000" data-crop-height-field>
            @error('image_height')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</section>
