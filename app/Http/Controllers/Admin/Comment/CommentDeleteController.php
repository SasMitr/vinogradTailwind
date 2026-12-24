<?php

namespace App\Http\Controllers\Admin\Comment;

use App\Http\Controllers\Controller;
use App\Models\Comment\Comment;
use App\Services\Comment\CommentDeleteService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class CommentDeleteController extends Controller
{
    public function __construct(private readonly CommentDeleteService $service)
    {
    }

    public function confirm(Comment $comment): array
    {
        return [
            'success' => [
                'body' => view('admin.comment.partials._confirm', [
                    'route' => route('admin.comments.delete', $comment),
                    'childrenCount' => $this->service->countDescendants($comment),
                ])->render(),
                'header' => 'Удалить комментарий #' . $comment->id . '?',
            ],
        ];
    }

    public function remove(Request $request, Comment $comment)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $comment) {
            $this->service->deleteSubtree($comment);

            return $request->ajax()
                ? ['success' => route('admin.comments.index')]
                : redirect()
                    ->route('admin.comments.index')
                    ->with('success', "Комментарий #{$comment->id} удалён.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => $e->getMessage()]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
