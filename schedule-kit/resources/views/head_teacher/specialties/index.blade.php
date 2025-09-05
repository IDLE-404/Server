@extends('layouts.app')

@section('title', 'Специальности')

@section('content')
    <a href="{{ route("specialties.create") }}">Добавить специальность</a>
@endsection