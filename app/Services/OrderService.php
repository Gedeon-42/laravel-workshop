<?php

namespace App\Services;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderService
{

  public function fetchAll(Request $request)
  {
 
    return Order::where('user_id',  Auth::id())
      ->when($request->status, function ($query, $status) {
        $query->where('status', $status);
      })
      ->paginate(15);
  }


  

  public function createOrder(User $authUser, $payload): Order
  {
    return $authUser->orders()->create([
      'number' => $payload['number']

    ]);
  }

  
  public function updateOrder(Order $order, $payload): Order
  {
    $order->update([
      'number' => $payload['number'],

    ]);
    return $order;
  }

  public function deleteOrder(Order $order)
  {
    return $order->delete();
  }
}
