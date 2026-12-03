@extends('site.base')

@section('title', 'ARVIFOR Industrial — Transformação de metais e fabricação')

@section('description', 'Soluções industriais em corte a laser, solda, corte e dobra, polimento e pintura eletrostática.')

@section('content')
    <section class="hero" style="--hero-image: url('{{ asset('images/corte-a-laser.jpg') }}')" aria-labelledby="hero-titulo">
        <div class="container-xl">
            <div class="hero-copy">
                <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
                <h1 class="reveal" id="hero-titulo" data-reveal="up">Fabricação de peças metálicas, do corte ao acabamento</h1>
                <a class="btn btn-arvifor reveal" data-reveal="up" href="#servicos">
                    Conheça nossos serviços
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
                        <a class="service-card reveal" data-reveal="up" href="{{ url('/servicos/corte-a-laser') }}">
                            <img src="{{ asset('images/corte-a-laser.jpg') }}" alt="Cabeçote de corte a laser sobre chapa metálica" width="1290" height="860" decoding="async" loading="lazy">
                            <span class="service-card-body">
                                <i class="bi bi-crosshair" aria-hidden="true"></i>
                                <strong>Corte a Laser</strong>
                            </span>
                        </a>
                        <a class="service-card reveal" data-reveal="up" href="{{ url('/servicos/solda-a-laser') }}">
                            <img src="{{ asset('images/solda-a-laser.jpg') }}" alt="Solda a laser unindo chapas de inox" width="1528" height="860" decoding="async" loading="lazy">
                            <span class="service-card-body">
                                <i class="bi bi-lightning-charge" aria-hidden="true"></i>
                                <strong>Solda a Laser</strong>
                            </span>
                        </a>
                        <a class="service-card reveal" data-reveal="up" href="{{ url('/servicos/corte-e-dobra') }}">
                            <img src="{{ asset('images/corte-e-dobra.jpg') }}" alt="Dobradeira conformando uma chapa metálica" width="1024" height="1024" decoding="async" loading="lazy">
                            <span class="service-card-body">
                                <i class="bi bi-arrow-90deg-down" aria-hidden="true"></i>
                                <strong>Corte e Dobra</strong>
                            </span>
                        </a>
                        <a class="service-card reveal" data-reveal="up" href="{{ url('/servicos/polimento') }}">
                            <img src="{{ asset('images/polimento.jpg') }}" alt="Polimento de chapa de inox" width="600" height="600" decoding="async" loading="lazy">
                            <span class="service-card-body">
                                <i class="bi bi-stars" aria-hidden="true"></i>
                                <strong>Polimento</strong>
                            </span>
                        </a>
                        <a class="service-card reveal" data-reveal="up" href="{{ url('/servicos/pintura-eletrostatica') }}">
                            <img src="{{ asset('images/pintura-eletrostatica.jpg') }}" alt="Pintura eletrostática em peças metálicas" width="1000" height="667" decoding="async" loading="lazy">
                            <span class="service-card-body">
                                <i class="bi bi-brush" aria-hidden="true"></i>
                                <strong>Pintura Eletrostática</strong>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-home" aria-labelledby="sobre-titulo">
        <div class="about-home-layout">
            <div class="about-visual reveal" data-reveal="left">
                <div class="about-photo">
                    <img src="{{ asset('images/corte-e-dobra.jpg') }}" alt="Chapa metálica sendo dobrada em prensa industrial" width="1024" height="1024" decoding="async" loading="lazy">
                </div>
                <span class="about-stripe" aria-hidden="true"></span>
            </div>
            <div class="about-copy reveal" data-reveal="right" data-reveal-delay="120">
                <p class="section-kicker">Sobre a ARVIFOR</p>
                <h2 id="sobre-titulo">Duas formas de contratar</h2>
                <div class="front-grid">
                    <article class="front-card">
                        <h3>Serviços industriais terceirizados</h3>
                        <p>Para empresas que precisam ampliar a capacidade produtiva, otimizar processos ou terceirizar etapas específicas da fabricação.</p>
                        <a href="{{ route('site.solution', 'terceirizacao-industrial') }}">Conhecer a terceirização</a>
                    </article>
                    <article class="front-card">
                        <h3>Fabricação sob medida</h3>
                        <p>Para empresas que possuem projetos, desenhos técnicos ou necessidades específicas e procuram um parceiro para fabricar peças, componentes e conjuntos metálicos personalizados.</p>
                        <a href="{{ route('site.solution', 'fabricacao-sob-medida') }}">Conhecer a fabricação</a>
                    </article>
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
                <p class="section-kicker">Nossos Trabalhos</p>
                <h2 id="projetos-titulo">Qualidade em cada detalhe</h2>
                <p class="works-home-lead">Conheça alguns dos nossos projetos e aplicações industriais.</p>
                <a class="btn btn-outline-arvifor" href="{{ url('/processos') }}">
                    Ver galeria
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="works-grid">
                <a class="works-card" href="{{ url('/servicos/corte-a-laser') }}">
                    <img src="{{ asset('images/corte-a-laser.jpg') }}" alt="Referência de corte a laser em chapa metálica" width="1290" height="860" decoding="async" loading="lazy">
                </a>
                <a class="works-card" href="{{ url('/servicos/solda-a-laser') }}">
                    <img src="{{ asset('images/solda-a-laser.jpg') }}" alt="Referência de solda a laser em chapas de inox" width="1528" height="860" decoding="async" loading="lazy">
                </a>
                <a class="works-card" href="{{ url('/servicos/corte-e-dobra') }}">
                    <img src="{{ asset('images/corte-e-dobra.jpg') }}" alt="Referência de dobra de chapa em prensa" width="1024" height="1024" decoding="async" loading="lazy">
                </a>
                <a class="works-card" href="{{ url('/servicos/polimento') }}">
                    <img src="{{ asset('images/polimento.jpg') }}" alt="Referência de polimento de chapa de inox" width="600" height="600" decoding="async" loading="lazy">
                </a>
                <a class="works-card" href="{{ url('/servicos/pintura-eletrostatica') }}">
                    <img src="{{ asset('images/pintura-eletrostatica.jpg') }}" alt="Referência de pintura eletrostática em peças metálicas" width="1000" height="667" decoding="async" loading="lazy">
                </a>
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
                <a class="btn btn-arvifor" href="https://wa.me/5511910473456?text={{ urlencode('Olá! Vim pelo site da ARVIFOR e gostaria de solicitar um orçamento.') }}" target="_blank" rel="noopener noreferrer">
                    Falar pelo WhatsApp
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="home-quote" aria-labelledby="orcamento-home-titulo">
        <div class="container-xl">
            <div class="home-quote-layout">
                <div class="reveal" data-reveal="left">
                    <p class="section-kicker">Orçamento</p>
                    <h2 id="orcamento-home-titulo">Conte o que o projeto precisa</h2>
                    <p>Descreva a peça, o material e as etapas. Envie por e-mail ou fale conosco pelo WhatsApp.</p>
                </div>
                <x-site.orcamento-form id-prefix="orcamento-home" class="reveal" data-reveal="up" />
            </div>
        </div>
    </section>
@endsection
