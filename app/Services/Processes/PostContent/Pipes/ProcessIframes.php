<?php

namespace App\Services\Processes\PostContent\Pipes;

use App\Services\Processes\PostContent\PostContentContext;
use Closure;

class ProcessIframes
{
    public function handle(PostContentContext $context, Closure $next): mixed
    {
        $template = view('admin.components._content_iframe_template')->render();

        $context->content = preg_replace(
            '/<p><iframe[^>]+src=["\']?([^\s"\']+)["\']+?[^>]*><\/iframe><\/p>/isU',
            $template,
            $context->content
        );

        return $next($context);
    }
}
