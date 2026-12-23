<?php

namespace App\Support;

class Icon
{
    /**
     * @var array<string, string>|null
     */
    private static ?array $paths = null;

    /**
     * Get an icon of icons.json as SVG
     *
     * @param string $name
     * @param int $size
     * @return string
     */
    public static function svg(string $name, int $size = 16): string
    {
        self::$paths ??= json_decode((string) file_get_contents(template_path('views/foyer/icons.json')), true) ?: [];

        return sprintf(
            '<svg width="%1$d" height="%1$d" viewBox="0 0 256 256" aria-hidden="true"><path d="%2$s"></path></svg>',
            $size,
            self::$paths[$name] ?? '',
        );
    }

    /**
     * Get the first letters of a name
     *
     * @param string $name
     * @return string
     */
    public static function initials(string $name): string
    {
        $words = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $letters = array_map(static fn (string $word): string => mb_substr($word, 0, 1), $words);

        return mb_strtoupper(implode('', count($letters) > 2 ? [$letters[0], end($letters)] : $letters));
    }
}
