<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Todo List</title>
</head>
<body>
    <h1>Todo List</h1>
    <a href={{route('todos.create')}}>Add new todo</a>
    <table>
        <tr>
            <th>id</th>
            <th>description</th>
            <th>action</th>
        </tr>
{{-- @foreach (range(0,10) as $item) --}}
@foreach ($todos as $item)
<tr>
    <td>{{ $item->title }}</td>
    <td> {{ $item->description }}</td>
    <td>
        <a href="{{ route('todos.edit', $item->id) }}">Edit</a>
    </td>
    <td>
        <a href="{{ route('todos.show', $item->id) }}">View</a>
    </td>
    <td>
        <form action="{{route('todos.destroy',$item->id)}}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">DELETE</button>
        </form>
    </td>
</tr>
@endforeach

    </table>
   
</body>
</html>