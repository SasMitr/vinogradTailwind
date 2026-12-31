<?php

namespace App\Http\Controllers\Admin\Shop\Product;

use App\Http\Controllers\Controller;
use App\Models\Comment\Comment;
use App\Models\Shop\Product;
use App\Services\Comment\CommentTreeService;
use App\Services\PostContentService;
use Illuminate\View\View;

class ProductShowController extends Controller
{
    public function __construct(private readonly CommentTreeService $treeService)
    {
    }

    public function __invoke(Product $product): View
    {
        $product->load(['category:id,name', 'selection:id,name,country_id', 'selection.country:id,name', 'country:id,name']);
        $product->loadCount('comments');

        $thread = $this->treeService->build(
            Comment::query()->threadForProduct($product->id)
        );

        $contents = cache()->get($product->classNameByIDForCache());

        if (empty($contents)) {
            $contents = (new PostContentService)->contents($product);
        }

        return view('admin.shop.product.show', compact('product', 'thread', 'contents'));
    }
}
