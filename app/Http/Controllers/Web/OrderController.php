<?php

namespace App\Http\Controllers\Web;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Services\OrderService;
use App\Action\CreateOrderAction;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //

        $orders = $this->orderService->fetchAll($request);



        // $totalOrders   = Order::where('user_id', $user->id)->count();
        // $pendingOrders = Order::where('user_id', $user->id)
        //     ->where('status', 'pending')
        //     ->count();

        // $deliveredOrders = Order::where('user_id', $user->id)
        //     ->where('status', 'delivered')
        //     ->count();

        // $waitingOrders = Order::where('user_id', $user->id)
        //     ->where('status', 'waiting')
        //     ->count();

        // dd($orders);
        return view('orders.index', [
            'orders' => $orders,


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

        $order = $this->orderService->createOrder(auth()->user(), $request->validated());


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

        $this->orderService->deleteOrder($order);
        return redirect()->route('orders.index');
    }
}
