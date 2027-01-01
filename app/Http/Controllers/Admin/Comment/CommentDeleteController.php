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
        $childrenCount = $this->service->countDescendants($comment);
        return [
            'success' => [
                'body' => view('admin.components.confirm', [
                    'route' => route('admin.comments.delete', $comment),
                    'text' => 'Удалить комментарий #' . $comment->id . '?',
                    'module' => 'redirect',
                    'body' => $childrenCount ? '<p class="rounded-lg border border-yellow-200 bg-yellow-50 px-3 py-2 text-yellow-800">К записи привязано ' . $childrenCount . ' ' . trans_choice('ответ|ответа|ответов', $childrenCount) . '. Удалить запись нельзя, пока к ней привязаны ответы.</p>' : ''
                ])->render(),
                'header' => 'Удалить комментарий #' . $comment->id . '?',
            ]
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
