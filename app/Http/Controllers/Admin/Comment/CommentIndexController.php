<?php

namespace App\Http\Controllers\Admin\Comment;

use App\Http\Controllers\Controller;
use App\Services\Comment\CommentIndexService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentIndexController extends Controller
{
    public function __construct(private readonly CommentIndexService $service)
    {
    }

    public function __invoke(Request $request): View
    {
        return view('admin.comment.index', $this->service->getData($request));
    }
}
