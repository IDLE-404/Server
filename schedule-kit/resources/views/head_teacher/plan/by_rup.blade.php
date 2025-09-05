<h2>по РУП</h2>
<form action="" method="POST">
    @csrf
    
    <label for="credits">Кредеты</label><br>
    <input type="number" name="credits" id="exams" placeholder="Кредеты"><br>

    <label for="total_hours">Всего часов</label><br>
    <input type="number" name="total_hours" id="total_hours" placeholder="Всего часов"><br>

    <label for="theory_hours">Теоретические занятия</label><br>
    <input type="number" name="theory_hours" id="theory_hours" placeholder="Теоретические занятия"><br>
  
    <label for="lpr_hours">Лабораторно-практ занятия</label><br>
    <input type="number" name="lpr_hours" id="lpr_hours" placeholder="лабораторно-практ занятия"><br>

    <label for="coursework">Курсовые работы</label><br>
    <input type="number" name="coursework" id="coursework" placeholder="курсовые работы"><br>

    <label for="internship">Произв-ое обуч-ие Проф-ая практика</label><br>
    <input type="number" name="internship" id="internship" placeholder="Произв-ое обуч-ие"><br>

    <button type="submit">Сохранить</button>

</form>