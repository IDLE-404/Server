@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <h2>Главная страница Завуча</h2>
    <p>Добро пожаловать! Здесь будет интерфейс управления учебным планом</p>
    
    <a href="{{ route("curriculum_form") }}">Добавить запись в учебный план</a>
    <a href="{{ route("head_teacher.schedule.create") }}">Создать расписание</a>
    <a href="">Редактировать учебный план</a>
    <a href="">Выполнить экспорт</a>
@endsection
