<?php

namespace App\Http\Controllers\Admin\Blog\Comment;

use App\Http\Controllers\Controller;

class BlogCommentController extends Controller
{
    public function __invoke()
    {
        return view('admin.blog.comments');
    }
}
