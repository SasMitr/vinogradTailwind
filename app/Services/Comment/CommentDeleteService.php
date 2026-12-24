<?php

namespace App\Services\Comment;

use App\Models\Comment\Comment;

class CommentDeleteService
{
    public function countDescendants(Comment $comment): int
    {
        return $comment->children()->get()->sum(
            fn (Comment $child) => 1 + $this->countDescendants($child)
        );
    }

    public function deleteSubtree(Comment $comment): void
    {
        $comment->children()->get()
            ->each(fn (Comment $child) => $this->deleteSubtree($child));

        $comment->delete();
    }
}
