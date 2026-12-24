<?php

namespace App\Jobs;

use App\Models\Blog\Category as BlogCategory;
use App\Models\Blog\Post;
use App\Models\Shop\Category;
use App\Models\Shop\Page;
use App\Models\Shop\Product;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use SimpleXMLElement;

class SitemapVinograd implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $uniqueFor = 300;

    public function handle(): void
    {
        $xml = new SimpleXMLElement(
            '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://sitemaps.org"></urlset>'
        );

        $this->addUrl(
            xml: $xml,
            loc: rtrim((string) config('app.url', 'https://vinograd-minsk.by'), '/'),
            lastmod: now(),
            priority: '1.0',
            changefreq: 'monthly'
        );

        // Каталог
        $this->addUrl($xml, '#');
//        $this->addUrl($xml, route('vinograd.category'));

        Category::query()
            ->select(['id', 'slug', 'updated_at'])
            ->cursor()
            ->each(function (Category $category) use ($xml) {
                $this->addUrl($xml, '#', $category->updated_at);
//                $this->addUrl($xml, route('shop.category', ['slug' => $category->slug]), $category->updated_at);
            });

        Product::query()
            ->select(['id', 'slug', 'updated_at'])
            ->active()
            ->cursor()
            ->each(function (Product $product) use ($xml) {
                $this->addUrl($xml, '#', $product->updated_at);
//                $this->addUrl($xml, route('vinograd.product', ['slug' => $product->slug]), $product->updated_at);
            });

        // Блог
        $this->addUrl($xml, '#');
//        $this->addUrl($xml, route('blog.home'));

        BlogCategory::query()
            ->select(['id', 'slug', 'updated_at'])
            ->cursor()
            ->each(function (BlogCategory $category) use ($xml) {
                $this->addUrl($xml, '#', $category->updated_at);
//                $this->addUrl($xml, route('blog.category', ['slug' => $category->slug]), $category->updated_at);
            });

        Post::query()
            ->select(['id', 'slug', 'updated_at'])
            ->active()
            ->cursor()
            ->each(function (Post $post) use ($xml) {
                $this->addUrl($xml, '#', $post->updated_at);
//                $this->addUrl($xml, route('blog.post', ['slug' => $post->slug]), $post->updated_at);
            });

        // Страницы и контакты
        Page::query()
            ->select(['id', 'slug', 'updated_at'])
            ->active()
            ->cursor()
            ->each(function (Page $page) use ($xml) {
                $this->addUrl($xml, '#', $page->updated_at);
//                $this->addUrl($xml, route('vinograd.page', ['slug' => $page->slug]), $page->updated_at);
            });

        $this->addUrl($xml, '#');
//        $this->addUrl($xml, route('vinograd.contactForm'));

        $targetPath = public_path('sitemap.xml');
        $tempPath = $targetPath . '.tmp';

        $xml->saveXML($tempPath);
        rename($tempPath, $targetPath);
    }

    private function addUrl(
        SimpleXMLElement $xml,
        string $loc,
        ?Carbon $lastmod = null,
        string $priority = '0.5',
        ?string $changefreq = null
    ): void {
        $row = $xml->addChild('url');
        $row->addChild('loc', htmlspecialchars($loc, ENT_XML1, 'UTF-8'));

        if ($lastmod) {
            $row->addChild('lastmod', $lastmod->toAtomString());
        }

        if ($changefreq) {
            $row->addChild('changefreq', $changefreq);
        }

        $row->addChild('priority', $priority);
    }
}





//
//namespace App\Jobs;
//
//use App\Models\Blog\Category as BlogCategory;
//use App\Models\Blog\Post;
//use App\Models\Shop\Category;
//use App\Models\Shop\Page;
//use App\Models\Shop\Product;
//use Illuminate\Bus\Queueable;
//use Illuminate\Queue\SerializesModels;
//use Illuminate\Queue\InteractsWithQueue;
//use Illuminate\Contracts\Queue\ShouldQueue;
//use Illuminate\Foundation\Bus\Dispatchable;
//
//class SitemapVinograd implements ShouldQueue
//{
//    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
//
//    public function handle()
//    {
/*        $base = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>';*/
//        $xmlbase = new \SimpleXMLElement($base);
//        $row = $xmlbase->addChild("url");
//        $row->addChild("loc", env('APP_URL', 'https://vinograd-minsk.by'));
//        $row->addChild("lastmod", date("c"));
//        $row->addChild("changefreq", "monthly");
//        $row->addChild("priority", "1");
//
//        $this->addChild($xmlbase, '#');
////        $this->addChild($xmlbase, route('vinograd.category'));
//        $categorys = Category::select('id', 'slug')->get();
//        foreach ($categorys as $category)
//        {
//            $this->addChild($xmlbase, '#');
////            $this->addChild($xmlbase, route('vinograd.category.category', ['slug' => $category->slug]));
//
//            $products = Product::where('category_id', $category->id)->active()->get();
//            foreach ($products as $product)
//            {
//                $this->addChild($xmlbase, '#');
////                $this->addChild($xmlbase, route('vinograd.product', ['slug' => $product->slug]));
//            }
//        }
//
//        $this->addChild($xmlbase, '#');
////        $this->addChild($xmlbase, route('blog.home'));
//        $categorys = BlogCategory::select('id', 'slug')->get();
//        foreach ($categorys as $category)
//        {
//            $this->addChild($xmlbase, '#');
////            $this->addChild($xmlbase, route('blog.category', ['slug' => $category->slug]));
//
//            $posts = Post::where('category_id', $category->id)->active()->get();
//            foreach ($posts as $post)
//            {
//                $this->addChild($xmlbase, '#');
////                $this->addChild($xmlbase, route('blog.post', ['slug' => $post->slug]));
//            }
//        }
//
//        $pages = Page::active()->get();
//        foreach ($pages as $page)
//        {
//            $this->addChild($xmlbase, '#');
////            $this->addChild($xmlbase, route('vinograd.page', ['slug' => $page->slug]));
//        }
//
//        $this->addChild($xmlbase, '#');
////        $this->addChild($xmlbase, route('vinograd.contactForm'));
//
//        $xmlbase->saveXML(public_path("sitemap.xml"));
//    }
//
//    public function addChild ($xmlbase, $route)
//    {
//        $row = $xmlbase->addChild("url");
//        $row->addChild("loc", $route);
//        //$row->addChild("lastmod", date("Y-m-d\TH:i:s+02:00"));
//        $row->addChild("priority", "0.5");
//    }
//}
