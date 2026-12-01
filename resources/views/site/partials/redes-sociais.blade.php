@php
    $redes = [
        ['Facebook', 'https://www.facebook.com/arviforindustrial', 'bi-facebook'],
        ['Instagram', 'https://www.instagram.com/arviforindustrial', 'bi-instagram'],
        ['LinkedIn', 'https://www.linkedin.com/company/arvifor-industrial', 'bi-linkedin'],
        ['YouTube', 'https://www.youtube.com/@arviforindustrial', 'bi-youtube'],
    ];
@endphp

<nav class="social-links" aria-label="Redes sociais">
    @foreach ($redes as [$nome, $url, $icone])
        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $nome }}">
            <i class="bi {{ $icone }}" aria-hidden="true"></i>
        </a>
    @endforeach
</nav>
