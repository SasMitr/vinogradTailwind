<?php

namespace App\Services\Seo;

use App\Models\Shop\Category;
use App\Models\Shop\Country;
use App\Models\Shop\Product;
use App\Models\Shop\Selection;

class SitemapGenerator
{
    private const PER_PAGE = 21;

    private const ROBOTS_DISALLOW = [
        '/admin',
        '/cabinet',
        '/login',
        '/register',
        '/forgot-password',
        '/reset-password',
        '/verify-email',
        '/confirm-password',
        '/category_filter',
    ];

    public function __construct(private readonly SeoBuilder $seo) {}

    public function generate(): void
    {
        $this->write(public_path('sitemap.xml'), $this->xml());
        $this->write(public_path('robots.txt'), $this->robots());
    }

    /**
     * Только индексируемые страницы. Фильтры и служебные разделы сюда не попадают.
     *
     * @return list<string>
     */
    public function urls(): array
    {
        $urls = [$this->seo->homeUrl()];

        $this->addPaginated($urls, fn (int $page) => $this->seo->catalogUrl($page), Product::query()->active()->count());

        foreach (Category::query()->active()->select(['id', 'slug'])->cursor() as $category) {
            $this->addPaginated(
                $urls,
                fn (int $page) => $this->seo->categoryUrl($category, $page),
                $category->productsQuery()->active()->count()
            );
        }

        foreach (Country::query()->active()->select(['id', 'slug'])->cursor() as $country) {
            $this->addPaginated(
                $urls,
                fn (int $page) => $this->seo->categoryUrl($country, $page),
                $country->productsQuery()->active()->count()
            );
        }

        foreach (Selection::query()->active()->select(['id', 'slug'])->cursor() as $selection) {
            $this->addPaginated(
                $urls,
                fn (int $page) => $this->seo->categoryUrl($selection, $page),
                $selection->productsQuery()->active()->count()
            );
        }

        Product::query()
            ->active()
            ->select(['id', 'slug'])
            ->orderBy('id')
            ->cursor()
            ->each(function (Product $product) use (&$urls) {
                $urls[] = $this->seo->productUrl($product);
            });

        return array_values(array_unique($urls));
    }

    public function xml(): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($this->urls() as $url) {
            $lines[] = '  <url><loc>' . htmlspecialchars($url, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines) . "\n";
    }

    public function robots(): string
    {
        $lines = ['User-agent: *'];

        foreach (self::ROBOTS_DISALLOW as $path) {
            $lines[] = "Disallow: {$path}";
        }

        $lines[] = '';
        $lines[] = 'Sitemap: ' . rtrim($this->seo->homeUrl(), '/') . '/sitemap.xml';

        return implode("\n", $lines) . "\n";
    }

    private function addPaginated(array &$urls, callable $url, int $count): void
    {
        $pages = max(1, (int) ceil($count / self::PER_PAGE));

        for ($page = 1; $page <= $pages; $page++) {
            $urls[] = $url($page);
        }
    }

    private function write(string $path, string $content): void
    {
        $tmp = $path . '.tmp';

        file_put_contents($tmp, $content, LOCK_EX);
        rename($tmp, $path);
    }
}
