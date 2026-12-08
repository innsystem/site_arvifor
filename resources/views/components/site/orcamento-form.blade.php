<form {{ $attributes->merge(['class' => 'contact-form']) }} action="{{ route('site.quote') }}" method="post" data-orcamento data-whatsapp="{{ $settings->whatsapp }}" novalidate>
    @csrf
    <p class="form-alert" data-orcamento-erro hidden></p>
    <p class="form-success" data-orcamento-ok hidden></p>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="{{ $idPrefix }}-nome">Nome</label>
            <input class="form-control" id="{{ $idPrefix }}-nome" name="nome" type="text" autocomplete="name" required aria-required="true">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $idPrefix }}-empresa">Empresa</label>
            <input class="form-control" id="{{ $idPrefix }}-empresa" name="empresa" type="text" autocomplete="organization" required aria-required="true">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $idPrefix }}-telefone">Telefone</label>
            <input class="form-control" id="{{ $idPrefix }}-telefone" name="telefone" type="tel" inputmode="numeric" autocomplete="tel" placeholder="(00) 00000-0000" maxlength="15" required aria-required="true">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="{{ $idPrefix }}-email">E-mail</label>
            <input class="form-control" id="{{ $idPrefix }}-email" name="email" type="email" inputmode="email" autocomplete="email" placeholder="nome@empresa.com.br" required aria-required="true">
        </div>
        <div class="col-12">
            <label class="form-label" for="{{ $idPrefix }}-interesse">Interesse</label>
            <select class="form-select" id="{{ $idPrefix }}-interesse" name="interesse" required aria-required="true">
                <option value="">Selecione</option>
                @foreach ($interests as $interest)
                    <option value="{{ $interest }}">{{ $interest }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="{{ $idPrefix }}-mensagem">Mensagem</label>
            <textarea class="form-control" id="{{ $idPrefix }}-mensagem" name="mensagem" rows="5" required aria-required="true"></textarea>
        </div>
    </div>
    <div class="contact-form-actions">
        <button class="btn btn-arvifor" type="submit">
            Enviar por e-mail
            <i class="bi bi-envelope" aria-hidden="true"></i>
        </button>
        <button class="btn btn-outline-arvifor" type="button" data-orcamento-whatsapp>
            Abrir no WhatsApp
            <i class="bi bi-whatsapp" aria-hidden="true"></i>
        </button>
    </div>
</form>
