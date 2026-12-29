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
//    public function handle(PostContentContext $context, Closure $next): mixed
//    {
        // Удаляем параграф вокруг картинки
//        $text = preg_replace(
//            '/<p>(<img[^>]+src=["\']?([^\s"\']+)["\']?[^>]*>)<\/p>/is',
//            '$1',
//            $context->content
//        );
//
//        // У загруженных изображений уменьшаем размер и вес
//        $context->content = preg_replace_callback(
//            '/<img[^>]+src=["\']?([^\s"\']+)["\']?[^>]*>/is',
//            fn (array $match) => $this->renderImage($match, $context),
//            $text
//        );
//
//        return $next($context);
//    }
//
//    private function renderImage(array $match, PostContentContext $context): string
//    {
//        preg_match('/width:\s*(\d+)px/', $match[0], $widthMatch);
//        $width = $widthMatch[1] ?? '';
//
//        preg_match('/height:\s*(\d+)px/', $match[0], $heightMatch);
//        $height = $heightMatch[1] ?? '';
//
//        preg_match('/float:\s*(\w+);/', $match[0], $alignMatch);
//        $align = $alignMatch[1] ?? '';
//
//        preg_match('/alt="(.*)"/Usi', $match[0], $altMatch);
//        $alt = (!empty($altMatch[1]) && trim($altMatch[1]))
//            ? $altMatch[1]
//            : $context->model->title;
//
//        return view('admin.components._content_image_template', [
////            'file'  => Str::lower(Str::random(10)),
//            'src'   => $this->moveAndResizeImage($width, $height, $match[1], $context),
//            'align' => $align,
////            'width' => $width,
//            'alt'   => $alt,
//        ])->render();
//    }
//
//    private function moveAndResizeImage(string $width, string $height, string $url, PostContentContext $context): string
//    {
//        $parsedUrl = parse_url($url);
//        if (empty($parsedUrl['host'])) {
//            return $url;
//        }
//
//        $oldPath = Str::after($parsedUrl['path'] ?? '', '/storage/');
//        $contentDir = $context->model->getContentPath();
//        $newPath = $contentDir . Str::random(20) . '.jpg';
//
//        if (!Storage::exists($contentDir)) {
//            Storage::makeDirectory($contentDir);
//        }
//
//        $image = new ImageService(new Size($width . 'x' . $height));
//        $image->routeImageSave($oldPath, $newPath, $context->model->getImageWatermark());
//
//        if (Storage::exists($oldPath)) {
//            Storage::delete($oldPath);
//        }
//
//        return '/storage/' . $newPath;
//    }
//}
//
//
//namespace App\Services\Processes\PostContent\Pipes;
//
//use App\Services\ImageService;
//use App\Services\Processes\PostContent\PostContentContext;
//use App\Services\Size;
//use Closure;
//use Illuminate\Support\Facades\Storage;
//use Illuminate\Support\Str;
//
//class ProcessImages
//{
    public function handle(PostContentContext $context, Closure $next): mixed
    {
        $text = $context->content;

        // Очищаем лишние <p> вокруг уже существующих шорткодов
        $text = preg_replace('/<p>\s*(\[image\s+[^\]]+\])\s*<\/p>/iu', '$1', $text);

        // Удаляем параграф вокруг новых тегов <img>
        $text = preg_replace(
            '/<p>\s*(<img[^>]+src=["\']?([^\s"\']+)["\']?[^>]*>)\s*<\/p>/is',
            '$1',
            $text
        );

        // Конвертируем <img> в шорткод [image src="..." align="..." alt="..."]
        $context->content = preg_replace_callback(
            '/<img[^>]+src=["\']?([^\s"\']+)["\']?[^>]*>/is',
            fn (array $match) => $this->convertImgToShortcode($match, $context),
            $text
        );

        return $next($context);
    }

    private function convertImgToShortcode(array $match, PostContentContext $context): string
    {
        $imgTag = $match[0];
        $rawSrc = $match[1];

        preg_match('/width:\s*(\d+)px/i', $imgTag, $widthMatch);
        $width = $widthMatch[1] ?? '';

        preg_match('/height:\s*(\d+)px/i', $imgTag, $heightMatch);
        $height = $heightMatch[1] ?? '';

        $align = $this->extractAlign($imgTag);

        preg_match('/alt=["\']([^"\']*)["\']/iu', $imgTag, $altMatch);
        $alt = (!empty($altMatch[1]) && trim($altMatch[1]) !== '')
            ? trim($altMatch[1])
            : $context->model->title;

        $src = $this->moveAndResizeImage($width, $height, $rawSrc, $context);

        return $this->buildShortcode([
            'src'   => $src,
            'align' => $align,
            'alt'   => $alt,
        ]);
    }

    private function extractAlign(string $imgTag): string
    {
        if (preg_match('/float:\s*(left|right)/i', $imgTag, $m)) {
            return strtolower($m[1]);
        }

        if (preg_match('/data-align=["\'](left|right|center)["\']/i', $imgTag, $m)) {
            return strtolower($m[1]);
        }

        return 'center';
    }

    private function buildShortcode(array $attrs): string
    {
        $parts = [];

        foreach ($attrs as $key => $value) {
            if ($value === '' || $value === null) {
                continue;
            }
            $escaped = str_replace('"', '&quot;', $value);
            $parts[] = "{$key}=\"{$escaped}\"";
        }

        return '[image ' . implode(' ', $parts) . ']';
    }

    private function moveAndResizeImage(string $width, string $height, string $url, PostContentContext $context): string
    {
        $parsedUrl = parse_url($url);

        // Относительный путь '/storage/...' — фото уже было обработано ранее
        if (empty($parsedUrl['host'])) {
            return $url;
        }

        $oldPath = Str::after($parsedUrl['path'] ?? '', '/storage/');
        $contentDir = $context->model->getContentPath();

        if (Str::startsWith($oldPath, $contentDir)) {
            return '/storage/' . $oldPath;
        }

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

