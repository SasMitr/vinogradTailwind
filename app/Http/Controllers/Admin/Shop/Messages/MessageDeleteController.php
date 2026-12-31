<?php

namespace App\Http\Controllers\Admin\Shop\Messages;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Message\DeleteMessagesRequest;
use App\Models\Shop\Message;
use App\Services\Message\MessageUnreadService;
use App\Support\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class MessageDeleteController extends Controller
{
    public function __invoke(DeleteMessagesRequest $request): RedirectResponse|JsonResponse
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($request) {

            Message::query()->deleteWithReplies($request->validated('ids'));

            app(MessageUnreadService::class)->reset();

            return redirect()
                ->route('admin.messages.index')
                ->with('success', 'Выбранные сообщения удалены.');
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return ($request->ajax()) ? ['errors' => $e->getMessage()] : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
