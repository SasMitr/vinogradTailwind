<?php

namespace App\Services\Seo;

use App\Models\Blog\Post;
use App\Models\Shop\Category;
use App\Models\Shop\Country;
use App\Models\Shop\Page;
use App\Models\Shop\Product;
use App\Models\Shop\Selection;
use App\Support\Seo\SeoData;
use App\Support\Seo\SeoText;

class SeoBuilder
{
    public function home(): SeoData
    {
        return new SeoData(
            title: $this->defaultTitle(),
            description: (string) config('seo.defaults.description'),
            canonical: $this->homeUrl(),
            ogType: 'website',
            ogImage: $this->defaultImage(),
            schemas: [
                $this->organizationSchema(),
                $this->websiteSchema(),
            ],
        );
    }

    public function catalog(int $page = 1): SeoData
    {
        $brand = $this->brand();
        $page = max(1, $page);
        $count = Product::query()->active()->count();

        $title = $page > 1
            ? "Каталог сортов винограда — страница {$page} | {$brand}"
            : "Каталог сортов винограда — купить в Минске | {$brand}";

        $description = SeoText::excerpt(
            "{$count} сортов винограда в каталоге: фото, цены и характеристики. {$this->tail()}",
            160
        );

        return new SeoData(
            title: $title,
            description: $description,
            canonical: $this->catalogUrl($page),
            ogType: 'website',
            ogImage: $this->defaultImage(),
            schemas: [
                $this->breadcrumbSchema([
                    ['name' => 'Главная', 'url' => $this->homeUrl()],
                    ['name' => 'Каталог', 'url' => $this->catalogUrl()],
                ]),
            ],
        );
    }

    public function category(Category $category, int $page = 1): SeoData
    {
        $brand = $this->brand();
        $page = max(1, $page);

        $lead = $category instanceof Country || $category instanceof Selection
            ? "{$category->name} — сорта винограда, купить в Минске"
            : "{$category->name} — купить в Минске";

        $title = $page > 1
            ? "{$category->name} — страница {$page} | {$brand}"
            : "{$lead} | {$brand}";

        return new SeoData(
            title: $title,
            description: $this->categoryDescription($category),
            canonical: $this->categoryUrl($category, $page),
            ogType: 'website',
            ogImage: $this->defaultImage(),
            schemas: [
                $this->breadcrumbSchema([
                    ['name' => 'Главная', 'url' => $this->homeUrl()],
                    ['name' => 'Каталог', 'url' => $this->catalogUrl()],
                    ['name' => $category->name, 'url' => $this->categoryUrl($category)],
                ]),
            ],
        );
    }

    public function product(Product $product): SeoData
    {
        $brand = $this->brand();
        $url = $this->productUrl($product);

        $activeModifications = $product->modifications;
        $inStock = $activeModifications->isNotEmpty();
        $pricedModifications = $inStock ? $activeModifications : $product->adminModifications;

        $minPrice = $pricedModifications
            ->map(fn ($modification) => (float) $modification->price->raw())
            ->filter(fn (float $price) => $price > 0)
            ->min();

        $price = $minPrice !== null ? (float) $minPrice : null;
        $description = $this->productDescription($product, $inStock, $price);
        $image = asset($product->getImage() ?: config('seo.defaults.image'));

        $productSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $description,
            'sku' => (string) $product->id,
            'url' => $url,
            'image' => [$image],
            'brand' => [
                '@type' => 'Brand',
                'name' => $brand,
            ],
        ];

        if ($price !== null) {
            $productSchema['offers'] = [
                '@type' => 'Offer',
                'url' => $url,
                'priceCurrency' => 'BYN',
                'price' => $this->formatPrice($price),
                'availability' => $inStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/NewCondition',
            ];
        }

