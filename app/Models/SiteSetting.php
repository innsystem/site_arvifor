<?php

namespace App\Models;

use App\SocialNetwork;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'keywords',
    'description',
    'head_scripts',
    'body_scripts',
    'phone',
    'address',
    'business_hours',
    'contact_email',
    'contact_phone',
    'whatsapp',
    'social_links',
])]
class SiteSetting extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'social_links' => 'array',
        ];
    }

    public const WHATSAPP_MESSAGE = 'Olá! Vim pelo site da ARVIFOR e gostaria de solicitar um orçamento.';

    public static function current(): self
    {
        return once(function (): self {
            $setting = self::query()->first();

            if ($setting instanceof self) {
                return $setting;
            }

            return (new self)->forceFill(self::defaults());
        });
    }

    public function displayedPhone(): string
    {
        return $this->filledContact($this->phone, $this->contact_phone);
    }

    public function displayedContactPhone(): string
    {
        return $this->filledContact($this->contact_phone, $this->phone);
    }

    public function telHref(?string $phone = null): string
    {
        $digits = preg_replace('/\D+/', '', $phone ?? $this->displayedPhone()) ?? '';

        if ($digits === '') {
            return '';
        }

        if (! str_starts_with($digits, '55')) {
            $digits = '55'.$digits;
        }

        return '+'.$digits;
    }

    public function mapsUrl(): string
    {
        $address = trim((string) $this->address);

        if ($address === '') {
            return '';
        }

        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($address);
    }

    public function whatsappUrl(?string $message = null): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp) ?? '';

        if ($digits === '') {
            return '';
        }

        $url = 'https://wa.me/'.$digits;
        $text = trim((string) ($message ?? self::WHATSAPP_MESSAGE));

        if ($text === '') {
            return $url;
        }

        return $url.'?text='.rawurlencode($text);
    }

    /**
     * @return list<array{label: string, url: string, icon: string}>
     */
    public function socialLinks(): array
    {
        $links = [];

        foreach ($this->social_links ?? [] as $link) {
            if (! is_array($link)) {
                continue;
            }

            $network = SocialNetwork::tryFrom((string) ($link['type'] ?? ''));
            $url = trim((string) ($link['url'] ?? ''));

            if ($network === null || $url === '') {
                continue;
            }

            $links[] = [
                'label' => $network->label(),
                'url' => $url,
                'icon' => $network->bootstrapIcon(),
            ];
        }

        return $links;
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'title' => 'ARVIFOR Industrial',
            'keywords' => 'corte a laser, dobra, solda a laser, usinagem, ARVIFOR',
            'description' => 'Soluções em transformação de metais e fabricação industrial.',
            'head_scripts' => null,
            'body_scripts' => null,
            'phone' => '(11) 9 1047-3456',
            'address' => 'Estrada Mary Angels Vieira de Souza, 555 – Filipinho – Embu-Guaçu/SP – CEP 06912-000',
            'business_hours' => 'Segunda a sexta, das 8h às 18h',
            'contact_email' => 'contato@arvifor.com.br',
            'contact_phone' => '(11) 9 1047-3456',
            'whatsapp' => '5511910473456',
            'social_links' => [
                ['type' => 'facebook', 'url' => 'https://www.facebook.com/arviforindustrial'],
                ['type' => 'instagram', 'url' => 'https://www.instagram.com/arviforindustrial'],
                ['type' => 'linkedin', 'url' => 'https://www.linkedin.com/company/arvifor-industrial'],
                ['type' => 'youtube', 'url' => 'https://www.youtube.com/@arviforindustrial'],
            ],
        ];
    }

    private function filledContact(?string $preferred, ?string $fallback): string
    {
        $value = trim((string) $preferred);

        if ($value !== '') {
            return $value;
        }

        return trim((string) $fallback);
    }
}
