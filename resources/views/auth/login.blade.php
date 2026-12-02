@extends('layout', ['pageTitle' => 'Вход — Блог'])

@section('content')
    <div class="login">
        <h1>Вход в блог</h1>
        <form class="panel fields" method="post" action="{{ route('login.store') }}">
            @csrf
            <label for="email">Электронная почта
                <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="254" autocomplete="username" required>
            </label>
            <label for="password">Пароль
                <input id="password" name="password" type="password" autocomplete="current-password" maxlength="72" required>
            </label>
            <button class="button" type="submit">Войти</button>
        </form>
    </div>
@endsection
