<?php

namespace App\Http\Controllers\Admin\Shop\Page;

use App\Http\Controllers\Controller;
use App\Models\Shop\Page;
use Illuminate\View\View;

class IndexPageController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.shop.page.index', [
            'pages' => Page::query()->adminList(),
        ]);
    }
}
