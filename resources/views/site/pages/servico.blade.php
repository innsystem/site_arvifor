@extends('site.base')

@section('title', $service->seo_title)

@section('description', $service->seo_description)

@section('image', $service->mediaUrl())

@section('content')
    <section class="page-hero" style="--page-image: url('{{ $service->mediaUrl() }}')" aria-labelledby="servico-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="servico-titulo" data-reveal="up">{{ $service->name }}</h1>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 reveal" data-reveal="left">
                    <img class="page-photo" src="{{ $service->mediaUrl() }}" alt="{{ $service->image_alt }}" width="{{ $service->image_width }}" height="{{ $service->image_height }}" decoding="async">
                    <p class="page-note">{{ $service->caption }}</p>
                </div>
                <div class="col-lg-6 reveal" data-reveal="right" data-reveal-delay="120">
                    <p>{{ $service->body }}</p>
                    <p>Este processo atende a terceirização industrial e a fabricação sob medida.</p>
                    <p class="page-links">
                        @foreach ($solutionCards as $card)
                            <a href="{{ route('site.about') }}">{{ $card['title'] }}</a>
                        @endforeach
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
