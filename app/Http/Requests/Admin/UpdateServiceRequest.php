<?php

namespace App\Http\Requests\Admin;

use App\Models\Service;
use App\ServiceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateServiceRequest extends FormRequest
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
        $icons = collect(Service::iconOptions())->pluck('value')->all();
        /** @var Service $service */
        $service = $this->route('service');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash', Rule::unique('services', 'slug')->ignore($service)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'seo_title' => ['required', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_alt' => ['required', 'string', 'max:160'],
            'caption' => ['required', 'string', 'max:255'],
            'summary' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'icon' => ['required', 'string', Rule::in($icons)],
            'status' => ['required', new Enum(ServiceStatus::class)],
            'show_on_home' => ['sometimes', 'boolean'],
            'image_width' => ['nullable', 'integer', 'min:1', 'max:4000'],
            'image_height' => ['nullable', 'integer', 'min:1', 'max:4000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Informe o nome do serviço.',
            'seo_title.required' => 'Informe o título de SEO.',
            'summary.required' => 'Informe o resumo do serviço.',
            'body.required' => 'Informe o texto do serviço.',
            'status.required' => 'Selecione a situação do serviço.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'show_on_home' => $this->boolean('show_on_home'),
        ]);
    }
}
