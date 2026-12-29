<?php

namespace App\Services\Processes\PostContent\Pipes;

use App\Services\Processes\PostContent\PostContentContext;
use Closure;
use Illuminate\Support\Facades\Storage;

class CleanupUnusedImages
{
    public function handle(PostContentContext $context, Closure $next): mixed
    {
        $usedImages = [
            ...$this->extractShortcodeImages($context->content),
            ...$this->extractImgImages($context->content),
        ];

        $files = Storage::files($context->model->getPath() . 'content');

        foreach ($files as $file) {
            if (!in_array('/storage/' . $file, $usedImages, true)) {
                Storage::delete($file);
            }
        }

        return $next($context);
    }

    /**
     * Извлекает пути изображений из шорткодов [image src="..." ...].
     */
    private function extractShortcodeImages(string $content): array
    {
        preg_match_all('/\[image\s+(?<attrs>[^\]]+)\]/iu', $content, $matches);

        $images = [];

        foreach ($matches['attrs'] as $attrs) {
            if (!preg_match('/\bsrc\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s\]]+))/iu', $attrs, $srcMatch)) {
                continue;
            }

            $src = $srcMatch[1] ?? '';
            if ($src === '') {
                $src = $srcMatch[2] ?? '';
            }
            if ($src === '') {
                $src = $srcMatch[3] ?? '';
            }

            $src = html_entity_decode($src, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $path = parse_url($src, PHP_URL_PATH) ?: $src;

            if ($path !== '') {
                $images[] = $path;
            }
        }

        return $images;
    }

    /**
     * Извлекает пути изображений из тегов <img ...>.
     */
    private function extractImgImages(string $content): array
    {
        preg_match_all('/<img[^>]+src=["\']?(?<imagesPath>[^\s"\']+)["\']?[^>]*>/is', $content, $matches);

        return $matches['imagesPath'] ?? [];
    }
}
