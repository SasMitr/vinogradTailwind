<?php

namespace App\Http\Controllers\Admin\Shop\Messages;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Message\MessageReplyRequest;
use App\Models\Shop\Message;
use App\Services\Message\MessageReplyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class MessageReplyController extends Controller
{
    public function __construct(private readonly MessageReplyService $service)
    {
    }

    public function __invoke(MessageReplyRequest $request, Message $message): RedirectResponse|JsonResponse
    {
        $this->service->reply($message, $request->validated('message'));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => ['id' => $message->id],
            ]);
        }

        return redirect()
            ->route('admin.messages.show', $message)
            ->with('success', 'Ответ на сообщение отправлен.');
    }
}
