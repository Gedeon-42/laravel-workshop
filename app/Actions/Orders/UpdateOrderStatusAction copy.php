<?php

namespace App\Actions\Orders;

use App\Http\CustomData\Orders\UpdateStatusData;
use App\Models\Order;

class UpdateOrderStatusAction
{
    public function handle(UpdateStatusData $data)
    {
        $data->order->status = $data->status;
        $data->order->save();

        return $data->order;
    }
}