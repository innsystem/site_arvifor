@if (session('success'))
    <div hidden data-admin-flash="success" data-title="Pronto" data-message="{{ session('success') }}"></div>
@elseif (session('error'))
    <div hidden data-admin-flash="error" data-title="Não foi possível concluir" data-message="{{ session('error') }}"></div>
@elseif ($errors->any())
    <div hidden data-admin-flash="warning" data-title="Revise as informações" data-message="{{ $errors->first() }}"></div>
@endif
