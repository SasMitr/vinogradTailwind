<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Ярлык мелкого пакета и декларация CN 22 (150x100)</title>
    <style>
        @page {
            size: 100mm 150mm;
            margin: 0;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; margin: 10px; padding: 0; color: #000; background: #fff;">

<div class="no-print" style="margin-bottom: 12px;">
    <button onclick="window.print()" style="padding: 6px 14px; font-size: 13px; cursor: pointer;">
        Печать CN 22 (150×100 мм)
    </button>
</div>

{{-- Основной контейнер: 150мм x 100мм --}}
<div style="width: 150mm; height: 100mm; box-sizing: border-box; border: 1.5px solid #000; display: flex; flex-direction: row; overflow: hidden;">

    {{-- ================= ЛЕВАЯ ЧАСТЬ (АДРЕСНЫЙ ЯРЛЫК) ================= --}}
    <div style="width: 47%; height: 100%; box-sizing: border-box; border-right: 1.5px solid #000; display: flex; flex-direction: column;">

        {{-- Верхняя плашка: POSTAGE PAID / SMALL PACKAGE --}}
        <table style="width: 100%; border-collapse: collapse; border-bottom: 1px solid #000;">
            <tr>
                <td style="width: 50%; border-right: 1px solid #000; padding: 1.2mm 1.5mm; vertical-align: top; font-size: 7pt; line-height: 1.15;">
                    POSTAGE PAID/<br>Сбор взыскан
                </td>
                <td style="width: 50%; padding: 1.2mm 1.5mm; vertical-align: top; font-size: 7.5pt; font-weight: bold; line-height: 1.15;">
                    SMALL PACKAGE<br>МЕЛКИЙ ПАКЕТ
                </td>
            </tr>
        </table>

        {{-- От кого (Ф.И.О) / From --}}
        <div style="border-bottom: 1px solid #000; padding: 1.2mm 1.5mm; line-height: 1.15;">
            <div style="font-size: 6.5pt;">От кого (Ф.И.О)/From:</div>
            <div style="font-size: 8.5pt; margin-top: 0.5mm;">
                {{ $senderName ?? 'Воробьева Светлана Ивановна' }}
            </div>
        </div>

        {{-- Адрес отправителя / Sender's address --}}
        <div style="border-bottom: 1px solid #000; padding: 1.2mm 1.5mm; line-height: 1.15;">
            <div style="font-size: 6.5pt;">Адрес отправителя / Sender's address:</div>
            <div style="font-size: 8pt; margin-top: 0.5mm;">
                {{ $senderAddress ?? 'пр. Дзержинского, д.9, кв.4282' }}<br>
                {{ $senderCityCountry ?? '220069, г. Минск РЕСПУБЛИКА БЕЛАРУСЬ' }}<br>
                Tel: {{ $senderPhone ?? '+375291565956' }}
            </div>
        </div>

        {{-- Кому (Ф.И.О) / To --}}
        <div style="border-bottom: 1px solid #000; padding: 1.2mm 1.5mm; line-height: 1.15;">
            <div style="font-size: 6.5pt;">Кому (Ф.И.О)/To:</div>
            <div style="font-size: 8.5pt; margin-top: 0.5mm;">
                {{ $recipientName ?? 'Лимонов Юрий Романович' }}
            </div>
        </div>

        {{-- Адрес получателя / Addressee's address --}}
        <div style="border-bottom: 1px solid #000; padding: 1.2mm 1.5mm; line-height: 1.15; flex: 1;">
            <div style="font-size: 6.5pt;">Адрес получателя / Addressee's address:</div>
            <div style="font-size: 8pt; margin-top: 0.5mm;">
                {{ $recipientAddress ?? 'ул. Генерала Челнокова, д. 33 236001,' }}<br>
                {{ $recipientCityCountry ?? 'г. Калининград РОССИЯ' }}<br>
                Tel: {{ $recipientPhone ?? '+7931602-02-23' }}
            </div>
        </div>

        {{-- Место для стикера / Place for sticker --}}
        <div style="padding: 1mm 1.5mm 1.5mm; height: 17mm; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;">
            <div style="font-size: 6.5pt;">Место для стикера / Place for sticker</div>
            @if (!empty($trackNumber))
                <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-top: 1mm;">
                    {{-- Сюда можно вывести SVG/IMG штрихкода или оставить пустое поле для наклейки --}}
                    <span style="font-size: 7.5pt; font-weight: bold; letter-spacing: 0.5px;">{{ $trackNumber }}</span>
                </div>
            @endif
        </div>
    </div>

    {{-- ================= ПРАВАЯ ЧАСТЬ (ДЕКЛАРАЦИЯ CN 22) ================= --}}
    <div style="width: 53%; height: 100%; box-sizing: border-box; display: flex; flex-direction: column;">

        {{-- Шапка CN 22 --}}
        <table style="width: 100%; border-collapse: collapse; border-bottom: 1px solid #000;">
            <tr>
                <td style="width: 46%; padding: 1mm 1.5mm; vertical-align: top; font-size: 6.8pt; font-weight: bold; line-height: 1.1;">
                    CUSTOMS DECLARATION<br>
                    ТАМОЖЕННАЯ<br>
                    ДЕКЛАРАЦИЯ
                </td>
                <td style="width: 34%; padding: 1mm 1mm; vertical-align: top; font-size: 5.5pt; line-height: 1.1;">
                    MAY BE OPENED<br>
                    OFFICIALLY<br>
                    Может быть вскрыто<br>
                    в служебном порядке
                </td>
                <td style="width: 20%; padding: 1mm 1.5mm; vertical-align: top; text-align: right; font-size: 11pt; font-weight: bold;">
                    CN 22
                </td>
            </tr>
        </table>

        {{-- Назначенный оператор --}}
        <table style="width: 100%; border-collapse: collapse; border-bottom: 1px solid #000;">
            <tr>
                <td style="width: 66%; border-right: 1px solid #000; padding: 0.8mm 1.5mm; line-height: 1.1;">
                    <div style="font-size: 5.8pt;">Designated operator<br>Назначенный оператор</div>
                    <div style="font-size: 8.5pt; margin-top: 0.3mm;">RUE Belpochta</div>
                </td>
                <td style="width: 34%; padding: 0.8mm 1.5mm;">
                    &nbsp;
                </td>
            </tr>
        </table>

        {{-- Категории отправления (сетка как в образце) --}}
        <table style="width: 100%; border-collapse: collapse; border-bottom: 1px solid #000; font-size: 5.5pt; line-height: 1.05;">
            <tr>
                <td style="width: 9%; border-right: 1px solid #000; border-bottom: 1px solid #000; text-align: center; vertical-align: middle; font-size: 9pt; font-weight: bold; padding: 0.5mm 0;">
                    X
                </td>
                <td style="width: 33%; border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 0.5mm 1mm; vertical-align: middle;">
                    Подарок/<br>Gift
                </td>
                <td style="width: 8%; border-right: 1px solid #000; border-bottom: 1px solid #000; text-align: center; vertical-align: middle; font-size: 9pt; font-weight: bold;">
                    &nbsp;
                </td>
                <td style="width: 50%; border-bottom: 1px solid #000; padding: 0.5mm 1mm; vertical-align: middle;">
                    Коммерческий образец/Commercial sample(s)
                </td>
            </tr>
            <tr>
                <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; text-align: center; vertical-align: middle; font-size: 9pt; font-weight: bold; padding: 0.5mm 0;">
                    &nbsp;
                </td>
                <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 0.5mm 1mm; vertical-align: middle;">
                    Документы/<br>Documents
                </td>
                <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; text-align: center; vertical-align: middle; font-size: 9pt; font-weight: bold;">
                    &nbsp;
                </td>
                <td style="border-bottom: 1px solid #000; padding: 0.5mm 1mm; vertical-align: middle;">
                    Возврат товара/Return goods
                </td>
            </tr>
            <tr>
                <td style="border-right: 1px solid #000; text-align: center; vertical-align: middle; font-size: 9pt; font-weight: bold; padding: 0.5mm 0;">
                    &nbsp;
                </td>
                <td style="border-right: 1px solid #000; padding: 0.5mm 1mm; vertical-align: middle;">
                    Продажа товара/<br>Sale of goods
                </td>
                <td style="border-right: 1px solid #000; text-align: center; vertical-align: middle; font-size: 9pt; font-weight: bold;">
                    &nbsp;
                </td>
                <td style="padding: 0.5mm 1mm; vertical-align: middle;">
                    Прочее (просьба указать)/Other (please specify):
                </td>
            </tr>
        </table>

        {{-- Таблица вложений (5 колонок) --}}
        <table style="width: 100%; border-collapse: collapse; border-bottom: 1px solid #000; font-size: 5.5pt; line-height: 1.05; flex: 1;">
            <thead>
            <tr>
                <th style="width: 38%; border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 0.8mm 1mm; text-align: left; font-weight: normal; vertical-align: top;">
                    Количество и подробное описание вложения<br>
                    Quantity and detailed description (1)
                </th>
                <th style="width: 15%; border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 0.8mm 0.8mm; text-align: left; font-weight: normal; vertical-align: top;">
                    Вес (кг)<br>
                    Weight (kg)(2)
                </th>
                <th style="width: 15%; border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 0.8mm 0.8mm; text-align: left; font-weight: normal; vertical-align: top;">
                    Стоимость и валюта Value and currency (3)
                </th>
                <th style="width: 16%; border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 0.8mm 0.8mm; text-align: left; font-weight: normal; vertical-align: top;">
                    Код ТНВЭД(*)<br>
                    HS Tariff number (4)
                </th>
                <th style="width: 16%; border-bottom: 1px solid #000; padding: 0.8mm 0.8mm; text-align: left; font-weight: normal; vertical-align: top;">
                    Страна происхождения товаров/Country of origin (5)
                </th>
            </tr>
            </thead>
            <tbody>
            {{-- Строка позиций вложения --}}
            <tr>
                <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 1mm; vertical-align: top; font-size: 6.2pt;">
                    @if (!empty($items))
                        @foreach ($items as $item)
                            <div>{{ $item['name'] }} - {{ $item['quantity'] }}ШТ.</div>
                        @endforeach
                    @else
                        кисти - 5ШТ.
                    @endif
                </td>
                <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 1mm 0.8mm; vertical-align: top; font-size: 6.2pt;">
                    {{ number_format($weightKg ?? 0.24, 2, '.', '') }}
                </td>
                <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 1mm 0.8mm; vertical-align: top; font-size: 6.2pt;">
                    {{ $totalValue ?? 30 }} BYN
                </td>
                <td style="border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 1mm 0.8mm; vertical-align: top; font-size: 6.2pt;">
                    {{ $hsCode ?? '9603301000' }}
                </td>
                <td style="border-bottom: 1px solid #000; padding: 1mm 0.8mm; vertical-align: top; font-size: 6.2pt;">
                    BY
                </td>
            </tr>

            {{-- Строка итогов (6) и (7) --}}
            <tr style="height: 8.5mm;">
                <td style="border-right: 1px solid #000; padding: 0.8mm 1mm; vertical-align: top;">
                    Общий вес (кг)*<br>
                    Total weight (kg) (6)
                </td>
                <td style="border-right: 1px solid #000; padding: 0.8mm 0.8mm; vertical-align: top; font-size: 6.5pt;">
                    {{ number_format($weightKg ?? 0.24, 2, '.', '') }}
                </td>
                <td colspan="2" style="border-right: 1px solid #000; padding: 0.8mm 0.8mm; vertical-align: top;">
                    Общий стоимость/<br>
                    Total value (7)
                </td>
                <td style="padding: 0.8mm 0.8mm; vertical-align: top; font-size: 6.5pt;">
                    {{ $totalValue ?? 30 }}
                </td>
            </tr>
            </tbody>
        </table>

        {{-- Подтверждение и подпись отправителя --}}
        <div style="padding: 1mm 1.5mm; font-size: 5.2pt; line-height: 1.08;">
            I, the undersigned whose name and address are given on the item, certify that the particulars given in this Declaration are correct and that this item does not contain any dangerous article or articles prohibited by legislation or by postal or customs regulations.<br>
            Я, нижеподписавшийся (фамилия и адрес указаны на отправлении), подтверждаю, что приведенные в настоящей таможенной декларации сведения являются достоверными, и что в этом отправлении не содержится никаких опасных или запрещенных законодательством или почтовой или таможенной регламентацией предметов<br>
            <div style="margin-top: 1mm;">
                Date and sender's signature<br>
                Дата и подпись отправителя (8)
            </div>
        </div>

    </div>
</div>

</body>
</html>
