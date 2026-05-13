@extends('layouts.app')

@section('content')
    <style>
        .login-box{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: start;
            padding: 30px 20px;
        }

        .login-box form {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-evenly;
            padding: 10px 5px;
            border:1px dotted violet;
            box-shadow: 3px 3px 6px darkviolet;
        }

        .login-box form input{
            width: 65%;
        }
    </style>
    <div class="login-box">
        <h2>Авторизация</h2>
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <label>Email:
                <input type="email" name="email" id="email" autofocus>
            </label>

            <label>Password:
                <input type="password" name="password" id="password">
            </label>

            <button type="submit" class="btn-login">Войти</button>
        </form>
    </div>
@endsection
