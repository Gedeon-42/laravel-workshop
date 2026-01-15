<?php

namespace App\Action\Orders;

use Illuminate\Support\Facades\Http;
use Kakaprodo\CustomData\Helpers\CustomActionBuilder;
use App\Http\CustomData\Orders\CalculateOrderNetAmounData;

class CalculateOrderNetAmounAction extends CustomActionBuilder
{
    /**
     * The method that is going to process the logic
     */
    public function handle(CalculateOrderNetAmounData $data)
    {
        // $data->all();

        $orderTotalCost = $data->order->items()->sum('total_price');

        if($orderTotalCost == 0)return 0;

       $response =  Http::withHeaders([
        'Accept' => 'application/json',
       ])->get(config('utility.reward_base_url'));

       $response->body();
       dd($response->json());


    //    if(!$response->ok()){
    //     throw new Exception('API request failed');
    //    }
    }
}
