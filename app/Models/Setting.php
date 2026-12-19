<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group_name',
        'description',
    ];

    /**
     * Get a setting value by key.
     */
    public static function get($key, $default = null)
    {
        $setting = self::where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value.
     */
    public static function set($key, $value, $type = 'text', $groupName = null, $description = null)
    {
        return self::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
                'group_name' => $groupName,
                'description' => $description,
            ]
        );
    }

    /**
     * Return a safe, structured Google Maps embed URL.
     */
    public static function googleMapsEmbedUrl(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $url = trim($value);
        if ($url === '' || strlen($url) > 2048) {
            return null;
        }

        // Existing databases may contain the old full-iframe value. Accept only one
        // complete iframe, extract its sole src, and discard every other attribute.
        if (str_starts_with($url, '<')) {
            $iframePattern = '/\A<iframe\b(?<attributes>(?:[^>"\']|"[^"]*"|\'[^\']*\')*)>\s*<\/iframe>\z/is';
            if (preg_match($iframePattern, $url, $iframe) !== 1) {
                return null;
            }

            preg_match_all('/\bsrc\s*=\s*(["\'])(?<url>.*?)\1/is', $iframe['attributes'], $sources);
            if (count($sources['url']) !== 1) {
                return null;
            }

            $url = html_entity_decode($sources['url'][0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $parts = parse_url($url);
        if ($parts === false
            || strtolower($parts['scheme'] ?? '') !== 'https'
            || strtolower($parts['host'] ?? '') !== 'www.google.com'
            || isset($parts['user'])
            || isset($parts['pass'])
            || isset($parts['port'])
            || isset($parts['fragment'])
            || empty($parts['query'])) {
            return null;
        }

        $path = $parts['path'] ?? '';
        $allowedPath = in_array($path, ['/maps/embed', '/maps/d/embed'], true)
            || preg_match('#\A/maps/embed/v1/(?:place|view|directions|search|streetview)/?\z#', $path) === 1;

        return $allowedPath ? $url : null;
    }

    /**
     * Get settings by group.
     */
    public static function getByGroup($groupName)
    {
        return self::where('group_name', $groupName)->get()->pluck('value', 'key');
    }
}
