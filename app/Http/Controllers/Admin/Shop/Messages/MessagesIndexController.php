<?php

namespace App\Http\Controllers\Admin\Shop\Messages;

use App\Http\Controllers\Controller;
use App\Services\Message\MessageIndexService;
use Illuminate\View\View;

class MessagesIndexController extends Controller
{
    public function __construct(private readonly MessageIndexService $service)
    {
    }

    public function __invoke(): View
    {
        return view('admin.message.index', $this->service->getData());
    }
}
