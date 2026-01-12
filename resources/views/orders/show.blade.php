<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Details</title>
</head>
<body>
  
    <h3>Order number:{{$order->number}} Items</h3>
   @foreach ($order->items as $item)
  <h2>Quantity: {{ $item->quantity }}</h2>
  <h3>Unit Price:{{$item->unit_price}}</h3>
  <h4>Product name:{{$item->product_name}}</h4>
@endforeach
</body>
</html>