<?php

namespace App\Actions\Orders;

use App\Exceptions\GeneralException;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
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

        $response = Http::post(
            config('services.notification.base_url') . '/api/order-completed',
            [
                'order_id' => $order->id,
                'email' => $order->user->email,
            ]
        );
        if (!$response->ok()) {
            throw new GeneralException("Failed to notify external service", 500);
        }
        return $order;
    }
}
