<h2>Распределение по семестрам</h2>
<form action="" method="POST">
    @csrf
    
    <label for="exams">Экзамены</label><br>
    <input type="number" name="exams" id="exams" placeholder="Экзамены"><br><br>

    <label for="pass">Зачеты</label><br>
    <input type="number" name="pass" id="pass" placeholder="Зачеты"><br><br>

    <label for="coursework">Курсовые работы</label><br>
    <input type="number" name="coursework" id="coursework" placeholder="Курсовые работы"><br><br>
  
    <button type="submit">Сохранить</button>

</form>