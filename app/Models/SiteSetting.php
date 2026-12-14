<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'brand_name' => 'Yn Hijab Fashion',
        'brand_tagline' => 'Elegance In Every Thread',
        'brand_logo' => 'images/yn/yn hijan fashion.jpeg',
        'hero_eyebrow' => 'New Collection 2026',
        'hero_title' => "Elegance\nMeets\nModesty",
        'hero_description' => 'YN Hijab Fashion menghadirkan koleksi hijab premium dengan desain elegan, bahan berkualitas, dan nyaman digunakan untuk aktivitas sehari-hari.',
        'hero_image' => '',
        'color_bg' => '#ffdada',
        'color_section' => '#ffbfc3',
        'color_accent' => '#ff9d9d',
        'color_text' => '#302323',
        'show_collection' => '1',
        'show_why_us' => '1',
        'show_about' => '1',
        'show_lookbook' => '1',
        'show_gallery' => '1',
        'show_owner' => '1',
        'show_contact' => '1',
    ];

    public static function values(): array
    {
        return array_replace(self::DEFAULTS, self::query()->pluck('value', 'key')->all());
    }
}
