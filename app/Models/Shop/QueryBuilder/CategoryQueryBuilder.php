<?php

namespace App\Models\Shop\QueryBuilder;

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
        return $this
            ->select(self::ADMIN_COLUMNS)
            ->withCount(['products' => function (Builder $query) {
                $query->reorder();
            }])
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($perPage, ['*'], $pageName)
            ->withQueryString();
    }
}
