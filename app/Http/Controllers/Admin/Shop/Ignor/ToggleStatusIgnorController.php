<?php

namespace App\Http\Controllers\Admin\Shop\Ignor;

use App\Http\Controllers\Controller;
use App\Models\Shop\Ignore;
use Illuminate\Http\Request;

class ToggleStatusIgnorController extends Controller
{
    public function __invoke(Request $request, $ignor_id)
    {
        if(!$ignor = Ignore::query()->find($ignor_id)) {
            return ['errors' => 'Неверные входные параметры'];
        };
        $ignor->toggleStatus();
        return ['success' => [ 'id' => $ignor_id ]];
    }
}
