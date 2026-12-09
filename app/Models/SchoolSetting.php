<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

#[Fillable([
    'key',
    'value',
])]
class SchoolSetting extends Model
{
    private const CACHE_KEY = 'school_settings_map';

    /**
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'school_name' => 'SMK Negeri 1 Purwokerto',
            'school_npsn' => '20219312',
            'school_tagline' => 'Bidang Keahlian Teknologi, Bisnis & Desain Komunikasi Visual',
            'school_address' => 'Jl. Dr. Soeparno No. 29, Purwokerto, Kabupaten Banyumas, Jawa Tengah',
            'school_email' => 'info@smkn1purwokerto.sch.id',
            'school_phone' => '(0281) 637132',
            'service_hours' => 'Senin–Jumat 07.30–15.30 WIB',
            'principal_name' => 'Drs. Ahmad Supriyadi, M.Pd.',
            'hero_description' => 'Portal resmi kelulusan, logbook karya tervalidasi guru, verifikasi kredensial HRD, dan direktori alumni SMK Negeri 1 Purwokerto.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function allMap(): array
    {
        $defaults = self::defaults();

        try {
            if (! Schema::hasTable('school_settings')) {
                return $defaults;
            }

            $stored = Cache::remember(self::CACHE_KEY, 300, fn () => self::pluck('value', 'key')->all());

            return array_merge($defaults, array_filter($stored, fn ($v) => $v !== null && $v !== ''));
        } catch (\Throwable) {
            return $defaults;
        }
    }

    public static function getValue(string $key, ?string $fallback = null): string
    {
        $map = self::allMap();

        return (string) ($map[$key] ?? $fallback ?? '');
    }

    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            self::updateOrCreate(
                ['key' => $key],
                ['value' => $value !== null ? trim((string) $value) : null]
            );
        }

        Cache::forget(self::CACHE_KEY);
        \App\Support\PublicPortalCache::invalidate();
    }
}
