<?php

namespace App\Http\Controllers\Admin\Shop\Messages;

use App\Http\Controllers\Controller;
use App\Models\Shop\Message;
use App\Services\Message\MessageOrdersService;

class MessageOrdersController extends Controller
{
    public function __invoke(Message $message): array
    {
        try {
            $result = (new MessageOrdersService)->find($message);

            if (!$result) {
                return ['errors' => ['Заказы автора сообщения не найдены.']];
            }

            return [
                'success' => [
                    'body' => view('admin.message.partials.orders', [
                        'orders' => $result['orders'],
                    ])->render(),
                    'header' => 'Заказы автора - ' . e($result['author_name']),
                ],
            ];
        } catch (\Throwable $e) {
            return ['errors' => [$e->getMessage()]];
        }
    }
}
