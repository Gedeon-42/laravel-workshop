<?php

namespace App\Http\CustomData\Orders;

use App\Models\Order;
use Kakaprodo\CustomData\CustomData;

class UpdateStatusData extends CustomData
{
    protected function expectedProperties(): array
    {
        return [
            'order' => $this->property(Order::class),
            'status' => $this->property()
                ->inArray(Order::$supportedStatuses)->rules(['required', 'string', 'in:pending,waiting,complete' . implode(',', Order::$supportedStatuses)]),
        ];
    }

    
    public function boot()
    {
        $newStatus = $this->status;
        // make validation before data is injected to action
        if ($this->order->status == Order::STATUS_COMPLETED) {
            throw new \Exception("Cannot update status of a completed order");
        }

        if (!$this->order->items()->exists() && $newStatus != Order::STATUS_PENDING) {
            throw new \Exception("Cannot update status of an order with no items");
        }

        if (in_array($newStatus, Order::$supportedStatuses)) {
            throw new \Exception("Unsupported status: " . $newStatus);
        }
    }
}
