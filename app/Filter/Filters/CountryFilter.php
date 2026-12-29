<?php

namespace App\Filter\Filters;

use App\Filter\AbstractFilter;
use App\Models\Shop\Product;
use Illuminate\Contracts\Database\Eloquent\Builder;

class CountryFilter extends AbstractFilter
{
    public function title(): string
    {
        return 'Страны';
    }

    public function key(): string
    {
        return 'country';
    }

    public function apply(Builder $query): Builder
    {
        $countries = $this->requestValues();

        if (!$countries) {
            return $query;
        }

        $selections = (new SelectionFilter())->requestValues();

        return $query->where(function (Builder $query) use ($countries, $selections) {
            $query->whereIn('vinograd_products.country_id', $countries);

            if ($selections) {
                $query->orWhereIn('vinograd_products.selection_id', $selections);
            }
        });
    }

    public function values(): array
    {
        return cache()->remember('categorys_country', 30 * 24 * 60, function () {
            return Product::query()
                ->join('vinograd_countrys AS country', function ($join) {
                    $join->on('vinograd_products.country_id', '=', 'country.id')
                        ->where('country.status', 1);
                })
                ->where('vinograd_products.status', Product::IS_PUBLIC)
                ->selectRaw('country.id, country.name, country.slug, COUNT(vinograd_products.id) AS count')
                ->groupBy('country.id', 'country.name', 'country.slug')
                ->orderBy('country.id')
                ->get()
                ->map(fn ($item) => [
                    'id' => (int) $item->id,
                    'name' => $item->name,
                    'slug' => $item->slug,
                    'count' => (int) $item->count,
                ])
                ->all();
        });
    }

    public function view(): string
    {
        return 'web.shop.filters.countries';
    }
}
