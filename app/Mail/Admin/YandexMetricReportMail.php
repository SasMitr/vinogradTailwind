<?php

namespace App\Mail\Admin;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class YandexMetricReportMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param array<int, array{slug: string, views: int}> $missingSlugs
     */
    public function __construct(
        public readonly bool $isSuccess,
        public readonly int $rowsCount = 0,
        public readonly int $updatedCount = 0,
        public readonly array $missingSlugs = [],
        public readonly ?string $errorMessage = null,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->isSuccess
            ? 'Яндекс Метрика: просмотры статей обновлены'
            : 'Ошибка: синхронизация с Яндекс Метрикой';

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.yandex-metric-report',
        );
    }
}
