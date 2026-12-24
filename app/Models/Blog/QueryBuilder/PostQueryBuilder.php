<?php

namespace App\Models\Blog\QueryBuilder;

use Illuminate\Database\Eloquent\Builder;

class PostQueryBuilder extends Builder
{
    public function active()
    {
        return $this->where('status', 0);
    }

    public function sort($sort = false)
    {
        return $sort
            ? $this->orderBy($sort['field'], $sort['order_by'])
            : $this->orderBy('id', 'desc');
    }
}
