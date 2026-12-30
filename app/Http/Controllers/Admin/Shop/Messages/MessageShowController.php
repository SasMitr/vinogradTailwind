<?php

namespace App\Http\Controllers\Admin\Shop\Messages;

use App\Http\Controllers\Controller;
use App\Models\Shop\Message;
use App\Services\Message\MessageShowService;
use Illuminate\View\View;

class MessageShowController extends Controller
{
    public function __invoke(Message $message): View
    {
        (new MessageShowService)->markAsRead($message);

        return view('admin.message.show', [
            'message' => $message,
            'replies' => Message::query()->repliesFor($message),
        ]);
    }
}
