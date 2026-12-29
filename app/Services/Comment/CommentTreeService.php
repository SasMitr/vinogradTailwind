<?php

namespace App\Services\Comment;

use App\Models\Comment\Comment;
use Illuminate\Support\Collection;

class CommentTreeService
{
    public function build(Collection $comments): Collection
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
