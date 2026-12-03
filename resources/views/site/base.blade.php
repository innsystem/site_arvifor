<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ARVIFOR Industrial')</title>
    @include('site.partials.favicon')
    <meta name="description" content="@yield('description', 'Soluções em transformação de metais e fabricação industrial.')">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ARVIFOR Industrial">
    <meta property="og:title" content="@yield('title', 'ARVIFOR Industrial')">
    <meta property="og:description" content="@yield('description', 'Soluções em transformação de metais e fabricação industrial.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('image', asset('images/corte-a-laser.jpg'))">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=barlow:400,500,600,700|barlow-condensed:600,700&display=swap" rel="stylesheet">
    @if (request()->routeIs('site.home'))
    <link rel="preload" as="image" href="{{ asset('images/corte-a-laser.jpg') }}" fetchpriority="high">
    @endif
    @vite(['resources/css/site/custom_template.css', 'resources/js/site/custom_template.js'])
    <script>
        document.documentElement.classList.add("js");
    </script>
</head>

<body>
    <a class="skip-link" href="#conteudo">Ir para o conteúdo</a>
    <div class="topbar">
        <div class="container-xl d-flex align-items-center justify-content-between gap-3">
            <ul class="topbar-contacts">
                <li>
                    <a href="tel:+5511910473456">
                        <i class="bi bi-telephone-fill" aria-hidden="true"></i>(11) 9 1047-3456
                    </a>
                </li>
                <li class="topbar-divider d-none d-md-block" aria-hidden="true"></li>
                <li class="d-none d-md-block">
                    <a href="mailto:contato@arvifor.com.br">
                        <i class="bi bi-envelope-fill" aria-hidden="true"></i>contato@arvifor.com.br
                    </a>
                </li>
                <li class="topbar-divider d-none d-lg-block" aria-hidden="true"></li>
                <li class="d-none d-lg-block">
                    <a href="https://www.google.com/maps/search/?api=1&query=Estrada+Mary+Angels+Vieira+de+Souza,+555,+Filipinho,+Embu-Gua%C3%A7u+SP+06912-000" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Estrada Mary Angels Vieira de Souza, 555 – Filipinho – Embu Guaçu/SP
                    </a>
                </li>
            </ul>
            @include('site.partials.redes-sociais')
        </div>
    </div>

    <header class="site-header">
        <nav class="navbar navbar-expand-lg" aria-label="Principal">
            <div class="container-xl">
                <a class="navbar-brand py-0" href="{{ route('site.home') }}">
                    <img src="{{ asset('images/logo-arvifor.png') }}" alt="ARVIFOR Industrial — Da matéria-prima à peça pronta" width="286" height="58">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navegacao-site" aria-controls="navegacao-site" aria-label="Abrir menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="offcanvas offcanvas-end" tabindex="-1" id="navegacao-site" aria-labelledby="navegacao-titulo">
                    <div class="offcanvas-header">
                        <p class="offcanvas-title" id="navegacao-titulo">Menu</p>
                        <button class="btn-close" type="button" data-bs-dismiss="offcanvas" aria-label="Fechar menu"></button>
                    </div>
                    <div class="offcanvas-body">
                        <ul class="navbar-nav ms-lg-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a @class(['nav-link', 'active'=> request()->is('/')]) href="{{ route('site.home') }}" @if(request()->is('/')) aria-current="page" @endif>Início</a>
                            </li>
                            <li class="nav-item">
                                <a @class(['nav-link', 'active'=> request()->is('sobre')]) href="{{ url('/sobre') }}" @if(request()->is('sobre')) aria-current="page" @endif>Sobre Nós</a>
                            </li>
                            <li class="nav-item">
                                <a @class(['nav-link', 'active'=> request()->is('servicos', 'servicos/*')]) href="{{ url('/servicos') }}" @if(request()->is('servicos', 'servicos/*')) aria-current="page" @endif>Serviços</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ request()->is('/') ? '#diferenciais' : route('site.home').'#diferenciais' }}">Diferenciais</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ request()->is('/') ? '#projetos' : route('site.home').'#projetos' }}">Projetos</a>
                            </li>
                            <li class="nav-item">
                                <a @class(['nav-link', 'active'=> request()->is('contato')]) href="{{ url('/contato') }}" @if(request()->is('contato')) aria-current="page" @endif>Contato</a>
                            </li>
                        </ul>
                        <a class="btn btn-arvifor ms-lg-3" href="{{ url('/contato') }}">
                            Solicitar Orçamento
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="site-main" id="conteudo">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container-xl py-4 py-lg-5">
            <div class="row align-items-center gy-4">
                <div class="col-lg-4 reveal" data-reveal="up">
                    <a class="footer-logo" href="{{ route('site.home') }}">
                        <img src="{{ asset('images/logo-arvifor.png') }}" alt="ARVIFOR Industrial" width="256" height="52">
                    </a>
                </div>
                <div class="col-lg-5 reveal" data-reveal="up">
                    <ul class="footer-contacts">
                        <li>
                            <a href="tel:+5511910473456">
                                <i class="bi bi-telephone-fill" aria-hidden="true"></i>(11) 9 1047-3456
                            </a>
                        </li>
                        <li>
                            <a href="mailto:contato@arvifor.com.br">
                                <i class="bi bi-envelope-fill" aria-hidden="true"></i>contato@arvifor.com.br
                            </a>
                        </li>
                        <li>
                            <a href="https://www.google.com/maps/search/?api=1&query=Estrada+Mary+Angels+Vieira+de+Souza,+555,+Filipinho,+Embu-Gua%C3%A7u+SP+06912-000" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Estrada Mary Angels Vieira de Souza, 555<br>
                                Filipinho – Embu Guaçu/SP – CEP: 06912-000
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 reveal text-lg-end" data-reveal="up">
                    <span class="footer-social-label">Siga-nos</span>
                    @include('site.partials.redes-sociais')
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container-xl py-3 d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>© {{ date('Y') }} ARVIFOR INDUSTRIAL LTDA. Todos os direitos reservados.</span>
                <span class="footer-legal">Política de Privacidade <span aria-hidden="true">|</span> Termos de Uso</span>
            </div>
        </div>
    </footer>

    <a class="whatsapp-fab reveal" data-reveal="zoom" data-reveal-delay="280" href="https://wa.me/5511910473456?text={{ urlencode('Olá! Vim pelo site da ARVIFOR e gostaria de solicitar um orçamento.') }}" target="_blank" rel="noopener noreferrer" aria-label="Falar no WhatsApp">
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
    </a>
</body>

</html>