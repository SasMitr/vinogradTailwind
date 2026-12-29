<?php

use App\Filter\FilterManager;
//use \App\Status\Status;
use App\Models\Shop\DeliveryMethod;
use App\Status\Status;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

if (!function_exists('getRusDate'))
 {
    function getRusDate(/*$dateTime */$timestamp, $format = '%DAYWEEK%, d %MONTH% Y H:i', $offset = 3)
    {
        if (!$timestamp) return '---';

        $monthArray = ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
        $daysArray = ['Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье'];

        //$timestamp = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $dateTime)->timestamp; // преобразует дату в метку времени
        $timestamp += 3600 * $offset;   // Смещение на указанное число часов

        $findArray = ['/%MONTH%/i', '/%DAYWEEK%/i'];
        $replaceArray = [$monthArray[date("m", $timestamp) - 1], $daysArray[date("N", $timestamp) - 1]];
        $format = preg_replace($findArray, $replaceArray, $format);

        return date($format, $timestamp);
    }
}

if (!function_exists('getArray'))
{
    function getArray($array)
    {
        $temp = [];
        foreach ($array as $key => $value){
            $n = mb_strtoupper(mb_substr($value, 0, 1, 'UTF-8')); // Получаем первую букву слова в верхнем регистре
            data_set($temp, "{$n}.{$key}", $value);
        }
        return $temp;
    }
}

if (!function_exists('getArrayToMenu'))
{
    function getArrayToMenu($array)
    {
        $array = getArray($array);
        $temp = [];
        $i = 0;
        $j = 1;
        foreach ($array as $key => $value)
        {
            $i ++;
            data_set($temp, "{$j}.{$key}", $value);
            if( $i == $j * ceil(count($array) / 4)) $j ++;
        }
        return $temp;
    }
}

if (! function_exists('wp_strip_all_tags'))
{
    function wp_strip_all_tags($string, $remove_breaks = false)
    {
        $string = preg_replace( '@<(script|style)[^>]*?>.*?</\\1>@si', '', $string );
        $string = strip_tags($string);
        if ( $remove_breaks )
            $string = preg_replace('/[\r\n\t ]+/', ' ', $string);
        return trim( $string );
    }
}

if (! function_exists('getTree'))
{
    function getTree($data)
    {
        $tree = [];
        foreach ($data as $id=>&$node) {
            if (!$node['parent_id'])
                $tree[$id] = &$node;
            else
                $data[$node['parent_id']]['childs'][$node['id']] = &$node;
        }
        return $tree;
    }
}

if (! function_exists('is_admin'))
{
    function is_admin()
    {
        return Auth::check() && Auth::user()->role == 3;
    }
}

if (! function_exists('is_user_active'))
{
    function is_user_active()
    {
        return Auth::check() && (Auth::user()->role == 1 || is_admin());
    }
}

if (! function_exists('strReplaceStrong')) {
    function strReplaceStrong($search, $str)
    {
        $arr = explode(" ", $search);
        foreach ($arr as $key => $value) {
            if (mb_strlen($value, 'UTF-8') < 2) continue;
            $str = preg_replace("/$value/iu", "<strong>$0</strong>", $str);
        }
        return $str;
    }
}

if (! function_exists('currency'))
{
    function currency($value)
    {
        return \App\Services\CurrencyService::Currency()->price($value);
    }
}

if (! function_exists('signature'))
{
    function signature()
    {
        return \App\Services\CurrencyService::Currency()->sign();
    }
}

if (! function_exists('realCurr'))
{
    function realCurr()
    {
        return \App\Services\CurrencyService::Currency()->realCurrency();
    }
}

if (! function_exists('mailCurr'))
{
    function mailCurr($currency, $value)
    {
        return number_format($value * $currency->scale / $currency->rate, 2, '.', '');
    }
}

if (! function_exists('statusList'))
{
    function statusList()
    {
        return Status::list();
    }
}

if (! function_exists('statusColor'))
{
    function statusColor($status)
    {
        return Status::color((int) $status);
    }
}

if (! function_exists('ripeningProducts'))
{
    function ripeningProducts()
    {
        $temp = [];
        foreach (\App\Models\Shop\Category::$sortRipeningProducts as $key => $value) {
            $temp[$key] = $value . \App\Models\Shop\Category::$ripeningDays[$key];
        }
        return $temp;
    }
}

