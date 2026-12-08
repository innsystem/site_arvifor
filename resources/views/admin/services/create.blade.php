@extends('admin.layouts.panel')

@section('title', 'Novo serviço — Painel ARVIFOR')

@section('heading', 'Novo serviço')

@section('panel')
    <form method="post" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.services._form')
        <div class="admin-form-actions">
            <button class="btn btn-arvifor" type="submit">Cadastrar serviço</button>
            <a class="btn btn-outline-arvifor" href="{{ route('admin.services.index') }}">Voltar</a>
        </div>
    </form>
@endsection
