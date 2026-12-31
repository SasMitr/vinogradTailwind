<?php

namespace App\Services\Message;

use App\Mail\Admin\MessageReplyMail;
use App\Models\Shop\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MessageReplyService
{
    public function reply(Message $message, string $text): Message
    {
        $reply = DB::transaction(function () use ($message, $text) {
            $reply = Message::create([
                'parent_id' => $message->id,
                'name' => config('mail.from.name') ?: config('app.name'),
                'email' => config('mail.from.address'),
                'message' => $text,
                'date_at' => time(),
                'mark_as_read' => Message::READ,
            ]);

            if (!$message->isRead()) {
                $message->mark_as_read = Message::READ;
                $message->save();
            }

            return $reply;
        });

        app(MessageUnreadService::class)->reset();

        if ($message->email) {
            Mail::to($message->email)->send(new MessageReplyMail($message, $reply));
        }

        return $reply;
    }
}
