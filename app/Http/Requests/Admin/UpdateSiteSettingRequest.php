<?php

namespace App\Http\Requests\Admin;

use App\SocialNetwork;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $links = [];

        foreach ($this->input('social_links', []) as $link) {
            if (! is_array($link)) {
                continue;
            }

            $type = trim((string) ($link['type'] ?? ''));
            $url = trim((string) ($link['url'] ?? ''));

            if ($type === '' && $url === '') {
                continue;
            }

            $links[] = [
                'type' => $type,
                'url' => $url,
            ];
        }

        $this->merge([
            'social_links' => $links,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'keywords' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'head_scripts' => ['nullable', 'string', 'max:20000'],
            'body_scripts' => ['nullable', 'string', 'max:20000'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'business_hours' => ['nullable', 'string', 'max:160'],
            'contact_email' => ['nullable', 'string', 'email', 'max:160'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'regex:/^\d{10,15}$/'],
            'social_links' => ['array', 'max:20'],
            'social_links.*.type' => ['required', 'string', Rule::enum(SocialNetwork::class)],
            'social_links.*.url' => ['required', 'string', 'url', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Informe o título do site.',
            'contact_email.email' => 'Informe um e-mail de contato válido.',
            'whatsapp.regex' => 'Informe o WhatsApp apenas com números, incluindo o DDI.',
            'social_links.max' => 'Cadastre no máximo 20 redes sociais.',
            'social_links.*.type.required' => 'Selecione o tipo de cada rede social.',
            'social_links.*.type.enum' => 'Selecione uma rede social válida.',
            'social_links.*.url.required' => 'Informe a URL de cada rede social.',
            'social_links.*.url.url' => 'Informe uma URL válida para a rede social.',
        ];
    }
}
