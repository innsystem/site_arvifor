<?php

namespace App;

enum SocialNetwork: string
{
    case Facebook = 'facebook';
    case Instagram = 'instagram';
    case LinkedIn = 'linkedin';
    case YouTube = 'youtube';
    case WhatsApp = 'whatsapp';
    case X = 'x';
    case TikTok = 'tiktok';
    case Pinterest = 'pinterest';

    public function label(): string
    {
        return match ($this) {
            self::Facebook => 'Facebook',
            self::Instagram => 'Instagram',
            self::LinkedIn => 'LinkedIn',
            self::YouTube => 'YouTube',
            self::WhatsApp => 'WhatsApp',
            self::X => 'X',
            self::TikTok => 'TikTok',
            self::Pinterest => 'Pinterest',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Facebook => 'fa-brands fa-facebook-f',
            self::Instagram => 'fa-brands fa-instagram',
            self::LinkedIn => 'fa-brands fa-linkedin-in',
            self::YouTube => 'fa-brands fa-youtube',
            self::WhatsApp => 'fa-brands fa-whatsapp',
            self::X => 'fa-brands fa-x-twitter',
            self::TikTok => 'fa-brands fa-tiktok',
            self::Pinterest => 'fa-brands fa-pinterest-p',
        };
    }

    public function bootstrapIcon(): string
    {
        return match ($this) {
            self::Facebook => 'bi-facebook',
            self::Instagram => 'bi-instagram',
            self::LinkedIn => 'bi-linkedin',
            self::YouTube => 'bi-youtube',
            self::WhatsApp => 'bi-whatsapp',
            self::X => 'bi-twitter-x',
            self::TikTok => 'bi-tiktok',
            self::Pinterest => 'bi-pinterest',
        };
    }
}
