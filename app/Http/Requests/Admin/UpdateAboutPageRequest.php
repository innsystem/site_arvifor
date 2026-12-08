<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAboutPageRequest extends FormRequest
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
            'hero_image' => ['nullable', 'string', 'max:255'],
            'hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'body_image' => ['nullable', 'string', 'max:255'],
            'body_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'body_image_alt' => ['required', 'string', 'max:160'],
            'paragraphs' => ['required', 'array', 'min:1', 'max:8'],
            'paragraphs.*' => ['required', 'string', 'max:2000'],
            'closing' => ['required', 'string', 'max:255'],
            'quote_button_label' => ['required', 'string', 'max:80'],
            'whatsapp_button_label' => ['required', 'string', 'max:80'],
            'fronts_kicker' => ['required', 'string', 'max:80'],
            'fronts_title' => ['required', 'string', 'max:160'],
            'fronts_image' => ['nullable', 'string', 'max:255'],
            'fronts_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'fronts_image_alt' => ['required', 'string', 'max:160'],
            'fronts_cards' => ['required', 'array', 'size:2'],
            'fronts_cards.*.title' => ['required', 'string', 'max:160'],
            'fronts_cards.*.text' => ['required', 'string', 'max:1000'],
            'fronts_cards.*.link_label' => ['required', 'string', 'max:80'],
            'fronts_cards.*.link_url' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'seo_title.required' => 'Informe o título da página Sobre.',
            'hero_title.required' => 'Informe o título da abertura.',
            'paragraphs.required' => 'Informe ao menos um parágrafo.',
            'paragraphs.min' => 'Informe ao menos um parágrafo.',
            'closing.required' => 'Informe a frase de assinatura.',
            'fronts_title.required' => 'Informe o título das formas de contratar.',
            'fronts_cards.required' => 'Informe os dois cartões das formas de contratar.',
            'fronts_cards.size' => 'Informe exatamente dois cartões das formas de contratar.',
            'fronts_cards.*.title.required' => 'Informe o título do cartão.',
            'fronts_cards.*.text.required' => 'Informe o texto do cartão.',
            'fronts_cards.*.link_label.required' => 'Informe o rótulo do link do cartão.',
            'fronts_cards.*.link_url.required' => 'Informe o endereço do link do cartão.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $paragraphs = collect($this->input('paragraphs', []))
            ->map(static fn (mixed $paragraph): string => trim((string) $paragraph))
            ->filter(static fn (string $paragraph): bool => $paragraph !== '')
            ->values()
            ->all();

        $cards = collect($this->input('fronts_cards', []))
            ->map(static function (mixed $card): array {
                $card = is_array($card) ? $card : [];

                return [
                    'title' => trim((string) ($card['title'] ?? '')),
                    'text' => trim((string) ($card['text'] ?? '')),
                    'link_label' => trim((string) ($card['link_label'] ?? '')),
                    'link_url' => trim((string) ($card['link_url'] ?? '')),
                ];
            })
            ->values()
            ->all();

        $this->merge([
            'paragraphs' => $paragraphs,
            'fronts_cards' => $cards,
        ]);
    }
}
