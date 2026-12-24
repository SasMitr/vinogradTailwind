<?php

namespace App\Services\Processes\PostContent\Pipes;

use App\Services\Processes\PostContent\PostContentContext;
use Closure;

class ProcessLinks
{
    public function handle(PostContentContext $context, Closure $next): mixed
    {
        if (!$context->isAdmin) {
            $appHost = parse_url(config('app.url'), PHP_URL_HOST);

            $context->content = preg_replace_callback(
                '/<a\b[^>]*\bhref=["\']?([^"\'\s>]+)["\']?[^>]*>(.*?)<\/a>/is',
                function (array $matches) use ($appHost): string {
                    $fullTag = $matches[0];
                    $href = trim($matches[1]);
                    $linkText = $matches[2];

                    if ($this->isInternalOrSpecialLink($href, $appHost)) {
                        return $fullTag;
                    }

                    return '<noindex><a href="' . e($href) . '" class="link" target="_blank" rel="nofollow noopener">' . $linkText . '</a></noindex>';
                },
                $context->content
            );
        }

        return $next($context);
    }

    private function isInternalOrSpecialLink(string $href, ?string $appHost): bool
    {
        if (
            $href === ''
            || str_starts_with($href, '#')
            || (str_starts_with($href, '/') && !str_starts_with($href, '//'))
            || str_starts_with($href, 'mailto:')
            || str_starts_with($href, 'tel:')
        ) {
            return true;
        }

        $linkHost = parse_url($href, PHP_URL_HOST);

        if (empty($linkHost) || empty($appHost)) {
            return true;
        }

        $cleanLinkHost = preg_replace('/^www\./i', '', strtolower($linkHost));
        $cleanAppHost = preg_replace('/^www\./i', '', strtolower($appHost));

        return $cleanLinkHost === $cleanAppHost
            || str_ends_with($cleanLinkHost, '.' . $cleanAppHost);
    }
}
