<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServicesPageRequest extends FormRequest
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
            'hero_image' => ['nullable', 'string', 'max:255'],
            'hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'fronts_title' => ['required', 'string', 'max:160'],
            'fronts_lead' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'seo_title.required' => 'Informe o título da página de serviços.',
            'hero_title.required' => 'Informe o título da abertura.',
            'fronts_title.required' => 'Informe o título das formas de contratar.',
            'fronts_lead.required' => 'Informe o texto das formas de contratar.',
        ];
    }
}
