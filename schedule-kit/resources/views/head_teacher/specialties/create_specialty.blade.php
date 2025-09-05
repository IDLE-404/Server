<form action="{{ route('specialties.store') }}" method="POST">
    @csrf
    <!-- Индекс специальности -->
    <label for="specialty_index">Индекс специальности:</label>
    <input type="text" id="specialty_index" name="specialty_index" required>
    <br><br>

    <!-- Название специальности -->
    <label for="specialty_name">Название специальности:</label>
    <input type="text" id="specialty_name" name="specialty_name" required>
    <br><br>

    <!-- Индекс квалификации -->
    <label for="qualification_index">Индекс квалификации:</label>
    <input type="text" id="qualification_index" name="qualification_index" required>
    <br><br>

    <!-- Название квалификации -->
    <label for="qualification_name">Название квалификации:</label>
    <input type="text" id="qualification_name" name="qualification_name" required>
    <br><br>

    <!-- Продолжительность обучения (в месяцах) -->
    <label for="duration_months">Продолжительность обучения (мес.):</label>
    <input type="number" id="duration_months" name="duration_months" min="1" required>
    <br><br>

    <!-- Код -->
    <label for="code">Код:</label>
    <input type="text" id="code" name="code" placeholder="Например: ПО, СИБ" required>
    <br><br>

    <!-- Кнопка -->
    <button type="submit">Сохранить</button>
</form>
