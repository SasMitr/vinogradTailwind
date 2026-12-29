<?php

namespace App\Services\Message;

use App\Models\Shop\Message;

class MessageShowService
{
    public function getData(Message $message): array
    {
        $this->markAsRead($message);

        return [
            'message' => $message,
            'replies' => Message::query()->repliesFor($message),
        ];
    }

    public function markAsRead(Message $message): void
    {
        if (!$message->isRead()) {
            $message->mark_as_read = Message::READ;
            $message->save();
        }
    }
}
