@extends('site.base')

@section('title', 'Sobre a ARVIFOR Industrial')

@section('description', 'A ARVIFOR INDUSTRIAL nasce com o propósito de oferecer soluções em caldeiraria e transformação de metais, unindo conhecimento técnico, experiência de mercado e compromisso com a qualidade.')

@section('image', asset('images/corte-e-dobra.jpg'))

@section('content')
    <section class="page-hero" style="--page-image: url('{{ asset('images/corte-e-dobra.jpg') }}')" aria-labelledby="sobre-pagina-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="sobre-pagina-titulo" data-reveal="up">Sobre a ARVIFOR</h1>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 reveal" data-reveal="left">
                    <img class="page-photo" src="{{ asset('images/corte-e-dobra.jpg') }}" alt="Referência de dobra de chapa em prensa industrial" width="1024" height="1024" decoding="async">
                </div>
                <div class="col-lg-6 reveal" data-reveal="right" data-reveal-delay="120">
                    <p>A ARVIFOR INDUSTRIAL nasce com o propósito de oferecer soluções em caldeiraria e transformação de metais, unindo conhecimento técnico, experiência de mercado e compromisso com a qualidade.</p>
                    <p>Nossa história é construída a partir de anos de experiência no setor industrial, acompanhando processos, desenvolvendo soluções e entendendo as necessidades de cada projeto. Agora, com uma nova marca, iniciamos uma trajetória própria, trazendo essa bagagem para oferecer serviços com precisão, eficiência e responsabilidade.</p>
                    <p>Atuamos com corte a laser, solda a laser, corte e dobra de chapas, polimento e pintura eletrostática, atendendo às diferentes demandas da indústria e oferecendo soluções que valorizam cada etapa do processo produtivo.</p>
                    <p>Nosso compromisso é entregar qualidade em cada detalhe, respeitando as especificações técnicas, os prazos e as necessidades de nossos clientes.</p>
                    <p class="page-close">ARVIFOR. Experiência que transforma, precisão que constrói.</p>
                </div>
            </div>

            <div class="page-split">
                <h2 class="reveal" data-reveal="up">Duas formas de contratar</h2>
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

            <div class="reveal" data-reveal="up">
                @include('site.partials.orcamento')
            </div>
        </div>
    </section>
@endsection
