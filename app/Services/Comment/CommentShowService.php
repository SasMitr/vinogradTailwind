<?php

namespace App\Services\Comment;

use App\Models\Comment\Comment;
use Illuminate\Support\Collection;

class CommentShowService
{
    public function getData(Comment $comment): array
    {
        $comment->load([
            'author:id,name,email',
            'commentAuthor:id,name,email',
            'post:id,name,slug',
            'product:id,name,slug',
            'parent:id,parent_id,post_id,product_id',
        ])->loadCount('children');

        $comments = Comment::query()->threadFor($comment);

        return [
            'comment' => $comment,
            'thread' => $this->buildTree($comments),
            'totalComments' => $comments->count(),
        ];
    }

    private function buildTree(Collection $comments): Collection
    {
        $existingIds = $comments->pluck('id')->flip();

        $childrenByParent = $comments->groupBy(function (Comment $item) use ($existingIds) {
            $parentId = (int) ($item->parent_id ?? 0);

            return ($parentId > 0 && $existingIds->has($parentId)) ? $parentId : 0;
        });

        return $this->buildBranch($childrenByParent, 0);
    }

    private function buildBranch(Collection $childrenByParent, int $parentId): Collection
    {
        return $childrenByParent->get($parentId, collect())
            ->map(function (Comment $item) use ($childrenByParent) {
                $item->setRelation('children', $this->buildBranch($childrenByParent, $item->id));

                return $item;
            });
    }
}
