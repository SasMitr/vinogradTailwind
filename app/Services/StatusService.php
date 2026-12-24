<?php

namespace App\Services;

use App\Models\Shop\Order\Order;
use App\Status\Status;
class StatusService
{

    public function setStatus(Order $order, $status, $track_code = null)
    {
        $order->statuses->transitionTo(Status::createStatus((int) $status, $order));
        $order->setTrackCode($track_code);
        $order->save();
    }

    public function setPrintStatus(Order $order)
    {
        if ($order->isNew() || $order->isPaid()) {
            $this->setStatus($order, Status::FORMED);
        }
    }
}
