@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Создать расписание</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('head_teacher.schedule.store') }}">
                        @csrf

                        <div class="form-group row mb-3">
                            <label for="group_id" class="col-md-4 col-form-label text-md-right">Группа</label>
                            <div class="col-md-6">
                                <select id="group_id" class="form-control @error('group_id') is-invalid @enderror" name="group_id" required autofocus>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                @error('group_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="specialty_id" class="col-md-4 col-form-label text-md-right">Специальность</label>
                            <div class="col-md-6">
                                <select id="specialty_id" class="form-control @error('specialty_id') is-invalid @enderror" name="specialty_id" required>
                                    @foreach($specialties as $specialty)
                                        <option value="{{ $specialty->id }}">{{ $specialty->specialty_name }}</option>
                                    @endforeach
                                </select>
                                @error('specialty_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="week_start" class="col-md-4 col-form-label text-md-right">Начало недели</label>
                            <div class="col-md-6">
                                <input id="week_start" type="date" class="form-control @error('week_start') is-invalid @enderror" name="week_start" value="{{ old('week_start') }}" required>
                                @error('week_start')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="week_end" class="col-md-4 col-form-label text-md-right">Конец недели</label>
                            <div class="col-md-6">
                                <input id="week_end" type="date" class="form-control @error('week_end') is-invalid @enderror" name="week_end" value="{{ old('week_end') }}" required>
                                @error('week_end')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="code" class="col-md-4 col-form-label text-md-right">Код</label>
                            <div class="col-md-6">
                                <select id="code" class="form-control @error('code') is-invalid @enderror" name="code" required>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->subject_index }}">{{ $subject->subject_index }}</option>
                                    @endforeach
                                </select>
                                @error('code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="type" class="col-md-4 col-form-label text-md-right">Тип</label>
                            <div class="col-md-6">
                                <select id="type" class="form-control @error('type') is-invalid @enderror" name="type" required>
                                    @foreach($types as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label for="subject_id" class="col-md-4 col-form-label text-md-right">Предмет</label>
                            <div class="col-md-6">
                                <select id="subject_id" class="form-control @error('subject_id') is-invalid @enderror" name="subject_id">
                                    <option value="">-- Выберите предмет --</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->id }} - {{ $subject->name }} ({{ $subject->subject_index }})</option>
                                    @endforeach
                                </select>
                                @error('subject_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Создать расписание
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
