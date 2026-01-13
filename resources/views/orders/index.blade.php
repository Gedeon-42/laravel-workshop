<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>orders</title>
</head>
<body>


<a href="/dashboard">Back To dashboard</a><br/>
    <a href="{{route('orders.create')}}">Create Order</a>
   {{-- <h4>Total Orders: {{ $totalOrders }}</h4>
<h4>Pending Orders: {{ $pendingOrders }}</h4>
<h4>Delivered Orders: {{ $deliveredOrders }}</h4>
<h4>Waiting Orders: {{ $waitingOrders }}</h4> --}}

    <h1>Orders List</h1>

<form method="GET" action="{{ route('orders.index') }}">
    <label>Filter by status:</label>

    <select name="status" onchange="this.form.submit()">
        <option value="">All</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
            Pending
        </option>
        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
            Delivered
        </option>
        <option value="waiting" {{ request('status') == 'waiting' ? 'selected' : '' }}>
            Waiting
        </option>
    </select>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Number</th>
        <th>Items</th>
        <th>Unit Price</th>
        <th>Action</th>
    </tr>

    @forelse ($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->number }}</td>
            <td>{{ $order->items_count }}</td>
            <td>{{ $order->sum_of_unit_price ?? 0 }}</td>
            <td>
                <a href="{{ route('orders.show', $order) }}">View</a>

                <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">DELETE</button>
                </form>
            </td>
             <td>
      
    </td>
        </tr>
    @empty
        <tr>
            <td colspan="5">No orders found</td>
        </tr>
    @endforelse
</table>




   
</body>
</html>