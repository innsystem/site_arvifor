<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'seo_title' => ['required', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'hero_kicker' => ['required', 'string', 'max:80'],
            'hero_title' => ['required', 'string', 'max:160'],
            'hero_lead' => ['required', 'string', 'max:500'],
            'home_kicker' => ['required', 'string', 'max:80'],
            'home_title' => ['required', 'string', 'max:160'],
            'home_lead' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'seo_title.required' => 'Informe o título de SEO.',
            'hero_kicker.required' => 'Informe o rótulo da página Contato.',
            'hero_title.required' => 'Informe o título da página Contato.',
            'hero_lead.required' => 'Informe o texto de apoio da página Contato.',
            'home_kicker.required' => 'Informe o rótulo do bloco na inicial.',
            'home_title.required' => 'Informe o título do bloco na inicial.',
            'home_lead.required' => 'Informe o texto do bloco na inicial.',
        ];
    }
}
