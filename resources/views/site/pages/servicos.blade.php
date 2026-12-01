@extends('site.base')

@section('title', 'Serviços de transformação de metais — ARVIFOR')

@section('description', 'Corte a laser, solda a laser, corte e dobra, polimento e pintura eletrostática para a indústria.')

@section('image', asset('images/corte-a-laser.jpg'))

@section('content')
    <section class="page-hero" style="--page-image: url('{{ asset('images/corte-a-laser.jpg') }}')" aria-labelledby="servicos-pagina-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="servicos-pagina-titulo" data-reveal="up">Nossos serviços</h1>
            <p class="page-hero-lead reveal" data-reveal="fade">Processos modernos e equipe qualificada para atender às mais diversas demandas da indústria.</p>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="service-list">
                @foreach ($services as $service)
                    <article class="service-list-card reveal" data-reveal="up">
                        <a href="{{ route('site.service', $service['slug']) }}">
                            <img src="{{ asset($service['image']) }}" alt="{{ $service['alt'] }}" width="{{ $service['width'] }}" height="{{ $service['height'] }}" decoding="async" @if (! $loop->first) loading="lazy" @endif>
                            <span>
                                <strong>{{ $service['name'] }}</strong>
                                <em>{{ $service['summary'] }}</em>
                            </span>
                        </a>
                    </article>
                @endforeach
            </div>

            <div class="page-split">
                <h2 class="reveal" data-reveal="up">Duas formas de contratar</h2>
                <p class="reveal" data-reveal="fade">Trabalhamos com corte a laser, solda a laser, corte e dobra, polimento e pintura eletrostática, oferecendo soluções tanto para serviços terceirizados quanto para projetos completos de fabricação.</p>
                <div class="front-grid">
                    <article class="front-card reveal" data-reveal="left">
                        <h3>Serviços industriais terceirizados</h3>
                        <p>Para empresas que precisam ampliar a capacidade produtiva, otimizar processos ou terceirizar etapas específicas da fabricação.</p>
                        <a href="{{ route('site.solution', 'terceirizacao-industrial') }}">Conhecer a terceirização</a>
                    </article>
                    <article class="front-card reveal" data-reveal="right">
                        <h3>Fabricação sob medida</h3>
                        <p>Para empresas que possuem projetos, desenhos técnicos ou necessidades específicas e procuram um parceiro para fabricar peças, componentes e conjuntos metálicos personalizados.</p>
                        <a href="{{ route('site.solution', 'fabricacao-sob-medida') }}">Conhecer a fabricação</a>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
