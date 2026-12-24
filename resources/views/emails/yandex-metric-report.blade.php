<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>{{ $isSuccess ? 'Отчёт Яндекс Метрики' : 'Ошибка Яндекс Метрики' }}</title>
</head>
<body style="margin: 0; padding: 20px; background-color: #f3f4f6; font-family: Arial, Helvetica, sans-serif; color: #111827;">
<table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 560px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
    {{-- Цветная шапка: зелёная при успехе, красная при ошибке --}}
    <tr>
        <td style="padding: 18px 24px; background-color: {{ $isSuccess ? '#16a34a' : '#dc2626' }}; color: #ffffff;">
            <h1 style="margin: 0; font-size: 18px; font-weight: bold;">
                {{ $isSuccess ? 'Синхронизация с Яндекс Метрикой выполнена' : 'Ошибка синхронизации с Яндекс Метрикой' }}
            </h1>
            <p style="margin: 4px 0 0; font-size: 12px; opacity: 0.9;">
                {{ config('app.name') }} &bull; {{ now()->timezone('Europe/Minsk')->format('d.m.Y H:i') }}
            </p>
        </td>
    </tr>

    {{-- Тело письма --}}
    <tr>
        <td style="padding: 24px; font-size: 14px; line-height: 1.5;">
            @if ($isSuccess)
                <p style="margin: 0 0 16px;">
                    Еженедельное обновление счётчиков просмотров статей блога прошло без ошибок.
                </p>

                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse; border: 1px solid #e5e7eb;">
                    <tr>
                        <td style="padding: 10px 14px; border-bottom: 1px solid #e5e7eb; color: #4b5563;">
                            Получено записей из API Метрики
                        </td>
                        <td style="padding: 10px 14px; border-bottom: 1px solid #e5e7eb; text-align: right; font-weight: bold;">
                            {{ $rowsCount }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 14px; {{ !empty($missingSlugs) ? 'border-bottom: 1px solid #e5e7eb;' : '' }} color: #4b5563;">
                            Обновлено статей в базе данных
                        </td>
                        <td style="padding: 10px 14px; {{ !empty($missingSlugs) ? 'border-bottom: 1px solid #e5e7eb;' : '' }} text-align: right; font-weight: bold; color: #16a34a;">
                            {{ $updatedCount }}
                        </td>
                    </tr>
                    @if (!empty($missingSlugs))
                        <tr>
                            <td style="padding: 10px 14px; color: #4b5563;">
                                Не найдено в БД (устаревшие slug)
                            </td>
                            <td style="padding: 10px 14px; text-align: right; font-weight: bold; color: #d97706;">
                                {{ count($missingSlugs) }}
                            </td>
                        </tr>
                    @endif
                </table>

                {{-- Таблица ненайденных slug --}}
                @if (!empty($missingSlugs))
                    <p style="margin: 20px 0 8px; font-size: 13px; font-weight: bold; color: #92400e;">
                        Статьи из Метрики, не найденные в базе данных:
                    </p>

                    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse; border: 1px solid #fde68a; background-color: #fffbeb; font-size: 12px;">
                        <thead>
                        <tr>
                            <th style="padding: 8px 12px; border-bottom: 1px solid #fde68a; text-align: left; color: #92400e;">
                                Slug из URL
                            </th>
                            <th style="padding: 8px 12px; border-bottom: 1px solid #fde68a; text-align: right; color: #92400e;">
                                Просмотры
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($missingSlugs as $item)
                            <tr>
                                <td style="padding: 6px 12px; border-bottom: 1px solid #fef3c7; font-family: Consolas, monospace; color: #78350f; word-break: break-all;">
                                    {{ $item['slug'] }}
                                </td>
                                <td style="padding: 6px 12px; border-bottom: 1px solid #fef3c7; text-align: right; color: #78350f; white-space: nowrap;">
                                    {{ $item['views'] }}
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            @else
                <p style="margin: 0 0 12px;">
                    При выполнении консольной команды <strong>metric:start</strong> возникла ошибка:
                </p>

                <div style="padding: 12px 14px; background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; color: #991b1b; font-family: Consolas, monospace; font-size: 12px; white-space: pre-wrap; word-break: break-word;">
                    {{ $errorMessage }}
                </div>
            @endif
        </td>
    </tr>

    {{-- Подвал --}}
    <tr>
        <td style="padding: 14px 24px; background-color: #f9fafb; border-top: 1px solid #e5e7eb; font-size: 12px; color: #6b7280;">
            Автоматическое уведомление планировщика задач &bull; <a href="{{ config('app.url') }}" style="color: #2563eb; text-decoration: none;">{{ config('app.url') }}</a>
        </td>
    </tr>
</table>
</body>
</html>
