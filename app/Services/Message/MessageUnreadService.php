<?php

namespace App\Services\Message;

use App\Models\Shop\Message;

class MessageUnreadService
{
    private ?int $count = null;

    public function count(): int
    {
        return $this->count ??= Message::query()->unreadCount();
    }

    public function reset(): void
    {
        $this->count = null;
    }
}
