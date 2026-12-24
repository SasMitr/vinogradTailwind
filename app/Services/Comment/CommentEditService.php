<?php

namespace App\Services\Comment;

use App\Models\Comment\Comment;

class CommentEditService
{
    public function loadForForm(Comment $comment): Comment
    {
        return $comment->load(['author:id,name,email', 'commentAuthor:id,name,email']);
    }

    public function update(Comment $comment, array $data): Comment
    {
        $comment->update($data);

        return $comment->load([
            'author:id,name,email',
            'commentAuthor:id,name,email',
            'post:id,name,slug',
            'product:id,name,slug',
        ])->loadCount('children');
    }
}
