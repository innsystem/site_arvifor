@php
    $selected = \App\SocialNetwork::tryFrom((string) ($type ?? ''));
@endphp
<div class="social-row" data-social-row>
    <span class="social-icon-preview" aria-hidden="true">
        <i class="{{ $selected?->icon() ?? 'fa-solid fa-share-nodes' }}" data-social-icon></i>
    </span>
    <div>
        <label class="form-label" for="social-type-{{ $index }}">Rede</label>
        <select class="form-select" id="social-type-{{ $index }}" name="social_links[{{ $index }}][type]" data-social-type>
            <option value="">Selecione</option>
            @foreach ($networks as $network)
                <option value="{{ $network->value }}" data-icon="{{ $network->icon() }}" @selected(($type ?? '') === $network->value)>{{ $network->label() }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label" for="social-url-{{ $index }}">URL</label>
        <input class="form-control" type="url" id="social-url-{{ $index }}" name="social_links[{{ $index }}][url]" value="{{ $url ?? '' }}" placeholder="https://" maxlength="255">
    </div>
    <button class="btn btn-outline-danger" type="button" data-remove-social>Remover</button>
</div>