if (! function_exists('getModelName'))
{
    function getModelName($model)
    {
        return 'App\Models\Vinograd\\'.$model;
    }
}

if (! function_exists('formatPhone'))
{
    function formatPhone($phone)
    {
        return preg_replace(
            [
                '/^(?:375|80|0)?(25|29|33|44)(\d{3})(\d{2})(\d{2})$/',
                '/^(?:7|8)?(9\d{2})(\d{3})(\d{2})(\d{2})$/',
            ],
            ['+375 $1 $2 - $3 - $4', '+7 $1 $2 - $3 - $4'],

//            [
//                '/^(?:375|80)(25|29|33|44)(\d{3})(\d{2})(\d{2})$/', // РБ -> +375 29 613 - 33 - 67
//                '/^(?:7|8)?(9\d{2})(\d{3})(\d{2})(\d{2})$/',        // РФ -> +7 999 123 - 45 - 67
//            ],
//            [
//                '+375 $1 $2 - $3 - $4',
//                '+7 $1 $2 - $3 - $4',
//            ],
            $phone
        );


//        $phone = preg_replace('/^(80|0)(\d+)$/', '375$2', (string)$phone);
//        return preg_replace('/^(\d{3})?(\d{2})?(\d{3})(\d{2})(\d{2})$/', '+\1 \2 \3 - \4 - \5', (string)$phone);
    }
}

if (! function_exists('formatNameBySimilar'))
{
    //  Меняем:
    //      Аркадия -> Аркадию
    //      Бажена -> Бажену
    //      Заря Несветая -> Зарю Несветую
    //      Интрига Ранняя -> Интригу Раннюю
    function formatNameBySimilar($string)
    {
        $pattern = [
            '/^(.+)яя$/i',
            '/^(.+)я$/i',
            '/^(.+)а$/i',
            '/^(.+)ая$/i'
        ];
        $replacement = [
            '\1юю',
            '\1ю',
            '\1у',
            '\1ую',
        ];
        $string = explode(" ", preg_replace('/^(.+)\s\(.+\)$/', '\1', $string));
        $string = preg_replace($pattern, $replacement, $string);

        return implode(" ", $string);
    }
}

if (! function_exists('statusNew'))
{
    function statusNew()
    {
        return Status::NEW;
    }
}

if (! function_exists('statusPreliminare'))
{
    function statusPreliminare()
    {
        return Status::PRELIMINARY;
    }
}

if (! function_exists('statusFormed'))
{
    function statusFormed()
    {
        return Status::FORMED;
    }
}

if (! function_exists('yearsQuery'))
{
    function yearsQuery()
    {
        return \App\Services\Dashboard\DashboardService::getArrayOfYears();
    }
}

if (! function_exists('flash'))
{
    function flash()
    {
        return app(App\Support\Flash\Flash::class);
    }
}

if (! function_exists('filters'))
{
    function filters()
    {
        return app(FilterManager::class)->items();
    }
}

if (! function_exists('deliverysArray'))
{
    function deliverysArray()
    {
        return Cache::rememberForever('deliverys_to_array', function () {
            return DeliveryMethod::query()->active()->get()->pluck('name', 'id')->all();
        });
    }
}

if (! function_exists('ignorPhone'))
{
    function ignorPhone($phone)
    {
        return substr($phone, -9);
    }
}

if (! function_exists('highlightSearchQuery'))
{
    function highlightSearchQuery(string $text, string $query): string
    {
        if ($query === '') {
            return e($text);
        }

        // Сравниваем так же, как utf8mb4_unicode_ci в MySQL: ё и е считаются одной буквой
        $normalizedText = str_replace(['ё', 'Ё'], ['е', 'Е'], $text);
        $normalizedQuery = str_replace(['ё', 'Ё'], ['е', 'Е'], $query);

        $highlighted = '';
        $offset = 0;
        $textLength = mb_strlen($text);
        $queryLength = mb_strlen($query);

        while ($offset < $textLength && ($position = mb_stripos($normalizedText, $normalizedQuery, $offset)) !== false) {
            $highlighted .= e(mb_substr($text, $offset, $position - $offset));
            $highlighted .= '<strong>' . e(mb_substr($text, $position, $queryLength)) . '</strong>';
            $offset = $position + $queryLength;
        }

        return $highlighted . e(mb_substr($text, $offset));
    }
}
