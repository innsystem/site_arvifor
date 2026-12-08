@extends('admin.layouts.panel')

@section('title', 'Editar serviço — Painel ARVIFOR')

@section('heading', 'Editar serviço')

@section('panel')
    <form method="post" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.services._form')
        <div class="admin-form-actions">
            <button class="btn btn-arvifor" type="submit">Salvar serviço</button>
            <a class="btn btn-outline-arvifor" href="{{ route('admin.services.index') }}">Voltar</a>
            @if ($service->isPublished())
                <a class="btn btn-outline-arvifor" href="{{ route('site.service', $service) }}" target="_blank" rel="noopener noreferrer">Abrir no site</a>
            @endif
        </div>
    </form>
@endsection
