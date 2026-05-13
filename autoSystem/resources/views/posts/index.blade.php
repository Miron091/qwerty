<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        .post{
            border: 2px dotted pink;
            padding: 20px 40px;
        }

        .menu{
            border: 2px dotted darkslategrey;
            padding: 50px 50px;
        }

        .info-btn{
            margin-top: 40px;
            background-color: #2d3748;
        }
        .info-btn a{
            padding: 5px;
            font-size: 14pt;
            background-color: #edf2f7;
            color: darkgreen;
            text-shadow: -1px -1px 1px darkred;
            text-decoration: none;
        }
        .info-btn a:hover{
            /*background-color: yellow;*/
            /*color: #1a202c;*/
            font-size: 16pt;
        }

        .btn-del{
            background-color: red;
            color: gold;
            padding: 7px;
            border: 2px solid black;
            text-shadow: -2px 2px 1px darkslategrey;
        }
    </style>
</head>
<body>
 <h2>Посты:</h2>
@foreach($posts as $post)
    <hr>
    <div class="post">
        <h4>{{  $post->post_name }}</h4>
        <p> {{ Str::limit($post->body, 5) }} </p>
     <button>  <a href="{{ $post->url }}">Картинка</a> </button>
        <br>
       <button class="info-btn">
            <a href="{{ route('posts.show', ['id' => $post->id]) }}">Ознакомиться</a>
       </button>

        <form action="{{ route("posts.destroy", ['id' => $post->id]) }}" method="post" method="post" onsubmit="return confirm('Are u sure?')">
            @csrf
            @method('DELETE')
            <button class="btn-del" type="submit">Удалить</button>
        </form>

    </div>
    <hr>
    <br>
@endforeach
<div class="menu">
    {{  $posts->links() }}
</div>

</body>
</html>
