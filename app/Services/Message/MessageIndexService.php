<?php

namespace App\Services\Message;

use App\Models\Shop\Message;

class MessageIndexService
{
    public function getData(): array
    {
        return [
            'messages' => Message::query()->adminList(),
            'unreadCount' => Message::query()->unreadCount(),
        ];
    }
}
