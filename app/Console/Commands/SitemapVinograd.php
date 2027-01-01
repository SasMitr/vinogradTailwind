<?php

namespace App\Console\Commands;

use App\Services\Seo\SitemapGenerator;
use Illuminate\Console\Command;

class SitemapVinograd extends Command
{
    protected $signature = 'sitemap:vinograd';

    protected $description = 'Generate sitemap.xml and robots.txt';

    public function handle(SitemapGenerator $sitemap): int
    {
        $sitemap->generate();

        $this->info('sitemap.xml and robots.txt generated.');

        return self::SUCCESS;
    }
}
