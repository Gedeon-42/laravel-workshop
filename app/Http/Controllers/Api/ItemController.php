<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\OrderResource;
use App\Http\Requests\Item\UpdateRequest;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $user = Auth::user();
        $items = Order::where('user_id', $user->id)->with('items')->paginate(10);
        return OrderResource::collection($items);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //

        $order = Order::findOrFail($request->order_id);
        $product = Product::findOrFail($request->product_id);
        Item::create([
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'product_id' => $request->product_id,
            'order_id' => $order->id,
            'product_name' => $product->name,

        ]);

        return response()->json([
            'message' => 'item created succefully'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        //
         $item = Item::findOrFail($id);
        return new Item($item);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, $id)
    {
        //
           $order = Order::findOrFail($request->order_id);
        $product = Product::findOrFail($request->product_id);
        $item = Item::findOrFail($id);
        $item->update([
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'product_id' => $request->product_id,
            'order_id' => $order->id,
            'product_name' => $product->name,

        ]);

        return response()->json([
            'message' => 'item updated succefully'
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        
        $item = Item::findOrFail($id);
        $item->delete();
        return response()->json([
            'message' => 'item deleted successfully'
        ]);
    }
}
