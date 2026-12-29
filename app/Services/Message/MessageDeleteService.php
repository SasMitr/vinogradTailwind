<?php

namespace App\Services\Message;

use App\Models\Shop\Message;

class MessageDeleteService
{
    public function delete(array $ids): int
    {
        return Message::query()->deleteWithReplies($ids);
    }
}
