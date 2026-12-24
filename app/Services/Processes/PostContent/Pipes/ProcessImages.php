<?php

namespace App\Services\Processes\PostContent\Pipes;

use App\Services\ImageService;
use App\Services\Processes\PostContent\PostContentContext;
use App\Services\Size;
use Closure;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProcessImages
{
    public function handle(PostContentContext $context, Closure $next): mixed
    {
        // Удаляем параграф вокруг картинки
        $text = preg_replace(
            '/<p>(<img[^>]+src=["\']?([^\s"\']+)["\']?[^>]*>)<\/p>/is',
            '$1',
            $context->content
        );

        // У загруженных изображений уменьшаем размер и вес
        $context->content = preg_replace_callback(
            '/<img[^>]+src=["\']?([^\s"\']+)["\']?[^>]*>/is',
            fn (array $match) => $this->renderImage($match, $context),
            $text
        );

        return $next($context);
    }

    private function renderImage(array $match, PostContentContext $context): string
    {
        preg_match('/width:\s*(\d+)px/', $match[0], $widthMatch);
        $width = $widthMatch[1] ?? '';

        preg_match('/height:\s*(\d+)px/', $match[0], $heightMatch);
        $height = $heightMatch[1] ?? '';

        preg_match('/float:\s*(\w+);/', $match[0], $alignMatch);
        $align = $alignMatch[0] ?? '';

        preg_match('/alt="(.*)"/Usi', $match[0], $altMatch);
        $alt = (!empty($altMatch[1]) && trim($altMatch[1]))
            ? $altMatch[1]
            : $context->model->title;

        return view('admin.components._content_image_template', [
            'file'  => Str::lower(Str::random(10)),
            'src'   => $this->moveAndResizeImage($width, $height, $match[1], $context),
            'align' => $align,
            'width' => $width,
            'alt'   => $alt,
        ])->render();
    }

    private function moveAndResizeImage(string $width, string $height, string $url, PostContentContext $context): string
    {
        $parsedUrl = parse_url($url);
        if (empty($parsedUrl['host'])) {
            return $url;
        }

        $oldPath = Str::after($parsedUrl['path'] ?? '', '/storage/');
        $contentDir = $context->model->getContentPath();
        $newPath = $contentDir . Str::random(20) . '.jpg';

        if (!Storage::exists($contentDir)) {
            Storage::makeDirectory($contentDir);
        }

        $image = new ImageService(new Size($width . 'x' . $height));
        $image->routeImageSave($oldPath, $newPath, $context->model->getImageWatermark());

        if (Storage::exists($oldPath)) {
            Storage::delete($oldPath);
        }

        return '/storage/' . $newPath;
    }
}
