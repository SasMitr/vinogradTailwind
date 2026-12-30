<?php

namespace App\Http\Controllers\Admin\Shop\Page;

use App\Http\Controllers\Controller;
use App\Models\Shop\Page;
use Illuminate\View\View;

class ShowPageController extends Controller
{
    public function __invoke(Page $page): View
    {
        return view('admin.shop.page.show', compact('page'));
    }
}
