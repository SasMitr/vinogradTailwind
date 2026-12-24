<?php

namespace App\Services\Comment;

use App\Models\Comment\Comment;
use Illuminate\Http\Request;

class CommentIndexService
{
    public function getData(Request $request): array
    {
        $type = $request->query('type', $request->route('type'));
        $type = in_array($type, ['post', 'product'], true) ? $type : null;

        return [
            'comments' => Comment::query()->adminList($type),
            'type' => $type,
        ];
    }
}
