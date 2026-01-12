<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create blade</title>
</head>
<body>
    <a href={{route('todos.index')}}>Back</a>
    <form action={{route('todos.store')}} method="POST">
        @csrf
        <input type="text" name="title" id="title" placeholder="Enter todo title"><br/>
        <textarea name="description"  id="description" cols="30" rows="10"></textarea></br/>
        <button type="submit">submit</button>
    </form>
</body>
</html>