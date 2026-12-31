<?php

namespace App\Services\Message;

use App\Models\Shop\Message;

class MessageShowService
{
    public function markAsRead(Message $message): void
    {
        if (!$message->isRead()) {
            $message->mark_as_read = Message::READ;
            $message->save();

            app(MessageUnreadService::class)->reset();
        }
    }
}
