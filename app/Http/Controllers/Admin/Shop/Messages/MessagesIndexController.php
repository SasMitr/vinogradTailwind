<?php

namespace App\Http\Controllers\Admin\Shop\Messages;

use App\Http\Controllers\Controller;
use App\Models\Shop\Message;
use Illuminate\View\View;

class MessagesIndexController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.message.index', [
            'messages' => Message::query()->adminList(),
            'unreadCount' => Message::query()->unreadCount(),
        ]);
    }
}
