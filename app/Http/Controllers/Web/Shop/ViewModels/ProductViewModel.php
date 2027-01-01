<?php

namespace App\Http\Controllers\Web\Shop\ViewModels;

use App\Models\Shop\Product;
use App\Services\Seo\SeoBuilder;
use App\Support\Seo\SeoData;
use Spatie\ViewModels\ViewModel;

class ProductViewModel extends ViewModel
{
    public function __construct(
        public Product $product
    ){}

    public function product(): Product|null
    {
        return $this->product->load('modifications.property:id,name');
    }

    public function seo(): SeoData
    {
        return app(SeoBuilder::class)->product($this->product());
    }

    public function contents(): array|null
    {
        return cache()->get($this->product->classNameByIDForCache());
    }
}
