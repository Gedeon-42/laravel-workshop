<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    @if($orders->count() > 0)
    <form action="{{ route('orders.restore.all') }}" method="POST" style="margin-bottom:15px;">
        @csrf
        @method('PATCH')

        <button type="submit"
            onclick="return confirm('Are you sure you want to restore all orders?')">
            Restore All Orders
        </button>
    </form>
@endif

</body>
</html>