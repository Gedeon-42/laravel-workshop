<?php

namespace App\Action\Orders;

use Kakaprodo\CustomData\Helpers\CustomActionBuilder;
use App\Http\CustomData\Orders\UpdateStatusData;

class UpdateStatusAction extends CustomActionBuilder
{
    /**
     * The method that is going to process the logic
     */

    public function handle(UpdateStatusData $data)
    {
        // $data->all();
        if ($data->order->status == 'completed') {
            // calculate net amount
            $orderNetAmount = CalculateOrderNetAmounAction::process([
                'order' => $data->order,
            ]);
        }
        $data->order->net_amount = $orderNetAmount;
        $data->order->status = $data->status;
        $data->order->save();

        return $data->order;
    }
}
