@extends('admin.base')

@section('content')
    <div class="admin-shell">
        <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="admin-menu" aria-label="Menu do painel">
            <div class="offcanvas-header admin-sidebar-header d-lg-none">
                <span class="offcanvas-title">Menu</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#admin-menu" aria-label="Fechar menu"></button>
            </div>
            <div class="offcanvas-body admin-sidebar-body">
                <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('images/arvifor_logo.png') }}" alt="ARVIFOR Industrial" width="220" height="37">
                </a>
                <nav class="admin-nav">
                    <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                        Painel
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.home.*') ? 'active' : '' }}" href="{{ route('admin.home.edit') }}">
                        <i class="fa-solid fa-house" aria-hidden="true"></i>
                        Inicial
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.about.*') ? 'active' : '' }}" href="{{ route('admin.about.edit') }}">
                        <i class="fa-solid fa-building" aria-hidden="true"></i>
                        Sobre
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                        <i class="fa-solid fa-gears" aria-hidden="true"></i>
                        Serviços
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.edit') }}">
                        <i class="fa-solid fa-images" aria-hidden="true"></i>
                        Projetos
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.contact.*') ? 'active' : '' }}" href="{{ route('admin.contact.edit') }}">
                        <i class="fa-solid fa-address-book" aria-hidden="true"></i>
                        Contato
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}">
                        <i class="fa-solid fa-users" aria-hidden="true"></i>
                        Usuários
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">
                        <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                        Configurações
                    </a>
                    <a class="admin-nav-link" href="{{ route('site.home') }}" target="_blank" rel="noopener noreferrer">
                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        Ver o site
                    </a>
                </nav>
                <form class="admin-logout" method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                        Sair
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="admin-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#admin-menu" aria-controls="admin-menu" aria-label="Abrir menu">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>
                <div>
                    <p class="admin-kicker">ARVIFOR Industrial</p>
                    <h1>@yield('heading')</h1>
                </div>
                <div class="admin-user">
                    <span>{{ auth()->user()->name }}</span>
                    <small>{{ auth()->user()->email }}</small>
                </div>
            </header>
            <main class="admin-page" id="conteudo">
                @yield('panel')
            </main>
            <p class="admin-content-credit">
                Desenvolvido por
                <a href="https://innsystem.com.br" target="_blank" rel="noopener noreferrer">InnSystem</a>
            </p>
        </div>
    </div>

    @include('admin.partials.image-crop-modal')
@endsection
