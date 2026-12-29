<?php

namespace App\Http\Controllers\Admin\Shop\Messages;

use App\Http\Controllers\Controller;
use App\Models\Shop\Message;
use App\Services\Message\MessageShowService;
use Illuminate\View\View;

class MessageShowController extends Controller
{
    public function __construct(private readonly MessageShowService $service)
    {
    }

    public function __invoke(Message $message): View
    {
        return view('admin.message.show', $this->service->getData($message));
    }
}
