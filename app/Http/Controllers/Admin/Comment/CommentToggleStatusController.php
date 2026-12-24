<?php

namespace App\Http\Controllers\Admin\Comment;

use App\Http\Controllers\Controller;
use App\Models\Comment\Comment;
use App\Services\Comment\CommentToggleStatusService;
use Illuminate\Http\JsonResponse;

class CommentToggleStatusController extends Controller
{
    public function __construct(private readonly CommentToggleStatusService $service)
    {
    }

    public function __invoke(Comment $comment): JsonResponse
    {
        $this->service->toggle($comment);

        return response()->json([
            'success' => ['id' => $comment->id],
        ]);
    }
}
