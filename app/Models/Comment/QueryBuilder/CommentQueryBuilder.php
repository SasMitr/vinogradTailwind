<?php

namespace App\Models\Comment\QueryBuilder;

use App\Models\Comment\Comment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CommentQueryBuilder extends Builder
{
    private const ADMIN_COLUMNS = [
        'id',
        'product_id',
        'post_id',
        'parent_id',
        'date_coment',
        'text',
        'user_id',
        'user_coment',
        'status',
    ];

    private const ADMIN_RELATIONS = [
        'author:id,name,email',
        'commentAuthor:id,name,email',
        'post:id,name,slug',
        'product:id,name,slug',
    ];

    public function adminList(?string $type = null): LengthAwarePaginator
    {
        return $this->select(self::ADMIN_COLUMNS)
            ->with(self::ADMIN_RELATIONS)
            ->withCount('children')
            ->when($type === 'post', fn ($query) => $query->where('post_id', '>', 0))
            ->when($type === 'product', fn ($query) => $query->where('product_id', '>', 0))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();
    }

    public function threadFor(Comment $comment): Collection
    {
        return $this->threadQuery()
            ->when($comment->post_id, fn ($query) => $query->where('post_id', $comment->post_id))
            ->when(
                !$comment->post_id && $comment->product_id,
                fn ($query) => $query->where('product_id', $comment->product_id)
            )
            ->when(
                !$comment->post_id && !$comment->product_id,
                fn ($query) => $query->whereKey($comment->id)
            )
            ->get();
    }

    public function threadForPost(int $postId): Collection
    {
        return $this->threadQuery()
            ->where('post_id', $postId)
            ->get();
    }

    public function threadForProduct(int $productId): Collection
    {
        return $this->threadQuery()
            ->where('product_id', $productId)
            ->get();
    }

    private function threadQuery(): Builder
    {
        return $this->select(self::ADMIN_COLUMNS)
            ->with(['author:id,name,email', 'commentAuthor:id,name,email'])
            ->orderBy('date_coment')
            ->orderBy('id');
    }
}
