<?php

namespace App\Http\Controllers\Admin\Blog\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blog\BlogPostRequest;
use App\Jobs\ImageProcessing;
use App\Models\Blog\Category;
use App\Models\Blog\Post;
use App\Services\PostContentService;
use App\Support\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class BlogPostCreateController extends Controller
{
    public function form(Request $request)
    {
        $categories = Category::query()->orderBy('name')->pluck('name', 'id');

//        return view('admin.blog.post-create', compact('categories'));

        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.blog.post.partials._form', compact('categories'))->render(),
                    'header' => 'Добавить статью в Блог'
                ]
            ]);
        }
        return view('admin.shop.ignor.create'); // создать вид
    }

    public function create(BlogPostRequest $request)
    {
        $transaction = new Transaction();

        $transaction->setAction(function ()  use ($request) {

            $post = Post::add($request);

            $post->uploadImage($request->file('image'));

            if($request->file('image') != null) {
                dispatch(new ImageProcessing($post));
                //$post->fitImage();
            }

            (new PostContentService)->dispatch($post);

            return ($request->ajax())
                ? [
                    'success' => view('admin.blog.post.partials._tr', ['post' => $post])->render(),
                    'id' => $post->id
                ]
                : redirect()->route('admin.product.index');//add view
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return ($request->ajax()) ? ['errors' => $e->getMessage()] : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
