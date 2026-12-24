<?php

namespace App\Console\Commands;

use App\Mail\Admin\YandexMetricReportMail;
use App\Models\Blog\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class YandexMetricAPI extends Command
{
    protected $signature = 'metric:start';

    protected $description = 'Обновление количества просмотров статей блога из Яндекс Метрики';

    public function handle(): int
    {
        try {
            $token = config('services.yandex_metrika.token');
            $counterId = config('services.yandex_metrika.counter_id');

            if (blank($token) || blank($counterId)) {
                throw new RuntimeException('Не заданы YANDEX_METRIKA_TOKEN или YANDEX_METRIKA_COUNTER_ID.');
            }

            $response = Http::withHeaders([
                'Authorization' => 'OAuth ' . $token,
            ])
                ->timeout(60)
                ->get('https://api-metrika.yandex.net/stat/v1/data',
//                    [     Как то работает туго, ошибки падают
//                        'ids'        => $counterId,
//                        'metrics'    => 'ym:pv:pageviews',
//                        'dimensions' => 'ym:pv:URLPath',
//                        'filters' => "ym:pv:URLPath=*'/blog/*' AND ym:pv:pageviews>5",
//                        'date1'      => '2019-01-01',
//                        'date2'      => 'today',
//                        'accuracy'   => 'full',
//                        'limit'      => 10000,
//                    ]
                    [
                        'ids'        => $counterId,
                        'metrics'    => 'ym:pv:pageviews',
                        'dimensions' => 'ym:pv:URLPath',
                        'filters'    => "ym:pv:URLPath=*'/blog/*' AND ym:pv:pageviews>5",
                        'date1'      => '2019-01-01',
                        'limit'      => 1000,
                    ]
                );

            if ($response->failed()) {
                throw new RuntimeException(
                    "Ошибка API Яндекс Метрики (HTTP {$response->status()}): " . $response->body()
                );
            }

            $rows = $response->json('data', []);
            $existingSlugs = Post::query()->pluck('slug')->flip()->all();
            $updated = 0;
            $missingSlugs = [];

            foreach ($rows as $row) {
                $url = $row['dimensions'][0]['name'] ?? '';
                $views = (int) ($row['metrics'][0] ?? 0);

                if ($views <= 0 || !preg_match('~^/blog/([^/]+)\.html$~', $url, $matches)) {
                    continue;
                }

                $slug = $matches[1];

                if (!isset($existingSlugs[$slug])) {
                    $this->warn("Статья со slug '{$slug}' не найдена в БД");
                    $missingSlugs[] = [
                        'slug'  => $slug,
                        'views' => $views,
                    ];
                    continue;
                }

                $updated += Post::where('slug', $slug)->update(['view' => $views]);
            }

            $this->info("Обновлено в БД: {$updated}");
            $this->notifyAdmin(new YandexMetricReportMail(
                isSuccess: true,
                rowsCount: count($rows),
                updatedCount: $updated,
                missingSlugs: $missingSlugs,
            ));

            return self::SUCCESS;

        } catch (Throwable $e) {
            Log::channel('custom')->error('Ошибка при обновлении просмотров из Яндекс Метрики', [
                'exception' => $e,
            ]);

            $this->error($e->getMessage());
            $this->notifyAdmin(new YandexMetricReportMail(
                isSuccess: false,
                errorMessage: $e->getMessage(),
            ));

            return self::FAILURE;
        }
    }

    private function notifyAdmin(YandexMetricReportMail $mailable): void
    {
        $email = config('services.yandex_metrika.notify_email');

        if (blank($email)) {
            return;
        }

        try {
            Mail::to($email)->send($mailable);
        } catch (Throwable $mailException) {
            Log::channel('custom')->error('Не удалось отправить email-уведомление от YandexMetricAPI', [
                'error' => $mailException->getMessage(),
            ]);
        }
    }
}
