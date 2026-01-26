<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>orders</title>
    <script src="https://test.webpay.guhemba.com/2.0.0/index.iife.js"></script>
 
</head>
<body>


<a href="/dashboard">Back To dashboard</a><br/>
    <a href="{{route('orders.create')}}">Create Order</a>
    <div id="payment_wrapper">

    </div>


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




      <script>
  window.GuhembaPayCheckout('#payment_wrapper', {
    QRData: {
      // the qrcode data goes here
    },
    guhRedirect: 'https://your-server.com/provide/endpoint-to-redirect-user-to-guhemba',
    onSuccess: function (response) {
      // Handle successful payment
    },
    onError: function (error) {
      // Handle payment error
    }
  });
</script>
</body>
</html>