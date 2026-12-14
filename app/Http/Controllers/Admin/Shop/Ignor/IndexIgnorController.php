<?php

namespace App\Http\Controllers\Admin\Shop\Ignor;

use App\Http\Controllers\Controller;
use App\Models\Shop\Ignore;
use App\Models\Shop\User;
use Illuminate\View\View;

class IndexIgnorController extends Controller
{
    public function __invoke() :View
    {
        return view('admin.shop.ignor.index', [
            'ignores' => Ignore::all()
        ]);
    }
}
