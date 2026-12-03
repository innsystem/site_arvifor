<?php

namespace App\Http\Requests;

use App\Site\SiteCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnviarOrcamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:120'],
            'empresa' => ['required', 'string', 'max:160'],
            'telefone' => ['required', 'string', 'regex:/^\(\d{2}\) (?:\d{5}-\d{4}|\d{4}-\d{4})$/'],
            'email' => ['required', 'string', 'email', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/', 'max:160'],
            'interesse' => ['required', 'string', Rule::in(SiteCatalog::interestOptions())],
            'mensagem' => ['required', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Preencha todas as informações antes de enviar.',
            'email.email' => 'Informe um e-mail válido.',
            'email.regex' => 'Informe um e-mail válido.',
            'telefone.regex' => 'Informe um telefone válido com DDD.',
            'interesse.in' => 'Selecione um interesse válido.',
        ];
    }
}
