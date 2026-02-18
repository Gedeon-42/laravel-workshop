<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderObserver
{

    public function creating(Order $order): void
    {

        if (empty($order->slug)) {
            $slug = 'order-' . $order->user_id . '-' . $order->number;
            $order->slug = $slug;
        }
    }


    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        //
        // if ($order->status == 'completed') {
        //     Http::post('http://localhost:8001/api/order-completed', [
        //         'order_id' => $order->id,
        //         'order_number' => $order->number,
        //         'email' => $order->user->email,
        //     ]);
        // }
    }

    
    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }


    // public function retrieved(Order $order): void
    // {
    //     Log::info('Retrieved Order: ' . $order->number);
    // }
}
