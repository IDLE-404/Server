@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <h1 class="text-center mb-4">Расписание на неделю</h1>

    <!-- Фильтр по дням -->
    <div class="text-center mb-4">
        <button class="btn btn-primary m-1" onclick="showDay('monday')">Понедельник</button>
        <button class="btn btn-primary m-1" onclick="showDay('tuesday')">Вторник</button>
        <button class="btn btn-primary m-1" onclick="showDay('wednesday')">Среда</button>
        <button class="btn btn-primary m-1" onclick="showDay('thursday')">Четверг</button>
        <button class="btn btn-primary m-1" onclick="showDay('friday')">Пятница</button>
    </div>

    <!-- Понедельник -->
    <div id="monday" class="day-schedule">
        <h3>Понедельник</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Курс</th>
                    <th>Группа</th>
                    <th>09:00–10:30</th>
                    <th>10:40–12:10</th>
                    <th>13:00–14:30</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1 курс -->
                <tr><td rowspan="3">1 курс</td><td>101</td><td>Математика</td><td>Информатика</td><td>Физкультура</td></tr>
                <tr><td>102</td><td>Физика</td><td>История</td><td>Химия</td></tr>
                <tr><td>103</td><td>Английский</td><td>Алгебра</td><td>Программирование</td></tr>
                <!-- 2 курс -->
                <tr><td rowspan="3">2 курс</td><td>201</td><td>Программирование</td><td>Базы данных</td><td>Физкультура</td></tr>
                <tr><td>202</td><td>Математика</td><td>Веб‑разработка</td><td>Сети</td></tr>
                <tr><td>203</td><td>PHP</td><td>Laravel</td><td>Git</td></tr>
                <!-- 3 курс -->
                <tr><td rowspan="3">3 курс</td><td>301</td><td>Проектирование ПО</td><td>Laravel</td><td>Физкультура</td></tr>
                <tr><td>302</td><td>React</td><td>Практика</td><td>Тестирование</td></tr>
                <tr><td>303</td><td>DevOps</td><td>Docker</td><td>CI/CD</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Вторник -->
    <div id="tuesday" class="day-schedule" style="display: none;">
        <h3>Вторник</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Курс</th>
                    <th>Группа</th>
                    <th>09:00–10:30</th>
                    <th>10:40–12:10</th>
                    <th>13:00–14:30</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1 курс -->
                <tr><td rowspan="3">1 курс</td><td>101</td><td>История</td><td>Английский</td><td>Алгебра</td></tr>
                <tr><td>102</td><td>Математика</td><td>Программирование</td><td>Физика</td></tr>
                <tr><td>103</td><td>Литература</td><td>История</td><td>Английский</td></tr>
                <!-- 2 курс -->
                <tr><td rowspan="3">2 курс</td><td>201</td><td>Алгоритмы</td><td>Веб‑разработка</td><td>Английский</td></tr>
                <tr><td>202</td><td>Базы данных</td><td>Сети</td><td>DevOps</td></tr>
                <tr><td>203</td><td>PHP</td><td>React</td><td>Git</td></tr>
                <!-- 3 курс -->
                <tr><td rowspan="3">3 курс</td><td>301</td><td>React</td><td>Практика</td><td>Тестирование ПО</td></tr>
                <tr><td>302</td><td>Laravel</td><td>DevOps</td><td>Docker</td></tr>
                <tr><td>303</td><td>Проект</td><td>CI/CD</td><td>Менеджмент</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Среда -->
    <div id="wednesday" class="day-schedule" style="display: none;">
        <h3>Среда</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Курс</th>
                    <th>Группа</th>
                    <th>09:00–10:30</th>
                    <th>10:40–12:10</th>
                    <th>13:00–14:30</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1 курс -->
                <tr><td rowspan="3">1 курс</td><td>101</td><td>Физика</td><td>Химия</td><td>Литература</td></tr>
                <tr><td>102</td><td>Математика</td><td>Программирование</td><td>История</td></tr>
                <tr><td>103</td><td>Физкультура</td><td>Алгебра</td><td>Информатика</td></tr>
                <!-- 2 курс -->
                <tr><td rowspan="3">2 курс</td><td>201</td><td>Компьютерные сети</td><td>Проектирование БД</td><td>Математика</td></tr>
                <tr><td>202</td><td>PHP</td><td>React</td><td>Laravel</td></tr>
                <tr><td>203</td><td>Git</td><td>DevOps</td><td>Docker</td></tr>
                <!-- 3 курс -->
                <tr><td rowspan="3">3 курс</td><td>301</td><td>DevOps</td><td>Docker</td><td>CI/CD</td></tr>
                <tr><td>302</td><td>React</td><td>Laravel</td><td>Практика</td></tr>
                <tr><td>303</td><td>Проект</td><td>Тестирование</td><td>Менеджмент</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Четверг -->
    <div id="thursday" class="day-schedule" style="display: none;">
        <h3>Четверг</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Курс</th>
                    <th>Группа</th>
                    <th>09:00–10:30</th>
                    <th>10:40–12:10</th>
                    <th>13:00–14:30</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1 курс -->
                <tr><td rowspan="3">1 курс</td><td>101</td><td>Алгебра</td><td>Программирование</td><td>Технологии</td></tr>
                <tr><td>102</td><td>Физика</td><td>История</td><td>Информатика</td></tr>
                <tr><td>103</td><td>Математика</td><td>Химия</td><td>Литература</td></tr>
                <!-- 2 курс -->
                <tr><td rowspan="3">2 курс</td><td>201</td><td>PHP</td><td>Laravel</td><td>Git</td></tr>
                <tr><td>202</td><td>React</td><td>DevOps</td><td>Docker</td></tr>
                <tr><td>203</td><td>Проект</td><td>Менеджмент</td><td>CI/CD</td></tr>
                <!-- 3 курс -->
                <tr><td rowspan="3">3 курс</td><td>301</td><td>Проект</td><td>Защита проекта</td><td>Менеджмент</td></tr>
                <tr><td>302</td><td>Laravel</td><td>React</td><td>Практика</td></tr>
                <tr><td>303</td><td>DevOps</td><td>CI/CD</td><td>Docker</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Пятница -->
    <div id="friday" class="day-schedule" style="display: none;">
        <h3>Пятница</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Курс</th>
                    <th>Группа</th>
                    <th>09:00–10:30</th>
                    <th>10:40–12:10</th>
                    <th>13:00–14:30</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1 курс -->
                <tr><td rowspan="3">1 курс</td><td>101</td><td>География</td><td>История</td><td>Физкультура</td></tr>
                <tr><td>102</td><td>Информатика</td><td>Алгебра</td><td>Английский</td></tr>
                <tr><td>103</td><td>Литература</td><td>Физика</td><td>Химия</td></tr>
                <!-- 2 курс -->
                <tr><td rowspan="3">2 курс</td><td>201</td><td>React</td><td>Практика</td><td>Английский</td></tr>
                <tr><td>202</td><td>PHP</td><td>Git</td><td>Docker</td></tr>
                <tr><td>203</td><td>DevOps</td><td>CI/CD</td><td>Менеджмент</td></tr>
                <!-- 3 курс -->
                <tr><td rowspan="3">3 курс</td><td>301</td><td>Диплом</td><td>Консультация</td><td>Самостоятельная работа</td></tr>
                <tr><td>302</td><td>Laravel</td><td>React</td><td>Практика</td></tr>
                <tr><td>303</td><td>Проект</td><td>Тестирование</td><td>DevOps</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        function showDay(dayId) {
            document.querySelectorAll('.day-schedule').forEach(d => d.style.display = 'none');
            document.getElementById(dayId).style.display = 'block';
        }
    </script>
@endsection
