<?php

namespace App\Http\Controllers\Web\Shop;

use App\Http\Controllers\Controller;
use App\Services\Seo\SeoBuilder;

class IndexController extends Controller
{
    public function __invoke(SeoBuilder $seo)
    {
        return view('web.shop.index', [
            'seo' => $seo->home(),
        ]);
    }
}
