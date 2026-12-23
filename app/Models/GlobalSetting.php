<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GlobalSetting extends Model
{
    public const HOME_DEFAULTS = [
        'partner_count' => '50+',
        'stories_heading' => 'Trusted by Families',
        'stories_accent' => 'Who Plan Ahead',
        'rating' => '4.9',
        'reviews' => 'from 380+ verified reviews',
        'client_count' => '2k+',
        'journal_heading' => 'Money Notes From',
        'journal_accent' => 'Our Advisors',
        'guide_title' => 'The 2026 Family Wealth Playbook',
        'guide_cover' => 'Family Wealth Playbook',
        'guide_edition' => '2026 edition',
        'guide_info' => '42 pages · PDF',
    ];

    protected $fillable = ['id', 'general', 'seo'];

    protected function casts(): array
    {
        return ['general' => 'array', 'seo' => 'array'];
    }

    public static function current(): self
    {
        return once(fn () => self::firstOrCreate(['id' => 1], [
            'general' => [
                'site_name' => 'ShelfWing',
                'tagline' => 'Amazon SEO & Listing Optimization',
                'email' => 'hello@shelfwing.com',
                'phone' => '(415) 555-0148',
                'address' => "220 Market St\nSan Francisco, CA",
                'footer_text' => 'Monthly market notes, no spam.',
            ],
            'seo' => [
                'description' => 'ShelfWing helps Amazon sellers improve product visibility with keyword research, listing optimization and organic rank tracking.',
                'robots' => 'index,follow',
            ],
        ]));
    }

    public function logo(): string
    {
        return $this->media($this->general['logo'] ?? null, 'shelfwing-logo.png');
    }

    public function favicon(): string
    {
        return $this->media($this->general['favicon'] ?? null, 'favicon.png');
    }

    public function media(?string $path, string $fallback): string
    {
        return $path ? Storage::disk('public')->url($path) : asset('assets/images/'.$fallback);
    }
}
