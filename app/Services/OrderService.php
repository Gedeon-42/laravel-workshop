<?php

namespace App\Services;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderService
{
public function allOrders(User $authUser){
    return $authUser->orders()->get();
}

    public function createOrder(User $authUser,$payload): Order
    {
      return $authUser->orders()->create([
        'number' => $payload['number']
        
      ]);
    }
}