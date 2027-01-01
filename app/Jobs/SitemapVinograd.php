<?php

namespace App\Jobs;

use App\Services\Seo\SitemapGenerator;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SitemapVinograd implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $uniqueFor = 300;

    public function handle(SitemapGenerator $sitemap): void
    {
        $sitemap->generate();
    }
}
