<div class="page-actions">
    <a class="btn btn-arvifor" href="{{ route('site.contact') }}">
        {{ $quoteLabel ?? 'Solicite um orçamento' }}
        <i class="bi bi-arrow-right" aria-hidden="true"></i>
    </a>
    <a class="btn btn-outline-arvifor" href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener noreferrer">
        {{ $whatsappLabel ?? 'Falar pelo WhatsApp' }}
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
    </a>
</div>
