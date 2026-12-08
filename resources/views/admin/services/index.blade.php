@extends('admin.layouts.panel')

@section('title', 'Serviços — Painel ARVIFOR')

@section('heading', 'Serviços')

@section('panel')
    <div class="admin-toolbar">
        <p>Cadastro único. Alimenta Serviços, a página <code>/projetos</code>, a fileira Nossos Projetos e o campo Interesse.</p>
        <div class="admin-actions">
            <a class="btn btn-outline-arvifor" href="{{ route('admin.services.page.edit') }}">Texto da página</a>
            <a class="btn btn-outline-arvifor" href="{{ route('admin.projects.edit') }}">Textos de projetos</a>
            <a class="btn btn-arvifor" href="{{ route('admin.services.create') }}">Novo serviço</a>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Ordem</th>
                        <th scope="col">Nome</th>
                        <th scope="col">Endereço</th>
                        <th scope="col">Situação</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $service->sort_order }}</td>
                            <td>
                                <span class="admin-person">{{ $service->name }}</span>
                            </td>
                            <td><code>/servicos/{{ $service->slug }}</code></td>
                            <td>
                                <span class="admin-badge">{{ $service->status->label() }}</span>
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn btn-outline-arvifor btn-sm" href="{{ route('admin.services.edit', $service) }}">Editar</a>
                                    <form method="post" action="{{ route('admin.services.destroy', $service) }}" data-confirm-delete="O serviço sai do painel e deixa de aparecer no site.">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" type="submit">Remover</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Nenhum serviço cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
