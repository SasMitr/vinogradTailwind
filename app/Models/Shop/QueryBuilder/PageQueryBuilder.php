<?php

namespace App\Models\Shop\QueryBuilder;

use App\Models\Shop\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class PageQueryBuilder extends Builder
{
    public function adminList(): Collection
    {
        return $this
            ->select(['id', 'name', 'slug', 'title', 'status', 'sort'])
            ->orderBy('sort')
            ->orderBy('id')
            ->get();
    }

    public function orderedPages()
    {
        return $this
            ->orderBy('sort')
            ->orderBy('id')
            ->get()
            ->values();
    }
}
