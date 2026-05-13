@extends('layouts.app')

@section('content')
    <div class="col-md-4">
        <div class="card-body text-center">
            <h3>{{ $user->name }}</h3>
            <p class="text-muted">{{ $user->email }}</p>
            <span class="bg-primary mb-3 fs-6">Позиция в системе: {{ strtoupper($user->role) }}</span>
            <hr>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
                <button class="btn bnt-outline-danger w-100" type="submit">Выход из учётной записи</button>
            </form>
       </div>
    </div>

{{--    <div class="card shadow-sm">--}}
{{--        <div class="card-body">--}}
{{--            <h5> Управление статусом </h5>--}}
{{--            @if($pendingRequest)--}}
{{--                <div class="alert alert-warning">--}}
{{--                    Заявка на роль <b> {{  }}</b>--}}
{{--                </div>--}}
{{--            @else--}}
{{--                <p class="small text-muted">Вам нужно больше возможностей в системе?</p>--}}
{{--                <a href="{{ route('role_request.create') }}" class="btn btn-success w-100">Повысить свой статус </a>--}}
{{--            @endif--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <div class="card bg-light">--}}
{{--        <div class="card-body">--}}
{{--            <p class="mb-1">Написано постов:</p>--}}
{{--            <h2>{{ $postsCount }}</h2>--}}
{{--        </div>--}}
{{--    </div>--}}

    <div class="card bg-light">
        <div class="card-body">
            <p class="mb-0">Дни в системе:</p>
            <h2>{{ $user->created_at->diffInDays(now()) }}</h2>
        </div>
    </div>
@endsection
