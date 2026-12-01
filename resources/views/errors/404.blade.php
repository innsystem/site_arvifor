@extends('site.base')

@section('title', 'Página não encontrada — ARVIFOR Industrial')

@section('description', 'O endereço não existe no site da ARVIFOR Industrial.')

@section('content')
    <section class="page-missing" aria-labelledby="pagina-ausente-titulo">
        <div class="container-xl">
            <p class="section-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="pagina-ausente-titulo" data-reveal="up">Não encontramos esta página.</h1>
            <p class="reveal" data-reveal="fade">O endereço não existe ou ainda vai entrar no ar. Volte ao início ou fale com a equipe pelo WhatsApp.</p>
            <div class="page-missing-actions reveal" data-reveal="up">
                <a class="btn btn-arvifor" href="{{ route('site.home') }}">
                    Voltar ao início
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="btn btn-outline-arvifor" href="https://wa.me/5511910473456?text={{ urlencode('Olá! Vim pelo site da ARVIFOR e gostaria de solicitar um orçamento.') }}" target="_blank" rel="noopener noreferrer">
                    Falar pelo WhatsApp
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
