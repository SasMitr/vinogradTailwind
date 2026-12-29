<?php

namespace App\Http\Controllers\Web\Shop;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\Shop\ViewModels\CategoryViewModal;
use App\Http\Requests\Shop\CategoryFilterRequest;
use App\Http\Requests\Shop\SortPostsRequest;
use App\Models\Shop\Category;
use App\Models\Shop\Country;
use App\Models\Shop\Selection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\View;

class CategoryController extends Controller
{
    public function __invoke(SortPostsRequest $request, $page = null)
    {
        return $this->render($request, null, $page);
    }

    public function category(SortPostsRequest $request, string $slug, $page = null)
    {
        $category = Category::query()->active()->where('slug', $slug)->firstOrFail();

        return $this->render($request, $category, $page);
    }

    public function country(SortPostsRequest $request, string $slug, $page = null)
    {
        $category = Country::query()->active()->where('slug', $slug)->firstOrFail();

        return $this->render($request, $category, $page);
    }

    public function selection(SortPostsRequest $request, string $slug, $page = null)
    {
        $category = Selection::query()->active()->where('slug', $slug)->firstOrFail();

        return $this->render($request, $category, $page);
    }

    public function filter(CategoryFilterRequest $request, $page = null)
    {
        return $this->render($request, null, $page);
    }

    private function render(FormRequest $request, ?Category $category = null, $page = null)
    {
        $per_page = (int) (Cookie::get('example_length') ?: 21);
        $page = $page !== null ? (int) $page : null;

//        View::share('currentCategory', $category);

        return view('web.shop.category', new CategoryViewModal($request, $category, $per_page, $page));
    }
}
