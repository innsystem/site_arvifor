@extends('site.base')

@section('title', $about->seo_title)

@section('description', $about->seo_description)

@section('image', $about->mediaUrl($about->hero_image))

@section('content')
    <section class="page-hero" style="--page-image: url('{{ $about->mediaUrl($about->hero_image) }}')" aria-labelledby="sobre-pagina-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">{{ $about->hero_kicker }}</p>
            <h1 class="reveal" id="sobre-pagina-titulo" data-reveal="up">{{ $about->hero_title }}</h1>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 reveal" data-reveal="left">
                    <img class="page-photo" src="{{ $about->mediaUrl($about->body_image) }}" alt="{{ $about->body_image_alt }}" width="1024" height="1024" decoding="async">
                </div>
                <div class="col-lg-6 reveal" data-reveal="right" data-reveal-delay="120">
                    @foreach ($about->paragraphList() as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                    <p class="page-close">{{ $about->closing }}</p>
                </div>
            </div>

            <div class="page-split">
                <h2 class="reveal" data-reveal="up">{{ $about->fronts_title }}</h2>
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

            <div class="reveal" data-reveal="up">
                @include('site.partials.orcamento', [
                    'quoteLabel' => $about->quote_button_label,
                    'whatsappLabel' => $about->whatsapp_button_label,
                ])
            </div>
        </div>
    </section>
@endsection
