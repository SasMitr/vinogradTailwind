<?php

namespace App\Services;

use App\Models\Shop\Ignore;

class IgnoreService
{
    public static function upsert($data)
    {
        if(!$data->id) {
            $ignor = Ignore::add($data);
        } else {
            $ignor = Ignore::find($data->id);
            $ignor->edit($data);
        }
        return $ignor;
    }
}
