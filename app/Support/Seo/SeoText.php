<?php

namespace App\Support\Seo;

class SeoText
{
    public static function plain(?string $html): string
    {
        $html = preg_replace('/<(?:br\s*\/?|\/p|\/div|\/li|\/h[1-6]|\/tr)[^>]*>/i', ' ', (string) $html);
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\u{00A0}", ' ', $text);

        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    public static function excerpt(?string $text, int $limit = 160): string
    {
        $text = static::plain($text);

        if ($text === '' || mb_strlen($text) <= $limit) {
            return $text;
        }

        $slice = mb_substr($text, 0, $limit);

        // Обрезаем по границе предложения, если она попадает во вторую половину лимита.
        if (preg_match('/^(.{' . (int) floor($limit * 0.5) . ',}?[.!?…])(?:\s|$)/u', $slice, $matches)) {
            return trim($matches[1]);
        }

        // Иначе — по границе слова.
        $cut = trim((string) preg_replace('/\s+\S*$/u', '', $slice));

        if ($cut === '' || $cut === $slice) {
            $cut = mb_substr($slice, 0, max(1, $limit - 1));
        }

        return trim((string) preg_replace('/[\s.,;:\-—]+$/u', '', $cut)) . '…';
    }

    public static function withPeriod(?string $text): string
    {
        $text = trim((string) $text);

        if ($text === '') {
            return '';
        }

        return trim((string) preg_replace('/[\s.…]+$/u', '', $text)) . '.';
    }
}
