<?php

namespace App\Http\Controllers\Admin\Shop\Messages;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Shop\Message\DeleteMessagesRequest;
use App\Services\Message\MessageDeleteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class MessageDeleteController extends Controller
{
    public function __construct(private readonly MessageDeleteService $service)
    {
    }

    public function __invoke(DeleteMessagesRequest $request): RedirectResponse|JsonResponse
    {
        $deleted = $this->service->delete($request->validated('ids'));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => ['deleted' => $deleted],
            ]);
        }

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Выбранные сообщения удалены.');
    }
}
