@php
    $editing = isset($user);
@endphp

<form method="post" action="{{ $editing ? route('admin.usuarios.update', $user) : route('admin.usuarios.store') }}">
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div class="admin-card admin-form-card">
        <div class="mb-3">
            <label class="form-label" for="name">Nome</label>
            <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" id="name" value="{{ old('name', $editing ? $user->name : '') }}" maxlength="120" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control @error('email') is-invalid @enderror" type="email" name="email" id="email" value="{{ old('email', $editing ? $user->email : '') }}" maxlength="160" required autocomplete="off">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="password">Senha</label>
                <input class="form-control @error('password') is-invalid @enderror" type="password" name="password" id="password" autocomplete="new-password" @unless($editing) required @endunless>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if ($editing)
                    <div class="form-text">Deixe em branco para manter a senha atual.</div>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label" for="password_confirmation">Confirmar senha</label>
                <input class="form-control" type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" @unless($editing) required @endunless>
            </div>
        </div>
    </div>

    <div class="admin-form-actions">
        <a class="btn btn-outline-arvifor" href="{{ route('admin.usuarios.index') }}">Cancelar</a>
        <button class="btn btn-arvifor" type="submit">{{ $editing ? 'Salvar usuário' : 'Cadastrar usuário' }}</button>
    </div>
</form>
