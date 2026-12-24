<?php

namespace App\Jobs;

use App\Services\PostContentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Database\Eloquent\Model;

class ContentProcessingJob implements ShouldQueue
{
    use Queueable;

    /**
     * Количество попыток при сбое (например, при работе с файлами).
     */
    public int $tries = 3;

    public function __construct(
        public readonly Model $model,
        public readonly bool $isAdmin = false,
    ) {}

    public function handle(PostContentService $service): void
    {
        $service->process($this->model, $this->isAdmin);
    }
}
