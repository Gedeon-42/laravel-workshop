<?php

namespace App\Actions\Orders;

use App\Models\Order;

class UpdateOrderStatusAction
{
    
    public function handle(Order $order, $payload)
    {
        $newStatus = $payload['status'];
        if ($order->status == Order::STATUS_COMPLETED) {
            throw new \Exception("Cannot update status of a completed order");
        }


        if (!$order->items()->exists() && $newStatus != Order::STATUS_PENDING) {
            throw new \Exception("Cannot update status of an order with no items");
        }

        // if (in_array($newStatus, Order::$supportedStatuses)) {
        //     throw new \Exception("Unsupported status: " . $newStatus);
        // }

        $order->status = $payload['status'];
        $order->save();

        return $order;
    }
}
