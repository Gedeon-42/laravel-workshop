<?php

namespace App\Http\Controllers\Api;

use App\Action\CreateOrderAction;
use App\Actions\Orders\DeleteOrderAction;
use App\Actions\Orders\UpdateOrderStatusAction;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderStatusRequest;
use App\Http\Requests\Order\UpdateRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(protected OrderService $orderService, protected DeleteOrderAction $deleteOrderAction) {}

    public function index(Request $request)
    {
        //
        $orders = $this->orderService->fetchAll($request);
        return OrderResource::collection($orders);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        //
        // $order = $this->orderService->createOrder(auth()->user(), $request->validated());
        $order =  CreateOrderAction::process([
             'number' => $request->number,
           
            
        ]);

        return new OrderResource($order);
    }


    public function updateStatus(UpdateOrderStatusRequest $request, $order)
    {
        (new UpdateOrderStatusAction())->handle($order, $request->validated());

        // UpdateOrderStatusAction::process([
        //     'order' => $order,
        //     'status' => $request->status
        // ]);
        return new OrderResource(($order));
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
    public function update(UpdateRequest $request, Order $order)
    {
        //
        $order = $this->orderService->updateOrder($order, $request->validated());
        return new OrderResource($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
        // $this->orderService->deleteOrder($order);
        // (new DeleteOrderAction())->handle($order);
        $this->deleteOrderAction->handle($order);
        return response()->json([
            'message' => 'order deleted successfully'
        ]);
    }
}
