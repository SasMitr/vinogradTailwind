<?php

namespace App\Mail\Admin;

use App\Models\Shop\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MessageReplyMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Message $message,
        public Message $reply,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Re: ' . config('app.name') . '. Ответ на Ваше сообщение',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'admin.emails.message_reply',
            with: [
                'message' => $this->message,
                'reply' => $this->reply,
            ],
        );
    }
}
