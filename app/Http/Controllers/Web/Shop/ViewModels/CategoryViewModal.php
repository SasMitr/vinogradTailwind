<?php

namespace App\Http\Controllers\Web\Shop\ViewModels;

use App\Models\Shop\Category;
use App\Models\Shop\Product;
use App\Services\Seo\SeoBuilder;
use App\Support\Seo\SeoData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\ViewModels\ViewModel;

class CategoryViewModal extends ViewModel
{
    public function __construct(
        public FormRequest $request,
        public Category|null $category = null,
        public int $per_page = 21,
        public int|null $page = null
    ) {}

    public function products(): LengthAwarePaginator
    {
        return Product::query()->getCategoryProducts(
            $this->request,
            $this->category,
            $this->per_page,
            $this->page
        );
    }

    public function isFilterPage(): bool
    {
        return request()->routeIs('shop.category.filter', 'shop.category.filter.page');
    }

    public function seo(): SeoData
    {
        $builder = app(SeoBuilder::class);
        $page = $this->page ?? max(1, (int) $this->request->input('page', 1));

        if ($this->isFilterPage()) {
            return $builder->filter($page);
        }

        if ($this->category === null) {
            return $builder->catalog($page);
        }

        return $builder->category($this->category, $page);
    }
}
