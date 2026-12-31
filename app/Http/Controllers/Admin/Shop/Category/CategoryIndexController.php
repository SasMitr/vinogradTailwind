<?php

namespace App\Http\Controllers\Admin\Shop\Category;

use App\Http\Controllers\Controller;
use App\Models\Shop\Category;
use App\Models\Shop\Country;
use App\Models\Shop\Selection;
use App\Services\Category\CategoryIndexService;
use Illuminate\View\View;

class CategoryIndexController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.shop.category.index', [
            'categories' => Category::query()->adminList('category_page'),
            'selections' => Selection::query()->adminList('selection_page'),
            'countries' => Country::query()->adminList('country_page'),
        ]);
    }
}
