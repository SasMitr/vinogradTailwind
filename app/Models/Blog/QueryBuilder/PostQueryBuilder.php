<?php

namespace App\Models\Blog\QueryBuilder;

use App\Models\Blog\Post;
use Illuminate\Database\Eloquent\Builder;

class PostQueryBuilder extends Builder
{
    public function active()
    {
        return $this->where('status', Post::IS_PUBLIC);
    }

    public function sort($sort = false)
    {
        return $sort
            ? $this->orderBy($sort['field'], $sort['order_by'])
            : $this->orderBy('id', 'desc');
    }
}
