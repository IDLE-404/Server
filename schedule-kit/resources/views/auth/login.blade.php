@extends('layouts.app')

@section('title', 'Авторизация')

@section('content')
    <div class="login__screen">
    <form class="form__login" method="POST" action="{{ route('login') }}">
        @csrf
        <h2>Вход в систему</h2>

        <input type="email" name="email" placeholder="Ваша почта" required>

        <input type="password" name="password" placeholder="Ваш пароль" required>

        <select name="role" required>
            <option value="">Выберите роль</option>
            <option value="student">Студент</option>
            <option value="dispatcher">Диспетчер</option>
            <option value="deputy">Завуч</option>
            <option value="teacher">Преподаватель</option>
            <option value="admin">Админ</option>
        </select>

        <button type="submit">Войти</button>
    </form>
</div>

@endsection
