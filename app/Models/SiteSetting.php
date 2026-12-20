<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['key', 'value'])]
class SiteSetting extends Model
{
    /**
     * Default values for the landing page hero header.
     *
     * @return array{
     *     hero_eyebrow: string,
     *     hero_title: string,
     *     hero_highlight: string,
     *     hero_description: string,
     *     hero_badge_title: string,
     *     hero_badge_subtitle: string,
     *     hero_image_path: ?string
     * }
     */
    public static function heroDefaults(): array
    {
        return [
            'hero_eyebrow' => 'Swasta (SMK Pusat Keunggulan) • Akreditasi B (BAN-SM 2024)',
            'hero_title' => 'Mencetak Lulusan BAIK & Solusi Teknologi Masa Depan',
            'hero_highlight' => 'BAIK',
            'hero_description' => "Selamat datang di website resmi SMKS NU Tasikmalaya (KSP Tahun Ajaran 2026/2027). Sekolah kejuruan di bawah naungan Lembaga Pendidikan Ma'arif NU yang mencetak generasi berkarakter Aswaja, terampil di bidang perangkat lunak dan otomotif sepeda motor.",
            'hero_badge_title' => 'Kampus Utama • Luas Wakaf 1.260 m²',
            'hero_badge_subtitle' => 'Jl. Argasari No. 31, Kel. Argasari, Kec. Cihideung, Kota Tasikmalaya',
            'hero_image_path' => null,
        ];
    }

    /**
     * Fetch multiple setting values merged with provided defaults.
     *
     * @param  array<string, ?string>  $defaults
     * @return array<string, ?string>
     */
    public static function getMany(array $defaults): array
    {
        $stored = self::query()
            ->whereIn('key', array_keys($defaults))
            ->pluck('value', 'key')
            ->all();

        $resolved = [];
        foreach ($defaults as $key => $default) {
            $value = $stored[$key] ?? null;
            $resolved[$key] = ($value !== null && $value !== '') ? $value : $default;
        }

        return $resolved;
    }

    /**
     * Persist multiple key-value pairs at once.
     *
     * @param  array<string, ?string>  $values
     */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            self::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }

    /**
     * Resolved hero header payload ready for Blade templates.
     *
     * @return array{
     *     eyebrow: string,
     *     title: string,
     *     highlight: string,
     *     title_html: string,
     *     description: string,
     *     badge_title: string,
     *     badge_subtitle: string,
     *     image_path: ?string,
     *     image_url: string,
     *     is_custom_image: bool
     * }
     */
    public static function hero(): array
    {
        $data = self::getMany(self::heroDefaults());
        $title = (string) $data['hero_title'];
        $highlight = trim((string) ($data['hero_highlight'] ?? ''));

        $escapedTitle = e($title);
        $titleHtml = $escapedTitle;

        if ($highlight !== '') {
            $escapedHighlight = e($highlight);
            $replaced = preg_replace(
                '/'.preg_quote($escapedHighlight, '/').'/i',
                '<span>$0</span>',
                $escapedTitle,
                1,
            );
            if ($replaced !== null) {
                $titleHtml = $replaced;
            }
        }

        $imagePath = $data['hero_image_path'];
        $isCustomImage = filled($imagePath);

        return [
            'eyebrow' => (string) $data['hero_eyebrow'],
            'title' => $title,
            'highlight' => $highlight,
            'title_html' => $titleHtml,
            'description' => (string) $data['hero_description'],
            'badge_title' => (string) $data['hero_badge_title'],
            'badge_subtitle' => (string) $data['hero_badge_subtitle'],
            'image_path' => $imagePath,
            'image_url' => $isCustomImage
                ? Storage::disk('public')->url((string) $imagePath)
                : asset('images/hero-smks-nu.webp'),
            'is_custom_image' => $isCustomImage,
        ];
    }
}
