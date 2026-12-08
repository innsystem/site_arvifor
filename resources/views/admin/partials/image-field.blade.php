@php
    /** @var object $media */
    $media = $media ?? $about;
    $current = old($oldKey, $value);
    $preview = $media->mediaUrl($current);
    $cropRatio = $cropRatio ?? 'free';
    $cropWidth = $cropWidth ?? null;
    $cropHeight = $cropHeight ?? null;
    $ratioHelp = match ($cropRatio) {
        '16:9' => 'Recorte padronizado em 16:9.',
        '1:1' => 'Recorte padronizado em 1:1.',
        default => 'Recorte livre: ajuste a área como preferir.',
    };
    $help = $help ?? 'JPG, PNG ou WebP até 4 MB. Sem novo arquivo, a imagem atual permanece. '.$ratioHelp;
@endphp

<div
    class="about-image-field mb-3"
    data-image-crop-field
    data-crop-ratio="{{ $cropRatio }}"
    @if ($cropWidth) data-crop-width="{{ $cropWidth }}" @endif
    @if ($cropHeight) data-crop-height="{{ $cropHeight }}" @endif
>
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <input type="hidden" name="{{ $name }}" value="{{ $current }}">
    <input
        class="form-control @error($fileErrorKey) is-invalid @enderror"
        type="file"
        name="{{ $fileName }}"
        id="{{ $id }}"
        accept="image/jpeg,image/png,image/webp"
        data-about-image-input
        data-image-crop-input
    >
    <div class="form-text">{{ $help }}</div>
    @error($fileErrorKey)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    <div class="about-image-preview mt-2 {{ $preview === '' ? 'd-none' : '' }}">
        <img src="{{ $preview }}" alt="" data-about-image-preview>
    </div>
</div>
