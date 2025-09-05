<h2>Semester</h2>

<form action="" method="POST">
    @csrf
    <select name="" id="">
        <option value="">Первый семестр</option>
        <option value="">Второй семестр</option>
        <option value="">Третий семестр</option>
        <option value="">Четвертый семестр</option>
        <option value="">Пятый семестр</option>
        <option value="">Шестой семестр</option>
    </select>
    <br>

    <label for="weeks_count">Количество недель</label><br>
    <input type="number" name="weeks_count" id="weeks_count" placeholder="Количество недель"><br>

    <label for="weekly_hours">Всего часов в неделю</label><br>
    <input type="number" name="weekly_hours" id="weekly_hours" placeholder="Всего часов в неделю"><br>

    <label for="total_hours">Всего часов</label><br>
    <input type="number" name="total_hours" id="total_hours" placeholder="Всего часов"><br>

    <label for="theory_hours">Теоретические занятия</label><br>
    <input type="number" name="theory_hours" id="theory_hours" placeholder="Теоретические занятия"><br>
  
    <label for="lpr_hours">Лабораторно-практ занятия</label><br>
    <input type="number" name="lpr_hours" id="lpr_hours" placeholder="лабораторно-практ занятия"><br>

    <label for="kr_kp">из них КР/КП</label><br>
    <input type="number" name="kr_kp" id="kr_kp" placeholder="из них КР/КП"><br>

    <label for="project_paper_review">проверка КП/КР</label><br>
    <input type="number" name="project_paper_review" id="project_paper_review" placeholder="проверка КП/КР"><br>

    <label for="internship">Произв-ое обуч-ие Проф-ая практика</label><br>
    <input type="number" name="internship" id="internship" placeholder="Произв-ое обуч-ие"><br>

    <label for="consultations">Консультации</label><br>
    <input type="number" name="consultations" id="consultations" placeholder="Консультации"><br>

    <label for="exams">Экзамены</label><br>
    <input type="number" name="exams" id="exams" placeholder="Экзамены"><br>

    <button type="submit">Сохранить</button>

</form>