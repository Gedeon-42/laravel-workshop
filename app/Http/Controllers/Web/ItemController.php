<?php

namespace App\Http\Controllers\Web;

use App\Models\Item;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Item\CreateRequest;
use Illuminate\Contracts\Database\Eloquent\Builder;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        return view('items.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $orders = Order::all();
        $products = Product::all();
        return view('items.create',[
            'products'=>$products,
            'orders'=>$orders
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        //
        $order = Order::findOrFail($request->order_id);
        $product = Product::findOrFail($request->product_id);
         Item::create([
            'quantity'=>$request->quantity,
            'unit_price'=>$request->unit_price,
            'product_id'=>$request->product_id,
            'order_id'=>$order->id,
             'product_name' => $product->name,
          
        ]);

        return redirect()->route('items.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
//         return view('order.show',[
//             'order'=>$order->loadCount(['items'=>function(Builder $query){
// $query->where('status','pending');
//             }]),
//         ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
