@extends('site.base')

@section('title', 'Contato e orçamento — ARVIFOR')

@section('description', 'Fale com a ARVIFOR Industrial pelo WhatsApp, telefone ou e-mail e solicite um orçamento.')

@section('image', asset('images/corte-a-laser.jpg'))

@section('content')
    <section class="page-hero page-hero-plain" aria-labelledby="contato-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="contato-titulo" data-reveal="up">Contato e orçamento</h1>
            <p class="page-hero-lead reveal" data-reveal="fade">Descreva a peça, o material e as etapas que deseja cotar. Envie por e-mail ou fale conosco pelo WhatsApp.</p>
        </div>
    </section>

    <section class="page-body">
        <div class="container-xl">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <ul class="contact-list reveal" data-reveal="left">
                        <li>
                            <a href="tel:+5511910473456">
                                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                                (11) 9 1047-3456
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/5511910473456?text={{ urlencode('Olá! Vim pelo site da ARVIFOR e gostaria de solicitar um orçamento.') }}" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                WhatsApp
                            </a>
                        </li>
                        <li>
                            <a href="mailto:contato@arvifor.com.br">
                                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                                contato@arvifor.com.br
                            </a>
                        </li>
                        <li>
                            <a href="https://www.google.com/maps/search/?api=1&query=Estrada+Mary+Angels+Vieira+de+Souza,+555,+Filipinho,+Embu-Gua%C3%A7u+SP+06912-000" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                                Estrada Mary Angels Vieira de Souza, 555<br>
                                Filipinho – Embu-Guaçu/SP – CEP 06912-000
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <x-site.orcamento-form class="reveal" data-reveal="right" data-reveal-delay="120" />
                </div>
            </div>
        </div>
    </section>
@endsection
