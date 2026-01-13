<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\OrderResource;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->paginate(10);
        return OrderResource::collection($orders);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        //
        $user = Auth::user();
        $order =  Order::create([
            "number" => $request->number,
            "user_id" => $user->id
        ]);
        return response()->json([
            "message" => "order created successfully",
            "order" => $order
        ]);

        // return new OrderResource($order);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $order = Order::with('items')->findOrFail($id);
        return new OrderResource($order);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $order = Order::find($id);
        $user = Auth::user();

        $order->update([
            "number" => $request->number,
            "user_id" => $user->id
        ]);

        return response()->json([
            'message' => 'order Updated Successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = Auth::user();
        $order = Order::where('user_id', $user->id)->findOrFail($id);
        $order->delete();
        return response()->json([
            'message' => 'order deleted successfully'
        ]);
    }
}
