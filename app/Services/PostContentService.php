<?php

namespace App\Services;

use App\Jobs\ContentProcessingJob;
use App\Services\Processes\PostContent\Pipes\CleanupUnusedImages;
use App\Services\Processes\PostContent\Pipes\FormatLists;
use App\Services\Processes\PostContent\Pipes\GenerateTableOfContents;
use App\Services\Processes\PostContent\Pipes\ProcessIframes;
use App\Services\Processes\PostContent\Pipes\ProcessImages;
use App\Services\Processes\PostContent\Pipes\ProcessLinks;
use App\Services\Processes\PostContent\PostContentContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Pipeline;

class PostContentService
{
    public function dispatch(Model $model): void
    {
        $isAdmin = is_admin();

        ContentProcessingJob::dispatch($model, $isAdmin)
            ->afterCommit();
    }

    /**
     * Непосредственное выполнение конвейера обработки.
     */
    public function process(Model $model, ?bool $isAdmin = null): Model
    {
        $isAdmin ??= auth()->check() && is_admin();

        $context = Pipeline::send(new PostContentContext($model, $isAdmin))
            ->through([
                ProcessImages::class,
                CleanupUnusedImages::class,
                ProcessIframes::class,
                ProcessLinks::class,
                FormatLists::class,
                GenerateTableOfContents::class,
            ])
            ->thenReturn();

        // saveQuietly() не вызывает повторно события saved/updated у модели
        $model->content = $context->content;
        $model->saveQuietly();

        return $model;
    }

    /**
     * Возвращает содержание (TOC) из кеша, а при его отсутствии собирает из заголовков текста.
     */
    public function contents(Model $model): array
    {
        if (!method_exists($model, 'classNameByIDForCache')) {
            return [];
        }

        $contents = cache()->get($model->classNameByIDForCache());

        if (!empty($contents)) {
            return $contents;
        }

        $contents = $this->extractContents((string) $model->content);

        if (!empty($contents)) {
            $this->saveContents($model, $contents);
        }

        return $contents;
    }

    /**
     * Формирует содержание по заголовкам h2 — как исходным, так и обработанным конвейером.
     */
    private function extractContents(string $content): array
    {
        $contents = [];
        $index = 0;

        preg_match_all(
            '/<h2(?:\s[^>]*)?>\s*(?:<a\b[^>]*>\s*<\/a>)?(?<headerText>[^<]+)<\/h2>/is',
            $content,
            $matches
        );

        foreach ($matches['headerText'] as $headerText) {
            $index++;
            $contents[$index] = trim($headerText);
        }

        return $contents;
    }

    /**
     * Сохраняет содержание в кеш по ключу модели.
     */
    public function saveContents(Model $model, array $contents): void
    {
        if (empty($contents) || !method_exists($model, 'classNameByIDForCache')) {
            return;
        }

        cache()->forever($model->classNameByIDForCache(), $contents);
    }

    /**
     * Для сайта: рендерит шорткоды в <x-admin.content.article-image>
     */
    public static function render(?string $content): string
    {
        return self::replaceShortcodes($content, function (array $attrs) {
            return Blade::render(
                '<x-admin.content.article-image :src="$src" :alt="$alt" :align="$align" />',
                [
                    'src'   => $attrs['src'],
                    'alt'   => $attrs['alt'],
                    'align' => $attrs['align'],
                ]
            );
        });
    }

    /**
     * Для визуального редактора: возвращает стандартный тег <img> без оберток
     */
    public static function toEditorHtml(?string $content): string
    {
        return self::replaceShortcodes($content, function (array $attrs) {
            $htmlAttrs = [
                'src' => $attrs['src'],
            ];

            if ($attrs['alt'] !== '') {
                $htmlAttrs['alt'] = $attrs['alt'];
            }

            if (in_array($attrs['align'], ['left', 'right'], true)) {
                $htmlAttrs['style'] = "float: {$attrs['align']};";
            }

            $compiled = [];
            foreach ($htmlAttrs as $key => $val) {
                $compiled[] = $key . '="' . e($val) . '"';
            }

            return '<img ' . implode(' ', $compiled) . ' />';
        });
    }

    private static function replaceShortcodes(?string $content, callable $callback): string
    {
        if (empty($content)) {
            return '';
        }

        $content = preg_replace('/<p>\s*(\[image\s+[^\]]+\])\s*<\/p>/iu', '$1', $content);

        return preg_replace_callback(
            '/\[image\s+([^\]]+)\]/iu',
            function (array $matches) use ($callback) {
                $rawAttrs = self::parseAttributes($matches[1]);

                if (empty($rawAttrs['src'])) {
                    return '';
                }

                $attrs = [
                    'src'   => $rawAttrs['src'],
                    'alt'   => $rawAttrs['alt'] ?? '',
                    'align' => in_array($rawAttrs['align'] ?? '', ['left', 'right', 'center'], true)
                        ? $rawAttrs['align']
                        : 'left', // По умолчанию left, как в вашем @props
                ];

                return $callback($attrs);
            },
            $content
        );
    }

    private static function parseAttributes(string $text): array
    {
        $attributes = [];
        $pattern = '/([a-zA-Z0-9_-]+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/u';

        if (preg_match_all($pattern, $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $key = strtolower($match[1]);
                $raw = $match[2] !== '' ? $match[2] : ($match[3] ?? '');
                $attributes[$key] = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }

        return $attributes;
    }
}
