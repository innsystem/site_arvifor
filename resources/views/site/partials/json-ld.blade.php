@php
    $organizationId = url('/#organizacao');
    $websiteId = url('/#website');
    $socialUrls = collect($settings->socialLinks())->pluck('url')->filter()->values()->all();

    $organization = [
        '@type' => 'Organization',
        '@id' => $organizationId,
        'name' => $settings->title,
        'url' => route('site.home'),
        'logo' => asset('images/arvifor_logo.png'),
        'description' => $seoDescription,
        'email' => $settings->contact_email,
        'telephone' => $settings->telHref($settings->displayedContactPhone()) ?: null,
        'address' => filled($settings->address) ? [
            '@type' => 'PostalAddress',
            'streetAddress' => $settings->address,
            'addressCountry' => 'BR',
        ] : null,
        'sameAs' => $socialUrls !== [] ? $socialUrls : null,
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'sales',
            'telephone' => $settings->telHref($settings->displayedContactPhone()) ?: null,
            'email' => $settings->contact_email,
            'areaServed' => 'BR',
            'availableLanguage' => ['pt-BR'],
        ],
    ];

    $website = [
        '@type' => 'WebSite',
        '@id' => $websiteId,
        'url' => route('site.home'),
        'name' => $settings->title,
        'description' => $seoDescription,
        'inLanguage' => 'pt-BR',
        'publisher' => ['@id' => $organizationId],
    ];

    $webpage = [
        '@type' => 'WebPage',
        '@id' => $canonical.'#webpage',
        'url' => $canonical,
        'name' => $seoTitle,
        'description' => $seoDescription,
        'isPartOf' => ['@id' => $websiteId],
        'about' => ['@id' => $organizationId],
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url' => $seoImage,
        ],
        'inLanguage' => 'pt-BR',
    ];

    $graph = [
        '@context' => 'https://schema.org',
        '@graph' => array_values(array_filter([
            array_filter($organization, static fn (mixed $value): bool => $value !== null && $value !== ''),
            $website,
            $webpage,
        ])),
    ];
@endphp

<script type="application/ld+json">{!! json_encode($graph, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
