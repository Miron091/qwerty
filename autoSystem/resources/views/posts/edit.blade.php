<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create Post</title>

    <style>
        .header{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .header_h1{
            color: #718096;
            text-shadow: -2px 2px 1px gold;
            background-color: azure;
            padding: 10px;
        }
        .header_p{
            color: #718096;
            text-shadow: -2px 2px 1px gold;
            background-color: azure;
            padding: 10px;
        }

        .new_post_form{
            max-width: 80%;
            min-height: 400px;
            max-height: 800px;
            border: 3px solid orange;
            padding: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            margin-left: 5%;
            margin-top: 70px;
            margin-bottom: 70px;
        }

        .form_buttons{
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-around;
            width: 100%;
            max-height: 200px;
            min-height: 100px;
        }
        .btn{
            font-family: "Century Gothic";
            border: 2px solid saddlebrown;
        }
        .form-btn{
            border-radius: 15%;
            color: #edf2f7;
            font-size: larger;
        }

        .reset-btn{
            background-color: crimson;
        }

        .submit-btn{
            background-color: darkgreen;
        }

        .new_post_form label{
            min-width: 60%;
            max-width: 85%;
        }

        .new_post_form input{
            min-width: 80%;
            max-width: 90%;
        }

    </style>

</head>

<body>

<header class="header">
    <h1 class="header_h1">Создание нового поста</h1>
    <p class="header_p">С каждым новым постом мир становится понятнее для первокурсников</p>
</header>

<main class="main">
    <div >
        <form class="new_post_form" method="post" action=" {{ route('posts.update', $post->id) }} ">
            @method('put')
            @csrf
            <label> Имя поста:
                <input type="text" name="post_name" placeholder="Тема поста" value="{{ $post->post_name }}">
            </label>

            <label>Краткая выжимка:
                <input type="text" name="summary" placeholder="Введи краткое описание о чём будет твой пост" value="{{ $post->summary }}">
            </label>

            <label>Сам пост:
                <input type="text" name="body" placeholder="Введи содержание поста..." value="{{ $post->body }}">
            </label>

            <label>URL изображения:
                <input type="url" name="url" value="{{ $post->url }}">
            </label>

            <label>Ваше имя:
                <input type="text" placeholder="Иванов Иван Иванович" name="author_name" value="{{ $post->author_name }}">
            </label>

            <div class="form_buttons">
                <button class="btn form-btn reset-btn" type="reset">Стереть данные</button>
                <button class="btn form-btn submit-btn" type="submit"> Сохранить Изменения</button>
            </div>

        </form>
    </div>
</main>

<footer>
    <ul class="footer_container">
        <li>Telegram</li>
        <li>VK video</li>
        <li>Rutube</li>
        <li>Max</li>
    </ul>
</footer>

</body>
</html>
