<?php

namespace App\Http\Controllers\Admin\Comment;

use App\Http\Controllers\Controller;
use App\Models\Comment\Comment;
use App\Services\Comment\CommentShowService;
use Illuminate\View\View;

class CommentShowController extends Controller
{
    public function __construct(private readonly CommentShowService $service)
    {
    }

    public function __invoke(Comment $comment): View
    {
        return view('admin.comment.show', $this->service->getData($comment));
    }
}
