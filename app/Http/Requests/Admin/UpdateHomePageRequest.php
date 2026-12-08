<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHomePageRequest extends FormRequest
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
            'hero_kicker' => ['required', 'string', 'max:80'],
            'hero_title' => ['required', 'string', 'max:200'],
            'hero_button_label' => ['required', 'string', 'max:80'],
            'hero_button_url' => ['required', 'string', 'max:255'],
            'hero_image' => ['nullable', 'string', 'max:255'],
            'hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hero_kicker.required' => 'Informe o rótulo da abertura.',
            'hero_title.required' => 'Informe o título da abertura.',
            'hero_button_label.required' => 'Informe o texto do botão.',
            'hero_button_url.required' => 'Informe o destino do botão.',
        ];
    }
}
