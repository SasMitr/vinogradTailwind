<?php

namespace App\Services\Comment;

use App\Models\Comment\Comment;

class CommentToggleStatusService
{
    public function toggle(Comment $comment): void
    {
        $comment->toggleStatus();
    }
}
