<?php

namespace App\Action;

use App\Models\Order;
use App\Http\CustomData\CreateOrderData;
use Kakaprodo\CustomData\Helpers\CustomActionBuilder;

class CreateOrderAction extends CustomActionBuilder
{
    /**
     * The method that is going to process the logic
     */
    public function handle(CreateOrderData $data)
    {
        // Use the injected user (set in CreateOrderData boot) and create the order
        $user = $data->user_id ?? auth()->user();

        return $user->orders()->create([
            'number' => $data->number
        ]);
    }
}
