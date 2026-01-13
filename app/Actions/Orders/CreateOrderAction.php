<?php
namespace App\Actions\Orders;

use App\Models\Order;

class CreateOrderAction
{
    public function handle( $payload)
    {
        return Order::create($payload);
    }
}