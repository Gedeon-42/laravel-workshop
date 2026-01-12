<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Todo</title>
</head>
<body>
    <a href={{route('todos.index')}}>Back</a>
    <form action={{route('todos.update',$todos->id)}} method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{$todos->title}}" placeholder="Edit todo title"><br/>
        @error("title")
                                <div>
                                    <span class=“text-danger small font-weight-bold”>{{ $message }}</span>
                                </div>
                            @enderror
        <textarea name="description"  cols="30" rows="10">
            {{$todos->description}}
        </textarea>
        <br/>
        <button type="submit">submit</button>
    </form>
</body>
</html>