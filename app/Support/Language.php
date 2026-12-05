<?php

namespace App\Support;

class Language
{
    public const OPTIONS = ['de' => 'Deutsch', 'en' => 'English', 'ru' => 'Русский', 'es' => 'Español', 'nl' => 'Nederlands', 'pl' => 'Polski', 'ksh' => 'Kölsch'];

    public static function url(string $path): string
    {
        if (!str_starts_with($path, '/') || str_starts_with($path, '//') || app()->getLocale() === 'de') {
            return $path;
        }
        $parts = parse_url($path);
        parse_str($parts['query'] ?? '', $query);
        $query['lang'] = app()->getLocale();
        return ($parts['path'] ?? '/').'?'.http_build_query($query).(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }

    public static function dateLocale(): string
    {
        return app()->getLocale() === 'ksh' ? 'de' : app()->getLocale();
    }
}
