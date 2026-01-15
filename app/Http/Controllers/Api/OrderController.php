<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Action\CreateOrderAction;
use App\Actions\Orders\CompleteOrderAction;
use App\Jobs\SendNotificationEmail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\OrderResource;
use App\Actions\Orders\DeleteOrderAction;
use App\Http\Requests\Order\UpdateRequest;
use App\Http\Requests\Order\StoreOrderRequest;

use App\Actions\Orders\UpdateOrderStatusAction;
use App\Http\Requests\Order\UpdateOrderStatusRequest;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct(protected OrderService $orderService) {}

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
        $order = $this->orderService->createOrder(auth()->user(), $request->validated());
        SendNotificationEmail::dispatch(auth()->user(), $order);

        // $order =  CreateOrderAction::process([
        //     'number' => $request->number,
        // ]);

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

    public function completeOrderStatus(
        Order $order,
        CompleteOrderAction $completeOrderAction
    ) {
        $completeOrderAction->handle($order);

        return response()->json([
            'message' => 'Order status completed successfully',
        ]);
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
        $this->authorize('update', $order);
        $order = $this->orderService->updateOrder($order, $request->validated());
        return new OrderResource($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order, DeleteOrderAction $deleteOrderAction)
    {
        $this->authorize('delete', $order);
        //  $this->orderService->deleteOrder($order);

        $deleteOrderAction->handle($order);
        return response()->json([
            'message' => 'order deleted successfully'
        ]);
    }
}
