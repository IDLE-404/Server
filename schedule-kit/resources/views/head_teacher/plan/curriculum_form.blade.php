@extends('layouts.app')

@section('content')
    <div class="table-container">
        <form action="{{ route('curriculum.store') }}" method="POST">
            @csrf
            <table border="1">
                <caption>
                    Учебный план на
                    <input type="date" id="period_start" name="period_start_year" min="2023-01-01" max="2030-12-31"
                        value="2024-09-01">
                    -
                    <input type="date" id="period_end" name="period_end_year" min="2023-01-01" max="2030-12-31"
                        value="2025-08-06">
                    учебный год<br>
                    по специальности
                    <select id="specialty" name="specialty_id">
                        <option value="">-- Не выбрано --</option>
                        @foreach ($specialty as $specialties)
                            <option value="{{ $specialties->id }}">{{ $specialties->specialty_name }}</option>
                        @endforeach
                    </select>
                    <br>
                    группа
                    <select id="group" name="group_id">
                        <option value="">-- Не выбрано --</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                        @endforeach
                    </select>
                    <br>
                </caption>
                <thead>
                    <tr>
                        <th rowspan="3">Индекс модуля</th>
                        <th rowspan="3">Наименования предмета</th>
                        <th rowspan="3">ФИО Преподавателя</th>
                        <th rowspan="1" colspan="3">Распределение по семестрам</th>
                        <th rowspan="3">Контрольные работы</th>
                        <th rowspan="1" colspan="6">по РУП</th>
                        <th rowspan="1" colspan="5">На текущий год</th>
                        <th rowspan="1" colspan="14">Какой семестр:<input type="number" name="number_semester1" style="width:100px;"> семестр.
                        Начало - конец семестра
                        <input type="date" id="period_start_sem1" name="period_start_sem1" min="2023-01-01" max="2030-12-31"
                        value="2024-09-01">
                        -
                        <input type="date" id="period_end_sem1" name="period_end_sem1" min="2023-01-01" max="2030-12-31"
                        value="2025-08-06">
                        </th>
                        <th rowspan="1" colspan="14">Какой семестр:<input type="number" name="number_semester2" style="width:100px;"> семестр.
                        Начало - конец семестра
                        <input type="date" id="period_start_sem2" name="period_start_sem2" min="2023-01-01" max="2030-12-31"
                        value="2024-09-01">
                        -
                        <input type="date" id="period_end_sem2" name="period_end_sem2" min="2023-01-01" max="2030-12-31"
                        value="2025-08-06">
                        </th>
                        <th rowspan="3">Всего за уч.год</th>
                    </tr>
                    <tr>
                        <th rowspan="2">Экзамены</th>
                        <th rowspan="2">Зачеты</th>
                        <th rowspan="2">Курсовые работы</th>
                        <th rowspan="2">кредиты</th>
                        <th rowspan="2">всего часов</th>
                        <th rowspan="2">теоретические занятия</th>
                        <th rowspan="2">лабораторно-практ занятия</th>
                        <th rowspan="2">курсовые работы</th>
                        <th rowspan="2">Произв-ое обуч-ие Проф-ая практика</th>
                        <th rowspan="2">всего часов</th>
                        <th rowspan="2">теоретические занятия</th>
                        <th rowspan="2">лабораторно-практ занятия</th>
                        <th rowspan="2">курсовые работы</th>
                        <th rowspan="2">Произв-ое обуч-ие Проф-ая практика</th>
                        <th rowspan="2">кол-во недель</th>
                        <th rowspan="2">часов в неделю</th>
                        <th rowspan="2">всего часов</th>
                        <th rowspan="2">из них теоретических</th>
                        <th rowspan="2">из них ЛПР</th>
                        <th rowspan="2">из них КР/КП</th>
                        <th rowspan="2">проверка КП/КР</th>
                        <th rowspan="2">Произв-ое обуч-ие Проф-ая практика</th>
                        <th rowspan="1" colspan="3">подведение</th>
                        <th rowspan="2">консультации</th>
                        <th rowspan="2">экзамены</th>
                        <th rowspan="2">итого за 1 семестр</th>
                        <th rowspan="2">кол-во недель</th>
                        <th rowspan="2">часов в неделю</th>
                        <th rowspan="2">всего часов</th>
                        <th rowspan="2">из них теоретических</th>
                        <th rowspan="2">из них ЛПР</th>
                        <th rowspan="2">из них КР/КП</th>
                        <th rowspan="2">проверка КП/КР</th>
                        <th rowspan="2">Произв-ое обуч-ие Проф-ая практика</th>
                        <th rowspan="1" colspan="3">подведение</th>
                        <th rowspan="2">консультации</th>
                        <th rowspan="2">экзамены</th>
                        <th rowspan="2">итого за 1 семестр</th>
                    </tr>
                    <tr>
                        <th>ЛПР</th>
                        <th>КР/КП</th>
                        <th>проверка КП/КР</th>
                        <th>ЛПР</th>
                        <th>КР/КП</th>
                        <th>проверка КП/КР</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select name="module_id" style="width: 150px;">
                                <option value="">-- Не выбрано --</option>
                                @foreach ($module as $modules)
                                    <option value="{{ $modules->id }}">{{ $modules->module_index }}.{{ $modules->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="subject_id" style="width: 300px;">
                                <option value="">-- Не выбрано --</option>
                                @foreach ($subject as $subjects)
                                    <option value="{{ $subjects->id }}" {{ old('subject_id') == $subjects->id ? 'selected' : '' }}>{{ $subjects->subject_index }}.{{ $subjects->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="teacher_id">
                                <option value="">-- Не выбрано --</option>
                                @foreach ($teacher as $teachers)
                                    <option value="{{ $teachers->id }}">{{ $teachers->initials }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="exams_bysemester" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="pass_bysemester" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="coursework_bysemester" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="control_work_hours" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="credits_rup" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="total_hours_rup" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="theory_hours_rup" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="lab_practical_hours_rup" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="coursework_rup" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="internship_rup" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="total_hours_current_year" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="theoretical_hours_current_year" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="lab_practical_hours_current_year" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="coursework_current_year" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="internship_current_year" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="weeks_count_sem1" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="weekly_hours_sem1" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="total_hours_sem1" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="theoretical_hours_sem1" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="lab_practical_hours_sem1" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="of_which_term_paper_project_sem1" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="project_paper_review_sem1" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="internship_sem1" step="0.1">
                        </td>
                        <td>
                            <!-- Удалено или добавить <input type="number" name="subtotal_lpr_sem1" step="0.1"> -->
                        </td>
                        <td>
                            <!-- Удалено или добавить <input type="number" name="subtotal_term_paper_sem1" step="0.1"> -->
                        </td>
                        <td>
                            <!-- Удалено или добавить <input type="number" name="subtotal_term_paper_review_sem1" step="0.1"> -->
                        </td>
                        <td>
                            <input type="number" name="consultations_sem1" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="exams_sem1" step="0.1">
                        </td>
                        <td>
                            <!-- Итого за 1 семестр, если нужно -->
                        </td>
                        <td>
                            <input type="number" name="weeks_count_sem2" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="weekly_hours_sem2" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="total_hours_sem2" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="theoretical_hours_sem2" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="lab_practical_hours_sem2" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="of_which_term_paper_project_sem2" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="project_paper_review_sem2" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="internship_sem2" step="0.1">
                        </td>
                        <td>
                            <!-- Удалено или добавить <input type="number" name="subtotal_lpr_sem2" step="0.1"> -->
                        </td>
                        <td>
                            <!-- Удалено или добавить <input type="number" name="subtotal_term_paper_sem2" step="0.1"> -->
                        </td>
                        <td>
                            <!-- Удалено или добавить <input type="number" name="subtotal_term_paper_review_sem2" step="0.1"> -->
                        </td>
                        <td>
                            <input type="number" name="consultations_sem2" step="0.1">
                        </td>
                        <td>
                            <input type="number" name="exams_sem2" step="0.1">
                        </td>
                        <td>
                            <!-- Итого за 2 семестр, если нужно -->
                        </td>
                        <td>
                            <!-- Всего за учебный год, если нужно -->
                        </td>
                    </tr>
                </tbody>
            </table>
            <button type="submit">Добавить запись</button>
        </form>
    </div>
@endsection