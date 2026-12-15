<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SystemSetting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Built-in curated presets for the Login Page background.
     */
    public static function loginBackgroundPresets(): array
    {
        return [
            'emerald_angkor' => [
                'key'             => 'emerald_angkor',
                'label_km'        => 'ប្រាសាទអង្គរវត្តពណ៌បៃតងមរកត',
                'label_en'        => 'Emerald Angkor Wat (Daylight)',
                'image_url'       => asset('images/angkor-wat-bg.jpg'),
                'scrim_class'     => 'bg-gradient-to-br from-[#062E24]/85 via-[#024938]/65 to-[#0F172A]/75',
                'object_position' => 'object-[15%_center]',
                'preview_bg'      => 'linear-gradient(135deg, #062E24 0%, #027658 55%, #0F172A 100%)',
            ],
            'sunrise_angkor' => [
                'key'             => 'sunrise_angkor',
                'label_km'        => 'ប្រាសាទអង្គរវត្តពេលថ្ងៃរះ',
                'label_en'        => 'Golden Sunrise Angkor Wat',
                'image_url'       => asset('images/angkor-wat-sunrise.jpg'),
                'scrim_class'     => 'bg-gradient-to-br from-[#062E24]/65 via-black/45 to-[#0F172A]/75',
                'object_position' => 'object-center',
                'preview_bg'      => 'linear-gradient(135deg, #78350F 0%, #92400E 45%, #0F172A 100%)',
            ],
            'rpitssvr_brand' => [
                'key'             => 'rpitssvr_brand',
                'label_km'        => 'ផ្ទៃពណ៌ប្រព័ន្ធ RPITSSVR',
                'label_en'        => 'RPITSSVR Brand Gradient',
                'image_url'       => null,
                'scrim_class'     => 'bg-gradient-to-br from-[#062E24]/45 via-[#027658]/35 to-[#172554]/60',
                'object_position' => 'object-center',
                'preview_bg'      => 'linear-gradient(135deg, #062E24 0%, #027658 48%, #172554 100%)',
            ],
        ];
    }

    /**
     * Resolve the active Admin-configured global login background.
     */
    public static function resolvedLoginBackground(): array
    {
        $presets = static::loginBackgroundPresets();
        $mode = static::getValue('login_bg_mode', 'preset');
        $presetKey = static::getValue('login_bg_preset', 'emerald_angkor');
        $customPath = static::getValue('login_bg_custom_path');

        if ($mode === 'custom' && $customPath && Storage::disk('public')->exists($customPath)) {
            return [
                'mode'            => 'custom',
                'key'             => 'custom',
                'image_url'       => asset('storage/' . ltrim($customPath, '/')),
                'scrim_class'     => 'bg-gradient-to-br from-[#062E24]/75 via-[#024938]/55 to-[#0F172A]/75',
                'object_position' => 'object-center',
                'custom_path'     => $customPath,
            ];
        }

        $selected = $presets[$presetKey] ?? $presets['emerald_angkor'];

        return [
            'mode'            => 'preset',
            'key'             => $selected['key'],
            'image_url'       => $selected['image_url'],
            'scrim_class'     => $selected['scrim_class'],
            'object_position' => $selected['object_position'],
            'custom_path'     => $customPath,
        ];
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        try {
            if (!Schema::hasTable('system_settings')) {
                return $default;
            }

            $record = static::find($key);
            return $record?->value ?? $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function getBool(string $key, bool $default = false): bool
    {
        $val = static::getValue($key);
        if ($val === null) {
            return $default;
        }

        return in_array(strtolower(trim($val)), ['1', 'true', 'yes', 'on'], true);
    }

    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value]
        );
    }
}
