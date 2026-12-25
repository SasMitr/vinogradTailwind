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
}
