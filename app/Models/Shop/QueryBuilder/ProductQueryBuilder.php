<?php

namespace App\Models\Shop\QueryBuilder;

use App\Models\Shop\Category;
use App\Models\Shop\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ProductQueryBuilder extends Builder
{
    public function getFilteredProducts(): LengthAwarePaginator
    {
        return $this
            ->active()
            ->with(
                'modifications.property',
                'selection:id,name,slug,country_id',
                'selection.country:id,name,slug',
                'country:id,name,slug'
            )
            ->where(function (Builder $query) {
                $query->filtered();
            })
            ->paginate(30)
            ->withQueryString();
    }

    public function getCategoryProducts($request, $category, $per_page, $page): LengthAwarePaginator
    {
        return $this
            ->with('modifications.property')
            ->leftJoin('vinograd_product_modifications AS modifications', function ($join) {
                $join->on('vinograd_products.id', '=', 'modifications.product_id')
                    ->where('modifications.quantity', '>', 0);
            })
            ->selectRaw('vinograd_products.id, vinograd_products.name, vinograd_products.slug, vinograd_products.description,
                                    Case COUNT(`modifications`.`id`) When 0 Then 0 Else 1 END AS `existence`')
            ->active()
            ->groupBy('vinograd_products.id', 'vinograd_products.name', 'vinograd_products.slug', 'vinograd_products.description', 'vinograd_products.ripening')
            ->ripening($request)
            ->sort($this->getSort($request))
            ->category($request, $category)
            ->filtered()
            ->paginate($per_page, ['*'], 'page', $page)
            ->withQueryString();
    }

    public function adminProductIndex(string|null $status)
    {
        return $this
            ->select('id', 'name', 'slug', 'category_id', 'status')
            ->with([
                'category:id,name',
                'adminModifications' => [
                    'property:id,name',
                ],
            ])
            ->when(!is_null($status), function (Builder $query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();
    }

    public function adminByCategory(Category $category, ?int $limit = null): Collection
    {
        $query = $this
            ->select([
                'id',
                'name',
                'slug',
                'category_id',
                'selection_id',
                'country_id',
                'status',
            ])
            ->with([
                'category:id,name',
                'selection:id,name,country_id',
                'selection.country:id,name',
                'country:id,name',
            ])
            ->orderBy('name');

        if ($category->category_field === 'country') {
            $query->effectiveCountry($category->id);
        } else {
            $query->where($category->category_field . '_id', $category->id);
        }

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function adminSearchProducts(string $query)
    {
        return $this
            ->select(['id', 'name'])
            ->where('name', 'like', '%' . addcslashes($query, '%_\\') . '%')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => highlightSearchQuery($product->name, $query),
            ])
            ->values();
    }

    public function allProducts()
    {
        return $this
            ->select('id', 'name', 'slug')
            ->with('adminModifications.property')
            ->active()
            ->get();
    }

    public function getSort($request)
    {
        return ($request->get('order_by'))
            ? current(array_column(Category::$sortProductList, $request->order_by))
            : false;
    }

    public function getSortProductByModifications($request, $page, $category = null, $per_page = '')
    {
        return $this
            ->with('modifications.property')
            ->leftJoin('vinograd_product_modifications AS modifications', function ($join) {
                $join->on('vinograd_products.id', '=', 'modifications.product_id')
                    ->where('modifications.quantity', '>', 0);
            })
            ->selectRaw('vinograd_products.id, vinograd_products.name, vinograd_products.slug, vinograd_products.description,
                                    Case COUNT(`modifications`.`id`) When 0 Then 0 Else 1 END AS `existence`')
            ->active()
            ->groupBy('vinograd_products.id', 'vinograd_products.name', 'vinograd_products.slug', 'vinograd_products.description', 'vinograd_products.ripening')
            ->ripening($request)
            ->sort($this->getSort($request))
            ->category($request, $category)
            ->filtered()
            ->paginate($per_page, ['*'], 'page', $page);
    }

    public function getAllCategorysOfCountProducts(): array
    {
        return cache()->remember('categorys_category', 30 * 24 * 60, function () {
            return Category::query()
                ->where('vinograd_categorys.status', 1)
                ->leftJoin('vinograd_products', function ($join) {
                    $join->on('vinograd_products.category_id', '=', 'vinograd_categorys.id')
                        ->where('vinograd_products.status', Product::IS_PUBLIC);
                })
                ->selectRaw('vinograd_categorys.id, vinograd_categorys.name, vinograd_categorys.slug, COUNT(vinograd_products.id) AS count')
                ->groupBy('vinograd_categorys.id', 'vinograd_categorys.name', 'vinograd_categorys.slug')
                ->orderBy('vinograd_categorys.id')
                ->get()
                ->map(fn ($category) => [
                    'id' => (int) $category->id,
                    'name' => trim(preg_replace('/\s+сорта$/u', '', $category->name)),
                    'slug' => $category->slug,
                    'count' => (int) $category->count,
                ])
                ->all();
        });
    }
}
