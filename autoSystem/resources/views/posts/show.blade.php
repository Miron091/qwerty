<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Показ - {{ $post->post_name }}</title>

    <style>
        .btn-del{
            background-color: red;
            color: gold;
            padding: 7px;
            border: 2px solid black;
            text-shadow: -2px 2px 1px darkslategrey;
        }

        .btn-del:hover{
            background-color: #edf2f7;
            color: red;
        }

        .container-del{
            display: flex;
            width: 200px;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>

<div class="container-del">
    <h2>Post # {{$post->id}}</h2>
    <form action="{{ route("posts.destroy", ['id' => $post->id]) }}" method="post" onsubmit="return confirm('Are u sure?')">
        @csrf
        @method('DELETE')
        <button class="btn-del" type="submit">Удалить</button>
    </form>
</div>

<hr>
<p>{{ $post->body }}</p>
<hr>

<button>
    <a href="{{ route('posts.index') }}">Вернуться на главную страницу</a>
</button>
</body>
</html>
