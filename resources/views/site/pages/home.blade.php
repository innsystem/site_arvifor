@extends('site.base')

@section('title', 'ARVIFOR Industrial — Transformação de metais e fabricação')

@section('description', 'Soluções industriais em corte a laser, solda, corte e dobra, polimento e pintura eletrostática.')

@section('content')
    <section class="hero" style="--hero-image: url('{{ $homePage->mediaUrl() }}')" aria-labelledby="hero-titulo">
        <div class="container-xl">
            <div class="hero-copy">
                <p class="hero-kicker reveal" data-reveal="down">{{ $homePage->hero_kicker }}</p>
                <h1 class="reveal" id="hero-titulo" data-reveal="up">{{ $homePage->hero_title }}</h1>
                <a class="btn btn-arvifor reveal" data-reveal="up" href="{{ $homePage->hero_button_url }}">
                    {{ $homePage->hero_button_label }}
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="services-home" id="servicos" aria-labelledby="servicos-titulo">
        <div class="container-xl">
            <div class="row align-items-center g-4 g-xl-5">
                <div class="col-xl-3 reveal" data-reveal="left">
                    <p class="section-kicker">Nossos Serviços</p>
                    <h2 id="servicos-titulo">Da matéria-prima à peça pronta</h2>
                    <p class="services-home-lead">A ARVIFOR oferece corte a laser, dobra, solda a laser, usinagem e acabamento. Envie o desenho da sua peça e informe as etapas que deseja cotar.</p>
                    <a class="btn btn-outline-arvifor" href="{{ url('/servicos') }}">
                        Ver todos os serviços
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="col-xl-9">
                    <div class="service-grid">
                        @foreach ($services as $service)
                            <a class="service-card reveal" data-reveal="up" href="{{ route('site.service', $service->slug) }}">
                                <img src="{{ $service->mediaUrl() }}" alt="{{ $service->image_alt }}" width="{{ $service->image_width }}" height="{{ $service->image_height }}" decoding="async" loading="lazy">
                                <span class="service-card-body">
                                    <i class="bi {{ $service->icon }}" aria-hidden="true"></i>
                                    <strong>{{ $service->name }}</strong>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-home" id="sobre" aria-labelledby="sobre-titulo">
        <div class="about-home-layout">
            <div class="about-visual reveal" data-reveal="left">
                <div class="about-photo">
                    <img src="{{ $about->mediaUrl($about->fronts_image) }}" alt="{{ $about->fronts_image_alt }}" width="1024" height="1024" decoding="async" loading="lazy">
                </div>
                <span class="about-stripe" aria-hidden="true"></span>
            </div>
            <div class="about-copy reveal" data-reveal="right" data-reveal-delay="120">
                <p class="section-kicker">{{ $about->fronts_kicker }}</p>
                <h2 id="sobre-titulo">{{ $about->fronts_title }}</h2>
                <div class="front-grid">
                    @foreach ($solutionCards as $card)
                        <article class="front-card">
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['text'] }}</p>
                            <a href="{{ url($card['link_url']) }}">{{ $card['link_label'] }}</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="differentials" id="diferenciais" aria-labelledby="diferenciais-titulo">
        <div class="container-xl">
            <div class="row align-items-start g-4 g-lg-5">
                <div class="col-lg-3 reveal differentials-heading" data-reveal="left">
                    <h2 id="diferenciais-titulo">Nossos<br>Diferenciais</h2>
                </div>
                <div class="col-lg-9">
                    <div class="differential-grid">
                        <article class="differential-item reveal" data-reveal="up">
                            <i class="bi bi-bullseye" aria-hidden="true"></i>
                            <h3>Precisão nos processos</h3>
                            <p>Atenção aos detalhes em cada projeto.</p>
                        </article>
                        <article class="differential-item reveal" data-reveal="up">
                            <i class="bi bi-people" aria-hidden="true"></i>
                            <h3>Experiência no setor</h3>
                            <p>Conhecimento para entregar as melhores soluções.</p>
                        </article>
                        <article class="differential-item reveal" data-reveal="up">
                            <i aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m11 17 2 2a1 1 0 1 0 3-3"/>
                                    <path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/>
                                    <path d="m21 3 1 11h-2"/>
                                    <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/>
                                    <path d="M3 4h8"/>
                                </svg>
                            </i>
                            <h3>Soluções industriais</h3>
                            <p>Processos completos para sua demanda.</p>
                        </article>
                        <article class="differential-item reveal" data-reveal="up">
                            <i class="bi bi-shield-check" aria-hidden="true"></i>
                            <h3>Compromisso com o cliente</h3>
                            <p>Relacionamentos baseados em confiança.</p>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="works-home" id="projetos" aria-labelledby="projetos-titulo">
        <div class="works-home-layout">
            <div class="works-home-copy reveal" data-reveal="left">
                <p class="section-kicker">Nossos Projetos</p>
                <h2 id="projetos-titulo">Qualidade em cada detalhe</h2>
                <p class="works-home-lead">Conheça alguns dos nossos projetos e aplicações industriais.</p>
                <a class="btn btn-outline-arvifor" href="{{ route('site.projects') }}">
                    Ver projetos
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="works-grid">
                @foreach ($homeProjectServices as $service)
                    <a class="works-card" href="{{ route('site.service', $service) }}">
                        <img src="{{ $service->mediaUrl() }}" alt="{{ $service->image_alt }}" width="{{ $service->image_width }}" height="{{ $service->image_height }}" decoding="async" loading="lazy">
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-home" style="--cta-image: url('{{ asset('images/pintura-eletrostatica.jpg') }}')" aria-labelledby="cta-titulo">
        <div class="container-xl">
            <div class="cta-home-bar reveal" data-reveal="up">
                <div class="cta-home-copy">
                    <h2 id="cta-titulo">Vamos transformar seu projeto em realidade?</h2>
                    <p>Entre em contato e solicite um orçamento sem compromisso.</p>
                </div>
                <a class="btn btn-arvifor" href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener noreferrer">
                    Falar pelo WhatsApp
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="home-quote" id="contato" aria-labelledby="orcamento-home-titulo">
        <div class="container-xl">
            <div class="home-quote-layout">
                <div class="reveal" data-reveal="left">
                    <p class="section-kicker">{{ $contactPage->home_kicker }}</p>
                    <h2 id="orcamento-home-titulo">{{ $contactPage->home_title }}</h2>
                    <p>{{ $contactPage->home_lead }}</p>
                </div>
                <x-site.orcamento-form id-prefix="orcamento-home" class="reveal" data-reveal="up" />
            </div>
        </div>
    </section>
@endsection
