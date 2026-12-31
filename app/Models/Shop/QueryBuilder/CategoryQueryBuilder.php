<?php

namespace App\Models\Shop\QueryBuilder;

use App\Models\Shop\Country;
use App\Models\Shop\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryQueryBuilder extends Builder
{
    private const ADMIN_COLUMNS = [
        'id',
        'name',
        'title',
        'slug',
        'status',
    ];

    public function adminList(string $pageName = 'page', int $perPage = 20): LengthAwarePaginator
    {
        $query = $this->select(self::ADMIN_COLUMNS);

        if ($this->getModel() instanceof Country) {
            $query->selectSub($this->countryProductsCountSubquery(), 'products_count');
        } else {
            $query->withCount(['products' => function (Builder $query) {
                $query->reorder();
            }]);
        }

        return $query
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($perPage, ['*'], $pageName)
            ->withQueryString();
    }

    private function countryProductsCountSubquery(): Builder
    {
        return Product::query()
            ->selectRaw('COUNT(*)')
            ->where(function (Builder $query) {
                $query->where(function (Builder $query) {
                    $query->whereNull('vinograd_products.selection_id')
                        ->whereColumn('vinograd_products.country_id', 'vinograd_countrys.id');
                })->orWhereIn('vinograd_products.selection_id', function ($subquery) {
                    $subquery->select('id')
                        ->from('vinograd_selections')
                        ->whereColumn('vinograd_selections.country_id', 'vinograd_countrys.id');
                });
            });
    }
}
