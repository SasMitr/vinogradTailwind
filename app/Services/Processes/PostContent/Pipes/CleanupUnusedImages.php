<?php

namespace App\Services\Processes\PostContent\Pipes;

use App\Services\Processes\PostContent\PostContentContext;
use Closure;
use Illuminate\Support\Facades\Storage;

class CleanupUnusedImages
{
    public function handle(PostContentContext $context, Closure $next): mixed
    {
        preg_match_all('/<img[^>]+src=["\']?(?<imagesPath>[^\s"\']+)["\']?[^>]*>/is', $context->content, $matches);

        $usedImages = $matches['imagesPath'] ?? [];
        $files = Storage::files($context->model->getPath() . 'content');

        foreach ($files as $file) {
            if (!in_array('/storage/' . $file, $usedImages, true)) {
                Storage::delete($file);
            }
        }

        return $next($context);
    }
}
