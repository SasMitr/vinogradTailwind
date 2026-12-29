<?php

namespace App\Filter\Filters;

use App\Filter\AbstractFilter;
use App\Models\Shop\Product;
use Illuminate\Contracts\Database\Eloquent\Builder;

class CategoryFilter extends AbstractFilter
{
    public function title(): string
    {
        return 'Назначение';
    }

    public function key(): string
    {
        return 'category';
    }

    public function apply(Builder $query): Builder
    {
        return $query;
    }

    public function values(): array
    {
        return Product::query()->getAllCategorysOfCountProducts();
    }

    public function total(): int
    {
        return array_sum(array_column($this->values(), 'count'));
    }

    public function view(): string
    {
        return 'web.shop.filters.categories';
    }
}
