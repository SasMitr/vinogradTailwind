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
}
