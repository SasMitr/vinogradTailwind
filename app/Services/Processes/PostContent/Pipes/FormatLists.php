<?php

namespace App\Services\Processes\PostContent\Pipes;

use App\Services\Processes\PostContent\PostContentContext;
use Closure;

class FormatLists
{
    public function handle(PostContentContext $context, Closure $next): mixed
    {
        $context->content = str_replace(
            ['<ul>', '<li>', '&nbsp;'],
            ['<ul class="list-group text-left">', '<li class="list-group-item">', ' '],
            $context->content
        );

        return $next($context);
    }
}
