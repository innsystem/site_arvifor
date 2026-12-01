@php
    $faviconIco = public_path('favicon.ico');
    $faviconPng = public_path('favicon.png');
    $versaoIco = is_file($faviconIco) ? filemtime($faviconIco) : time();
    $versaoPng = is_file($faviconPng) ? filemtime($faviconPng) : time();
@endphp
<link rel="icon" href="{{ asset('favicon.ico') }}?v={{ $versaoIco }}" sizes="any">
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v={{ $versaoPng }}">
<link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v={{ $versaoPng }}">
