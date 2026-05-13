<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        h1{
            margin-left: 35%;
        }
        .header_par{
            background-color: #718096;
            padding: 20px 30px;
            text-shadow: -2px 2px 1px gold;
        }

        .form{
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            align-items: center;
            background-color: bisque;
            min-width: 700px;
            min-height: 450px;
        }

        .btn{
            border: 2px solid deeppink;
        }
        .submit-btn{
            background-color: yellow;
            border-radius: 20%;
            padding: 30px 40px;
        }


    </style>
</head>
<body>
<header>
    <h1>Форма создания студента</h1>
    <p class="header_par">Необходимо заполнить все поля перед отправкой данных</p>
</header>

<main>
    @if ($errors->any())
        <div class="err_div">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/api/students" method="POST" class="form" id="studentForm">
        <label>ФИО:
            <input name="name" type="text" placeholder="Иванов Иван Иванович">
        </label>

        <label>Группа:
            <select name="group">
                <option selected disabled>Выбери свою группу</option>
                <option value="rpo">RPO</option>
                <option value="cyber_secure">CyberSecure</option>
                <option value="design">Design</option>
            </select>
        </label>

        <label>Email:
            <input name="email" type="email" placeholder="email@yandex.ru">
            @error('email')
            <span style="color:red;"> {{ $message }} </span>
            @enderror
        </label>

        <label>Age:
            <input name="age" type="number">
        </label>

        <label>Specialty:
            <select name="specialty">
                <option value="first">1</option>
                <option value="second">2</option>
            </select>
        </label>

        <label>GPA:
            <input name="gpa">
        </label>
        <button class="btn submit-btn" type="submit">Сохранить данные!</button>
    </form>
</main>

<footer>

</footer>

</body>
</html>
