@extends('site.base')

@section('title', $solution['title'])

@section('description', $solution['description'])

@section('image', asset($solution['image']))

@section('content')
    <section class="page-hero" style="--page-image: url('{{ asset($solution['image']) }}')" aria-labelledby="solucao-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="solucao-titulo" data-reveal="up">{{ $solution['name'] }}</h1>
            <p class="page-hero-lead reveal" data-reveal="fade">{{ $solution['intro'] }}</p>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <p class="page-audience reveal" data-reveal="fade">{{ $solution['audience'] }}</p>

            @if ($solution['link_services'])
                <ul class="solution-list">
                    @foreach ($services as $service)
                        <li class="reveal" data-reveal="up">
                            <a href="{{ route('site.service', $service['slug']) }}">{{ $service['name'] }}</a>
                            <span>{{ $service['summary'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <ul class="solution-list">
                    @foreach ($solution['items'] as $item)
                        <li class="reveal" data-reveal="up">
                            <strong>{{ $item }}</strong>
                        </li>
                    @endforeach
                </ul>
            @endif

            <p class="page-close reveal" data-reveal="fade">Da execução de um processo específico à fabricação de um componente completo, estamos preparados para transformar seu projeto em realidade.</p>

            <div class="reveal" data-reveal="up">
                @include('site.partials.orcamento')
            </div>
        </div>
    </section>
@endsection
