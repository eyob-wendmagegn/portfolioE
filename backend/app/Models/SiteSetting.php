<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if (!$setting || $setting->value === null) {
            return $default;
        }

        // Check if value is JSON
        $decoded = json_decode($setting->value, true);
        if (json_last_error() === JSON_ERROR_NONE && (is_array($decoded) || is_object($decoded))) {
            return $decoded;
        }

        return $setting->value;
    }

    public static function setValue(string $key, $value, string $group = 'general'): self
    {
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value);
        }

        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    public static function getAllMapped(): array
    {
        $settings = static::all();
        $map = [];
        foreach ($settings as $setting) {
            $val = $setting->value;
            $decoded = json_decode($val, true);
            if (json_last_error() === JSON_ERROR_NONE && (is_array($decoded) || is_object($decoded))) {
                $val = $decoded;
            }
            $map[$setting->key] = $val;
        }

        // Add computed asset URLs (supports media table paths, full URLs, and legacy storage paths)
        $map['hero_avatar_url'] = Media::resolveUrl($map['hero_avatar'] ?? null);
        $map['cv_file_url'] = Media::resolveUrl($map['cv_file_path'] ?? null);
        $map['site_logo_url'] = Media::resolveUrl($map['site_logo'] ?? null);

        return $map;
    }
}
