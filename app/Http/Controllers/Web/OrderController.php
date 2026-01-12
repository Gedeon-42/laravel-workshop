<?php

namespace App\Http\Controllers\Web;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Order\StoreOrderRequest;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $user = Auth::user();
        $query = Order::where('user_id', $user->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query
            ->withCount('items')
            ->withSum('items as sum_of_unit_price', 'unit_price')
            ->paginate(10)
            ->withQueryString();


        $totalOrders   = Order::where('user_id', $user->id)->count();
        $pendingOrders = Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $deliveredOrders = Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->count();

        $waitingOrders = Order::where('user_id', $user->id)
            ->where('status', 'waiting')
            ->count();

        // dd($orders);
        return view('orders.index', [
            'orders' => $orders,
            'totalOrders'     => $totalOrders,
            'pendingOrders'   => $pendingOrders,
            'deliveredOrders' => $deliveredOrders,
            'waitingOrders' => $waitingOrders
        ]);
        // dd($orders);
    }

    public function restoreAll()
    {
        $user = Auth::user();

        Order::onlyTrashed()
            ->where('user_id', $user->id)
            ->restore();

        return back()->with('success', 'All orders restored.');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        // $products = Product::all();
        return view('orders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        //
        $user = Auth::user();

        Order::create([
            "user_id" => $user->id,
            "number" => $request->number
        ]);

        return redirect()->route('orders.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //

        $order = Order::with('items')->findOrFail($id);
        return view('orders.show', [
            'order' => $order
        ]);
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
    public function destroy(Order $order)
    {
        //

        $order->delete();
        return redirect()->route('orders.index');
    }
}
