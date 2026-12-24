<?php

namespace App\Http\Controllers\Admin\Blog\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blog\BlogPostRequest;
use App\Jobs\ImageProcessing;
use App\Models\Blog\Category;
use App\Models\Blog\Post;
use App\Services\PostContentService;
use App\Support\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BlogPostUpdateController extends Controller
{
    public function form(Request $request, Post $post)
    {
        $categories = Category::query()->orderBy('name')->pluck('name', 'id');

        if ($request->ajax()) {
            return response()->json([
                'success' => [
                    'body' => view('admin.blog.post.partials._form', compact('post', 'categories'))->render(),
                    'header' => 'Редактировать статью: ' . $post->name,
                ],
            ]);
        }

        return view('admin.blog.post.edit', compact('post', 'categories'));
    }

    public function edit(BlogPostRequest $request, Post $post)
    {
        $transaction = new Transaction();

        $transaction->setAction(function () use ($request, $post) {
            $post->edit($request);

            if ($request->hasFile('image')) {
                $post->uploadImage($request->file('image'));
                dispatch(new ImageProcessing($post));
            }

            (new PostContentService)->dispatch($post);
//            Cache::forget('posts_home');

            return $request->ajax()
                ? [ 'success' => view('admin.blog.post.partials._tr', ['post' => $post])->render() ]
                : redirect()
                    ->route('admin.blog.posts.index')
                    ->with('success', "Статья «{$post->name}» обновлена.");
        });

        $transaction->setError(function (\Throwable $e) use ($request) {
            return $request->ajax()
                ? ['errors' => $e->getMessage()]
                : back()->withErrors([$e->getMessage()]);
        });

        return $transaction->execute();
    }
}
