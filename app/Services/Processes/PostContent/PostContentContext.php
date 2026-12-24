<?php

namespace App\Services\Processes\PostContent;

use Illuminate\Database\Eloquent\Model;

class PostContentContext
{
    public string $content;

    public function __construct(
        public readonly Model $model,
        public readonly bool $isAdmin = false,
    ) {
        $this->content = (string) $model->content;
    }
}
