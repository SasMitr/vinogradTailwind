<?php

namespace App\Support\Seo;

class SeoData
{
    public const ROBOTS_INDEX = 'index, follow, max-image-preview:large';
    public const ROBOTS_NOINDEX = 'noindex, follow';
    public const ROBOTS_NOINDEX_NOFOLLOW = 'noindex, nofollow';

    public function __construct(
        public readonly string $title,
        public readonly ?string $description = null,
        public readonly ?string $canonical = null,
        public readonly string $robots = self::ROBOTS_INDEX,
        public readonly string $ogType = 'website',
        public readonly ?string $ogImage = null,
        public readonly array $schemas = [],
    ) {}

    public function isIndexable(): bool
    {
        return !str_contains($this->robots, 'noindex');
    }

    /**
     * Запасной вариант для страниц, которые ещё не передают $seo
     * (auth, кабинет): берёт их старые @section('title'/'robots').
     */
    public static function legacy(string $title = '', ?string $robots = null): self
    {
        $brand = (string) config('seo.brand');
        $title = trim($title);

        if ($title === '') {
            $title = $brand;
        } elseif (($separator = mb_strrpos($title, ' | ')) !== false) {
            $title = mb_substr($title, 0, $separator) . ' | ' . $brand;
        }

        return new self(
            title: $title,
            robots: $robots ?: self::ROBOTS_NOINDEX_NOFOLLOW,
        );
    }
}
