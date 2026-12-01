@extends('site.base')

@section('title', 'ARVIFOR Industrial — Transformação de metais e fabricação')

@section('description', 'Soluções industriais em corte a laser, solda, corte e dobra, polimento e pintura eletrostática.')

@section('content')
    <section class="hero" style="--hero-image: url('{{ asset('images/corte-a-laser.jpg') }}')" aria-labelledby="hero-titulo">
        <div class="container-xl">
            <div class="hero-copy">
                <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
                <h1 class="reveal" id="hero-titulo" data-reveal="up">Soluções em caldeiraria e transformação de metais</h1>
                <p class="hero-lead reveal" data-reveal="fade">Precisão, qualidade e compromisso em cada projeto, do corte ao acabamento.</p>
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
                    <h2 id="servicos-titulo">Tecnologia e qualidade para o seu projeto</h2>
                    <p class="services-home-lead">Processos modernos e equipe qualificada para atender às mais diversas demandas da indústria.</p>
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
        <div class="container-xl">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="about-photo reveal" data-reveal="left">
                        <img src="{{ asset('images/corte-e-dobra.jpg') }}" alt="Chapa metálica sendo dobrada em prensa industrial" width="1024" height="1024" decoding="async" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 reveal" data-reveal="right" data-reveal-delay="120">
                    <p class="section-kicker">Sobre a ARVIFOR</p>
                    <h2 id="sobre-titulo">Experiência que transforma, precisão que constrói.</h2>
                    <p>A ARVIFOR INDUSTRIAL nasce com o propósito de oferecer soluções em caldeiraria e transformação de metais, unindo conhecimento técnico, experiência de mercado e compromisso com a qualidade.</p>
                    <p>Atuamos com corte a laser, solda a laser, corte e dobra de chapas, polimento e pintura eletrostática, entregando resultados com excelência e respeito aos prazos.</p>
                    <a class="btn btn-arvifor" href="{{ url('/sobre') }}">
                        Saiba mais sobre nós
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="differentials" id="diferenciais" aria-labelledby="diferenciais-titulo">
        <div class="container-xl">
            <div class="row align-items-start g-4 g-lg-5">
                <div class="col-lg-3 reveal" data-reveal="left">
                    <h2 id="diferenciais-titulo">Nossos<br>Diferenciais</h2>
                </div>
                <div class="col-lg-9">
                    <div class="differential-grid">
                        <article class="differential-item reveal" data-reveal="up">
                            <i class="bi bi-bullseye" aria-hidden="true"></i>
                            <h3>Precisão nos processos</h3>
                            <p>Atenção às especificações técnicas e aos detalhes de cada projeto.</p>
                        </article>
                        <article class="differential-item reveal" data-reveal="up">
                            <i class="bi bi-people" aria-hidden="true"></i>
                            <h3>Experiência no setor</h3>
                            <p>Conhecimento adquirido ao longo de anos de atuação no segmento industrial.</p>
                        </article>
                        <article class="differential-item reveal" data-reveal="up">
                            <i class="bi bi-gear" aria-hidden="true"></i>
                            <h3>Soluções industriais</h3>
                            <p>Diferentes processos de transformação de metais para atender às demandas dos clientes.</p>
                        </article>
                        <article class="differential-item reveal" data-reveal="up">
                            <i class="bi bi-shield-check" aria-hidden="true"></i>
                            <h3>Compromisso com o cliente</h3>
                            <p>Relacionamentos baseados em transparência, responsabilidade e confiança.</p>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="works-home" id="projetos" aria-labelledby="projetos-titulo">
        <div class="container-xl">
            <div class="row align-items-start g-4 g-lg-5">
                <div class="col-lg-3 reveal" data-reveal="left">
                    <p class="section-kicker">Nossos Trabalhos</p>
                    <h2 id="projetos-titulo">Qualidade em cada detalhe</h2>
                    <p class="works-home-lead">Corte, solda, dobra e acabamento. As fotos são referência dos processos, até chegarem as imagens da operação.</p>
                    <a class="btn btn-outline-arvifor" href="{{ url('/processos') }}">
                        Ver galeria
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="col-lg-9">
                    <div class="works-grid">
                        <a class="works-card reveal" data-reveal="zoom" href="{{ url('/servicos/corte-a-laser') }}">
                            <img src="{{ asset('images/corte-a-laser.jpg') }}" alt="Referência de corte a laser em chapa metálica" width="1290" height="860" decoding="async" loading="lazy">
                        </a>
                        <a class="works-card reveal" data-reveal="zoom" href="{{ url('/servicos/solda-a-laser') }}">
                            <img src="{{ asset('images/solda-a-laser.jpg') }}" alt="Referência de solda a laser em chapas de inox" width="1528" height="860" decoding="async" loading="lazy">
                        </a>
                        <a class="works-card reveal" data-reveal="zoom" href="{{ url('/servicos/corte-e-dobra') }}">
                            <img src="{{ asset('images/corte-e-dobra.jpg') }}" alt="Referência de dobra de chapa em prensa" width="1024" height="1024" decoding="async" loading="lazy">
                        </a>
                        <a class="works-card reveal" data-reveal="zoom" href="{{ url('/servicos/polimento') }}">
                            <img src="{{ asset('images/polimento.jpg') }}" alt="Referência de polimento de chapa de inox" width="600" height="600" decoding="async" loading="lazy">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-home" style="--cta-image: url('{{ asset('images/pintura-eletrostatica.jpg') }}')" aria-labelledby="cta-titulo">
        <div class="container-xl">
            <div class="cta-home-copy reveal" data-reveal="up">
                <h2 id="cta-titulo">Seu projeto merece precisão e qualidade.</h2>
                <p>Na ARVIFOR, cada projeto é tratado com atenção às suas especificações e necessidades. Entre em contato com nossa equipe e solicite um orçamento para seu próximo projeto industrial.</p>
                <p class="cta-home-line">ARVIFOR INDUSTRIAL — Soluções em transformação de metais.</p>
                <div class="cta-home-actions">
                    <a class="btn btn-arvifor" href="https://wa.me/5511910473456?text={{ urlencode('Olá! Vim pelo site da ARVIFOR e gostaria de solicitar um orçamento.') }}" target="_blank" rel="noopener noreferrer">
                        Falar pelo WhatsApp
                        <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    </a>
                    <a class="cta-home-form" href="{{ url('/contato') }}">Preferir o formulário</a>
                </div>
            </div>
        </div>
    </section>
@endsection
