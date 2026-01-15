<?php

namespace App\Actions\Orders;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class CompleteOrderAction
{

    public function handle(Order $order)
    {

        if ($order->status == Order::STATUS_COMPLETED) {
            throw new \Exception("Cannot update status of a completed order");
        }

        $order->update([
            'status' => Order::STATUS_COMPLETED,
        ]);
        Http::post('http://localhost:8001/api/order-completed', [
            'order_id' => $order->id,
            'email' => $order->user->email,

        ]);


        return $order;
    }
}
