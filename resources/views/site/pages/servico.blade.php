@extends('site.base')

@section('title', $service['title'])

@section('description', $service['description'])

@section('image', asset($service['image']))

@section('content')
    <section class="page-hero" style="--page-image: url('{{ asset($service['image']) }}')" aria-labelledby="servico-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="servico-titulo" data-reveal="up">{{ $service['name'] }}</h1>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 reveal" data-reveal="left">
                    <img class="page-photo" src="{{ asset($service['image']) }}" alt="{{ $service['alt'] }}" width="{{ $service['width'] }}" height="{{ $service['height'] }}" decoding="async">
                    <p class="page-note">Imagem de referência do processo.</p>
                </div>
                <div class="col-lg-6 reveal" data-reveal="right" data-reveal-delay="120">
                    <p>{{ $service['text'] }}</p>
                    <p>Este processo atende a terceirização industrial e a fabricação sob medida.</p>
                    <p class="page-links">
                        <a href="{{ route('site.solution', 'terceirizacao-industrial') }}">Serviços industriais terceirizados</a>
                        <a href="{{ route('site.solution', 'fabricacao-sob-medida') }}">Fabricação sob medida</a>
                    </p>
                    @include('site.partials.orcamento')
                    <p class="page-links">
                        <a href="{{ route('site.services') }}">Ver todos os serviços</a>
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