        return new SeoData(
            title: "{$product->name} — саженцы винограда, купить в Минске | {$brand}",
            description: $description,
            canonical: $url,
            ogType: 'product',
            ogImage: $image,
            schemas: [
                $productSchema,
                $this->productBreadcrumbs($product),
            ],
        );
    }

    public function filter(int $page = 1): SeoData
    {
        $brand = $this->brand();
        $page = max(1, $page);

        return new SeoData(
            title: $page > 1
                ? "Подбор сортов винограда — страница {$page} | {$brand}"
                : "Подбор сортов винограда — {$brand}",
            description: (string) config('seo.defaults.description'),
            canonical: $page > 1
                ? route('shop.category.filter.page', ['page' => $page])
                : route('shop.category.filter'),
            robots: SeoData::ROBOTS_NOINDEX,
        );
    }

    public function post(Post $post): SeoData
    {
        $url = route('blog.post', ['slug' => $post->slug]);
        $description = $this->textDescription($post->description ?: $post->content);
        $image = asset($post->getImage() ?: config('seo.defaults.image'));
        $published = (int) ($post->date_add ?? 0);
        $modified = (int) ($post->date_edit ?? $published);

        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->name,
            'description' => $description,
            'url' => $url,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
            'image' => [$image],
            'inLanguage' => (string) config('seo.language'),
            'publisher' => [
                '@type' => 'Organization',
                'name' => (string) config('seo.organization.name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset((string) config('seo.defaults.logo')),
                ],
            ],
        ];

        if ($published > 0) {
            $articleSchema['datePublished'] = date(DATE_ATOM, $published);
        }

        if ($modified > 0) {
            $articleSchema['dateModified'] = date(DATE_ATOM, $modified);
        }

        return new SeoData(
            title: "{$post->name} — {$this->brand()}",
            description: $description,
            canonical: $url,
            ogType: 'article',
            ogImage: $image,
            schemas: [
                $articleSchema,
                $this->breadcrumbSchema([
                    ['name' => 'Главная', 'url' => $this->homeUrl()],
                    ['name' => 'Блог', 'url' => route('blog.home')],
                    ['name' => $post->name, 'url' => $url],
                ]),
            ],
        );
    }

    public function page(Page $page): SeoData
    {
        $url = route('shop.page', ['slug' => $page->slug]);

        return new SeoData(
            title: "{$page->name} — {$this->brand()}",
            description: $this->textDescription($page->content),
            canonical: $url,
            ogType: 'website',
            ogImage: $this->defaultImage(),
            schemas: [
                $this->breadcrumbSchema([
                    ['name' => 'Главная', 'url' => $this->homeUrl()],
                    ['name' => $page->name, 'url' => $url],
                ]),
            ],
        );
    }

    public function noindex(string $title): SeoData
    {
        return new SeoData(
            title: "{$title} — {$this->brand()}",
            robots: SeoData::ROBOTS_NOINDEX_NOFOLLOW,
        );
    }

    public function homeUrl(): string
    {
        return route('shop.home');
    }

    public function catalogUrl(int $page = 1): string
    {
        $page = max(1, $page);

        return $page > 1
            ? route('shop.category.page', ['page' => $page])
            : route('shop.category');
    }

    public function categoryUrl(Category $category, int $page = 1): string
    {
        $page = max(1, $page);

        [$route, $routePage] = match (true) {
            $category instanceof Country => ['shop.category.country', 'shop.category.country.page'],
            $category instanceof Selection => ['shop.category.selection', 'shop.category.selection.page'],
            default => ['shop.category.category', 'shop.category.category.page'],
        };

        return $page > 1
            ? route($routePage, ['slug' => $category->slug, 'page' => $page])
            : route($route, ['slug' => $category->slug]);
    }

    public function productUrl(Product $product): string
    {
        return route('shop.product', $product);
    }

    private function categoryDescription(Category $category): string
    {
        $excerpt = SeoText::excerpt($category->content, 160);

        if (mb_strlen($excerpt) >= 90) {
            return $excerpt;
        }

        return $this->buildDescription(
            $excerpt,
            ['Сортов в разделе: ' . $category->productsQuery()->active()->count()]
        );
    }

    private function productDescription(Product $product, bool $inStock, ?float $price): string
    {
        $excerpt = SeoText::excerpt($product->description ?: $product->content, 160);

        if (mb_strlen($excerpt) >= 90) {
            return $excerpt;
        }

        $facts = [];
        $ripening = (int) $product->ripening;

        if (
            $ripening > 0
            && isset(Category::$sortRipeningProducts[$ripening], Category::$ripeningDays[$ripening])
            && !preg_match('/созреван/iu', $excerpt)
        ) {
            $ripeningName = preg_replace('/(\d)\s*-\s*(\d)/u', '$1–$2', trim(Category::getRipeningName($ripening)));
            $facts[] = 'срок созревания — ' . $ripeningName . ' дн.';
        }

        $props = (array) ($product->props ?? []);
        $propLabels = [
            'mass' => 'масса ягоды',
            'color' => 'цвет',
            'flavor' => 'вкус',
            'frost' => 'морозостойкость',
        ];

        foreach ($propLabels as $key => $label) {
            $value = SeoText::plain($props[$key] ?? '');

            if ($value !== '' && mb_stripos($excerpt, $value) === false) {
                $facts[] = "{$label} — {$value}";
            }
        }

        $priceSentence = $inStock && $price !== null
            && mb_stripos($excerpt, 'цена') === false
            && mb_stripos($excerpt, 'byn') === false
            ? 'Цена от ' . $this->formatPrice($price) . ' BYN.'
            : null;

        return $this->buildDescription($excerpt, $facts, $priceSentence);
    }

    private function textDescription(?string $text): string
    {
        $excerpt = SeoText::excerpt($text, 160);

        if (mb_strlen($excerpt) >= 90) {
            return $excerpt;
        }

        return $this->buildDescription($excerpt);
    }

    /**
     * Короткий excerpt дополняется фактами и общим хвостом, оставаясь в пределах ~160 символов.
     *
     * @param  list<string>  $facts
     */
    private function buildDescription(string $excerpt, array $facts = [], ?string $priceSentence = null): string
    {
        $tail = $this->tail();
        $available = max(40, 160 - mb_strlen($tail) - 1);
        $base = $excerpt !== '' ? SeoText::withPeriod($excerpt) : '';
        $head = $base;

        $chosen = [];

        foreach ($facts as $fact) {
            $candidate = [...$chosen, $fact];
            $sentence = SeoText::withPeriod($this->ucfirst(implode(', ', $candidate)));
            $candidateHead = trim($base . ' ' . $sentence);

            if (mb_strlen($candidateHead) <= $available) {
                $chosen = $candidate;
                $head = $candidateHead;
            }
        }

        if ($priceSentence !== null) {
            $candidate = trim($head . ' ' . $priceSentence);

            if (mb_strlen($candidate) <= $available) {
                $head = $candidate;
            }
        }

        if ($head === '') {
            return $tail;
        }

        return trim($head . ' ' . $tail);
    }

    private function productBreadcrumbs(Product $product): array
    {
        $items = [
            ['name' => 'Главная', 'url' => $this->homeUrl()],
            ['name' => 'Каталог', 'url' => $this->catalogUrl()],
        ];

        $category = $product->category;

        if ($category) {
            $items[] = ['name' => $category->name, 'url' => $this->categoryUrl($category)];
        }

        $items[] = ['name' => $product->name, 'url' => $this->productUrl($product)];

        return $this->breadcrumbSchema($items);
    }

    private function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => (string) config('seo.organization.name'),
            'url' => $this->homeUrl(),
            'logo' => asset((string) config('seo.defaults.logo')),
            'telephone' => (string) config('seo.organization.phone'),
            'areaServed' => (string) config('seo.organization.area_served'),
        ];
    }

    private function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $this->brand(),
            'url' => $this->homeUrl(),
            'inLanguage' => (string) config('seo.language'),
        ];
    }

    private function breadcrumbSchema(array $items): array
    {
        $list = [];

        foreach (array_values($items) as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];

            if (!empty($item['url'])) {
                $entry['item'] = $item['url'];
            }

            $list[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    private function defaultTitle(): string
    {
        return str_replace(':brand', $this->brand(), (string) config('seo.defaults.title'));
    }

    private function brand(): string
    {
        return (string) config('seo.brand');
    }

    private function tail(): string
    {
        return (string) config('seo.defaults.tail');
    }

    private function defaultImage(): string
    {
        return asset((string) config('seo.defaults.image'));
    }

    private function formatPrice(float $price): string
    {
        return floor($price) == $price
            ? number_format($price, 0, '.', '')
            : number_format($price, 2, '.', '');
    }

    private function ucfirst(string $text): string
    {
        return mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
    }
}
