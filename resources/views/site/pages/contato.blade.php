@extends('site.base')

@section('title', 'Contato e orçamento — ARVIFOR')

@section('description', 'Fale com a ARVIFOR Industrial pelo WhatsApp, telefone ou e-mail e solicite um orçamento.')

@section('image', asset('images/corte-a-laser.jpg'))

@section('content')
    <section class="page-hero page-hero-plain" aria-labelledby="contato-titulo">
        <div class="container-xl">
            <p class="hero-kicker reveal" data-reveal="down">ARVIFOR INDUSTRIAL</p>
            <h1 class="reveal" id="contato-titulo" data-reveal="up">Contato e orçamento</h1>
            <p class="page-hero-lead reveal" data-reveal="fade">Conte o que o projeto precisa. A mensagem abre no WhatsApp, pronta para enviar.</p>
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
                    <form class="contact-form reveal" data-reveal="right" data-reveal-delay="120" data-orcamento novalidate>
                        <p class="form-alert" data-orcamento-erro hidden></p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="orcamento-nome">Nome</label>
                                <input class="form-control" id="orcamento-nome" name="nome" type="text" autocomplete="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="orcamento-empresa">Empresa</label>
                                <input class="form-control" id="orcamento-empresa" name="empresa" type="text" autocomplete="organization" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="orcamento-telefone">Telefone</label>
                                <input class="form-control" id="orcamento-telefone" name="telefone" type="tel" autocomplete="tel" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="orcamento-email">E-mail</label>
                                <input class="form-control" id="orcamento-email" name="email" type="email" autocomplete="email" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="orcamento-interesse">Interesse</label>
                                <select class="form-select" id="orcamento-interesse" name="interesse" required>
                                    <option value="">Selecione</option>
                                    @foreach ($interests as $interest)
                                        <option value="{{ $interest }}">{{ $interest }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="orcamento-mensagem">Mensagem</label>
                                <textarea class="form-control" id="orcamento-mensagem" name="mensagem" rows="5" required></textarea>
                            </div>
                        </div>
                        <button class="btn btn-arvifor" type="submit">
                            Abrir no WhatsApp
                            <i class="bi bi-whatsapp" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
