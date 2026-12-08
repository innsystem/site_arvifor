@extends('admin.layouts.panel')

@section('title', 'Usuários — Painel ARVIFOR')

@section('heading', 'Usuários')

@section('panel')
    <div class="admin-toolbar">
        <p>Quem está nesta lista entra no painel com e-mail e senha.</p>
        <a class="btn btn-arvifor" href="{{ route('admin.usuarios.create') }}">Novo usuário</a>
    </div>
    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Nome</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>
                                <span class="admin-person">{{ $user->name }}</span>
                                @if ($user->isProtectedAccount())
                                    <span class="admin-badge">Conta principal</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <div class="admin-actions">
                                    @can('update', $user)
                                        <a class="btn btn-outline-arvifor btn-sm" href="{{ route('admin.usuarios.edit', $user) }}">Editar</a>
                                    @endcan
                                    @can('delete', $user)
                                        <form method="post" action="{{ route('admin.usuarios.destroy', $user) }}" data-confirm-delete="O usuário perderá o acesso ao painel. Essa ação não pode ser desfeita.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm" type="submit">Remover</button>
                                        </form>
                                    @endcan
                                    @if ($user->isProtectedAccount() && auth()->id() !== $user->id)
                                        <span class="admin-muted">Somente o próprio usuário pode alterar esta conta.</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="admin-pagination">{{ $users->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
