<?php

namespace App\Filter\Filters;

use App\Filter\AbstractFilter;
use App\Models\Shop\Product;
use Illuminate\Contracts\Database\Eloquent\Builder;

class SelectionFilter extends AbstractFilter
{
    public function title(): string
    {
        return 'Селекционеры';
    }

    public function key(): string
    {
        return 'selection';
    }

    public function apply(Builder $query): Builder
    {
        $selections = $this->requestValues();

        if (!$selections) {
            return $query;
        }

        $countries = (new CountryFilter())->requestValues();

        // Если выбран и регион, объединённое условие (регион OR селекционер)
        // добавляет CountryFilter, чтобы не дублировать и не разрывать группу.
        if ($countries) {
            return $query;
        }

        return $query->whereIn('vinograd_products.selection_id', $selections);
    }

    public function values(): array
    {
        return cache()->remember('categorys_selection', 30 * 24 * 60, function () {
            return Product::query()
                ->join('vinograd_selections AS selection', function ($join) {
                    $join->on('vinograd_products.selection_id', '=', 'selection.id')
                        ->where('selection.status', 1);
                })
                ->where('vinograd_products.status', Product::IS_PUBLIC)
                ->selectRaw('selection.id, selection.name, selection.slug, COUNT(vinograd_products.id) AS count')
                ->groupBy('selection.id', 'selection.name', 'selection.slug')
                ->orderBy('selection.id')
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
        return 'web.shop.filters.selections';
    }
}
