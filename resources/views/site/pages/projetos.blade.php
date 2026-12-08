@extends('site.base')

@section('title', $projectsPage->seo_title)

@section('description', $projectsPage->seo_description)

@section('image', $seoImage)

@section('content')
    @php
        $openingLead = $projectsPage->openingLead();
    @endphp

    <section class="page-hero page-hero-plain" aria-labelledby="projetos-pagina-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">{{ $projectsPage->hero_kicker }}</p>
            <h1 class="reveal" id="projetos-pagina-titulo" data-reveal="up">{{ $projectsPage->hero_title }}</h1>
            @if ($openingLead !== '')
                <p class="page-hero-lead reveal" data-reveal="fade">{{ $openingLead }}</p>
            @endif
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="process-grid">
                @foreach ($services as $service)
                    @php
                        $lightboxCaption = trim($service->name.'. '.$service->caption);
                    @endphp
                    <article class="process-card reveal" data-reveal="zoom">
                        <button type="button" data-lightbox="{{ $service->mediaUrl() }}" data-lightbox-alt="{{ $service->image_alt }}" data-lightbox-caption="{{ $lightboxCaption }}">
                            <img src="{{ $service->mediaUrl() }}" alt="{{ $service->image_alt }}" width="{{ $service->image_width }}" height="{{ $service->image_height }}" decoding="async" @if (! $loop->first) loading="lazy" @endif>
                            <span>Ampliar</span>
                        </button>
                        <h2>{{ $service->name }}</h2>
                        <p>{{ $service->caption }}</p>
                        <a href="{{ route('site.service', $service) }}">Ver o processo</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <dialog class="process-lightbox" id="processo-lightbox">
        <button type="button" data-lightbox-close>Fechar</button>
        <img alt="" width="1290" height="860">
        <p></p>
    </dialog>
@endsection
