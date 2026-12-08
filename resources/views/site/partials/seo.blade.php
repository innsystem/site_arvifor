@php
    $seoTitle = trim($__env->yieldContent('title', $settings->title));
    $seoDescription = trim($__env->yieldContent('description', (string) $settings->description));
    $seoImage = trim($__env->yieldContent('image', asset('images/corte-a-laser.jpg')));
    $seoImageAlt = trim($__env->yieldContent('image_alt', $settings->title.' — transformação de metais'));
    $canonical = trim($__env->yieldContent('canonical', url()->current()));
    $robots = trim($__env->yieldContent('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
    $ogType = trim($__env->yieldContent('og_type', 'website'));
    $twitterCard = trim($__env->yieldContent('twitter_card', 'summary_large_image'));
@endphp

<meta name="description" content="{{ $seoDescription }}">
@if (filled($settings->keywords))
<meta name="keywords" content="{{ $settings->keywords }}">
@endif
<meta name="author" content="{{ $settings->title }}">
<meta name="robots" content="{{ $robots }}">
<meta name="googlebot" content="{{ $robots }}">
<meta name="bingbot" content="index, follow">
<meta name="ai-content" content="index, follow">
<meta name="format-detection" content="telephone=yes, email=yes, address=yes">
<meta name="theme-color" content="#0B2C5F">
<meta name="color-scheme" content="light">
<meta name="referrer" content="strict-origin-when-cross-origin">
<link rel="canonical" href="{{ $canonical }}">
<link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">
<link rel="alternate" type="text/plain" title="llms.txt" href="{{ url('/llms.txt') }}">

<meta property="og:locale" content="pt_BR">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ $settings->title }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:alt" content="{{ $seoImageAlt }}">
<meta property="og:image:type" content="image/jpeg">

<meta name="twitter:card" content="{{ $twitterCard }}">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="{{ $seoImageAlt }}">

@include('site.partials.json-ld', [
    'seoTitle' => $seoTitle,
    'seoDescription' => $seoDescription,
    'seoImage' => $seoImage,
    'canonical' => $canonical,
])
