<?php

namespace App\Services\Processes\PostContent\Pipes;

use App\Services\Processes\PostContent\PostContentContext;
use Closure;

class GenerateTableOfContents
{
    public function handle(PostContentContext $context, Closure $next): mixed
    {
        $model = $context->model;

        if (!method_exists($model, 'classNameByIDForCache')) {
            return $next($context);
        }

        $index = 0;
        $contents = [];

        $context->content = preg_replace_callback(
            '/<h2>(?<headerText>([^<]+))<\/h2>/is',
            function (array $match) use (&$index, &$contents) {
                $index++;
                $contents[$index] = $match['headerText'];

                $h2 = '<h2 class="text-2xl my-6 text-center"><a name="' . $index . '"></a>' . $match['headerText'] . '</h2>';

                if ($index % 3 === 0) {
                    return view('admin.components.reklama.yandex_blog_post_text_' . $index)->render() . $h2;
                }

                return $h2;
            },
            $context->content
        );

        if ($index > 0) {
            cache()->forever($model->classNameByIDForCache(), $contents);
        }

        return $next($context);
    }
}
