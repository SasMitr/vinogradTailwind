<?php

namespace App\Services\Comment;

use App\Models\Comment\Comment;

class CommentShowService
{
    public function __construct(private readonly CommentTreeService $treeService)
    {
    }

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
            'thread' => $this->treeService->build($comments),
            'totalComments' => $comments->count(),
        ];
    }
}
