@extends('admin.layouts.panel')

@section('title', 'Painel — ARVIFOR')

@section('heading', 'Painel')

@section('panel')
    <section class="admin-intro">
        <h2>Olá, {{ auth()->user()->name }}</h2>
        <p>A partir daqui o conteúdo público do site passa a ser administrado.</p>
    </section>
    <div class="row g-3">
        <div class="col-md-4 col-xl-2">
            <a class="admin-stat" href="{{ route('admin.home.edit') }}">
                <span class="admin-stat-icon"><i class="fa-solid fa-house" aria-hidden="true"></i></span>
                <span>
                    <strong>Inicial</strong>
                    <small>Abertura</small>
                </span>
            </a>
        </div>
        <div class="col-md-4 col-xl-2">
            <a class="admin-stat" href="{{ route('admin.about.edit') }}">
                <span class="admin-stat-icon"><i class="fa-solid fa-building" aria-hidden="true"></i></span>
                <span>
                    <strong>Sobre</strong>
                    <small>Textos e fotos</small>
                </span>
            </a>
        </div>
        <div class="col-md-4 col-xl-2">
            <a class="admin-stat" href="{{ route('admin.services.index') }}">
                <span class="admin-stat-icon"><i class="fa-solid fa-gears" aria-hidden="true"></i></span>
                <span>
                    <strong>Serviços</strong>
                    <small>Processos</small>
                </span>
            </a>
        </div>
        <div class="col-md-4 col-xl-2">
            <a class="admin-stat" href="{{ route('admin.projects.edit') }}">
                <span class="admin-stat-icon"><i class="fa-solid fa-images" aria-hidden="true"></i></span>
                <span>
                    <strong>Projetos</strong>
                    <small>Página /projetos</small>
                </span>
            </a>
        </div>
        <div class="col-md-4 col-xl-2">
            <a class="admin-stat" href="{{ route('admin.contact.edit') }}">
                <span class="admin-stat-icon"><i class="fa-solid fa-address-book" aria-hidden="true"></i></span>
                <span>
                    <strong>Contato</strong>
                    <small>Página e orçamento</small>
                </span>
            </a>
        </div>
        <div class="col-md-4 col-xl-2">
            <a class="admin-stat" href="{{ route('admin.usuarios.index') }}">
                <span class="admin-stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                <span>
                    <strong>{{ $usersCount }}</strong>
                    <small>{{ $usersCount === 1 ? 'usuário com acesso' : 'usuários com acesso' }}</small>
                </span>
            </a>
        </div>
        <div class="col-md-4 col-xl-2">
            <a class="admin-stat" href="{{ route('admin.settings.edit') }}">
                <span class="admin-stat-icon"><i class="fa-solid fa-sliders" aria-hidden="true"></i></span>
                <span>
                    <strong>Configurações</strong>
                    <small>Contato e scripts</small>
                </span>
            </a>
        </div>
    </div>
@endsection
