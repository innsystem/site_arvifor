@extends('site.base')

@section('title', $page->seo_title)

@section('description', $page->seo_description)

@section('image', $page->mediaUrl($page->hero_image))

@section('content')
    <section class="page-hero" style="--page-image: url('{{ $page->mediaUrl($page->hero_image) }}')" aria-labelledby="servicos-pagina-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">{{ $page->hero_kicker }}</p>
            <h1 class="reveal" id="servicos-pagina-titulo" data-reveal="up">{{ $page->hero_title }}</h1>
            <p class="page-hero-lead reveal" data-reveal="fade">{{ $page->hero_lead }}</p>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="service-list">
                @foreach ($services as $service)
                    <article class="service-list-card reveal" data-reveal="up">
                        <a href="{{ route('site.service', $service->slug) }}">
                            <img src="{{ $service->mediaUrl() }}" alt="{{ $service->image_alt }}" width="{{ $service->image_width }}" height="{{ $service->image_height }}" decoding="async" @if (! $loop->first) loading="lazy" @endif>
                            <span>
                                <strong>{{ $service->name }}</strong>
                                <em>{{ $service->summary }}</em>
                            </span>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="page-split">
                <h2 class="reveal" data-reveal="up">{{ $page->fronts_title }}</h2>
                <p class="reveal" data-reveal="fade">{{ $page->fronts_lead }}</p>
                <div class="front-grid">
                    @foreach ($solutionCards as $index => $card)
                        <article class="front-card reveal" data-reveal="{{ $index === 0 ? 'left' : 'right' }}">
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['text'] }}</p>
                            <a href="{{ url($card['link_url']) }}">{{ $card['link_label'] }}</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
