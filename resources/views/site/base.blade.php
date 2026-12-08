<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings->title)</title>
    @include('site.partials.favicon')
    @include('site.partials.seo')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=barlow:400,500,600,700|barlow-condensed:600,700&display=swap" rel="stylesheet">
    @if (request()->routeIs('site.home'))
    <link rel="preload" as="image" href="{{ $homePage->mediaUrl() }}" fetchpriority="high">
    @endif
    @vite(['resources/css/site/custom_template.css', 'resources/js/site/custom_template.js'])
    <script>
        document.documentElement.classList.add("js");
    </script>
    @if (filled($settings->head_scripts))
    {!! $settings->head_scripts !!}
    @endif
</head>

<body>
    <a class="skip-link" href="#conteudo">Ir para o conteúdo</a>
    <div class="topbar">
        <div class="container-xl d-flex align-items-center justify-content-between gap-3">
            <ul class="topbar-contacts">
                @if ($settings->displayedPhone() !== '')
                <li>
                    <a href="tel:{{ $settings->telHref($settings->displayedPhone()) }}">
                        <i class="bi bi-telephone-fill" aria-hidden="true"></i>{{ $settings->displayedPhone() }}
                    </a>
                </li>
                @endif
                @if (filled($settings->contact_email))
                <li class="topbar-divider d-none d-md-block" aria-hidden="true"></li>
                <li class="d-none d-md-block">
                    <a href="mailto:{{ $settings->contact_email }}">
                        <i class="bi bi-envelope-fill" aria-hidden="true"></i>{{ $settings->contact_email }}
                    </a>
                </li>
                @endif
                @if ($settings->mapsUrl() !== '')
                <li class="topbar-divider d-none d-lg-block" aria-hidden="true"></li>
                <li class="d-none d-lg-block">
                    <a href="{{ $settings->mapsUrl() }}" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{{ $settings->address }}
                    </a>
                </li>
                @endif
            </ul>
            @include('site.partials.redes-sociais')
        </div>
    </div>

    <header class="site-header">
        <nav class="navbar navbar-expand-lg" aria-label="Principal">
            <div class="container-xl">
                <a class="navbar-brand py-0" href="{{ route('site.home') }}">
                    <img src="{{ asset('images/arvifor_logo.png') }}" alt="ARVIFOR Industrial — Da matéria-prima à peça pronta" width="342" height="58">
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
                                <a @class(['nav-link', 'active'=> ! request()->is('/') && request()->is('servicos', 'servicos/*')]) href="{{ route('site.services') }}" data-section="servicos" @if (! request()->is('/') && request()->is('servicos', 'servicos/*')) aria-current="page" @endif>Serviços</a>
                            </li>
                            <li class="nav-item">
                                <a @class(['nav-link', 'active'=> ! request()->is('/') && request()->is('sobre')]) href="{{ route('site.about') }}" data-section="sobre" @if (! request()->is('/') && request()->is('sobre')) aria-current="page" @endif>Sobre</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('site.home') }}#diferenciais" data-section="diferenciais">Diferenciais</a>
                            </li>
                            <li class="nav-item">
                                <a @class(['nav-link', 'active'=> ! request()->is('/') && request()->is('projetos')]) href="{{ route('site.projects') }}" data-section="projetos" @if (! request()->is('/') && request()->is('projetos')) aria-current="page" @endif>Projetos</a>
                            </li>
                            <li class="nav-item">
                                <a @class(['nav-link', 'active'=> ! request()->is('/') && request()->is('contato')]) href="{{ route('site.contact') }}" data-section="contato" @if (! request()->is('/') && request()->is('contato')) aria-current="page" @endif>Contato</a>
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
                        <img src="{{ asset('images/arvifor_logo.png') }}" alt="ARVIFOR Industrial" width="306" height="52">
                    </a>
                </div>
                <div class="col-lg-5 reveal" data-reveal="up">
                    <ul class="footer-contacts">
                        @if ($settings->displayedPhone() !== '')
                        <li>
                            <a href="tel:{{ $settings->telHref($settings->displayedPhone()) }}">
                                <i class="bi bi-telephone-fill" aria-hidden="true"></i>{{ $settings->displayedPhone() }}
                            </a>
                        </li>
                        @endif
                        @if (filled($settings->contact_email))
                        <li>
                            <a href="mailto:{{ $settings->contact_email }}">
                                <i class="bi bi-envelope-fill" aria-hidden="true"></i>{{ $settings->contact_email }}
                            </a>
                        </li>
                        @endif
                        @if ($settings->mapsUrl() !== '')
                        <li>
                            <a href="{{ $settings->mapsUrl() }}" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>{{ $settings->address }}
                            </a>
                        </li>
                        @endif
                        @if (filled($settings->business_hours))
                        <li>
                            <span>
                                <i class="bi bi-clock-fill" aria-hidden="true"></i>{{ $settings->business_hours }}
                            </span>
                        </li>
                        @endif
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
                <div class="footer-copy-block">
                    <span>© {{ date('Y') }} ARVIFOR INDUSTRIAL LTDA. Todos os direitos reservados.</span>
                    <span class="footer-credit">
                        Desenvolvido por
                        <a href="https://innsystem.com.br" target="_blank" rel="noopener noreferrer">InnSystem</a>
                    </span>
                </div>
                <span class="footer-legal">Política de Privacidade <span aria-hidden="true">|</span> Termos de Uso</span>
            </div>
        </div>
    </footer>

    @if ($settings->whatsappUrl() !== '')
    <a class="whatsapp-fab reveal" data-reveal="zoom" data-reveal-delay="280" href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" aria-label="Falar no WhatsApp">
        <i class="bi bi-whatsapp" aria-hidden="true"></i>
    </a>
    @endif

    @if (filled($settings->body_scripts))
    {!! $settings->body_scripts !!}
    @endif
</body>

</html>
