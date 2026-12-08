@extends('admin.base')

@section('title', 'Entrar — Painel ARVIFOR')

@section('body-class', 'admin-login-body')

@section('content')
    <main class="admin-login">
        <div class="admin-login-stack">
            <div class="admin-login-brand">
                <img src="{{ asset('images/arvifor_logo.png') }}" alt="ARVIFOR Industrial" width="220" height="37">
            </div>
            <section class="admin-login-card" aria-labelledby="login-titulo">
                <h1 id="login-titulo">Painel administrativo</h1>
                <p>Entre com seu e-mail e senha para gerenciar o conteúdo do site.</p>
                <form method="post" action="{{ route('admin.login.store') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Senha</label>
                        <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" id="password" autocomplete="current-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                        <label class="form-check-label" for="remember">Manter conectado</label>
                    </div>
                    <button class="btn btn-arvifor w-100" type="submit">Entrar</button>
                </form>
            </section>
            <p class="admin-credit">
                Desenvolvido por
                <a href="https://innsystem.com.br" target="_blank" rel="noopener noreferrer">InnSystem</a>
            </p>
        </div>
    </main>
@endsection
