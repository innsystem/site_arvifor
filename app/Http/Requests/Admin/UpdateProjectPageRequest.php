<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectPageRequest extends FormRequest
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
            'hero_lead' => ['nullable', 'string', 'max:500'],
            'show_reference_notice' => ['sometimes', 'boolean'],
            'reference_notice' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'seo_title.required' => 'Informe o título de SEO.',
            'hero_kicker.required' => 'Informe o rótulo da abertura.',
            'hero_title.required' => 'Informe o título da página.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'show_reference_notice' => $this->boolean('show_reference_notice'),
        ]);
    }
}
