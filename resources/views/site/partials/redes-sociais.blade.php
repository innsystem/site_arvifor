@if ($settings->socialLinks() !== [])
<nav class="social-links" aria-label="Redes sociais">
    @foreach ($settings->socialLinks() as $rede)
        <a href="{{ $rede['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $rede['label'] }}">
            <i class="bi {{ $rede['icon'] }}" aria-hidden="true"></i>
        </a>
    @endforeach
</nav>
@endif
