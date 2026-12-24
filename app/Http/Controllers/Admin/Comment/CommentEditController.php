<?php

namespace App\Http\Controllers\Admin\Comment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Comment\CommentUpdateRequest;
use App\Models\Comment\Comment;
use App\Services\Comment\CommentEditService;
use App\Support\Transaction;
use Illuminate\Http\Request;

class CommentEditController extends Controller
{
    public function __construct(private readonly CommentEditService $service)
    {
    }

    public function form(Request $request, Comment $comment)
    {
        $this->service->loadForForm($comment);

        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.comment.partials._form', compact('comment'))->render(),
                    'header' => 'Редактировать комментарий #' . $comment->id,
                ],
            ]);
        }

        return view('admin.comment.edit', compact('comment'));
    }

    public function update(CommentUpdateRequest $request, Comment $comment)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $comment) {
            $comment = $this->service->update($comment, $request->validated());

            return $request->ajax()
                ? [
                    'success' => view('admin.comment.partials._tr', ['comment' => $comment])->render(),
                    'id' => $comment->id,
                ]
                : redirect()
                    ->route('admin.comments.show', $comment)
                    ->with('success', "Комментарий #{$comment->id} обновлён.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => $e->getMessage()]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
