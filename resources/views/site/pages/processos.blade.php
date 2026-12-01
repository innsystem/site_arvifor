@extends('site.base')

@section('title', 'Processos de transformação de metais — ARVIFOR')

@section('description', 'Referências visuais de corte a laser, solda a laser, corte e dobra, polimento e pintura eletrostática.')

@section('image', asset('images/corte-a-laser.jpg'))

@section('content')
    <section class="page-hero page-hero-plain" aria-labelledby="processos-pagina-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="processos-pagina-titulo" data-reveal="up">Processos</h1>
            <p class="page-hero-lead reveal" data-reveal="fade">Imagens de referência dos processos. As fotos da operação da ARVIFOR entram no lugar delas quando o cliente enviar.</p>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="process-grid">
                @foreach ($services as $service)
                    <article class="process-card reveal" data-reveal="zoom">
                        <button type="button" data-lightbox="{{ asset($service['image']) }}" data-lightbox-alt="{{ $service['alt'] }}" data-lightbox-caption="{{ $service['name'] }}. {{ $service['caption'] }}">
                            <img src="{{ asset($service['image']) }}" alt="{{ $service['alt'] }}" width="{{ $service['width'] }}" height="{{ $service['height'] }}" decoding="async" @if (! $loop->first) loading="lazy" @endif>
                            <span>Ampliar</span>
                        </button>
                        <h2>{{ $service['name'] }}</h2>
                        <p>{{ $service['caption'] }}</p>
                        <a href="{{ route('site.service', $service['slug']) }}">Ver o processo</a>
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
