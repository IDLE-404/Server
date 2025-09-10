@extends('layouts.app')

@section('title', 'Администратор')

@section('content')
    <section class="admin" id="admin">
        <div class="function__btn">
            <a href="{{ route('admin.register_student') }}">Добавить студента</a>
            <a href="">Добавить преподавателя</a>
            <a href="">Добавить диспечера</a>
            <a href="">Добавить завуча</a>
        </div>
    </section>

@endsection