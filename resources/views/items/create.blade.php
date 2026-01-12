<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create </title>
</head>
<body>
    <a href={{route('items.index')}}>Back</a>
    <form action={{route('items.store')}} method="POST">
        @csrf
        <input type="text" name="quantity"  placeholder="Enter Quantity"><br/>
        <br/>
        <input type="number" name="unit_price"  placeholder="Enter unit price"><br/>
        <br/>
        <label for="">Order</label>
         <select name="order_id" id="">
            @foreach ($orders as $order)
                <option value="{{$order->id}}">{{$order->number}}</option>
            @endforeach
        </select><br/><br/>

        <label for="">Product</label>
        <select name="product_id" id="">
            @foreach ($products as $product)
                <option value="{{$product->id}}">{{$product->name}}</option>
            @endforeach
        </select></br>
        {{-- <input type="text" name="product_id"  placeholder="product_id"><br/> --}}
               
     
        <button type="submit">Add Items</button>
    </form>
</body>
</html>